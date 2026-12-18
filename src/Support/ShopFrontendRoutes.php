<?php

namespace Wsmallnews\Shop\Support;

use Illuminate\Support\Facades\Route;
use RalphJSmit\Livewire\Urls\Middleware\LivewireUrlsMiddleware;
use Wsmallnews\Shop\Livewire\Auth\ConfirmPassword;
use Wsmallnews\Shop\Livewire\Auth\ForgotPassword;
use Wsmallnews\Shop\Livewire\Auth\Login;
use Wsmallnews\Shop\Livewire\Auth\Register;
use Wsmallnews\Shop\Livewire\Auth\ResetPassword;
use Wsmallnews\Shop\Livewire\Auth\VerifyEmail;
use Wsmallnews\Shop\Livewire\Index;
use Wsmallnews\Shop\Livewire\Order\Confirm;
use Wsmallnews\Shop\Livewire\Pages\Page as PagesPage;
use Wsmallnews\Shop\Livewire\Pay\Cashier;
use Wsmallnews\Shop\Livewire\Product\Detail as ProductDetail;
use Wsmallnews\Shop\Livewire\Product\Products as ProductList;
use Wsmallnews\Shop\Livewire\Profile;
use Wsmallnews\Shop\Livewire\Profile\Addresses;
use Wsmallnews\Shop\Livewire\Profile\Views;
use Wsmallnews\Shop\Livewire\Search;
use Wsmallnews\Shop\Livewire\Settings\Password as SettingsPassword;
use Wsmallnews\Shop\Livewire\Settings\Profile as SettingsProfile;
use Wsmallnews\Shop\Livewire\Settings\TwoFactor;
use Wsmallnews\Shop\ShopPlugin;
use Wsmallnews\Support\Facades\Sitemap;
use Wsmallnews\Support\Facades\SiteRoutes;
use Wsmallnews\Support\Features\Site\Frontend;
use Wsmallnews\Support\Features\Site\Site;
use Wsmallnews\User\Http\Controllers\Auth\VerifyEmailController;

/**
 * Registers the public shop routes for one site.
 *
 * Prefix, domain, middleware and route-name prefix come from the Site
 * definition; URI paths come from the site's effective `route_uris` options
 * (module defaults merged with site overrides).
 */
class ShopFrontendRoutes
{
    /** Public site routes: no sign-in requirement. */
    public const SLOT_PUBLIC = 'public';

    /** Guest-only routes, registered inside `shop-guest:{guard}`. */
    public const SLOT_GUEST = 'guest';

    /** Authenticated routes, registered inside `shop-auth:{guard}`. */
    public const SLOT_AUTH = 'auth';

    public static function register(Site $site, Frontend $frontend): void
    {
        $pluginId = app(ShopPlugin::class)->getId();
        $guard = $frontend->authGuard;

        $middlewares = $frontend->middleware;

        // Site + tenant resolution in one pass (tenant follows the site mode)
        $middlewares[] = 'sn-resolve-site-context';

        // 认证主体可用性校验（guard 由插件在本面板的注册决定，站点不可单独配置；中间件自己读取）
        $middlewares[] = 'sn-ensure-user-active';

        if ($frontend->authUserType === 'member') {
            // 会员状态校验；身份解析由 SiteContext 按站点的 authUserType 完成
            $middlewares[] = 'sn-ensure-member-active';
        }

        // 记录路由历史
        $middlewares[] = LivewireUrlsMiddleware::class;

        // 首屏解析页面 SEO 上下文（模块归属由路由声明，中间件在 support 包注册）
        $middlewares[] = 'sn-resolve-seo:' . $pluginId;

        $group = Route::middleware($middlewares)
            ->prefix($frontend->prefix)
            ->name($frontend->routeNamePrefix);

        if (filled($frontend->domain)) {
            $group->domain($frontend->domain);
        }

        $group->group(function () use ($site, $pluginId, $guard): void {
            // 站点级 sitemap 端点：归属当前模块，缓存键与 scope 都按当前 site 隔离
            if ((bool) $site->getFrontendOption($pluginId, 'sitemap.enabled', true)) {
                Sitemap::routes($pluginId, $site);
            }

            // 不登录api
            Route::middleware('shop-guest:' . $guard)->group(function () use ($site, $pluginId): void {
                Route::get(self::uri($site, 'login'), Login::class)->name('login');
                Route::get(self::uri($site, 'register'), Register::class)->name('register');
                Route::get(self::uri($site, 'forgot-password'), ForgotPassword::class)->name('forgot.password');
                Route::get(self::uri($site, 'reset-password'), ResetPassword::class)->name('reset.password');

                // Host extensions: routes that only guests may see
                SiteRoutes::apply($pluginId, $site, self::SLOT_GUEST);
            });

            Route::middleware('shop-auth:' . $guard)->group(function () use ($site, $pluginId): void {
                // 验证邮箱
                Route::get(self::uri($site, 'verify-email'), VerifyEmail::class)->name('verify.email');
                Route::get(self::uri($site, 'verify-email-verification'), VerifyEmailController::class)
                    ->middleware(['signed', 'throttle:6,1'])
                    ->name('verify.email.verification');

                // 确认密码页，需要验证的页面，添加如下中间件：->middleware(['shop-password.confirm'])
                Route::get(self::uri($site, 'password-confirm'), ConfirmPassword::class)->name('password.confirm');

                // 个人中心
                Route::get(self::uri($site, 'profile'), Profile::class)->name('profile');
                // 浏览记录
                Route::get(self::uri($site, 'profile-views'), Views::class)->name('profile.views');
                // 收货地址管理
                Route::get(self::uri($site, 'profile-addresses'), Addresses::class)->name('profile.addresses');

                // 个人设置
                Route::get(self::uri($site, 'settings.profile'), SettingsProfile::class)->name('settings.profile');
                Route::get(self::uri($site, 'settings.password'), SettingsPassword::class)->name('settings.password');

                if ((bool) $site->getFrontendOption($pluginId, 'two_factor.enabled', false)) {
                    // 双因素身份验证
                    Route::middleware(['shop-email.verified', 'shop-password.confirm'])->group(function () use ($site): void {
                        Route::get(self::uri($site, 'settings.two-factor'), TwoFactor::class)->name('settings.two-factor');
                    });
                }

                // 商城交易页（需登录）
                Route::get(self::uri($site, 'order-confirm'), Confirm::class)->name('order.confirm');
                Route::get(self::uri($site, 'pay-cashier'), Cashier::class)->name('pay.cashier');

                // Host extensions: routes that need a signed-in user
                SiteRoutes::apply($pluginId, $site, self::SLOT_AUTH);
            });

            // 普通用户路由
            Route::get(self::uri($site, 'index'), Index::class)->name('index');
            Route::get(self::uri($site, 'products'), ProductList::class)->name('products');
            Route::get(self::uri($site, 'product-detail'), ProductDetail::class)->name('product.detail');

            // Host extensions: public routes (before pages/{slug}, so a static URI is never swallowed)
            SiteRoutes::apply($pluginId, $site, self::SLOT_PUBLIC);

            // 站点页面（Page 实体：slug → composition 绑定）
            Route::get(self::uri($site, 'pages-show'), PagesPage::class)->name('pages.show');

            if (self::searchEnabled($site)) {
                // 搜索结果页（页面地址由 site route_uris.search 配置；回车跳转地址经 Search::page 注册）
                Route::get(self::uri($site, 'search'), Search::class)->name('search');
            }
        });

        // Routes are added before their fluent ->name() suffix; refresh the
        // name index so route()/sn_route() can resolve them immediately.
        Route::getRoutes()->refreshNameLookups();
    }

    /** Whether this site exposes the search results page (and its robots rule). */
    public static function searchEnabled(Site $site): bool
    {
        $pluginId = app(ShopPlugin::class)->getId();

        return (bool) $site->getFrontendOption($pluginId, 'search.enabled', false)
            && $site->getFrontendOption($pluginId, 'search.display', 'dropdown') === 'page';
    }

    /** Search page disallow path for robots.txt; null when the site has no search page. */
    public static function searchDisallow(Site $site, Frontend $frontend): ?string
    {
        if (! self::searchEnabled($site)) {
            return null;
        }

        $path = trim($frontend->prefix . '/' . (string) $site->getFrontendOption($frontend->pluginId, 'route_uris.search', 'search'), '/');

        return (string) preg_replace('/\{[^}]+\}/', '*', $path);
    }

    /** Effective URI for a site, e.g. uri($site, 'settings.profile'). */
    public static function uri(Site $site, string $key): string
    {
        $pluginId = app(ShopPlugin::class)->getId();

        return (string) $site->getFrontendOption(
            $pluginId,
            "route_uris.{$key}",
            $key === 'index' ? '/' : str_replace('.', '/', $key)
        );
    }
}

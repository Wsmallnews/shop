<?php

namespace Wsmallnews\Shop;

use Filament\Facades\Filament;
use Filament\Support\Assets\AlpineComponent;
use Filament\Support\Assets\Asset;
use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Facades\FilamentIcon;
use Illuminate\Filesystem\Filesystem;
use Livewire\Livewire;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Wsmallnews\Order\Facades\ShortcutRegistry;
use Wsmallnews\Shop\Commands\ShopInstallCommand;
use Wsmallnews\Shop\Http\Middleware\Authenticate;
use Wsmallnews\Shop\Http\Middleware\EnsureEmailIsVerified;
use Wsmallnews\Shop\Http\Middleware\RedirectIfAuthenticated;
use Wsmallnews\Shop\Http\Middleware\RequirePassword;
use Wsmallnews\Shop\Livewire\Index;
use Wsmallnews\Support\Concerns\RegistersSnConfig;
use Wsmallnews\Support\Features\Modules\Module;
use Wsmallnews\Support\Features\Modules\ModuleRegistry;
use Wsmallnews\Support\Features\Permission\PermissionGroup;
use Wsmallnews\Support\Features\Permission\PermissionRegistry;
use Wsmallnews\Support\Features\Site\SiteRegistry;

class ShopServiceProvider extends PackageServiceProvider
{
    use RegistersSnConfig;

    public static string $name = 'sn-shop';

    public static string $viewNamespace = 'sn-shop';

    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package->name(static::$name)
            ->hasCommands($this->getCommands())
            ->hasMigrations($this->getMigrations())
            ->hasTranslations()
            ->hasViews(static::$viewNamespace);
    }

    public function packageRegistered(): void
    {
        $this->registerSnConfig();

        // 模块身份登记（ModuleRegistry 单一事实源：类反查/存在性校验/插件实例）
        ModuleRegistry::register(new Module(
            id: static::$name,
            namespace: 'Wsmallnews\\Shop',
            plugin: ShopPlugin::class,
        ));

        // 注册商城订单场景配方（orders.type = 'product'；退款/失效反查经此映射）
        ShortcutRegistry::registerShortcut('product', Order\Shortcuts\ProductShortcut::class);
    }

    public function packageBooted(): void
    {
        $registry = $this->app->make(PermissionRegistry::class);

        $registry->register(PermissionGroup::crud(
            module: static::$name,
            key: 'general_setting',
            label: fn (): string => __('sn-shop::shop.general_setting_page.navigation_label'),
            abilities: ['viewAny', 'update'],
        ));

        // 定义中间件别名
        $this->app['router']->aliasMiddleware('shop-auth', Authenticate::class);
        $this->app['router']->aliasMiddleware('shop-guest', RedirectIfAuthenticated::class);
        $this->app['router']->aliasMiddleware('shop-password.confirm', RequirePassword::class);
        $this->app['router']->aliasMiddleware('shop-email.verified', EnsureEmailIsVerified::class);

        // Asset Registration
        FilamentAsset::register(
            $this->getAssets(),
            $this->getAssetPackageName()
        );

        FilamentAsset::registerScriptData(
            $this->getScriptData(),
            $this->getAssetPackageName()
        );

        // Icon Registration
        FilamentIcon::register($this->getIcons());

        // Handle Stubs
        if (app()->runningInConsole()) {
            foreach (app(Filesystem::class)->files(__DIR__ . '/../stubs/') as $file) {
                $this->publishes([
                    $file->getRealPath() => base_path("stubs/shop/{$file->getFilename()}"),
                ], 'shop-stubs');
            }
        }

        // 注册 livewire 命名空间（自动发现 src/Livewire/ 下的组件）
        Livewire::addNamespace(
            namespace: 'sn-shop',
            classNamespace: 'Wsmallnews\\Shop\\Livewire'
        );

        // 路由处理器反向查找注册（Route::get(Xxx::class) 需要类名→别名映射）
        Livewire::component('sn-shop::index', Index::class);

        // 模块级注册（编排组件类型）：与站点无关，只执行一次
        $this->app->make(ShopSiteServices::class)->registerModules();

        // 站点级注册：所有 panel 注册完成后 SiteRegistry 才完整（照 cms 的流水线形态）
        $this->app->booted(function (): void {
            Filament::getPanels();

            $pipeline = $this->app->make(ShopSiteServices::class)->pipeline();

            $pipeline->registerAll(app(SiteRegistry::class)->all());
            $pipeline->finish();
        });
    }

    protected function getAssetPackageName(): ?string
    {
        return 'wsmallnews/shop';
    }

    /**
     * @return array<Asset>
     */
    protected function getAssets(): array
    {
        return [
            // AlpineComponent::make('cms', __DIR__ . '/../resources/dist/components/cms.js'),
            // Css::make('cms-styles', __DIR__ . '/../resources/dist/shop.css'),
            // Js::make('cms-scripts', __DIR__ . '/../resources/dist/shop.js'),
        ];
    }

    /**
     * @return array<class-string>
     */
    protected function getCommands(): array
    {
        return [
            ShopInstallCommand::class,
        ];
    }

    /**
     * @return array<string>
     */
    protected function getIcons(): array
    {
        return [];
    }

    /**
     * @return array<string, mixed>
     */
    protected function getScriptData(): array
    {
        return [];
    }

    /**
     * @return array<string>
     */
    protected function getMigrations(): array
    {
        return [];
    }
}

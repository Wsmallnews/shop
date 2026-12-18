<?php

namespace Wsmallnews\Shop\Boot;

use Wsmallnews\Product\Support\Utils as ProductUtils;
use Wsmallnews\Shop\ShopPlugin;
use Wsmallnews\Shop\Support\ShopFrontendRoutes;
use Wsmallnews\Support\Facades\Sitemap;
use Wsmallnews\Support\Features\Site\Site;
use Wsmallnews\Support\Features\Site\SiteService;
use Wsmallnews\Support\Support\Utils as SupportUtils;

/**
 * Sitemap sources of one site, plus its search-page disallow rule (robots.txt is
 * one global file, flushed in finish()).
 */
final class RegisterSiteSitemap extends SiteService
{
    /** @var list<string> */
    protected array $disallow = [];

    public function register(Site $site): void
    {
        $module = app(ShopPlugin::class)->getId();

        // 本站关闭 sitemap：不注册任何来源（未注册即空），但搜索页的 robots 禁爬照常收集
        if (! $site->getFrontendOption($module, 'sitemap.enabled', true)) {
            $this->collectDisallow($site, $module);

            return;
        }

        // 站点 sitemap.* 整节透传（enabled 是启用门控，不透传）；
        // 行为参数（如 cache_ttl）经模块声明覆盖 support 兜底 config('sn.support.sitemap.*')
        $sitemapOptions = collect($site->getFrontendOption($module, 'sitemap', []))->except('enabled')->all();
        Sitemap::config($module, $sitemapOptions, $site)->registers($module, [
            [
                'key' => 'home',
                'urls' => fn (): array => [
                    ['loc' => $site->route($module, 'index')],
                ],
            ],
            [
                'key' => 'products-list',
                'urls' => fn (): array => [
                    ['loc' => $site->route($module, 'products')],
                ],
            ],
            [
                // 可售且进列表的口径（上架）：隐藏商品不列表展示，不进 sitemap
                'key' => 'product',
                'urls' => fn (): array => ProductUtils::getProductModel()::query()
                    ->up()
                    ->forSite($site->key)
                    ->get(['id', 'updated_at'])
                    ->map(fn ($product): array => [
                        'loc' => $site->route($module, 'product.detail', ['id' => $product->id]),
                        'lastmod' => $product->updated_at,
                    ])
                    ->values()
                    ->all(),
            ],
            [
                // 站点页面以 Page 实体为源（published 即进 sitemap，与是否挂导航无关）
                'key' => 'pages',
                'urls' => fn (): array => SupportUtils::getPageModel()::query()
                    ->published()
                    ->forSite($site->key)
                    ->get(['id', 'slug', 'updated_at'])
                    ->map(fn ($page): array => [
                        'loc' => $site->route($module, 'pages.show', $page->slug),
                        'lastmod' => $page->updated_at,
                    ])
                    ->values()
                    ->all(),
            ],
        ], $site);

        $this->collectDisallow($site, $module);
    }

    /** Search-page disallow path for robots.txt; tenant params become robots wildcards. */
    protected function collectDisallow(Site $site, string $module): void
    {
        $frontend = $site->frontend($module);

        if ($frontend?->routable && ($path = ShopFrontendRoutes::searchDisallow($site, $frontend)) !== null) {
            $this->disallow[] = $path;
        }
    }

    public function finish(): void
    {
        if ($this->disallow === []) {
            return;
        }

        Sitemap::robots(app(ShopPlugin::class)->getId(), ['disallow' => $this->disallow]);
    }
}

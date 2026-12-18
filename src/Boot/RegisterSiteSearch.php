<?php

namespace Wsmallnews\Shop\Boot;

use Wsmallnews\Product\Enums\ProductStatus;
use Wsmallnews\Product\Support\Utils as ProductUtils;
use Wsmallnews\Shop\ShopPlugin;
use Wsmallnews\Support\Facades\Search as SearchFacade;
use Wsmallnews\Support\Features\Search\SearchSource;
use Wsmallnews\Support\Features\Site\Site;
use Wsmallnews\Support\Features\Site\SiteService;

/**
 * Site-scoped search sources of one shop site (product source).
 */
final class RegisterSiteSearch extends SiteService
{
    public function register(Site $site): void
    {
        $module = app(ShopPlugin::class)->getId();

        if (! (bool) $site->getFrontendOption($module, 'search.enabled', true)) {
            return;
        }

        // 站点 search 整节透传到搜索注册表：模块想覆盖哪些 search 配置就在配置节写哪些键
        // （可覆盖键清单见 support 包 config/sn/support.php 的 search 节），未写的键走全局兜底
        $searchConfig = collect($site->getFrontendOption($module, 'search', []))->except('enabled')->all();
        $searchConfig['page'] ??= fn (?string $query) => $site->route($module, 'search', ['q' => $query]);

        SearchFacade::config($module, $searchConfig, $site)
            ->registers($module, [
                new SearchSource([
                    'key' => 'product',
                    'model' => ProductUtils::getProductModel(),
                    'group' => __('sn-shop::shop.product_resource.model_label'),
                    // 可售状态：上架 + 隐藏（隐藏 = 不列表展示，直达链接可买）；
                    // 产品资源由 shop 注册（注册即归属），数据落 shop 站点 main scope
                    'query' => fn ($query) => $query->whereIn('status', [ProductStatus::Up, ProductStatus::Hidden]),
                    'url' => fn ($record) => $site->route($module, 'product.detail', ['id' => $record->id]),
                ]),
            ], $site);
    }
}

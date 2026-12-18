<?php

namespace Wsmallnews\Shop\Boot;

use Filament\Forms\Components\Select;
use Wsmallnews\Product\Livewire\Components\Product\Product;
use Wsmallnews\Product\Livewire\Components\Product\Products;
use Wsmallnews\Product\Support\Utils as ProductUtils;
use Wsmallnews\Shop\ShopPlugin;
use Wsmallnews\Support\Facades\CompositionRegistry as CompositionRegistryFacade;
use Wsmallnews\Support\Features\Composition\CompositionRenderer;
use Wsmallnews\Support\Features\Site\Site;

/**
 * Composable content types the shop exposes to the composition editor, one definition per use
 * of a product component with its partition suffixes fixed at registration. A type can never
 * reach outside the site rendering the composition: the renderer hands the suffixes to the
 * component and to the type's own form/provider, which resolve them against that site.
 *
 * Factories take `(?string $partition, array $relatedPartition)`; `forms` closures receive
 * `($fields, Site $site, ?string $partition, array $relatedPartition)` and `provides`
 * closures `($extras, Site $site, ?string $partition, array $relatedPartition)`.
 */
final class RegisterComposition
{
    public function register(): void
    {
        // key = 模块标识插件 id，与站点 scope 无关——同一套类型服务所有站点，分区在渲染期按站点解析
        CompositionRegistryFacade::registers(app(ShopPlugin::class)->getId(), [
            self::productsType('products', __('sn-shop::shop.content_type.products')),
            self::productDetailType('product-detail', __('sn-shop::shop.content_type.product_detail')),
        ]);
    }

    /**
     * 商品列表。`$partition` 限定商品所在分区（null = 站点 base）。
     *
     * @param  array<string, string|null>  $relatedPartition
     * @return array<string, mixed>
     */
    public static function productsType(string $type, string $label, ?string $partition = null, array $relatedPartition = []): array
    {
        return [
            'type' => $type,
            'label' => $label,
            'partition' => $partition,
            'relatedPartition' => $relatedPartition,
            'forms' => fn (array $fields, Site $site, ?string $partition, array $relatedPartition) => [],
            'components' => [
                // 链接由调用处给：公共组件不猜站点路由名
                Products::class => [
                    'customRoutes' => ['detail' => 'product.detail'],
                ],
            ],
        ];
    }

    /**
     * 商品详情，同时是上下文提供者：选定的商品并入行上下文袋，供同行后续组件消费。
     *
     * @param  array<string, string|null>  $relatedPartition
     * @return array<string, mixed>
     */
    public static function productDetailType(string $type, string $label, ?string $partition = null, array $relatedPartition = []): array
    {
        return [
            'type' => $type,
            'label' => $label,
            'partition' => $partition,
            'relatedPartition' => $relatedPartition,
            'forms' => fn (array $fields, Site $site, ?string $partition, array $relatedPartition) => self::productDetailForm($site, $partition),
            'components' => [
                Product::class,
            ],
            // 只接受本类型分区内的商品：手工 POST / 导入的跨 scope id 不注入
            'provides' => self::productDetailProvides(),
        ];
    }

    /** 商品详情表单：可选商品限定在本类型自身的数据空间内。 */
    private static function productDetailForm(Site $site, ?string $partition): array
    {
        $partition = CompositionRenderer::partitionOf($partition);

        $model = ProductUtils::getProductModel();

        return [
            Select::make('id')->label(__('sn-shop::shop.content_type.select_product'))
                ->options($model::up()->forSite($site->key, $partition)->limit(30)->pluck('title', 'id'))
                // A product may leave the listed set after being bound: keep its label readable.
                ->getOptionLabelUsing(fn ($value): ?string => $model::query()->whereKey($value)->forSite($site->key)->value('title'))
                ->getSearchResultsUsing(fn (string $search): array => $model::up()->forSite($site->key, $partition)->where('title', 'like', "%{$search}%")->limit(30)->pluck('title', 'id')->toArray())
                ->placeholder(__('sn-shop::shop.content_type.select_product_placeholder'))
                ->searchable()
                ->preload()
                ->required(),
        ];
    }

    /**
     * 上下文提供者：在本类型自身的数据空间里查商品，而不是编排记录所在的分区。
     * 商品不属于该分区时返回空数组：静默失败，不拖垮整页。
     */
    private static function productDetailProvides(): \Closure
    {
        return function (array $extras, Site $site, ?string $partition, array $relatedPartition): array {
            if (blank($extras['id'] ?? null)) {
                return [];
            }

            $product = ProductUtils::getProductModel()::query()
                ->forSite($site->key, CompositionRenderer::partitionOf($partition))
                ->find($extras['id']);

            return $product ? ['product' => $product] : [];
        };
    }
}

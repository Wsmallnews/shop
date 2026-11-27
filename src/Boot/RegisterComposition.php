<?php

namespace Wsmallnews\Shop\Boot;

use Filament\Forms\Components\Select;
use Wsmallnews\Product\Livewire\Components\Product\Product;
use Wsmallnews\Product\Livewire\Components\Product\Products;
use Wsmallnews\Product\Support\Utils as ProductUtils;
use Wsmallnews\Shop\ShopPlugin;
use Wsmallnews\Support\Exceptions\InvalidScopeException;
use Wsmallnews\Support\Facades\CompositionRegistry as CompositionRegistryFacade;
use Wsmallnews\Support\Features\Composition\CompositionRenderer;
use Wsmallnews\Support\Features\Site\Site;

/**
 * Composable content types the shop exposes to the composition editor, one definition per use
 * of a product component with its partition suffixes fixed at registration. A type can never
 * reach outside the site rendering the composition: the renderer hands the suffixes to the
 * component and to the type's own form/provider, which resolve them against that site.
 *
 * Factories take `(?string $scopeSuffix, array $relatedScopeSuffix)`; `forms` closures receive
 * `($fields, ?Site $site, ?string $scopeSuffix, array $relatedScopeSuffix)` and `provides`
 * closures `($extras, ?Site $site, ?string $scopeSuffix, array $relatedScopeSuffix)`.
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
     * 商品列表。`$scopeSuffix` 限定商品所在分区（null = 站点 base）。
     *
     * @param  array<string, string|null>  $relatedScopeSuffix
     * @return array<string, mixed>
     */
    public static function productsType(string $type, string $label, ?string $scopeSuffix = null, array $relatedScopeSuffix = []): array
    {
        return [
            'type' => $type,
            'label' => $label,
            'scopeSuffix' => $scopeSuffix,
            'relatedScopeSuffix' => $relatedScopeSuffix,
            'forms' => fn (array $fields, ?Site $site, ?string $scopeSuffix, array $relatedScopeSuffix) => [],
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
     * @param  array<string, string|null>  $relatedScopeSuffix
     * @return array<string, mixed>
     */
    public static function productDetailType(string $type, string $label, ?string $scopeSuffix = null, array $relatedScopeSuffix = []): array
    {
        return [
            'type' => $type,
            'label' => $label,
            'scopeSuffix' => $scopeSuffix,
            'relatedScopeSuffix' => $relatedScopeSuffix,
            'forms' => fn (array $fields, ?Site $site, ?string $scopeSuffix, array $relatedScopeSuffix) => self::productDetailForm($site, $scopeSuffix),
            'components' => [
                Product::class,
            ],
            // 只接受本类型分区内的商品：手工 POST / 导入的跨 scope id 不注入
            'provides' => self::productDetailProvides(),
        ];
    }

    /** 商品详情表单：可选商品限定在本类型自身的数据空间内。 */
    private static function productDetailForm(?Site $site, ?string $scopeSuffix): array
    {
        // 必选字段不能静默消失（返回 [] 会让必填校验失效、存下无商品的详情块）：
        // 无站点直接抛，后台编辑一定有站点
        $scopeable = CompositionRenderer::scopeOfSuffix(
            $site ?? throw InvalidScopeException::missingScopeable('the product-detail form has no site to resolve its scope against'),
            $scopeSuffix,
        );

        $model = ProductUtils::getProductModel();

        return [
            Select::make('id')->label(__('sn-shop::shop.content_type.select_product'))
                ->options($model::up()->forScopeable($scopeable)->limit(30)->pluck('title', 'id'))
                // A product may leave the listed set after being bound: keep its label readable.
                ->getOptionLabelUsing(fn ($value): ?string => $model::query()->whereKey($value)->value('title'))
                ->getSearchResultsUsing(fn (string $search): array => $model::up()->forScopeable($scopeable)->where('title', 'like', "%{$search}%")->limit(30)->pluck('title', 'id')->toArray())
                ->placeholder(__('sn-shop::shop.content_type.select_product_placeholder'))
                ->searchable()
                ->preload()
                ->required(),
        ];
    }

    /**
     * 上下文提供者：在本类型自身的数据空间里查商品，而不是编排记录所在的分区。
     * 站点缺失或商品不属于该分区时返回空数组：静默失败，不拖垮整页。
     */
    private static function productDetailProvides(): \Closure
    {
        return function (array $extras, ?Site $site, ?string $scopeSuffix, array $relatedScopeSuffix): array {
            if (blank($extras['id'] ?? null) || $site === null) {
                return [];
            }

            $product = ProductUtils::getProductModel()::query()
                ->forScopeable(CompositionRenderer::scopeOfSuffix($site, $scopeSuffix))
                ->find($extras['id']);

            return $product ? ['product' => $product] : [];
        };
    }
}

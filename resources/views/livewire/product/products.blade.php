@php
    $breadcrumbs = [
        ['label' => __('sn-shop::shop.frontend.home'), 'url' => $this->site()?->route('index')],
        ['label' => __('sn-shop::shop.frontend.products'), 'url' => $this->site()?->route('products')],
    ];
@endphp

<x-dynamic-component :component="$this->getPageContainer()">
    <div class="sn-content">
        <div class="sn-descript-text w-full flex items-center gap-2 text-left">
            {{ __('sn-shop::shop.frontend.current_location') }} :
            <x-sn-support::breadcrumbs :breadcrumbs="$breadcrumbs" />
        </div>

        {{-- Product listing: the product component owns data and pagination; the detail route name is lent by this page --}}
        <livewire:sn-product::components.product.products
            :custom-routes="['detail' => 'product.detail']"
            page-type="paginator"
        />
    </div>
</x-dynamic-component>

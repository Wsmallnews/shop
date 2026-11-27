<x-dynamic-component :component="$this->getPageContainer()">
    <div class="sn-content">
        {{-- Home listing: the product component owns data and pagination; the detail route name is lent by this page --}}
        <livewire:sn-product::components.product.products
            :custom-routes="['detail' => 'product.detail']"
        />
    </div>
</x-dynamic-component>

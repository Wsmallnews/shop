<x-dynamic-component :component="$this->getPageContainer()">
    <div class="sn-content">
        {{-- Product detail: the product component owns data and spec selection; the signed-in identity is lent by this page --}}
        <livewire:sn-product::components.product.product :id="$id" :auth-user="$authUser" />
    </div>
</x-dynamic-component>

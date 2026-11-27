@php
    use Wsmallnews\Product\Models\Product;

    // The site identity (a member by default): it is who product views are recorded against.
    $user = $this->getAuthUser();
@endphp

<x-dynamic-component :component="$this->getPageContainer()">
    <div class="sn-content">
        @if ($breadcrumbs)
            <div class="sn-descript-text w-full flex items-center gap-2 text-left">
                {{ __('sn-shop::shop.frontend.current_location') }} :
                <x-sn-support::breadcrumbs :breadcrumbs="$breadcrumbs" />
            </div>
        @endif

        {{-- 侧栏与内容区按比例分栏（宽容器 1:3/1:4）；窄容器上下堆叠（侧栏在上） --}}
        <div class="sn-split">
            <div class="w-full min-w-0">
                <livewire:sn-user::components.user.sidebar-menu />
            </div>
            <div class="sn-container sn-split-main">
                {{-- 浏览记录只列商品：主体类型用类名给出，组件自己解析别名 --}}
                <livewire:sn-preference::components.views
                    :preferencer="$user"
                    :subject-type="Product::class"
                    :manageable="true"
                    :contained="false"
                    :custom-routes="['detail' => 'product.detail']" />
            </div>
        </div>
    </div>
</x-dynamic-component>

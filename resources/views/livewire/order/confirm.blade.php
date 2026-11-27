@php
    use Filament\Support\Icons\Heroicon;
@endphp

<x-dynamic-component :component="$this->getPageContainer()">
    <div class="sn-content flex flex-col sn-gap">
        @if ($relateItems === [])
            {{-- The order component prices the cart while rendering and rejects an empty one --}}
            <x-sn-support::empty
                :icon="Heroicon::OutlinedShoppingCart"
                heading="{{ __('sn-shop::shop.frontend.order_confirm_empty') }}"
                description="{{ __('sn-shop::shop.frontend.order_confirm_empty_description') }}"
            />
        @else
            {{-- 收货地址选择：默认地址自动选中，选择后经 sn-profile-address:selected 事件
                通知 order 包 Confirm 组件（落单时写入订单地址快照） --}}
            <livewire:sn-profile::components.address.choose-address
                :owner="$user"
                :manage-url="$this->site()?->route('profile.addresses')"
            />

            {{-- Order confirmation and creation belong to the order component: its recipe is resolved from the
                registry by order type, and its data space follows the site this page is rendered on --}}
            <livewire:sn-order::components.confirm
                :buyer="$user"
                :order-type="$type"
                :relate-items="$relateItems"
                :from="$from"
            />
        @endif
    </div>
</x-dynamic-component>

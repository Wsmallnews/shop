@php
    use Filament\Support\Icons\Heroicon;
@endphp

<x-dynamic-component :component="$this->getPageContainer()">
    <div class="sn-content">
        @if ($order && $order->pay_status === \Wsmallnews\Order\Enums\Order\PayStatus::Paid)
            {{-- 已支付：余额等同步渠道支付完成后直接切换到成功状态 --}}
            <x-sn-support::empty
                :icon="Heroicon::OutlinedCheckCircle"
                icon-color="success"
                heading="{{ __('sn-shop::shop.frontend.pay_success') }}"
                description="{{ __('sn-shop::shop.frontend.pay_success_description') }}"
            />
        @elseif ($order)
            {{-- 订单金额与支付方式（pay 包组件：选中后向上分发 sn-pay-method-selected，由本页 payStart 处理） --}}
            <div class="sn-container sn-padded w-full">
                <div class="flex items-end justify-between w-full">
                    <div class="sn-descript-text">{{ __('sn-shop::shop.frontend.pay_cashier') }}</div>
                    <div class="flex items-end sn-gap">
                        <div>{{ __('sn-order::order.confirm.pay_fee') }}：</div>
                        <div class="text-xl font-bold sn-primary-text">{{ sn_money()->format($order->remain_pay_fee) }}</div>
                    </div>
                </div>
            </div>

            {{-- 支付方式：pay 包组件，卡片皮由本容器提供（contained=false）；选中后向上分发 sn-pay-method-selected，由本页 payStart 处理 --}}
            <div class="sn-container sn-padded w-full">
                <livewire:sn-pay::components.pay-methods
                    :options="\Wsmallnews\Pay\Facades\Pay::options($order, $user)"
                    :contained="false"
                />
            </div>
        @else
            {{-- No order to pay: not signed in, order number missing, or the order lives outside this site --}}
            <x-sn-support::empty
                :icon="Heroicon::OutlinedCreditCard"
                icon-color="gray"
                icon-size="md"
                heading="{{ __('sn-shop::shop.frontend.pay_cashier') }}"
                description="{{ __('sn-shop::shop.frontend.pay_no_order') }}"
            />
        @endif
    </div>
</x-dynamic-component>

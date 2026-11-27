<?php

namespace Wsmallnews\Shop\Livewire\Pay;

use Livewire\Attributes\On;
use Wsmallnews\Order\Enums\Order\PayStatus;
use Wsmallnews\Order\Enums\Order\Status;
use Wsmallnews\Order\Models\Order;
use Wsmallnews\Shop\Livewire\Base;
use Wsmallnews\Support\Contracts\HasSnIdentifiable;
use Wsmallnews\Support\Facades\Seo;

class Cashier extends Base
{
    public ?string $orderSn;

    public ?HasSnIdentifiable $user;

    public ?Order $order;

    public function mount(): void
    {
        $this->user = $this->getAuthUser();

        $this->orderSn = request()->query('order_sn', '');

        $this->setOrder();
    }

    public function setOrder(): void
    {
        if (is_null($this->user) || blank($this->orderSn)) {
            $this->order = null;

            return;
        }

        // The site scope is required although the buyer is checked: one identity is shared by every shop site.
        $this->order = Order::query()
            ->siteContext()
            ->where('buyer_type', $this->user->getMorphClass())
            ->where('buyer_id', $this->user->getKey())
            ->where('order_sn', $this->orderSn)
            ->first();
    }

    #[On('sn-pay-method-selected')]
    public function payStart(string $channel, string $method): void
    {
        $this->setOrder();

        if (is_null($this->order)) {
            $this->error(__('sn-shop::shop.frontend.pay_order_missing'));

            return;
        }

        if ($this->order->status === Status::Closed) {
            $this->error(__('sn-shop::shop.frontend.pay_order_closed'));

            return;
        }

        if ($this->order->pay_status === PayStatus::Paid) {
            $this->error(__('sn-shop::shop.frontend.pay_order_paid'));

            return;
        }

        // 发起支付：channel + method 定位渠道操作器；金额默认剩余应付（分批/定金可传指定金额）
        $payResult = app('sn-pay')
            ->payer($this->user)
            ->payable($this->order)
            ->channel($channel, $method)
            ->pay();

        if ($payResult->isPaid()) {
            // 余额类支付直接完成
            $this->dispatch('sn-pay-finished', ['pay_sn' => $payResult->payRecord->pay_sn]);

            return;
        }

        // 第三方预下单结果（二维码/唤起参数/跳转），前端按 method 消费
        $this->dispatch('sn-pay-prepay-result', [
            'pay_sn' => $payResult->payRecord->pay_sn,
            'channel' => $channel,
            'method' => $method,
            'result' => $payResult->sdkResult,
        ]);
    }

    public function render()
    {
        Seo::title(__('sn-shop::shop.frontend.pay_cashier'))->robots('noindex');

        return view('sn-shop::livewire.pay.cashier')->layout($this->getLayout());
    }
}

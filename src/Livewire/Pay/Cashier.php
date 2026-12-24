<?php

namespace Wsmallnews\Shop\Livewire\Pay;

use Filament\Notifications\Notification;
use Livewire\Attributes\On;
use Wsmallnews\Order\Enums\Order\PayStatus;
use Wsmallnews\Order\Enums\Order\Status;
use Wsmallnews\Order\Models\Order;
use Wsmallnews\Pay\Exceptions\PayException;
use Wsmallnews\Pay\Facades\Pay;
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
    public function payStart(string $channel, string $method, ?string $instrument = null): void
    {
        $this->setOrder();

        if (is_null($this->order)) {
            $this->refuse(__('sn-shop::shop.frontend.pay_order_missing'));

            return;
        }

        if ($this->order->status === Status::Closed) {
            $this->refuse(__('sn-shop::shop.frontend.pay_order_closed'));

            return;
        }

        if ($this->order->pay_status === PayStatus::Paid) {
            $this->refuse(__('sn-shop::shop.frontend.pay_order_paid'));

            return;
        }

        // 发起支付：金额默认剩余应付（分批/定金由单据自己决定，收银台不传金额）
        try {
            $request = Pay::checkout($this->order, $this->user);

            $instrument !== null && $instrument !== $channel
                ? $request->via($channel, $instrument, $method)
                : $request->via($channel, $method);

            $result = $request->pay();
        } catch (PayException $e) {
            // pay throws user-facing messages already translated (余额不足、渠道下不了单、...)
            $this->refuse($e->getMessage());

            return;
        }

        // pay settled a fresh locked copy of the order; show what it now says.
        $this->order->refresh();

        if ($result->isPaid()) {
            // 余额类支付直接完成
            $this->dispatch('sn-pay-finished', ['pay_sn' => $result->record->pay_sn]);

            return;
        }

        // 第三方预下单结果（二维码/唤起参数/跳转），前端按 method 消费
        $this->dispatch('sn-pay-prepay-result', [
            'pay_sn' => $result->record->pay_sn,
            'channel' => $channel,
            'method' => $method,
            'result' => $result->payload,
        ]);
    }

    /**
     * 余额类渠道同步完成支付：刷新订单并给出成功反馈，收银台随即切换为已支付状态。
     */
    #[On('sn-pay-finished')]
    public function paid(): void
    {
        $this->setOrder();

        Notification::make()
            ->title(__('sn-shop::shop.frontend.pay_success'))
            ->success()
            ->send();
    }

    public function render()
    {
        Seo::title(__('sn-shop::shop.frontend.pay_cashier'))->robots('noindex');

        return view('sn-shop::livewire.pay.cashier')->layout($this->getLayout());
    }

    protected function refuse(string $message): void
    {
        Notification::make()
            ->title($message)
            ->danger()
            ->send();
    }
}

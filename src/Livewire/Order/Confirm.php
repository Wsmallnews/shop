<?php

namespace Wsmallnews\Shop\Livewire\Order;

use Livewire\Attributes\On;
use Wsmallnews\Shop\Livewire\Base;
use Wsmallnews\Support\Contracts\HasSnIdentifiable;
use Wsmallnews\Support\Facades\Seo;

class Confirm extends Base
{
    public string $type = 'product';

    public array $relateItems = [];

    public string $from = 'product-detail';

    public ?HasSnIdentifiable $user;

    public function mount(): void
    {
        $this->user = $this->getAuthUser();

        $this->type = request()->query('type', $this->type);

        // Anything that does not decode to a list leaves the page empty instead of failing further down.
        $relateItems = request()->query('relate_items', []);
        $relateItems = is_string($relateItems) ? json_decode($relateItems, true) : $relateItems;
        $this->relateItems = is_array($relateItems) ? $relateItems : [];

        $this->from = request()->query('from', $this->from);
    }

    /**
     * Answer the order component's "order created" event by redirecting to the cashier.
     * The redirect must be a PHP #[On] listener: inline Alpine listeners never run under SPA navigation.
     */
    #[On('sn-order-created')]
    public function gotoCashier(string $order_sn): void
    {
        $this->redirect($this->site()?->route('pay.cashier') . '?order_sn=' . $order_sn);
    }

    public function render()
    {
        Seo::title(__('sn-shop::shop.frontend.order_confirm'))->robots('noindex');

        return view('sn-shop::livewire.order.confirm')->layout($this->getLayout());
    }
}

<?php

namespace Wsmallnews\Shop\Livewire\Product;

use Livewire\Attributes\On;
use Wsmallnews\Shop\Livewire\Base;
use Wsmallnews\Support\Facades\Seo;

class Detail extends Base
{
    public int $id = 0;

    public function mount(int $id): void
    {
        $this->id = $id;
    }

    /**
     * Answer the product component's buy intent by redirecting to the order confirm page.
     * The redirect must be a PHP #[On] listener: inline Alpine listeners never run under SPA navigation.
     */
    #[On('sn-product-buy')]
    public function gotoConfirm(string $type, string $from, string $relate_items): void
    {
        $this->redirect($this->site()?->route('order.confirm') . '?' . http_build_query([
            'type' => $type,
            'from' => $from,
            'relate_items' => $relate_items,
        ]));
    }

    public function render()
    {
        // Product SEO is declared by the embedded product component; this is only the fallback title.
        Seo::title(__('sn-shop::shop.frontend.product_detail'));

        return view('sn-shop::livewire.product.detail', [
            'authUser' => $this->getAuthUser(),
        ])->layout($this->getLayout());
    }
}

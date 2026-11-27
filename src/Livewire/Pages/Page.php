<?php

namespace Wsmallnews\Shop\Livewire\Pages;

use Wsmallnews\Shop\Livewire\Base;

/**
 * Site page route (/shop/pages/{slug}): a thin shell — lookup, SEO and both content channels
 * belong to support's sn-support::components.page.page component.
 */
class Page extends Base
{
    public ?string $slug = null;

    public function render()
    {
        return view('sn-shop::livewire.pages.page')->layout($this->getLayout());
    }
}

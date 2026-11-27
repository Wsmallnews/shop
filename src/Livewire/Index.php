<?php

namespace Wsmallnews\Shop\Livewire;

use Wsmallnews\Support\Facades\Seo;

class Index extends Base
{
    public function render()
    {
        // The home page declares no title (only the site name is printed) and the WebSite structured data.
        Seo::website();

        return view('sn-shop::livewire.index')->layout($this->getLayout());
    }
}

<?php

namespace Wsmallnews\Shop\Livewire;

use Wsmallnews\Support\Facades\Seo;

class Profile extends Base
{
    public function render()
    {
        Seo::title(__('sn-shop::shop.frontend.profile'))->robots('noindex');
        $breadcrumbs = [
            ['label' => __('sn-shop::shop.frontend.profile'), 'url' => $this->snRoute('profile')],
        ];

        return view('sn-shop::livewire.profile', [
            'breadcrumbs' => $breadcrumbs,
        ])->layout($this->getLayout());
    }
}

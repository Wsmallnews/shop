<?php

namespace Wsmallnews\Shop\Livewire\Profile;

use Wsmallnews\Shop\Livewire\Base;
use Wsmallnews\Support\Facades\Seo;

class Views extends Base
{
    public function render()
    {
        Seo::title(__('sn-shop::shop.sidebar.profile_views'))->robots('noindex');
        $breadcrumbs = [
            ['label' => __('sn-shop::shop.sidebar.profile'), 'url' => $this->snRoute('profile')],
            ['label' => __('sn-shop::shop.sidebar.profile_views'), 'url' => $this->snRoute('profile.views')],
        ];

        return view('sn-shop::livewire.profile.views', [
            'breadcrumbs' => $breadcrumbs,
        ])->layout($this->getLayout());
    }
}

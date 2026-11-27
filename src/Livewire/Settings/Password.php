<?php

namespace Wsmallnews\Shop\Livewire\Settings;

use Wsmallnews\Shop\Livewire\Base;
use Wsmallnews\Support\Facades\Seo;

class Password extends Base
{
    public function render()
    {
        Seo::title(__('sn-shop::shop.sidebar.settings_password'))->robots('noindex');
        $breadcrumbs = [
            ['label' => __('sn-shop::shop.sidebar.profile'), 'url' => $this->site()?->route('profile')],
            ['label' => __('sn-shop::shop.sidebar.settings_password'), 'url' => $this->site()?->route('settings.password')],
        ];

        return view('sn-shop::livewire.settings.password', [
            'breadcrumbs' => $breadcrumbs,
        ])->layout($this->getLayout());
    }
}

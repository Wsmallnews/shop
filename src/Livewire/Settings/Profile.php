<?php

namespace Wsmallnews\Shop\Livewire\Settings;

use Wsmallnews\Shop\Livewire\Base;
use Wsmallnews\Support\Facades\Seo;

class Profile extends Base
{
    public function render()
    {
        Seo::title(__('sn-shop::shop.sidebar.settings_profile'))->robots('noindex');
        $breadcrumbs = [
            ['label' => __('sn-shop::shop.sidebar.profile'), 'url' => $this->site()?->route('profile')],
            ['label' => __('sn-shop::shop.sidebar.settings_profile'), 'url' => $this->site()?->route('settings.profile')],
        ];

        return view('sn-shop::livewire.settings.profile', [
            'breadcrumbs' => $breadcrumbs,
        ])->layout($this->getLayout());
    }
}

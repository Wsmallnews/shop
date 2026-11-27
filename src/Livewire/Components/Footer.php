<?php

namespace Wsmallnews\Shop\Livewire\Components;

use Wsmallnews\Cms\Livewire\Concerns\Navigationable;
use Wsmallnews\Shop\Settings\GeneralSettings;

/**
 * Storefront footer: brand, contact and legal data from the shop's general settings, link
 * columns from the site's `footer` navigation partition. That partition is declared by the
 * footer navigation page registered on the site; without it the component fails closed.
 */
class Footer extends Base
{
    use Navigationable;

    /** Footer runs on its own sub-scope, so its navigation type follows it. */
    public static function getScopeSuffix(): string
    {
        return 'footer';
    }

    protected function typeScopeable(): array
    {
        return $this->getScopeable();
    }

    public function render()
    {
        // 底部导航：独立 scope 的导航树（类型未创建时不发起查询，footer 仅省略导航区）
        $navigations = $this->getScopedQuery()?->normal()->defaultOrder()->get()->toTree() ?? collect([]);

        return view('sn-shop::livewire.components.footer', [
            'general' => app(GeneralSettings::class),
            // 布局自适应：有子级的一级导航 → 分组列；无子级的一级导航 → 快捷链接（平铺）
            'groups' => $navigations->filter(fn ($navigation) => $navigation->children->isNotEmpty())->values(),
            'flats' => $navigations->filter(fn ($navigation) => $navigation->children->isEmpty())->values(),
        ]);
    }
}

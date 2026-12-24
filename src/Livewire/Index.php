<?php

namespace Wsmallnews\Shop\Livewire;

use Wsmallnews\Cms\Livewire\Concerns\Navigationable;
use Wsmallnews\Support\Facades\Seo;
use Wsmallnews\Support\Models\Page;
use Wsmallnews\Support\Support\Utils as SupportUtils;

class Index extends Base
{
    use Navigationable;

    public function render()
    {
        // The home page declares no title (only the site name is printed) and the WebSite structured data.
        Seo::website();

        return view('sn-shop::livewire.index', [
            'homePage' => $this->getHomePage(),
        ])->layout($this->getLayout());
    }

    /**
     * Home page resolution, same as cms: resolve the navigation type through Navigationable (smallest id by
     * default), then is_home node within that type_id → page_id → Page. A missing link anywhere returns null,
     * and the home page then shows its empty state.
     */
    protected function getHomePage(): ?Page
    {
        $home = $this->getScopedQuery()
            ?->normal()
            ->where('options->is_home', true)
            ->first();

        if (blank($home?->page_id)) {
            return null;
        }

        return SupportUtils::getPageModel()::query()
            ->published()
            ->siteContext()
            ->with('content')
            ->find($home->page_id);
    }
}

<?php

namespace Wsmallnews\Shop\Livewire;

use Wsmallnews\Cms\Support\Utils as CmsUtils;
use Wsmallnews\Support\Facades\Seo;
use Wsmallnews\Support\Models\Page;
use Wsmallnews\Support\Support\Utils as SupportUtils;

class Index extends Base
{
    public function render()
    {
        // The home page declares no title (only the site name is printed) and the WebSite structured data.
        Seo::website();

        return view('sn-shop::livewire.index', [
            'homePage' => $this->getHomePage(),
        ])->layout($this->getLayout());
    }

    /**
     * Home page resolution, same as cms: is_home navigation node → page_id → Page. A missing link
     * anywhere returns null, and the home page then shows its empty state.
     */
    protected function getHomePage(): ?Page
    {
        $navigationModel = new (CmsUtils::getNavigationModel());

        $home = $navigationModel->query()
            ->normal()
            ->siteContext()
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

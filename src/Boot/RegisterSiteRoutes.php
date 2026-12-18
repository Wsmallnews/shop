<?php

namespace Wsmallnews\Shop\Boot;

use Wsmallnews\Shop\ShopPlugin;
use Wsmallnews\Shop\Support\ShopFrontendRoutes;
use Wsmallnews\Support\Features\Site\Site;
use Wsmallnews\Support\Features\Site\SiteService;

/** Frontend route group of one shop site. */
final class RegisterSiteRoutes extends SiteService
{
    public function register(Site $site): void
    {
        $frontend = $site->frontend(app(ShopPlugin::class)->getId());

        if ($frontend?->routable) {
            ShopFrontendRoutes::register($site, $frontend);
        }
    }
}

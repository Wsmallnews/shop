<?php

namespace Wsmallnews\Shop\Boot;

use Wsmallnews\Shop\Support\ShopFrontendRoutes;
use Wsmallnews\Support\Features\Site\Site;
use Wsmallnews\Support\Features\Site\SiteService;

/** Frontend route group of one shop site. */
final class RegisterSiteRoutes extends SiteService
{
    public function register(Site $site): void
    {
        if ($site->routable) {
            ShopFrontendRoutes::register($site);
        }
    }
}

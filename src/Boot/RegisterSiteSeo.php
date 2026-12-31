<?php

namespace Wsmallnews\Shop\Boot;

use Wsmallnews\Shop\Settings\GeneralSettings;
use Wsmallnews\Shop\ShopPlugin;
use Wsmallnews\Support\Facades\SeoRegistry;
use Wsmallnews\Support\Features\Site\Site;
use Wsmallnews\Support\Features\Site\SiteService;

/**
 * Default SEO values of one site, resolved from settings at render time.
 */
final class RegisterSiteSeo extends SiteService
{
    public function register(Site $site): void
    {
        // Resolved per render: settings follow the site bound to the request, one set per site.
        SeoRegistry::config(app(ShopPlugin::class)->getId(), function (): array {
            $settings = app(GeneralSettings::class);

            return [
                'site_name' => filled($settings->site_name) ? $settings->site_name : config('app.name'),
                'description' => filled($settings->seo_description) ? $settings->seo_description : $settings->site_slogan,
                'image' => filled($settings->default_og_image) ? media_url($settings->default_og_image) : null,
                'favicon' => filled($settings->favicon) ? media_url($settings->favicon) : null,
                'analytics_code' => $settings->analytics_code,
            ];
        }, $site);
    }
}

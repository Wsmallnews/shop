<?php

namespace Wsmallnews\Shop\Settings;

use Spatie\LaravelSettings\Settings;
use Wsmallnews\Support\Features\Site\SiteContext;

/**
 * General settings of one shop site, stored per site and per tenant through the site repository.
 */
class GeneralSettings extends Settings
{
    // ---------- Site ----------

    public ?string $site_name = '';

    public ?string $site_slogan = '';

    public ?string $logo = '';

    /** Show the name next to the logo; without a logo the initial block and name are always shown. */
    public bool $logo_with_site_name = true;

    public ?string $favicon = '';

    public ?string $default_og_image = '';

    // ---------- SEO defaults ----------

    public ?string $seo_description = '';

    public ?string $analytics_code = '';

    // ---------- Contact ----------

    public ?string $wechat = '';

    public ?string $phone = '';

    public ?string $email = '';

    public ?string $address = '';

    public ?string $work_time = '';

    public ?string $wechat_qrcode = '';

    public ?string $wechat_official_qrcode = '';

    // ---------- Copyright & filing ----------

    public ?string $copyright = '';

    public ?string $copytime = '';

    public ?string $beian_no = '';

    public ?string $beian_url = '';

    public ?string $beian_police_no = '';

    public ?string $beian_police_url = '';

    public static function group(): string
    {
        return 'shop_general';
    }

    public static function repository(): ?string
    {
        return 'site_database';
    }

    public static function cacheKey(): string
    {
        $scopeable = app(SiteContext::class)->scopeableOrDefault();

        return static::class
            . '_tenant_' . (current_tenant()?->getKey() ?? 'platform')
            . '_site_' . $scopeable['scope_type'] . ':' . $scopeable['scope_id'];
    }
}

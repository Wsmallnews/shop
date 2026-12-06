<?php

namespace Wsmallnews\Shop;

use Illuminate\Contracts\Container\Container;
use Wsmallnews\Shop\Boot\RegisterComposition;
use Wsmallnews\Shop\Boot\RegisterSiteRoutes;
use Wsmallnews\Shop\Boot\RegisterSiteSearch;
use Wsmallnews\Shop\Boot\RegisterSiteSeo;
use Wsmallnews\Shop\Boot\RegisterSiteSidebar;
use Wsmallnews\Shop\Boot\RegisterSiteSitemap;
use Wsmallnews\Shop\Boot\RegisterUserConfig;
use Wsmallnews\Shop\Boot\RegisterWallets;
use Wsmallnews\Support\Features\Site\SiteService;
use Wsmallnews\Support\Features\Site\SiteServicePipeline;

/**
 * All registrations owned by the shop module, split by lifecycle:
 *
 * - MODULE_REGISTRARS run once at boot (module config, sources, menus, wallets);
 * - SITE_SERVICES run once per registered site after every panel booted.
 *
 * A module-keyed registry must not move into SITE_SERVICES before it supports
 * site partitioning, otherwise its entries are registered once per site.
 */
final class ShopSiteServices
{
    /** @var list<class-string> */
    public const MODULE_REGISTRARS = [
        RegisterComposition::class,
        RegisterWallets::class,
    ];

    /** @var list<class-string<SiteService>> */
    public const SITE_SERVICES = [
        RegisterSiteRoutes::class,
        RegisterSiteSearch::class,
        RegisterSiteSeo::class,
        RegisterSiteSidebar::class,
        RegisterSiteSitemap::class,
        RegisterUserConfig::class,
    ];

    public function __construct(private readonly Container $container) {}

    public function registerModules(): void
    {
        foreach (self::MODULE_REGISTRARS as $registrar) {
            $this->container->make($registrar)->register();
        }
    }

    public function pipeline(): SiteServicePipeline
    {
        return new SiteServicePipeline(array_map(
            fn (string $service): SiteService => $this->container->make($service),
            self::SITE_SERVICES,
        ));
    }
}

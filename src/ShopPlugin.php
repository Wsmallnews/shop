<?php

namespace Wsmallnews\Shop;

use BadMethodCallException;
use Filament\Contracts\Plugin;
use Filament\Panel;
use InvalidArgumentException;
use Wsmallnews\Shop\Support\Utils;
use Wsmallnews\Support\Filament\Concerns\RegistersSites;

/**
 * Site-owning shop plugin: declares its sites via ->site('main', ...) at the
 * panel, and per-site registrations run through ShopSiteServices.
 */
class ShopPlugin implements Plugin
{
    use RegistersSites;

    public function getId(): string
    {
        return 'sn-shop';
    }

    public function register(Panel $panel): void
    {
        if ($this->siteConfigs === []) {
            throw new InvalidArgumentException(
                'ShopPlugin requires at least one explicit site(). Example: '
                . 'ShopPlugin::make()->site("main", fn (SiteConfig $site) => $site->prefix("shop"))'
            );
        }

        // shop 自身零面板组件；产品资源由使用方经 bundle(ProductBundle::make()) 挂到 shop 站点（归属 sn-shop）。
        // 站点在此解析并登记（scope 派生 + SiteRegistry 注册）。
        $this->registerSiteComponents($panel);
    }

    public function boot(Panel $panel): void
    {
        //
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }

    public function __call(string $method, array $arguments): mixed
    {
        if (method_exists(Utils::class, $method)) {
            return Utils::$method(...$arguments);
        }

        throw new BadMethodCallException("Method {$method} does not exist on ShopPlugin");
    }
}

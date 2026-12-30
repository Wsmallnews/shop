<?php

namespace Wsmallnews\Shop;

use BadMethodCallException;
use Filament\Contracts\Plugin;
use Filament\Panel;
use Wsmallnews\Shop\Support\Utils;
use Wsmallnews\Support\Filament\Concerns\RegistersSites;
use Wsmallnews\Support\Filament\SupportBundle;

/**
 * Site-owning shop plugin: every panel site gets a shop frontend via ->frontend(),
 * and panel components are registered per site through the bundle API.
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
        // 站点由 panel 派生；shop 只声明自己的前端入口（前缀/域名/guard）。
        if ($this->frontendConfig === null) {
            $this->frontend();
        }

        if (! $this->hasBundle(SupportBundle::class)) {
            $this->bundle(SupportBundle::make()->partition('shop'));
        }

        // shop 自身零面板组件；产品资源由使用方经 bundle(ProductBundle::make()) 挂到同一站点。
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

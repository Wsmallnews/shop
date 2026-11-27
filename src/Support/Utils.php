<?php

declare(strict_types=1);

namespace Wsmallnews\Shop\Support;

use Wsmallnews\Shop\Exceptions\ShopException;
use Wsmallnews\Shop\ShopPlugin;

/**
 * Utility class for Shop package configuration and helpers.
 */
class Utils
{
    /** Module plugin id; also the config root (config/{pluginId}.php). */
    public static function getPluginId(): string
    {
        return app(ShopPlugin::class)->getId();
    }

    /**
     * Read module config by its full path, e.g. 'options.search.enabled' or 'models'.
     * Never reads site options — use {@see SiteUtils::getConfig()} for the current site.
     *
     * @param  string  $name  Full config path under the module root
     * @param  mixed  $default  Default value if not found
     */
    public static function getConfig(string $name, mixed $default = null): mixed
    {
        return config(self::getPluginId() . ".{$name}", $default);
    }

    /**
     * Get model class by name.
     *
     * @param  string  $name  Model name
     * @param  bool  $shouldException  Whether to throw exception if not found
     *
     * @throws ShopException
     */
    public static function getModel(string $name, bool $shouldException = true): ?string
    {
        $model = self::getConfig('models')[$name] ?? null;

        if (blank($model) && $shouldException) {
            throw new ShopException("Model {$name} not found.");
        }

        return $model;
    }

    /**
     * Get file directory path with optional type and date.
     *
     * @param  string|null  $type  Directory type
     */
    public static function getFileDirectory(?string $type = null): string
    {
        return self::getConfig('file_directory', 'sn/shop/') . ($type ? $type . '/' : '') . date('Ymd');
    }
}

<?php

declare(strict_types=1);

namespace Wsmallnews\Shop\Support;

use Wsmallnews\Shop\Exceptions\ShopException;
use Wsmallnews\Shop\ShopPlugin;
use Wsmallnews\Support\Support\Utils as SupportUtils;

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
     * Never reads frontend options — use {@see FrontendUtils::getConfig()} for the current shop frontend.
     *
     * @param  string  $name  Full config path under the module root
     * @param  mixed  $default  Default value if not found
     */
    public static function getConfig(string $name, mixed $default = null): mixed
    {
        return config(SupportUtils::moduleConfigKey(self::getPluginId()) . ".{$name}", $default);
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
}

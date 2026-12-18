<?php

namespace Wsmallnews\Shop\Livewire;

use Wsmallnews\Shop\Livewire\Concerns\HasShopConfig;
use Wsmallnews\Shop\Support\FrontendUtils;
use Wsmallnews\Support\Livewire\Base as BaseComponent;

class Base extends BaseComponent
{
    use HasShopConfig;

    /** Named route URL of the current shop frontend; page-level components only. */
    public function snRoute(string $routeName, mixed $parameters = [], bool $absolute = true): string
    {
        return FrontendUtils::route($routeName, $parameters, $absolute);
    }
}

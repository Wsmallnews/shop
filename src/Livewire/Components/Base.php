<?php

namespace Wsmallnews\Shop\Livewire\Components;

use Wsmallnews\Shop\Livewire\Concerns\HasShopConfig;
use Wsmallnews\Support\Livewire\Base as BaseComponent;

/** Reusable component base; page-only helpers such as snRoute live on Livewire\Base. */
class Base extends BaseComponent
{
    use HasShopConfig;
}

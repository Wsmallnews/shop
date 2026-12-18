<?php

namespace Wsmallnews\Shop\Livewire\Concerns;

/**
 * Shop's config sections on the current site (navigation / themes / search).
 *
 * Frontend options win — they already fall back to the site's own module defaults,
 * so a site whose frontend belongs to cms reads `sn-cms.options.*`. When neither declares a key, the shop
 * defaults apply: these sections are shop's structure, so its package config is
 * the last resort wherever a component is reused.
 */
trait HasShopConfig
{
    /** Read one key of the navigation section. */
    public function navigationOption(string $key, mixed $default = null): mixed
    {
        return $this->getFrontendOption("navigation.{$key}", $default);
    }

    /** Read one key of the theme section. */
    public function themeOption(string $key, mixed $default = null): mixed
    {
        return $this->getFrontendOption("themes.{$key}", $default);
    }

    /** Read one key of the search section. */
    public function searchOption(string $key, mixed $default = null): mixed
    {
        return $this->getFrontendOption("search.{$key}", $default);
    }

    /** Frontend layout of the current site. */
    public function getLayout(): string
    {
        return $this->getFrontendOption('themes.layout', 'sn-shop::components.layouts.app');
    }

    /** Page container component of the current site. */
    public function getPageContainer(): string
    {
        return $this->getFrontendOption('themes.page_container', 'sn-shop::container.page');
    }
}

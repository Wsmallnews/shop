@php
    $breadcrumbs = [
        ['label' => __('sn-shop::shop.frontend.home'), 'url' => $this->site()?->route('index')],
        ['label' => __('sn-shop::shop.frontend.page_detail'), 'url' => $this->site()?->route('pages.show', $slug)],
    ];
@endphp

<x-dynamic-component :component="$this->getPageContainer()">
    {{-- Page content component: lookup, SEO and both content channels come from support --}}
    <div class="sn-content">
        <div class="sn-descript-text w-full flex items-center gap-2 text-left">
            {{ __('sn-shop::shop.frontend.current_location') }} :
            <x-sn-support::breadcrumbs :breadcrumbs="$breadcrumbs" />
        </div>

        <livewire:sn-support::components.page.page
            :slug="$slug"
        />
    </div>
</x-dynamic-component>

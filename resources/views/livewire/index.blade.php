@php
    use Filament\Support\Icons\Heroicon;
@endphp

<x-dynamic-component :component="$this->getPageContainer()">
    <div class="sn-content">
        @if (filled($homePage))
            {{-- Home = the Page bound to the is_home navigation node (SEO is declared by Index, the component yields) --}}
            <livewire:sn-support::components.page.page
                :page-record="$homePage"
                :with-seo="false"
            />
        @else
            {{-- No home page bound yet --}}
            <x-sn-support::empty
                :icon="Heroicon::OutlinedHome"
                :description="__('sn-shop::shop.frontend.home_empty')"
            />
        @endif
    </div>
</x-dynamic-component>

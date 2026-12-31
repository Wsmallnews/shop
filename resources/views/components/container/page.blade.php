@php
    use Wsmallnews\Shop\Settings\GeneralSettings;

    // The container renders inside the page component, so settings and site options are read here,
    // once and up front; the markup below only consumes the variables.
    $settings = app(GeneralSettings::class);

    $siteName = filled($settings->site_name) ? $settings->site_name : config('app.name');
    $logoUrl = filled($settings->logo) ? media_url($settings->logo) : null;
    $logoWithName = $settings->logo_with_site_name;

    $searchEnabled = $this->searchOption('enabled', true);
    $searchDisplay = $this->searchOption('display');

    // The user menu hides its theme switch when dark mode is off or forced
    $switchDarkMode = $this->themeOption('dark_mode', false) && ! $this->themeOption('dark_mode_forced', false);
    $guard = $this->getFrontendOption('auth.guard', 'web');

    $loginUrl = $this->snRoute('login');
    $registerUrl = $this->snRoute('register');

    $navStyle = $this->navigationOption('style', 'primary');
@endphp

<div {{ $attributes->merge(['class' => 'sn-shop-container-page w-full flex flex-col h-dvh']) }}>
    {{-- 页头条：品牌 + 搜索 + 登录注册/个人信息 --}}
    <div class="w-full shrink-0 flex bg-top-right bg-cover h-24 lg:h-28">
        <div class="container mx-auto sn-page-x flex items-center justify-between gap-4">
            {{-- 品牌（logo + 站名，与页脚统一逻辑） --}}
            <x-sn-cms::brand
                :logo-url="$logoUrl"
                :site-name="$siteName"
                :with-name="$logoWithName"
                size="header"
            />

            {{-- 搜索框与登录注册/个人信息 合并为一个容器整体靠右；搜索框聚焦时展开 --}}
            <div class="hidden lg:flex items-center justify-end grow gap-6">
                @if ($searchEnabled)
                    <div class="w-56 xl:w-64 focus-within:w-80 transition-[width] duration-300 ease-in-out">
                        <livewire:sn-support::components.search
                            :module="app(\Wsmallnews\Shop\ShopPlugin::class)->getId()"
                            :limit="5"
                            :display="$searchDisplay"
                            placeholder="{{ __('sn-shop::shop.frontend.search_placeholder') }}"
                        />
                    </div>
                @endif

                <div class="flex gap-4 shrink-0">
                    @auth($guard)
                        <livewire:sn-user::components.user.menu switch-dark-mode="{{ $switchDarkMode }}" />
                    @else
                        <x-filament::button tag="a" href="{{ $loginUrl }}">
                            {{ __('sn-shop::shop.frontend.login') }}
                        </x-filament::button>
                        <x-filament::button color="gray" tag="a" href="{{ $registerUrl }}">
                            {{ __('sn-shop::shop.frontend.register') }}
                        </x-filament::button>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <div class="w-full flex flex-col grow">
        {{-- 导航：直接复用 cms 的导航组件（同一视图与 CSS），形态读商城站点自己的 navigation 节；
            theme-view 是视图覆盖的退路 --}}
        <div @class([
            'w-full',
            'sn-primary-bg' => $navStyle === 'primary',
            'bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-700' => $navStyle === 'minimal',
        ])>
            <div class="container mx-auto sn-page-x">
                <livewire:sn-cms::components.navigation.navigation>
                    {{-- 用户区（移动端菜单底部）：在 shop 的模块语境里生成链接与组件参数 --}}
                    <x-slot:userZone>
                        @auth($guard)
                            <livewire:sn-user::components.user.menu placement="bottom-start" switch-dark-mode="{{ $switchDarkMode }}" />
                        @else
                            <div class="flex gap-3">
                                <x-filament::button tag="a" href="{{ $loginUrl }}" class="flex-1">
                                    {{ __('sn-shop::shop.frontend.login') }}
                                </x-filament::button>
                                <x-filament::button color="gray" tag="a" href="{{ $registerUrl }}" class="flex-1">
                                    {{ __('sn-shop::shop.frontend.register') }}
                                </x-filament::button>
                            </div>
                        @endauth
                    </x-slot:userZone>
                </livewire:sn-cms::components.navigation.navigation>
            </div>
        </div>

        {{-- ===== 页面级容器（sn-page 全站唯一，页面视图禁止再写）：宽度对齐 + 页面节奏 ===== --}}
        <div class="w-full @container grow">
            <div class="sn-page">
                {{ $slot }}
            </div>
        </div>

        {{-- 页脚：shop 自己的组件，读商城站点的设置，底部导航读本站点的 footer 分区 --}}
        <livewire:sn-shop::components.footer />
    </div>
</div>

@php
    use function Filament\Support\generate_href_html;

    $siteName = filled($general->site_name) ? $general->site_name : config('app.name');

    // logo 默认是空字符串，media_url('') 返回 null；显式判空保持语义清晰
    $logoUrl = filled($general->logo) ? media_url($general->logo) : null;

    // 底部导航为空时（未建树），footer 退化为 品牌区 + 合规条
    $hasNavs = $groups->isNotEmpty() || $flats->isNotEmpty();
@endphp

<footer class="sn-bg sn-contour-only border-t-2 w-full mt-12">
    <div class="container mx-auto sn-page-x">

        {{-- 主区：品牌区（4/12）+ 导航区（8/12，分组列 + 快捷入口列） --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-x-12 gap-y-10 pt-10 pb-8">
            <div class="lg:col-span-4 w-full min-w-0 flex flex-col gap-3">
                {{-- 品牌（logo + 商城名称）+ 口号 + 联系方式 + 二维码 --}}
                <x-sn-cms::brand
                    :logo-url="$logoUrl"
                    :site-name="$siteName"
                    :with-name="$general->logo_with_site_name"
                    size="footer"
                />

                @if (filled($general->site_slogan))
                    <p class="sn-descript-text">{{ $general->site_slogan }}</p>
                @endif

                <address class="not-italic flex flex-col gap-1.5">
                    @if ($general->phone)
                        <div class="flex items-baseline gap-2">
                            <span class="sn-tip-text w-16 shrink-0">{{ __('sn-shop::shop.frontend.contact_phone') }}</span>
                            <a href="tel:{{ $general->phone }}" class="sn-content-text sn-hover rounded-sm sn-motion-colors">{{ $general->phone }}</a>
                        </div>
                    @endif
                    @if ($general->email)
                        <div class="flex items-baseline gap-2">
                            <span class="sn-tip-text w-16 shrink-0">{{ __('sn-shop::shop.frontend.contact_email') }}</span>
                            <a href="mailto:{{ $general->email }}" class="sn-content-text sn-hover rounded-sm break-all sn-motion-colors">{{ $general->email }}</a>
                        </div>
                    @endif
                    @if ($general->address)
                        <div class="flex items-baseline gap-2">
                            <span class="sn-tip-text w-16 shrink-0">{{ __('sn-shop::shop.frontend.contact_address') }}</span>
                            <span class="sn-content-text">{{ $general->address }}</span>
                        </div>
                    @endif
                    @if ($general->work_time)
                        <div class="flex items-baseline gap-2">
                            <span class="sn-tip-text w-16 shrink-0">{{ __('sn-shop::shop.frontend.work_time') }}</span>
                            <span class="sn-content-text">{{ $general->work_time }}</span>
                        </div>
                    @endif
                </address>

                @if ($general->wechat_qrcode || $general->wechat_official_qrcode)
                    <div class="mt-auto flex gap-4">
                        @if ($general->wechat_official_qrcode)
                            <figure class="flex flex-col items-center gap-1 group">
                                <img class="w-18 h-18 rounded-lg sn-ring-card bg-gray-50 dark:bg-gray-800 p-1.5 sn-motion-scale" src="{{ media_url($general->wechat_official_qrcode) }}" alt="{{ __('sn-shop::shop.frontend.official_qrcode') }}" loading="lazy" />
                                <figcaption class="sn-tip-text">{{ __('sn-shop::shop.frontend.official_account') }}</figcaption>
                            </figure>
                        @endif
                        @if ($general->wechat_qrcode)
                            <figure class="flex flex-col items-center gap-1 group">
                                <img class="w-18 h-18 rounded-lg sn-ring-card bg-gray-50 dark:bg-gray-800 p-1.5 sn-motion-scale" src="{{ media_url($general->wechat_qrcode) }}" alt="{{ __('sn-shop::shop.frontend.wechat_qrcode') }}" loading="lazy" />
                                <figcaption class="sn-tip-text">{{ __('sn-shop::shop.frontend.personal_wechat') }}</figcaption>
                            </figure>
                        @endif
                    </div>
                @endif
            </div>

            @if ($hasNavs)
                <nav class="lg:col-span-8 w-full min-w-0 grid grid-cols-2 sm:grid-cols-3 gap-x-8 gap-y-8 self-start" aria-label="{{ __('sn-shop::shop.frontend.footer_nav') }}">
                    @foreach ($groups as $group)
                        {{-- 一级导航（有子级）作为分组标题，不跳转 --}}
                        <div class="flex flex-col gap-3 min-w-0">
                            <h3 class="sn-content-text text-sm font-semibold flex items-center gap-2">
                                {{ $group->name }}
                                <span class="sn-primary-bg w-7 h-1 rounded-full" aria-hidden="true"></span>
                            </h3>
                            <ul class="flex flex-col gap-2 text-sm" role="list">
                                @foreach ($group->children as $child)
                                    <li class="min-w-0">
                                        <a class="sn-descript-text sn-hover rounded-sm block truncate"
                                            {{ generate_href_html($child->url_info['url'], $child->url_info['target'] ?? false) }}>
                                            {{ $child->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach

                    @if ($flats->isNotEmpty())
                        {{-- 快捷入口列：无子级的一级导航 --}}
                        <nav class="flex flex-col gap-3 min-w-0 col-span-2 sm:col-span-1" aria-label="{{ __('sn-shop::shop.frontend.footer_quick_nav') }}">
                            <h3 class="sn-content-text text-sm font-semibold flex items-center gap-2">
                                {{ __('sn-shop::shop.frontend.quick_entry') }}
                                <span class="sn-primary-bg w-7 h-1 rounded-full" aria-hidden="true"></span>
                            </h3>
                            <ul class="flex flex-col gap-2 text-sm" role="list">
                                @foreach ($flats as $flat)
                                    <li class="min-w-0">
                                        <a class="sn-descript-text sn-hover rounded-sm block truncate"
                                            {{ generate_href_html($flat->url_info['url'], $flat->url_info['target'] ?? false) }}>
                                            {{ $flat->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </nav>
                    @endif
                </nav>
            @endif
        </div>
    </div>

    {{-- 底部合规条：版权 + ICP 备案 + 公安备案，居中一体式窄条（浅灰底） --}}
    <div class="border-t border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-950/50">
        <div class="container mx-auto sn-page-x py-3 flex flex-wrap items-center justify-center gap-x-5 gap-y-1.5 sn-tip-text text-center">
            @if ($general->copyright || $general->copytime)
                <span>{{ __('sn-shop::shop.frontend.copyright', ['copytime' => $general->copytime, 'copyright' => $general->copyright]) }}</span>
            @endif
            @if ($general->beian_url && $general->beian_no)
                <a {{ generate_href_html($general->beian_url, true) }} rel="noopener"
                    class="sn-tip-text sn-hover rounded-sm sn-motion-colors">
                    {{ $general->beian_no }}
                </a>
            @endif
            @if ($general->beian_police_url && $general->beian_police_no)
                <a {{ generate_href_html($general->beian_police_url, true) }} rel="noopener"
                    class="sn-tip-text sn-hover inline-flex items-center gap-1.5 rounded-sm sn-motion-colors">
                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="11" fill="currentColor" opacity="0.25"/><path d="M12 4l6 2.4v5c0 4-2.6 7.2-6 8.6-3.4-1.4-6-4.6-6-8.6v-5L12 4z" fill="currentColor" opacity="0.6"/><path d="M9 12.2l2 2 4-4.2" stroke="currentColor" stroke-width="1.6" fill="none"/></svg>
                    {{ $general->beian_police_no }}
                </a>
            @endif
        </div>
    </div>
</footer>

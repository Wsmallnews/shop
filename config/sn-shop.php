<?php

use Wsmallnews\Cms\Filament\Pages\Navigation\Footer\FooterNavigationPage;
use Wsmallnews\Cms\Filament\Pages\Navigation\NavigationPage;
use Wsmallnews\Shop\Filament\Pages\GeneralSetting;
use Wsmallnews\Support\Filament\Resources\Compositions\CompositionResource;
use Wsmallnews\Support\Filament\Resources\Pages\PageResource;

// config for Wsmallnews/Shop

return [
    /**
     * 后台默认注册的资源与页面（每个站点一份实例）。
     * 应用侧经 ShopPlugin::make()->resources()/pages() 追加或按 class 覆盖（overrides 合并）。
     * key 一律按 panel + plugin + site + class 派生，这里禁止写 key。
     *
     * slug 默认就是隔离的，不用手写：类归属别的模块时自动带本模块前缀（如 shop-navigations），
     * 多站点时再嵌套站点 key。只有想换地址时才写 slug，手写的优先级最高。
     */
    'panel_register' => [
        /**
         * 条目共享默认值（合并进每个条目）：经 shop 注册的资源与页面都归「商城」分组，
         * 多站点时改用各站点的 label 分组。
         */
        'global_default' => [
            'navigation_group' => 'sn-shop::shop.global_default.navigation_group',
        ],

        'resources' => [
            // support 的编排 / 站点页资源零代码注册：module_id 由注册插件注入，默认主 scope
            CompositionResource::class,
            PageResource::class,
        ],

        'pages' => [
            // cms 提供导航页面类，shop 持有自己站点的实例：主导航在站点 base，
            // 底部导航在 footer 子分区（由页面类 getScopeSuffix() 自述，前台 Footer 组件按它取数）
            NavigationPage::class,
            FooterNavigationPage::class,
            GeneralSetting::class,
        ],
    ],

    /**
     * Custom models（商城自有模型暂缺，order/pay 等由各自包提供；按需在此登记）
     */
    'models' => [],

    /**
     * 文件基础目录，会自动拼接当前年月日 (仅用于 filament 默认上传组件 (Forms\Components\FileUpload))
     */
    'file_directory' => 'sn/shop/',

    /**
     * 认证默认配置
     *
     * 放在顶层而不是 options：单个站点覆盖不了。插件注册到某个面板时可用
     * ShopPlugin::make()->auth([...]) 按面板覆盖，同一面板内本插件的所有站点共用一份。
     * 运行时统一读 Site 的 authGuard / authUserType，不要绕过 Site 读这里（拿不到面板级覆盖）。
     */
    'auth' => [
        // 前台使用的 guard
        'guard' => 'web',

        // 认证主体类型：member（wsmallnews/member）或 user（wsmallnews/user）
        'user_type' => 'member',
    ],

    /**
     * 商城 options（站点级覆盖的默认值集合：Site::getOption(name) 先读站点自己的
     * options，缺省回落本节；多站点时站点可用 options([...]) 覆盖任意键）
     */
    'options' => [
        /**
         * 站点币种（模块级默认，站点可用 site()->options(['currencies' => [...]]) 整块覆盖）。
         *
         * default 必填：money 的基准币种永远属于站点，读不到就启动失败，不做全局兜底。
         * enabled 省略时回落支持包白名单（sn-support.currencies），两者都必须落在白名单内。
         */
        'currencies' => [
            'default' => 'CNY',
        ],

        /**
         * 2FA 配置
         */
        'two_factor' => [
            /**
             * 是否启用双因素认证
             */
            'enabled' => true,

            /**
             * 在启用双因素认证时，必须确认一次，否则启动失败
             * two_factor_confirmed_at: 记录启用确认时间，如果为null, two_factor_secret， two_factor_recovery_codes 会被清空，用户双因素启用失败
             */
            'confirm' => true,

            /**
             * 验证窗口，单位：分钟
             */
            'window' => 1,
        ],

        /**
         * 各站共用的默认 URI；站点可在 site()->options(['route_uris' => [...]]) 覆盖单条。
         * 键名与路由名同形（. 分隔），未声明的键按 `.` → `/` 推导地址（首页固定为 /）。
         */
        'route_uris' => [
            'index' => '/',
            'products' => 'products',
            'product-detail' => 'product-detail/{id}',
            'pages-show' => 'pages/{slug}',

            // 全局搜索结果页（search.display = 'page' 时搜索框回车跳转目标）
            'search' => 'search',

            'login' => 'login',
            'register' => 'register',
            'profile' => 'profile',
            'profile-views' => 'profile/views',
            'profile-addresses' => 'profile/addresses',
            'forgot-password' => 'forgot-password',
            'reset-password' => 'reset-password/{token}',
            'verify-email' => 'verify-email',
            'verify-email-verification' => 'verify-email/{id}/{hash}',
            'password-confirm' => 'password-confirm',

            // 用户设置
            'settings' => [
                'profile' => 'settings/profile',
                'password' => 'settings/password',
                'two-factor' => 'settings/two-factor',
            ],

            // 商城交易页（需登录）
            'order-confirm' => 'order-confirm',
            'pay-cashier' => 'pay-cashier',
        ],

        /**
         * 站点 sitemap（{prefix}/sitemap.xml 端点与来源注册）
         *
         * enabled 之外的键整节透传到 sitemap 注册表（Sitemap::config）：
         * 站点 options 或本节的键覆盖 support 兜底 config('sn-support.sitemap.*')，
         * 可覆盖键见 support 包 config/sn-support.php 的 sitemap 节（如 cache_ttl）。
         */
        'sitemap' => [
            /**
             * 是否启用本站点的 sitemap 端点
             */
            'enabled' => true,
        ],

        /**
         * 全局搜索（产品等商城内容的站内搜索，由 sn-support::components.search 组件承载）
         */
        'search' => [
            /**
             * 是否启用本模块的全局搜索
             */
            'enabled' => true,
        ],

        /**
         * 前台导航（商城导航条）
         *
         * 与 cms 的 navigation 配置节同构：导航数据复用 cms 的 Navigation 模型与组件行为，
         * 展示形态由本节独立配置——商城导航与 cms 导航可以有不同的风格，互不影响。
         * 注意：主行背景由调用方设置——primary 文字为白色，调用处必须提供深色背景（如 sn-primary-bg），否则文字不可见
         */
        'navigation' => [
            // 整体风格：primary = 主题色面板+白字（默认）；minimal = 白底简约，默认黑字、hover/选中转主题色
            'style' => 'primary',

            // PC 主行（lg+）子菜单展开形式：cascade = 级联（一级向下，深层向左/右弹）| accordion = 手风琴
            'desktop_submenu_style' => 'cascade',

            // PC 主行一级导航的展开触发：hover | click（cascade 深层子菜单跟随同一触发；
            // accordion 仅对一级生效，面板内部的手风琴层级固定 click）
            'desktop_submenu_trigger' => 'hover',

            // PC 一级导航 hover/选中形态：flush = 通栏着色（默认）| rounded = 圆角胶囊（上下留呼吸边）
            'desktop_item_style' => 'flush',

            // 仅「hover 级联」生效：父项是否可点击（直达第一个可用叶子）
            'parent_clickable' => true,

            // "更多"下拉（溢出折叠）里的展开形式：accordion（默认，窄面板更稳）| cascade
            'more_submenu_style' => 'accordion',

            // "更多"下拉里 cascade 形式的触发（accordion 时此值忽略）
            'more_submenu_trigger' => 'click',

            // "更多"按钮仅图标（⋯），不显示文字
            'more_icon_only' => true,
        ],

        /**
         * themes（商城不做多主题切换，无 theme 子键，视图为平铺路径）
         */
        'themes' => [
            // 是否启用暗黑模式
            'dark_mode' => true,

            // 默认主题模式
            'default_dark_mode' => 'system',

            // 强制暗黑主题
            'dark_mode_forced' => false,

            // 页面布局（Livewire 页面 ->layout()）
            'layout' => 'sn-shop::components.layouts.app',

            // 页面容器（页面骨架：页头 + 导航条 + 内容 + 页脚）
            'page_container' => 'sn-shop::container.page',
        ],
    ],

    'media' => [
        'fallback' => [
            'url' => env('SHOP_FALLBACK_IMAGE_URL', null),
            'path' => env('SHOP_FALLBACK_IMAGE_PATH', null),
        ],
    ],
];

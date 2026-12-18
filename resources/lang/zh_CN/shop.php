<?php

// translations for Wsmallnews/Shop
return [
    'global_default' => [
        'navigation_group' => '商城',
    ],

    'frontend' => [
        'skip_to_content' => '跳到内容',
        'login' => '登录',
        'register' => '注册',
        'search_placeholder' => '搜索商品',
        'search_results' => '搜索结果',
        'current_location' => '当前位置',
        'home' => '首页',
        'profile' => '个人中心',
        'products' => '商品列表',
        'product_detail' => '商品详情',
        'order_confirm' => '确认订单',
        'order_confirm_empty' => '没有待确认的商品',
        'order_confirm_empty_description' => '请先选择商品，再进入确认订单页',
        'page_detail' => '页面详情',
        'home_empty' => '首页尚未配置：请先在后台「编排」创建版块并绑定到「页面」，再到「导航」将节点设为首页并绑定该页面',

        // 页脚
        'footer_nav' => '页脚导航',
        'footer_quick_nav' => '页脚快捷导航',
        'quick_entry' => '快捷入口',
        'wechat_qrcode' => '微信二维码',
        'personal_wechat' => '个人微信',
        'official_qrcode' => '官方公众号二维码',
        'official_account' => '公众号',
        'contact_phone' => '联系电话',
        'contact_email' => '联系邮箱',
        'contact_address' => '联系地址',
        'work_time' => '工作时间',
        'copyright' => 'Copyright © :copytime :copyright 版权所有',
        'pay_cashier' => '收银台',
        'pay_no_order' => '未找到待支付的订单',
        'pay_order_missing' => '订单不存在',
        'pay_order_closed' => '订单已失效',
        'pay_order_paid' => '订单已支付',
        'pay_success' => '支付成功',
        'pay_success_description' => '订单已支付，感谢您的购买。',
    ],

    'general_setting' => [
        'title' => '基础设置',

        // 站点信息
        'site_section' => '站点信息',
        'site_name' => '站点名称',
        'site_name_helper' => '用于浏览器标题、分享卡片，留空则使用应用名称',
        'site_slogan' => '站点口号',
        'site_slogan_helper' => '一句话介绍站点，展示在页脚品牌区',
        'logo' => '站点 Logo',
        'logo_uploading' => 'Logo 上传中...',
        'logo_with_site_name' => 'Logo 旁显示站名',
        'logo_with_site_name_helper' => '开启：页头/页脚显示 Logo（推荐 1:1 正方形图形标）+ 站名；关闭：仅显示 Logo 图（适合上传图文一体的横版组合标）。未上传 Logo 时始终显示首字标块 + 站名',
        'favicon' => 'Favicon 图标',
        'favicon_helper' => '建议 1:1 的 PNG/ICO 格式',
        'favicon_uploading' => 'Favicon 上传中...',
        'default_og_image' => '默认分享图',
        'default_og_image_helper' => '分享到微信/微博等平台时的兜底配图，建议 1200x630',
        'default_og_image_uploading' => '分享图上传中...',

        // SEO 默认设置
        'seo_section' => 'SEO 设置',
        'seo_description' => '默认描述',
        'seo_description_helper' => '全站兜底的 meta description，页面可用自身的描述覆盖',
        'analytics_code' => '统计代码',
        'analytics_code_helper' => '百度统计/Google Analytics 等 JS 代码，将注入到页面底部',

        // 联系方式
        'basic_info' => '联系方式',
        'wechat' => '官方微信号',
        'phone' => '联系电话',
        'email' => '邮箱',
        'address' => '地址',
        'work_time' => '工作时间',
        'work_time_helper' => '如：周一至周五 9:00-18:00',

        // 版权与备案
        'legal_section' => '版权与备案',
        'copyright' => '版权信息',
        'copytime' => '版权时间',
        'beian_no' => '备案号',
        'beian_url' => '工信部网址',
        'beian_police_no' => '公安备案号',
        'beian_police_url' => '公安备案网址',

        // 二维码
        'qrcode_section' => '二维码上传',
        'wechat_qrcode' => '微信二维码',
        'wechat_qrcode_uploading' => '微信二维码上传中...',
        'wechat_official_qrcode' => '公众号二维码',
        'wechat_official_qrcode_uploading' => '公众号二维码上传中...',
    ],

    'general_setting_page' => [
        'navigation_label' => '基础设置',
    ],

    'content_type' => [
        'products' => '商品列表',
        'product_detail' => '商品详情',

        'select_product' => '选择商品',
        'select_product_placeholder' => '请选择要展示的商品',
    ],

    'auth' => [
        'login' => '登录',
        'register' => '注册',
        'forgot_password' => '忘记密码',
        'reset_password' => '重置密码',
        'verify_email' => '验证邮箱',
        'confirm_password' => '确认密码',
    ],

    'sidebar' => [
        'profile' => '个人中心',
        'profile_views' => '浏览记录',
        'profile_addresses' => '收货地址',
        'settings_profile' => '个人资料',
        'settings_password' => '修改密码',
        'settings_two_factor' => '双因素认证',
    ],

    'wallets' => [
        'balance' => '余额',
    ],

    'product_resource' => [
        'model_label' => '商品',
    ],
];

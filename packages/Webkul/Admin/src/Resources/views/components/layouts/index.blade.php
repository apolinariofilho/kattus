<!DOCTYPE html>

<html
    class="{{ request()->cookie('dark_mode') ? 'dark' : '' }}"
    lang="{{ app()->getLocale() }}"
    dir="{{ in_array(app()->getLocale(), ['fa', 'ar']) ? 'rtl' : 'ltr' }}"
>

<head>

    {!! view_render_event('admin.layout.head.before') !!}

    <title>{{ core()->getConfigData('general.appearance.system_name') ?: 'Kattus' }}{{ ($title ?? '') ? ' · '.$title : '' }}</title>

    <meta charset="UTF-8">

    <meta
        http-equiv="X-UA-Compatible"
        content="IE=edge"
    >
    <meta
        http-equiv="content-language"
        content="{{ app()->getLocale() }}"
    >

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >
    <meta
        name="base-url"
        content="{{ url()->to('/') }}"
    >
    <meta
        name="currency"
        content="{{
            json_encode([
                'code'   => config('app.currency'),
                'symbol' => core()->currencySymbol(config('app.currency'))])
            }}
        "
    >

    @stack('meta')

    {{
        vite()->set(['src/Resources/assets/css/app.css', 'src/Resources/assets/js/app.js'])
    }}

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap"
        rel="stylesheet"
    />

    <link
        rel="preload"
        as="image"
        href="{{ url('cache/logo/bagisto.png') }}"
    >

    @if ($favicon = core()->getConfigData('general.appearance.favicon'))
        <link type="image/x-icon" href="{{ Storage::disk('public')->url($favicon) }}" rel="shortcut icon" sizes="16x16">
    @elseif ($favicon = core()->getConfigData('general.design.admin_logo.favicon'))
        <link
            type="image/x-icon"
            href="{{ Storage::url($favicon) }}"
            rel="shortcut icon"
            sizes="16x16"
        >
    @else
        <link
            type="image/x-icon"
            href="{{ vite()->asset('images/favicon.ico') }}"
            rel="shortcut icon"
            sizes="16x16"
        />
    @endif

    @stack('styles')

    @php
        $appearancePrimary = core()->getConfigData('general.appearance.primary_color') ?: '#0E90D9';
        $appearanceAccent = core()->getConfigData('general.appearance.accent_color') ?: '#2563EB';
        $appearanceLightBackground = core()->getConfigData('general.appearance.light_background') ?: '#F3F4F6';
        $appearanceDarkBackground = core()->getConfigData('general.appearance.dark_background') ?: '#030712';
        $topbarLight = core()->getConfigData('general.appearance.topbar_light') ?: '#FFFFFF';
        $topbarDark = core()->getConfigData('general.appearance.topbar_dark') ?: '#111827';
        $sidebarLight = core()->getConfigData('general.appearance.sidebar_light') ?: '#FFFFFF';
        $sidebarDark = core()->getConfigData('general.appearance.sidebar_dark') ?: '#111827';
    @endphp

    <style id="system-appearance-colors">
        /* Escala compacta compartilhada por todas as telas administrativas. */
        html { font-size: 12.5px; }
        .app-topbar { background-color: {{ $topbarLight }} !important; }
        html.dark .app-topbar { background-color: {{ $topbarDark }} !important; }
        .app-sidebar { background-color: {{ $sidebarLight }} !important; }
        html.dark .app-sidebar { background-color: {{ $sidebarDark }} !important; }
        body, #app .app-page-background { background-color: {{ $appearanceLightBackground }} !important; }
        html.dark body, html.dark #app .app-page-background { background-color: {{ $appearanceDarkBackground }} !important; }
        .bg-brandColor, .primary-button, .bg-blue-500, .bg-blue-600, .bg-blue-700, .bg-sky-500, .bg-sky-600, .bg-sky-700 {
            background-color: {{ $appearancePrimary }} !important;
            border-color: {{ $appearancePrimary }} !important;
        }
        .text-brandColor, .text-blue-500, .text-blue-600, .text-blue-700, .text-sky-500, .text-sky-600, .text-sky-700 {
            color: {{ $appearanceAccent }} !important;
        }
        .border-brandColor, .border-blue-500, .border-blue-600, .border-sky-500, .border-sky-600 {
            border-color: {{ $appearanceAccent }} !important;
        }
        .primary-button { color: #fff !important; }
        .app-page-background { min-width: 0; line-height: 1.45; }
        @media (min-width: 1024px) {
            .app-page-background { padding-top: 16px !important; padding-right: 19px !important; padding-bottom: 25px !important; }
            .app-page-background > * + * { margin-top: 14px; }
            .app-page-background :where(input:not([type="checkbox"]):not([type="radio"]),select,textarea) { min-height: 34px; }
            .app-page-background :where(button,.primary-button,.secondary-button) { min-height: 31px; }
        }
        @media (max-width: 1023px) {
            .app-sidebar { display: block !important; left: 0; top: 60px; width: min(82vw, 290px) !important; height: calc(100dvh - 60px); padding-top: 12px; transform: translateX(-105%); box-shadow: 10px 0 30px #0002; overflow-y: auto; }
            body.mobile-nav-open .app-sidebar { transform: translateX(0); }
            .app-sidebar > div { height: auto !important; overflow: visible !important; }
            .app-sidebar nav > div { padding-left: 12px; padding-right: 12px; }
            .app-sidebar nav a { min-height: 42px; padding: 8px 10px; }
            .app-sidebar nav a > div { display: flex !important; }
            .app-sidebar nav a > span { font-size: 18px; }
            .app-sidebar .sidebar-submenu { position: static !important; display: flex !important; background: transparent !important; }
            .app-sidebar .sidebar-submenu-inner { position: static !important; display: block !important; min-width: 0; width: 100%; height: auto; padding: 0; border: 0; background: transparent !important; }
            .app-sidebar .sidebar-submenu-inner > div { height: auto; overflow: visible; }
            .app-sidebar .sidebar-submenu-inner nav > div { padding-left: 24px; }
            #mobile-nav-backdrop { display: none; position: fixed; inset: 60px 0 0; z-index: 10000; background: #02061780; }
            body.mobile-nav-open #mobile-nav-backdrop { display: block; }
            .app-page-background { width: 100%; padding-left: 16px !important; padding-right: 16px !important; padding-top: 16px !important; overflow-x: clip; }
            .app-page-background { padding-bottom: calc(78px + env(safe-area-inset-bottom)) !important; }
            .app-page-background > * + * { margin-top: 14px; }
            .app-page-background :where(input:not([type="checkbox"]):not([type="radio"]),select,textarea) { min-height: 40px; }
            .app-page-background :where(button,.primary-button,.secondary-button) { min-height: 38px; }
            .app-topbar { gap: 8px; padding: 8px 12px; }
            .app-topbar #logo-image { height: 27px; max-width: 138px; object-fit: contain; }
        }
        @media (max-width: 767px) {
            .app-topbar { min-height: 54px; justify-content: space-between; }
            .app-topbar > div { min-width: 0; }
            .app-topbar > div:first-child { flex: 1; gap: 4px; }
            .app-topbar > div:first-child > a { display: inline-flex; flex: none; align-items: center; padding: 4px 6px; border-radius: 10px; background: {{ $appearanceAccent }}12; box-shadow: inset 0 0 0 1px {{ $appearanceAccent }}28; }
            .app-topbar #mobile-search-toggle { display: grid !important; flex: none; place-items: center; width: 38px; height: 38px; }
            .app-topbar > div:last-child { gap: 4px; }
            .app-topbar > div:last-child button { flex: none; }
            .app-page-background { padding-left: 14px !important; padding-right: 14px !important; }
            .app-page-background > * + * { margin-top: 12px; }
            .app-page-background :where(label) { line-height: 1.4; }
            .app-topbar .mobile-search-slot { display: none; }
            body.mobile-search-open .app-topbar .mobile-search-slot { display: block; position: absolute; top: 100%; left: 0; width: 100%; padding: 10px 12px; background: inherit; border-bottom: 1px solid #94a3b844; }
            body.mobile-search-open .app-topbar .mobile-search-slot > div { width: 100% !important; max-width: none !important; margin: 0 !important; }
            .app-topbar #logo-image { width: auto; height: 23px; max-width: 82px; max-height: 23px; object-fit: contain; }
            .app-topbar i { font-size: 16px; }
            .app-mobile-nav { position:fixed; z-index:10003; inset:auto 12px calc(10px + env(safe-area-inset-bottom)); display:grid; width:calc(100% - 24px); max-width:430px; margin-inline:auto; grid-template-columns:repeat(5,minmax(0,1fr)); padding:8px 7px; border:1px solid #94a3b844; border-radius:22px; background:{{ $topbarLight }}; box-shadow:0 16px 40px #02061732, 0 4px 12px #02061716; }
            html.dark .app-mobile-nav { background:{{ $topbarDark }}; border-color:#ffffff24; box-shadow:0 16px 40px #0009, 0 4px 12px #0006; }
            .app-mobile-nav a,.app-mobile-nav button { position:relative; display:flex; min-width:0; min-height:50px; flex-direction:column; align-items:center; justify-content:center; gap:3px; border:0; border-radius:16px; background:transparent; color:#64748b; font-size:10px; font-weight:600; text-decoration:none; -webkit-tap-highlight-color:transparent; transition:color .2s ease, transform .25s ease; }
            html.dark .app-mobile-nav a,html.dark .app-mobile-nav button { color:#cbd5e1; }
            .app-mobile-nav a[aria-current="page"] { color:{{ $appearanceAccent }}; transform:translateY(-8px); }
            .app-mobile-nav a[aria-current="page"]::before { content:""; position:absolute; z-index:-1; top:-11px; left:50%; width:46px; height:46px; transform:translateX(-50%); border-radius:50%; background:{{ $topbarLight }}; box-shadow:0 -5px 12px #0206171c, inset 0 0 0 1px #94a3b844; }
            html.dark .app-mobile-nav a[aria-current="page"]::before { background:{{ $topbarDark }}; box-shadow:0 -5px 12px #0007, inset 0 0 0 1px #ffffff24; }
            .app-mobile-nav a[aria-current="page"]::after { content:""; position:absolute; z-index:-1; top:-7px; left:50%; width:38px; height:38px; transform:translateX(-50%); border-radius:50%; background:{{ $appearanceAccent }}24; }
            .app-mobile-nav svg { width:18px; height:18px; flex:none; }
            .app-mobile-nav a[aria-current="page"] svg { transform:translateY(-4px); }
            .app-mobile-nav a[aria-current="page"] span { transform:translateY(2px); }
            .app-mobile-nav a:focus-visible,.app-mobile-nav button:focus-visible { outline:2px solid {{ $appearanceAccent }}; outline-offset:2px; }
            body.mobile-nav-open .app-mobile-nav { display:none; }
            .app-sidebar { bottom:0; height:calc(100dvh - 60px); padding-bottom:env(safe-area-inset-bottom); }
            .app-sidebar .journal-scroll { max-height:calc(100dvh - 84px); overflow-y:auto !important; }
            .app-page-background h1,.app-page-background h2 { letter-spacing:-.015em; }
        }
    </style>

    <style>
        {!! core()->getConfigData('general.content.custom_scripts.custom_css') !!}
    </style>

    {!! view_render_event('admin.layout.head.after') !!}
</head>

<body class="h-full font-inter dark:bg-gray-950">
    {!! view_render_event('admin.layout.body.before') !!}

    <div
        id="app"
        class="h-full"
    >
        <!-- Flash Message Blade Component -->
        <x-admin::flash-group />

        <!-- Confirm Modal Blade Component -->
        <x-admin::modal.confirm />

        {!! view_render_event('admin.layout.content.before') !!}

        <!-- Page Header Blade Component -->
        <x-admin::layouts.header />

        <div
            class="group/container sidebar-collapsed flex gap-4"
            ref="appLayout"
        >
            <!-- Page Sidebar Blade Component -->
            <x-admin::layouts.sidebar />
            <button id="mobile-nav-backdrop" type="button" aria-label="Fechar menu"></button>

            <div class="app-page-background max-w-full flex-1 bg-gray-100 px-4 pb-6 pt-3 transition-all duration-300 dark:bg-gray-950 max-lg:!px-4 ltr:pl-[85px] rtl:pr-[85px]">
                <!-- Page Content Blade Component -->
                {{ $slot }}
            </div>
        </div>

        <nav class="app-mobile-nav hidden" aria-label="Navegação principal no celular">
            <a href="{{ route('admin.dashboard.index') }}" @if(request()->routeIs('admin.dashboard.*')) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 10.5 12 3l9 7.5v9a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 19.5z"/><path d="M9 21v-7h6v7"/></svg><span>Painel</span></a>
            <a href="{{ url('/admin/mail/inbox') }}" @if(request()->is('admin/mail/*')) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg><span>Correio</span></a>
            <a href="{{ route('admin.leads.index') }}" @if(request()->is('admin/leads*')) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0M19 8v8m-4-4h8"/></svg><span>Leads</span></a>
            <a href="{{ url('/admin/contacts/persons') }}" @if(request()->is('admin/contacts/*')) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0M16 5h5v14h-5"/></svg><span>Contatos</span></a>
            <button id="mobile-nav-toggle" type="button" aria-label="Abrir menu" aria-controls="mobile-navigation" aria-expanded="false"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 6h16M4 12h16M4 18h16"/></svg><span>Menu</span></button>
        </nav>

        {!! view_render_event('admin.layout.content.after') !!}
    </div>

    {!! view_render_event('admin.layout.body.after') !!}

    @stack('scripts')

    {!! view_render_event('admin.layout.vue-app-mount.before') !!}

    <script>
        /**
         * Load event, the purpose of using the event is to mount the application
         * after all of our `Vue` components which is present in blade file have
         * been registered in the app. No matter what `app.mount()` should be
         * called in the last.
         */
        window.addEventListener("load", function(event) {
            app.mount("#app");
        });
    </script>
    <script>
        document.addEventListener('click', function (event) {
            const navToggle = event.target.closest('#mobile-nav-toggle');
            const searchToggle = event.target.closest('#mobile-search-toggle');
            if (navToggle) {
                const open = document.body.classList.toggle('mobile-nav-open');
                document.querySelectorAll('#mobile-nav-toggle').forEach(toggle => {
                    toggle.setAttribute('aria-expanded', String(open));
                    toggle.setAttribute('aria-label', open ? 'Fechar menu' : 'Abrir menu');
                });
            }
            if (searchToggle) {
                const open = document.body.classList.toggle('mobile-search-open');
                searchToggle.setAttribute('aria-expanded', String(open));
                if (open) requestAnimationFrame(() => document.querySelector('.app-topbar .mobile-search-slot input')?.focus());
            }
            if (event.target.closest('#mobile-nav-backdrop') || event.target.closest('.app-sidebar a[href]:not([href="javascript:void(0)"])')) {
                document.body.classList.remove('mobile-nav-open');
                document.getElementById('mobile-nav-toggle')?.setAttribute('aria-expanded', 'false');
            }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                document.body.classList.remove('mobile-nav-open', 'mobile-search-open');
                document.getElementById('mobile-nav-toggle')?.setAttribute('aria-expanded', 'false');
                document.getElementById('mobile-search-toggle')?.setAttribute('aria-expanded', 'false');
            }
        });
    </script>

    {!! view_render_event('admin.layout.vue-app-mount.after') !!}
</body>

</html>

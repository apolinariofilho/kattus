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
        .app-layout { background-color: {{ $sidebarLight }}; }
        html.dark .app-layout { background-color: {{ $sidebarDark }}; }
        .app-sidebar { top: var(--app-topbar-height, 60px); height: calc(100dvh - var(--app-topbar-height, 60px)); border-top-right-radius: 16px; }
        .app-sidebar > .journal-scroll { display: flex; height: 100%; flex-direction: column; justify-content: flex-start; padding-top: 6px; }
        .app-sidebar > .journal-scroll > nav { flex: none; }
        .sidebar-collapsed .app-sidebar > .journal-scroll > nav > div > a { justify-content: center; }
        .sidebar-collapsed .app-sidebar > .journal-scroll > nav > div > a > span { flex: none; }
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
            body { --app-sidebar-width: 70px; }
            body:has(.app-layout:not(.sidebar-collapsed)) { --app-sidebar-width: 200px; }
            .app-topbar { min-height: 68px; }
            .app-topbar::after { content: ''; position: absolute; inset-inline-start: 0; bottom: -1px; height: 1px; width: calc(var(--app-sidebar-width) + 16px); background: inherit; pointer-events: none; transition: width 160ms ease; }
            .app-layout { gap: 0; }
            .app-sidebar { width: var(--app-sidebar-width) !important; border-inline-end: 0; transition: width 160ms ease; }
            .app-sidebar > .journal-scroll > .sidebar-rounded::after { content: none !important; }
            .app-sidebar > .journal-scroll { padding-top: 14px; }
            .app-page-background { margin-inline-start: var(--app-sidebar-width); width: calc(100% - var(--app-sidebar-width)); max-width: calc(100% - var(--app-sidebar-width)); min-height: calc(100dvh - var(--app-topbar-height, 68px)); padding-top: 16px !important; padding-inline-start: 16px !important; padding-right: 19px !important; padding-bottom: 25px !important; border-top-left-radius: 16px; transition: margin-inline-start 160ms ease, width 160ms ease, max-width 160ms ease; }
            @media (prefers-reduced-motion: reduce) {
                .app-sidebar, .app-page-background, .app-topbar::after { transition: none; }
            }
            .app-page-background > * + * { margin-top: 14px; }
            .app-page-background :where(input:not([type="checkbox"]):not([type="radio"]),select,textarea) { min-height: 34px; }
            .app-page-background :where(button,.primary-button,.secondary-button) { min-height: 31px; }
        }
        @media (max-width: 1023px) {
            .app-sidebar { display: none !important; }
            .app-page-background { width: 100%; padding-left: 16px !important; padding-right: 16px !important; padding-top: 16px !important; overflow-x: clip; }
            .app-page-background { padding-bottom: calc(78px + env(safe-area-inset-bottom)) !important; }
            .app-page-background > * + * { margin-top: 14px; }
            .app-page-background :where(input:not([type="checkbox"]):not([type="radio"]),select,textarea) { min-height: 40px; }
            .app-page-background :where(button,.primary-button,.secondary-button) { min-height: 38px; }
            .app-topbar { gap: 8px; padding: 8px 12px; }
            .app-topbar #logo-image { height: 27px; max-width: 138px; object-fit: contain; }
        }
        @media (max-width: 1023px) {
            .app-topbar { min-height: 54px; justify-content: space-between; }
            .app-topbar > div { min-width: 0; }
            .app-topbar > div:first-child { flex: 1; gap: 4px; }
            .app-topbar > div:last-child { gap: 4px; }
            .app-topbar > div:last-child button { flex: none; }
            .app-page-background { padding-left: 14px !important; padding-right: 14px !important; }
            .app-page-background > * + * { margin-top: 12px; }
            .app-page-background :where(label) { line-height: 1.4; }
            .app-topbar .mobile-search-slot { display: none; }
            .app-topbar #logo-image { width: auto; height: 23px; max-width: 82px; max-height: 23px; object-fit: contain; }
            .app-topbar i { font-size: 16px; }
            .app-mobile-nav { position:fixed; z-index:10003; inset:auto 12px calc(10px + env(safe-area-inset-bottom)); display:grid; width:calc(100% - 24px); max-width:430px; margin-inline:auto; grid-template-columns:repeat(5,minmax(0,1fr)); padding:8px 7px; border:1px solid #94a3b844; border-radius:22px; background:{{ $topbarLight }}; box-shadow:0 16px 40px #02061732, 0 4px 12px #02061716; }
            html.dark .app-mobile-nav { background:{{ $topbarDark }}; border-color:#ffffff24; box-shadow:0 16px 40px #0009, 0 4px 12px #0006; }
            .app-mobile-nav a,.app-mobile-nav button { position:relative; display:flex; min-width:0; min-height:50px; flex-direction:column; align-items:center; justify-content:center; gap:3px; border:0; border-radius:16px; background:transparent; color:#64748b; font-size:10px; font-weight:600; text-decoration:none; -webkit-tap-highlight-color:transparent; transition:color .2s ease, transform .25s ease; }
            html.dark .app-mobile-nav a,html.dark .app-mobile-nav button { color:#cbd5e1; }
            .app-mobile-nav :is(a,button)[aria-current="page"] { color:{{ $appearanceAccent }}; transform:translateY(-8px); }
            .app-mobile-nav :is(a,button)[aria-current="page"]::before { content:""; position:absolute; z-index:-1; top:-11px; left:50%; width:46px; height:46px; transform:translateX(-50%); border-radius:50%; background:{{ $topbarLight }}; box-shadow:0 -5px 12px #0206171c, inset 0 0 0 1px #94a3b844; }
            html.dark .app-mobile-nav :is(a,button)[aria-current="page"]::before { background:{{ $topbarDark }}; box-shadow:0 -5px 12px #0007, inset 0 0 0 1px #ffffff24; }
            .app-mobile-nav :is(a,button)[aria-current="page"]::after { content:""; position:absolute; z-index:-1; top:-7px; left:50%; width:38px; height:38px; transform:translateX(-50%); border-radius:50%; background:{{ $appearanceAccent }}24; }
            .app-mobile-nav svg { width:18px; height:18px; flex:none; }
            .app-mobile-nav :is(a,button)[aria-current="page"] svg { transform:translateY(-4px); }
            .app-mobile-nav :is(a,button)[aria-current="page"] span { transform:translateY(2px); }
            .app-mobile-nav a:focus-visible,.app-mobile-nav button:focus-visible { outline:2px solid {{ $appearanceAccent }}; outline-offset:2px; }
            .app-mobile-services { position:fixed; z-index:10004; right:12px; bottom:calc(88px + env(safe-area-inset-bottom)); display:grid; width:min(220px,calc(100vw - 24px)); gap:4px; padding:8px; border:1px solid #94a3b844; border-radius:16px; background:{{ $topbarLight }}; box-shadow:0 16px 40px #02061732; }
            .app-mobile-services[hidden] { display:none; }
            html.dark .app-mobile-services { background:{{ $topbarDark }}; border-color:#ffffff24; box-shadow:0 16px 40px #0009; }
            .app-mobile-services a { display:flex; min-height:44px; align-items:center; gap:10px; padding:8px 10px; border-radius:10px; color:#334155; text-decoration:none; font-weight:600; }
            html.dark .app-mobile-services a { color:#e2e8f0; }
            .app-mobile-services a:hover,.app-mobile-services a:focus-visible { background:{{ $appearanceAccent }}1c; color:{{ $appearanceAccent }}; }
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
            class="app-layout group/container sidebar-collapsed flex gap-4"
            ref="appLayout"
        >
            <!-- Page Sidebar Blade Component -->
            <x-admin::layouts.sidebar />

            <div class="app-page-background max-w-full flex-1 bg-gray-100 px-4 pb-6 pt-3 transition-all duration-300 dark:bg-gray-950 max-lg:!px-4 ltr:pl-[85px] rtl:pr-[85px]">
                <!-- Page Content Blade Component -->
                {{ $slot }}
            </div>
        </div>

        <div id="mobile-services-panel" class="app-mobile-services" aria-label="Serviços" hidden>
            @foreach (menu()->getItems('admin') as $menuItem)
                @if (in_array($menuItem->getKey(), ['activities', 'products', 'quotes']))
                    <a href="{{ $menuItem->getUrl() }}"><span class="{{ $menuItem->getIcon() }} text-xl" aria-hidden="true"></span>{{ $menuItem->getName() }}</a>
                @endif
            @endforeach
        </div>
        <nav class="app-mobile-nav hidden" aria-label="Navegação principal no celular">
            <a href="{{ route('admin.dashboard.index') }}" @if(request()->routeIs('admin.dashboard.*')) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 10.5 12 3l9 7.5v9a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 19.5z"/><path d="M9 21v-7h6v7"/></svg><span>Painel</span></a>
            <a href="{{ url('/admin/mail/inbox') }}" @if(request()->is('admin/mail/*')) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg><span>Correio</span></a>
            <a href="{{ route('admin.leads.index') }}" @if(request()->is('admin/leads*')) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0M19 8v8m-4-4h8"/></svg><span>Leads</span></a>
            <a href="{{ url('/admin/contacts/persons') }}" @if(request()->is('admin/contacts/*')) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0M16 5h5v14h-5"/></svg><span>Contatos</span></a>
            <button id="mobile-services-toggle" type="button" aria-label="Abrir Serviços" aria-controls="mobile-services-panel" aria-expanded="false" @if(request()->is('admin/activities*') || request()->is('admin/admin/products*') || request()->is('admin/products*') || request()->is('admin/quotes*')) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg><span>Serviços</span></button>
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
        (function () {
            let observedTopbar;
            const syncTopbarHeight = () => {
                const topbar = document.querySelector('.app-topbar');
                const height = topbar?.getBoundingClientRect().height;
                if (height > 0) {
                    document.documentElement.style.setProperty('--app-topbar-height', `${height}px`);
                }
            };
            const observer = new ResizeObserver(syncTopbarHeight);
            const observeTopbar = () => {
                const topbar = document.querySelector('.app-topbar');
                if (! topbar || ! topbar.isConnected) return;
                if (observedTopbar !== topbar) {
                    observer.disconnect();
                    observedTopbar = topbar;
                    observer.observe(topbar);
                }
                syncTopbarHeight();
            };
            observeTopbar();
            window.addEventListener('load', () => requestAnimationFrame(observeTopbar));
            window.addEventListener('resize', observeTopbar);
        })();
        document.addEventListener('click', function (event) {
            const navToggle = event.target.closest('#mobile-services-toggle');
            if (navToggle) {
                const panel = document.getElementById('mobile-services-panel');
                const open = panel.hidden;
                panel.hidden = !open;
                navToggle.setAttribute('aria-expanded', String(open));
                navToggle.setAttribute('aria-label', open ? 'Fechar Serviços' : 'Abrir Serviços');
                return;
            }
            if (! event.target.closest('#mobile-services-panel')) {
                document.getElementById('mobile-services-panel').hidden = true;
                document.getElementById('mobile-services-toggle')?.setAttribute('aria-expanded', 'false');
                document.getElementById('mobile-services-toggle')?.setAttribute('aria-label', 'Abrir Serviços');
            }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                document.getElementById('mobile-services-panel').hidden = true;
                document.getElementById('mobile-services-toggle')?.setAttribute('aria-expanded', 'false');
                document.getElementById('mobile-services-toggle')?.setAttribute('aria-label', 'Abrir Serviços');
            }
        });
    </script>

    {!! view_render_event('admin.layout.vue-app-mount.after') !!}
</body>

</html>

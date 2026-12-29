<x-admin::layouts.anonymous>
    @php
        $logo = request()->cookie('dark_mode')
            ? (core()->getConfigData('general.appearance.logo_dark') ?: core()->getConfigData('general.appearance.logo_light'))
            : core()->getConfigData('general.appearance.logo_light');
        $logo = $logo ?: core()->getConfigData('general.design.admin_logo.logo_image');
    @endphp

    <x-slot:title>
        @lang('admin::app.users.login.title')
    </x-slot>

    @push('styles')
        <style>
            .kl-login { min-height: 100vh; min-height: 100dvh; display: grid; grid-template-columns: minmax(0, 1fr) minmax(420px, .9fr); background: #f5f7fb; color: #14213d; }
            .kl-showcase { position: relative; display: grid; place-items: center; overflow: hidden; padding: clamp(32px, 5vw, 72px); background: radial-gradient(circle at 76% 20%, #144caa 0, transparent 34%), linear-gradient(145deg, #061747, #071137 62%, #0b286a); color: #fff; }
            .kl-showcase::before, .kl-showcase::after { content: ''; position: absolute; border: 1px solid rgba(255,255,255,.12); border-radius: 50%; pointer-events: none; }
            .kl-showcase::before { width: 620px; height: 620px; right: -260px; top: -220px; box-shadow: 0 0 0 88px rgba(255,255,255,.025), 0 0 0 176px rgba(255,255,255,.018); }
            .kl-showcase::after { width: 430px; height: 430px; left: -230px; bottom: -245px; box-shadow: 0 0 0 90px rgba(255,255,255,.025); }
            .kl-showcase-art { position: relative; z-index: 1; width: min(46vw, 360px); aspect-ratio: 1; border: 1px solid #ffffff2a; border-radius: 28%; transform: rotate(-18deg); box-shadow: 0 0 0 42px #ffffff09, 0 0 0 84px #ffffff06, 0 30px 80px #0004; }
            .kl-showcase-art::before { content: ''; position: absolute; inset: 24%; border: 24px solid #2c91ff; border-left-color: transparent; border-radius: 36%; transform: rotate(45deg); filter: drop-shadow(0 12px 28px #002f8e); }
            .kl-panel { display: grid; place-items: center; padding: 40px 28px; }
            .kl-content { width: min(100%, 420px); }
            .kl-logo { display: block; width: auto; max-width: min(100%, 230px); height: auto; max-height: 74px; object-fit: contain; object-position: left center; margin-bottom: 42px; }
            .kl-heading { font-size: 31px; font-weight: 700; letter-spacing: -.045em; line-height: 1.2; }
            .kl-subheading { margin: 9px 0 32px; color: #68758e; font-size: 14px; }
            .kl-form { display: grid; gap: 22px; }
            .kl-form label { display: block; margin-bottom: 8px; color: #263653; font-size: 13px; font-weight: 600; }
            .kl-form input { width: 100% !important; max-width: none !important; min-height: 48px; border: 1px solid #d9e1ed !important; border-radius: 11px !important; background: #fff !important; padding: 0 15px !important; color: #14213d !important; font-size: 14px !important; box-shadow: 0 1px 2px #0b1d3d08; }
            .kl-form input[type=password], .kl-form input.kl-password-visible { padding-right: 48px !important; }
            .kl-form input:focus { border-color: #1685ed !important; outline: 3px solid #1685ed25 !important; box-shadow: none !important; }
            .kl-password-wrap { position: relative; }
            .kl-password-wrap .kl-visibility { position: absolute; top: 36px; right: 10px; display: grid; place-items: center; width: 36px; height: 36px; border: 0; background: transparent; color: #66758c; cursor: pointer; }
            .kl-password-wrap .kl-visibility:focus-visible, .kl-forgot:focus-visible, .kl-submit:focus-visible { outline: 3px solid #1685ed55; outline-offset: 3px; }
            .kl-forgot { justify-self: end; margin-top: -12px; color: #086dbd; font-size: 13px; font-weight: 600; text-decoration: none; }
            .kl-forgot:hover { text-decoration: underline; }
            .kl-submit { display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; min-height: 50px; border-radius: 11px; background: #087cca; color: #fff; font-size: 14px; font-weight: 700; transition: background .15s ease, transform .15s ease; }
            .kl-submit:hover { background: #0667ab; transform: translateY(-1px); }
            .kl-submit svg { width: 17px; height: 17px; }
            .dark .kl-login { background: #0c1424; color: #f3f6fc; }
            .dark .kl-subheading { color: #a4b0c4; }
            .dark .kl-form label { color: #dce6f5; }
            .dark .kl-form input { background: #151f31 !important; border-color: #334158 !important; color: #f3f6fc !important; }
            .dark .kl-forgot { color: #67bfff; }
            .kl-login { grid-template-columns: minmax(0, 1fr) minmax(350px, .9fr); }
            .kl-showcase-art { width: min(38vw, 290px); }
            .kl-panel { padding: 32px 22px; }
            .kl-content { width: min(100%, 350px); }
            .kl-logo { max-width: min(100%, 185px); max-height: 60px; margin-bottom: 34px; }
            .kl-heading { font-size: 25px; }
            .kl-subheading { margin: 7px 0 25px; font-size: 12px; }
            .kl-form { gap: 18px; }
            .kl-form label { margin-bottom: 6px; font-size: 11px; }
            .kl-form input { min-height: 42px; border-radius: 9px !important; padding: 0 12px !important; font-size: 12px !important; }
            .kl-password-wrap .kl-visibility { top: 30px; }
            .kl-forgot { margin-top: -8px; font-size: 11px; }
            .kl-submit { min-height: 44px; border-radius: 9px; font-size: 12px; }
            @media (max-width: 850px) { .kl-login { grid-template-columns: 1fr; } .kl-showcase { display: none; } .kl-panel { min-height: 100dvh; padding: 32px 20px; } }
            @media (max-width: 420px) { .kl-heading { font-size: 24px; } .kl-logo { max-width: 180px; margin-bottom: 30px; } }
        </style>
    @endpush

    <main class="kl-login">
        <aside class="kl-showcase" aria-hidden="true">
            <div class="kl-showcase-art"></div>
        </aside>

        <section class="kl-panel" aria-label="Entrar no Kattus">
            <div class="kl-content">
                @if ($logo)
                    <img class="kl-logo" src="{{ Storage::disk('public')->url($logo) }}" alt="{{ config('app.name') }}" />
                @else
                    <img class="kl-logo" src="{{ vite()->asset('images/logo.svg') }}" alt="{{ config('app.name') }}" />
                @endif

                <h2 class="kl-heading">Bem-vindo de volta</h2>
                <p class="kl-subheading">Entre na sua conta para continuar.</p>

                {!! view_render_event('admin.sessions.login.form_controls.before') !!}

                <x-admin::form :action="in_array(request()->getHost(), ['localhost', '127.0.0.1'], true) ? url(route('admin.session.store', [], false)) : secure_url(route('admin.session.store', [], false))">
                    <div class="kl-form">
                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label class="required">
                                @lang('admin::app.users.login.email')
                            </x-admin::form.control-group.label>
                            <x-admin::form.control-group.control
                                type="email"
                                id="email"
                                name="email"
                                rules="required|email"
                                :label="trans('admin::app.users.login.email')"
                                :placeholder="trans('admin::app.users.login.email')"
                                autocomplete="username"
                            />
                            <x-admin::form.control-group.error control-name="email" />
                        </x-admin::form.control-group>

                        <div class="kl-password-wrap">
                            <x-admin::form.control-group>
                                <x-admin::form.control-group.label class="required">
                                    @lang('admin::app.users.login.password')
                                </x-admin::form.control-group.label>
                                <x-admin::form.control-group.control
                                    type="password"
                                    id="password"
                                    name="password"
                                    rules="required|min:6"
                                    :label="trans('admin::app.users.login.password')"
                                    :placeholder="trans('admin::app.users.login.password')"
                                    autocomplete="current-password"
                                />
                                <x-admin::form.control-group.error control-name="password" />
                            </x-admin::form.control-group>
                            <button class="kl-visibility icon-eye-hide" type="button" onclick="switchVisibility()" id="visibilityIcon" aria-label="Mostrar senha" aria-pressed="false"></button>
                        </div>

                        <a class="kl-forgot" href="{{ route('admin.forgot_password.create') }}">
                            @lang('admin::app.users.login.forget-password-link')
                        </a>
                        <button class="kl-submit" type="submit" aria-label="{{ trans('admin::app.users.login.submit-btn') }}">
                            @lang('admin::app.users.login.submit-btn')
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M3.5 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                    </div>
                </x-admin::form>

                {!! view_render_event('admin.sessions.login.form_controls.after') !!}
            </div>
        </section>
    </main>

    @push('scripts')
        <script>
            function switchVisibility() {
                const passwordField = document.getElementById('password');
                const visibilityIcon = document.getElementById('visibilityIcon');
                const visible = passwordField.type === 'password';
                passwordField.type = visible ? 'text' : 'password';
                passwordField.classList.toggle('kl-password-visible', visible);
                visibilityIcon.classList.toggle('icon-eye', visible);
                visibilityIcon.classList.toggle('icon-eye-hide', !visible);
                visibilityIcon.setAttribute('aria-label', visible ? 'Ocultar senha' : 'Mostrar senha');
                visibilityIcon.setAttribute('aria-pressed', String(visible));
            }
        </script>
    @endpush
</x-admin::layouts.anonymous>

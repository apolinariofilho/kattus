<x-admin::layouts>
    <x-slot:title>Personalização do sistema</x-slot>

    <x-admin::breadcrumbs name="configuration" />

    <form method="POST" action="{{ route('admin.configuration.appearance.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-gray-800 dark:text-white">Personalização do sistema</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Ajuste as cores da interface e os logos exibidos no CRM.</p>
            </div>
            <div class="flex gap-2">
                <button class="transparent-button" type="submit" name="restore_defaults" value="1">Restaurar cores</button>
                <button class="primary-button" type="submit">Salvar alterações</button>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700 dark:border-red-900 dark:bg-red-950/30 dark:text-red-300">
                <p class="font-semibold">Confira os campos abaixo:</p>
                <ul class="mt-1 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="grid gap-5 xl:grid-cols-2">
            <section class="box-shadow rounded-lg bg-white p-5 dark:bg-gray-900">
                <div class="mb-5">
                    <h2 class="font-semibold text-gray-800 dark:text-white">Cores da interface</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Defina a identidade da aba, os botões e os fundos dos dois temas.</p>
                </div>

                <label class="mb-4 grid gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                    Nome do sistema na aba do navegador
                    <input class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-gray-800 dark:border-gray-800 dark:bg-gray-950 dark:text-white" name="system_name" maxlength="60" required value="{{ old('system_name', $systemName) }}" placeholder="Kattus">
                </label>

                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="grid gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Cor principal
                        <span class="flex items-center gap-3 rounded-lg border border-gray-200 p-2 dark:border-gray-800">
                            <input class="h-10 w-12 cursor-pointer rounded border-0 bg-transparent p-0" type="color" name="primary_color" value="{{ old('primary_color', $primaryColor) }}" aria-label="Cor principal">
                            <span class="font-mono text-xs text-gray-500">{{ old('primary_color', $primaryColor) }}</span>
                        </span>
                        <span class="text-xs font-normal text-gray-500">Botões principais e navegação selecionada.</span>
                    </label>
                    <label class="grid gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Cor de destaque
                        <span class="flex items-center gap-3 rounded-lg border border-gray-200 p-2 dark:border-gray-800">
                            <input class="h-10 w-12 cursor-pointer rounded border-0 bg-transparent p-0" type="color" name="accent_color" value="{{ old('accent_color', $accentColor) }}" aria-label="Cor de destaque">
                            <span class="font-mono text-xs text-gray-500">{{ old('accent_color', $accentColor) }}</span>
                        </span>
                        <span class="text-xs font-normal text-gray-500">Links, ícones e pequenos realces.</span>
                    </label>
                </div>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    @foreach ([['light_background', 'Fundo do tema claro', $lightBackground], ['dark_background', 'Fundo do tema escuro', $darkBackground]] as [$field, $label, $value])
                        <label class="grid gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ $label }}
                            <span class="flex items-center gap-3 rounded-lg border border-gray-200 p-2 dark:border-gray-800">
                                <input class="h-10 w-12 cursor-pointer rounded border-0 bg-transparent p-0" type="color" name="{{ $field }}" value="{{ old($field, $value) }}" aria-label="{{ $label }}">
                                <span class="font-mono text-xs text-gray-500">{{ old($field, $value) }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                @foreach (['Barra superior' => [['topbar_light', 'Tema claro', $topbarLight], ['topbar_dark', 'Tema escuro', $topbarDark]], 'Barra lateral' => [['sidebar_light', 'Tema claro', $sidebarLight], ['sidebar_dark', 'Tema escuro', $sidebarDark]]] as $section => $colors)
                    <h3 class="mt-6 font-semibold text-gray-800 dark:text-white">{{ $section }}</h3>
                    <div class="mt-3 grid gap-4 sm:grid-cols-2">
                        @foreach ($colors as [$field, $label, $value])
                            <label class="grid gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">{{ $label }}
                                <span class="flex items-center gap-3 rounded-lg border border-gray-200 p-2 dark:border-gray-800"><input class="h-10 w-12 cursor-pointer" type="color" name="{{ $field }}" value="{{ old($field, $value) }}"><span class="font-mono text-xs text-gray-500">{{ old($field, $value) }}</span></span>
                            </label>
                        @endforeach
                    </div>
                @endforeach

                <div class="mt-5 rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-800 dark:bg-gray-950">
                    <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-gray-500">Prévia</p>
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="rounded-md px-3 py-2 text-sm font-semibold text-white" data-preview-primary style="background-color: {{ old('primary_color', $primaryColor) }}">Botão principal</span>
                        <span class="rounded-full border px-3 py-1 text-sm font-medium" data-preview-accent style="border-color: {{ old('accent_color', $accentColor) }}; color: {{ old('accent_color', $accentColor) }}">Destaque</span>
                    </div>
                </div>
            </section>

            <section class="box-shadow rounded-lg bg-white p-5 dark:bg-gray-900">
                <div class="mb-5">
                    <h2 class="font-semibold text-gray-800 dark:text-white">Logo e ícone</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Envie arquivos PNG, JPG, WEBP ou SVG. Logos claros e escuros são usados conforme o tema.</p>
                </div>

                <div class="grid gap-4">
                    @foreach ([['logo_light', 'Logo para tema claro', $lightLogo], ['logo_dark', 'Logo para tema escuro', $darkLogo], ['favicon', 'Ícone do navegador (favicon)', $favicon]] as [$field, $label, $preview])
                        <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-800">
                            <label class="mb-3 block text-sm font-medium text-gray-700 dark:text-gray-300" for="{{ $field }}">{{ $label }}</label>
                            <div class="flex flex-wrap items-center gap-4">
                                <div class="flex h-16 min-w-24 max-w-48 items-center justify-center rounded-md bg-gray-100 px-3 dark:bg-gray-800">
                                    @if ($preview)
                                        <img class="max-h-12 max-w-40 object-contain" src="{{ $preview }}" alt="Prévia: {{ $label }}" data-logo-preview="{{ $field }}">
                                    @else
                                        <span class="text-xs text-gray-500">Padrão do sistema</span>
                                    @endif
                                </div>
                                <div class="min-w-48 flex-1">
                                    <input class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-md file:border-0 file:bg-gray-100 file:px-3 file:py-2 file:font-medium dark:text-gray-300 dark:file:bg-gray-800" id="{{ $field }}" name="{{ $field }}" type="file" accept=".png,.jpg,.jpeg,.webp,.svg{{ $field === 'favicon' ? ',.ico' : '' }}">
                                    <p class="mt-2 text-xs text-gray-500">Até {{ $field === 'favicon' ? '2 MB' : '5 MB' }}. Deixe vazio para manter o arquivo atual.</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </form>

    @push('scripts')
        <script>
            document.querySelectorAll('input[type="color"]').forEach((input) => {
                const label = input.closest('label');
                const value = label?.querySelector('.font-mono');
                    input.addEventListener('input', () => {
                        if (value) value.textContent = input.value.toUpperCase();
                        if (input.name === 'primary_color') document.querySelector('[data-preview-primary]')?.style.setProperty('background-color', input.value);
                        if (input.name === 'accent_color') {
                            document.querySelector('[data-preview-accent]')?.style.setProperty('color', input.value);
                            document.querySelector('[data-preview-accent]')?.style.setProperty('border-color', input.value);
                        }
                    });
            });

            document.querySelectorAll('input[type="file"][data-logo-preview], input[type="file"]#logo_light, input[type="file"]#logo_dark, input[type="file"]#favicon').forEach((input) => {
                input.addEventListener('change', () => {
                    const file = input.files?.[0];
                    if (!file) return;
                    let preview = document.querySelector(`[data-logo-preview="${input.name}"]`);
                    if (!preview) {
                        const box = input.closest('.rounded-lg.border')?.querySelector('.h-16');
                        if (!box) return;
                        box.innerHTML = '';
                        preview = document.createElement('img');
                        preview.className = 'max-h-12 max-w-40 object-contain';
                        preview.alt = 'Prévia: ' + input.name;
                        preview.dataset.logoPreview = input.name;
                        box.appendChild(preview);
                    }
                    preview.src = URL.createObjectURL(file);
                });
            });
        </script>
    @endpush
</x-admin::layouts>

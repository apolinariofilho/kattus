<x-admin::layouts>
    <!-- Title of the page. -->
    <x-slot:title>
        @lang('admin::app.settings.title')
    </x-slot>

    <x-admin::breadcrumbs name="settings" />

    <!-- Heading of the page -->
    <div class="mb-7 flex items-center justify-between">
        <p class="py-3 text-xl font-bold text-gray-800 dark:text-white">
            @lang('admin::app.settings.title')
        </p>
    </div>

    <!-- Page Content -->
    <div class="grid gap-y-8">
        @foreach (menu()->getAdminMenuByKey('settings')->getChildren() as $setting)
            <div>
                <div class="grid gap-1">
                    <!-- Title of the Main Card -->
                    <p class="font-semibold text-gray-600 dark:text-gray-300">
                        {{ $setting->getName() }}
                    </p>

                    <!-- Info of the Main Card -->
                    <p class="text-gray-600 dark:text-gray-300">
                        {{ $setting->getInfo() }}
                    </p>
                </div>
            
                <div class="box-shadow max-1580:grid-cols-3 mt-2 grid grid-cols-4 flex-wrap justify-between gap-12 rounded bg-white p-4 dark:bg-gray-900 max-xl:grid-cols-2 max-sm:grid-cols-1">
                    <!-- Menus cards -->
                    @foreach ($setting->getChildren() as $key => $child)
                        <a 
                            class="flex max-w-[360px] items-center gap-2 rounded-lg p-2 transition-all hover:bg-gray-100 dark:hover:bg-gray-950"
                            href="{{ $child->getUrl() }}"
                        >
                            @if ($icon = $child->getIcon())
                                <div class="rounded-lg bg-gray-100 p-3 dark:bg-gray-800">
                                    <i class="{{ $child->getIcon() }} text-3xl "></i>
                                </div>
                            @endif

                            <div class="grid">
                                <p class="mb-1.5 text-base font-semibold text-gray-800 dark:text-white">
                                    {{ $child->getName() }}
                                </p>
                                
                                <p class="text-xs text-gray-600 dark:text-gray-300">
                                    {{ $child->getInfo() }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
        @if (bouncer()->hasPermission('settings'))
            <div>
                <div class="grid gap-1">
                    <p class="font-semibold text-gray-600 dark:text-gray-300">Integrações</p>
                    <p class="text-gray-600 dark:text-gray-300">Gerencie as conexões do CRM com outros serviços.</p>
                </div>
                <div class="box-shadow max-1580:grid-cols-3 mt-2 grid grid-cols-4 flex-wrap justify-between gap-12 rounded bg-white p-4 dark:bg-gray-900 max-xl:grid-cols-2 max-sm:grid-cols-1">
                    <a class="flex max-w-[360px] items-center gap-2 rounded-lg p-2 transition-all hover:bg-gray-100 dark:hover:bg-gray-950" href="{{ route('admin.settings.evolution') }}">
                        <div class="rounded-lg bg-gray-100 p-3 dark:bg-gray-800">
                            <svg class="h-7 w-7 text-gray-600 dark:text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="6" r="2.5"/><circle cx="18" cy="18" r="2.5"/><path d="m8.2 10.8 7.5-3.6M8.2 13.2l7.5 3.6"/></svg>
                        </div>
                        <div class="grid">
                            <p class="mb-1.5 text-base font-semibold text-gray-800 dark:text-white">Evolution API</p>
                            <p class="text-xs text-gray-600 dark:text-gray-300">Configure a API Key Global e a Server URL.</p>
                        </div>
                    </a>
                    <a class="flex max-w-[360px] items-center gap-2 rounded-lg p-2 transition-all hover:bg-gray-100 dark:hover:bg-gray-950" href="{{ route('admin.settings.evolution.connections') }}">
                        <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-lg bg-gray-200 dark:bg-gray-800">
                            <svg class="h-7 w-7 text-gray-600 dark:text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m10 13 4-4m-6 7-1 1a4 4 0 0 1-6-6l4-4a4 4 0 0 1 6 0m2 2 1-1a4 4 0 0 1 6 6l-4 4a4 4 0 0 1-6 0" transform="translate(1 -1)"/></svg>
                        </div>
                        <div>
                            <p class="mb-1.5 text-base font-semibold text-gray-800 dark:text-white">Conexões WhatsApp</p>
                            <p class="text-xs text-gray-500 dark:text-gray-300">Criar canais, escanear QR e definir atendentes.</p>
                        </div>
                    </a>
                </div>
            </div>
        @endif
    </div>
</x-admin::layouts>




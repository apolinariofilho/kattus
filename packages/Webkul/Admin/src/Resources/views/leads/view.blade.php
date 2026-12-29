<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.leads.view.title', ['title' => $lead->title])
    </x-slot>

    <!-- Content -->
    <div class="relative flex gap-4">
        <!-- Left Panel -->
        {!! view_render_event('admin.leads.view.left.before', ['lead' => $lead]) !!}

        <div class="sticky top-[73px] flex min-w-[394px] max-w-[394px] flex-col self-start rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <!-- Lead Information -->
            <div class="flex w-full flex-col gap-2 border-b border-gray-200 p-4 dark:border-gray-800">
                <!-- Breadcrums -->
                <div class="flex items-center justify-between">
                    <x-admin::breadcrumbs
                        name="leads.view"
                        :entity="$lead"
                    />
                </div>

                <!-- Tags -->
                {!! view_render_event('admin.leads.view.tags.before', ['lead' => $lead]) !!}

                <div class="mb-2">
                    @if (($days = $lead->rotten_days) > 0)
                        @php
                            $lead->tags->prepend([
                                'name'  => '<span class="icon-rotten text-base"></span>' . trans('admin::app.leads.view.rotten-days', ['days' => $days]),
                                'color' => '#FEE2E2'
                            ]);
                        @endphp
                    @endif

                    <x-admin::tags
                        :attach-endpoint="route('admin.leads.tags.attach', $lead->id)"
                        :detach-endpoint="route('admin.leads.tags.detach', $lead->id)"
                        :added-tags="$lead->tags"
                    />
                </div>

                {!! view_render_event('admin.leads.view.tags.after', ['lead' => $lead]) !!}

                <!-- Title -->
                <h3 class="text-lg font-bold dark:text-white">
                    {{ $lead->title }}
                </h1>

                <!-- Activity Actions -->
                <div class="flex flex-wrap gap-2">
                    @if ($lead->person)
                        @php
                            $whatsappActionLink = \Illuminate\Support\Facades\DB::table('evolution_contact_links as contact')
                                ->join('evolution_instances as instance', 'instance.instance_name', '=', 'contact.instance_name')
                                ->join('evolution_instance_users as access', 'access.instance_id', '=', 'instance.id')
                                ->where('contact.person_id', $lead->person->id)
                                ->where('access.user_id', auth()->id())
                                ->where('instance.is_active', true)
                                ->select('contact.instance_name', 'contact.remote_jid')
                                ->first();
                            $whatsappActionPhone = collect($lead->person->contact_numbers ?? [])
                                ->pluck('value')
                                ->map(fn ($value) => preg_replace('/\D+/', '', (string) $value))
                                ->first(fn ($value) => strlen($value) >= 8);
                        @endphp
                        @if ($whatsappActionLink || $whatsappActionPhone)
                            <a
                                href="{{ route('admin.mail.index', ['route' => 'inbox', 'channel' => 'all', 'selected' => $whatsappActionLink ? 'whatsapp|'.$whatsappActionLink->instance_name.'|'.$whatsappActionLink->remote_jid : null, 'phone' => $whatsappActionLink ? null : $whatsappActionPhone, 'person' => $whatsappActionLink ? null : $lead->person->id]) }}"
                                class="inline-flex h-[75px] w-[84px] flex-col items-center justify-center gap-1 rounded-lg bg-green-100 text-sm text-green-800 transition hover:bg-green-200 dark:bg-green-950 dark:text-green-200 dark:hover:bg-green-900"
                                title="Abrir WhatsApp no Inbox"
                                aria-label="WhatsApp"
                            >
                                <svg class="h-6 w-6" viewBox="0 0 24 24" role="img" aria-hidden="true"><circle cx="12" cy="12" r="11" fill="#25D366"/><path d="M6.5 18l1-3A7 7 0 1 1 10 18l-3.5 0Z" fill="none" stroke="white" stroke-width="1.4" stroke-linejoin="round"/><path d="M9 8.5c.3 2.5 2 4.3 4.6 5.3l1.2-1.2 1.4.8c-.3 1.4-1.5 2.1-2.5 1.9-3.4-.8-5.4-3-6-5.7-.2-1 .4-2 1.7-2.2l.9 1.5L9 8.5Z" fill="white"/></svg>
                                WhatsApp
                            </a>
                        @endif
                    @endif

                    @if (bouncer()->hasPermission('activities.create'))
                        <!-- File Activity Action -->
                        <x-admin::activities.actions.file
                            :entity="$lead"
                            entity-control-name="lead_id"
                        />

                        <!-- Note Activity Action -->
                        <x-admin::activities.actions.note
                            :entity="$lead"
                            entity-control-name="lead_id"
                        />

                        <!-- Activity Action -->
                        <x-admin::activities.actions.activity
                            :entity="$lead"
                            entity-control-name="lead_id"
                        />
                    @endif
                </div>
            </div>
            
            <!-- Lead Attributes -->
            @include ('admin::leads.view.attributes')

            <!-- Contact Person -->
            @include ('admin::leads.view.person')
        </div>

        {!! view_render_event('admin.leads.view.left.after', ['lead' => $lead]) !!}

        {!! view_render_event('admin.leads.view.right.before', ['lead' => $lead]) !!}
        
        <!-- Right Panel -->
        <div class="flex w-full flex-col gap-4 rounded-lg">
            <!-- Stages Navigation -->
            @include ('admin::leads.view.stages')

            <!-- Activities -->
            {!! view_render_event('admin.leads.view.activities.before', ['lead' => $lead]) !!}

            <x-admin::activities
                :endpoint="route('admin.leads.activities.index', $lead->id)"
                :email-detach-endpoint="route('admin.leads.emails.detach', $lead->id)"
                :extra-types="[
                    ['name' => 'description', 'label' => trans('admin::app.leads.view.tabs.description')],
                    ['name' => 'products', 'label' => trans('admin::app.leads.view.tabs.products')],
                    ['name' => 'quotes', 'label' => trans('admin::app.leads.view.tabs.quotes')],
                ]"
            >
                <!-- Products -->
                <x-slot:products>
                    @include ('admin::leads.view.products')
                </x-slot>

                <!-- Quotes -->
                <x-slot:quotes>
                    @include ('admin::leads.view.quotes')
                </x-slot>

                <!-- Description -->
                <x-slot:description>
                    <div class="p-4 dark:text-white">
                        {{ $lead->description }}
                    </div>
                </x-slot>
            </x-admin::activities>

            {!! view_render_event('admin.leads.view.activities.after', ['lead' => $lead]) !!}
        </div>

        {!! view_render_event('admin.leads.view.right.after', ['lead' => $lead]) !!}
    </div>    
</x-admin::layouts>

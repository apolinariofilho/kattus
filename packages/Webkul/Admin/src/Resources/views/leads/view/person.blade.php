{!! view_render_event('admin.leads.view.person.before', ['lead' => $lead]) !!}

@if ($lead?->person)
    @php
        $whatsappLink = \Illuminate\Support\Facades\DB::table('evolution_contact_links as contact')
            ->join('evolution_instances as instance', 'instance.instance_name', '=', 'contact.instance_name')
            ->join('evolution_instance_users as access', 'access.instance_id', '=', 'instance.id')
            ->where('contact.person_id', $lead->person->id)
            ->where('access.user_id', auth()->id())
            ->where('instance.is_active', true)
            ->select('contact.instance_name', 'contact.remote_jid')
            ->first();
        $whatsappAvatar = null;
        $whatsappPhone = collect($lead->person->contact_numbers ?? [])
            ->pluck('value')
            ->map(fn ($value) => preg_replace('/\D+/', '', (string) $value))
            ->first(fn ($value) => strlen($value) >= 8);
        if ($whatsappLink) {
            $profile = app(\Webkul\Admin\Http\Controllers\Settings\EvolutionSettingsController::class)
                ->participantProfiles($whatsappLink->instance_name, [['id' => $whatsappLink->remote_jid, 'phoneNumber' => $whatsappLink->remote_jid]]);
            $whatsappAvatar = $profile[0]['picture_url'] ?? null;
        }
    @endphp
    <div class="flex w-full flex-col gap-4 border-b border-gray-200 p-4 dark:border-gray-800">
        <h4 class="flex items-center justify-between font-semibold dark:text-white">
            @lang('admin::app.leads.view.persons.title')

            @if (bouncer()->hasPermission('contacts.persons.edit'))
                <a
                    href="{{ route('admin.contacts.persons.edit', $lead->person->id) }}"
                    class="icon-edit rounded-md p-1 text-2xl transition-all hover:bg-gray-100 dark:hover:bg-gray-950"
                    target="_blank"
                ></a>
            @endif
        </h4>

        <div class="flex gap-2">
            @if ($whatsappAvatar)
                <img src="{{ $whatsappAvatar }}" alt="Foto de {{ $lead->person->name }}" class="h-9 w-9 shrink-0 rounded-full object-cover" referrerpolicy="no-referrer">
            @else
                <x-admin::avatar :name="$lead->person->name" />
            @endif

            <!-- Person Details -->
            <div class="flex flex-col gap-1">
                <a
                    href="{{ route('admin.contacts.persons.view', $lead->person->id) }}"
                    class="font-semibold text-brandColor"
                    target="_blank"
                >
                    {{ $lead->person->name }}
                </a>

                @if ($whatsappLink || $whatsappPhone)
                    <a href="{{ $whatsappLink
                        ? route('admin.mail.index', ['route' => 'inbox', 'channel' => 'all', 'selected' => 'whatsapp|'.$whatsappLink->instance_name.'|'.$whatsappLink->remote_jid])
                        : 'https://wa.me/'.$whatsappPhone }}"
                        class="inline-flex w-fit items-center gap-1.5 rounded-full border border-green-200 px-2 py-1 text-xs font-medium text-green-700 hover:bg-green-50 dark:border-green-900 dark:text-green-400 dark:hover:bg-green-950"
                        title="Abrir conversa com {{ $lead->person->name }} no {{ $whatsappLink ? 'Inbox' : 'WhatsApp' }}" aria-label="Abrir conversa no WhatsApp" {{ $whatsappLink ? '' : 'target=_blank rel=noopener' }}>
                        <svg class="h-4 w-4" viewBox="0 0 24 24" role="img" aria-hidden="true"><circle cx="12" cy="12" r="11" fill="#25D366"/><path d="M6.5 18l1-3A7 7 0 1 1 10 18l-3.5 0Z" fill="none" stroke="white" stroke-width="1.4" stroke-linejoin="round"/><path d="M9 8.5c.3 2.5 2 4.3 4.6 5.3l1.2-1.2 1.4.8c-.3 1.4-1.5 2.1-2.5 1.9-3.4-.8-5.4-3-6-5.7-.2-1 .4-2 1.7-2.2l.9 1.5L9 8.5Z" fill="white"/></svg>
                        Abrir conversa
                    </a>
                @endif

                @if ($lead->person->job_title)
                    <span class="dark:text-white">
                        @if ($lead->person->organization)
                            @lang('admin::app.leads.view.persons.job-title', [
                                'job_title'    => $lead->person->job_title,
                                'organization' => $lead->person->organization->name
                            ])
                        @else
                            {{ $lead->person->job_title }}
                        @endif
                    </span>
                @endif
            
                @foreach ($lead->person->emails as $email)
                    <div class="flex gap-1">
                        <a 
                            class="text-brandColor"
                            href="mailto:{{ $email['value'] }}"
                        >
                            {{ $email['value'] }}
                        </a>

                        <span class="text-gray-500 dark:text-gray-300">
                            ({{ $email['label'] }})
                        </span>
                    </div>
                @endforeach
            
                @foreach ($lead->person->contact_numbers as $contactNumber)
                    <div class="flex gap-1">
                        <a  
                            class="text-brandColor"
                            href="callto:{{ $contactNumber['value'] }}"
                        >
                            {{ $contactNumber['value'] }}
                        </a>

                        <span class="text-gray-500 dark:text-gray-300">
                            ({{ $contactNumber['label'] }})
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif
{!! view_render_event('admin.leads.view.person.after', ['lead' => $lead]) !!}

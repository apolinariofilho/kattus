<?php

namespace Webkul\Admin\Http\Controllers\Mail;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Webkul\Admin\DataGrids\Mail\EmailDataGrid;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Admin\Http\Requests\MassDestroyRequest;
use Webkul\Admin\Http\Requests\MassUpdateRequest;
use Webkul\Admin\Http\Resources\EmailResource;
use Webkul\Email\Mails\Email;
use Webkul\Email\Repositories\AttachmentRepository;
use Webkul\Email\Repositories\EmailRepository;
use Webkul\Lead\Repositories\LeadRepository;

class EmailController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(
        protected LeadRepository $leadRepository,
        protected EmailRepository $emailRepository,
        protected AttachmentRepository $attachmentRepository
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(): View|JsonResponse|RedirectResponse
    {
        if (! request('route')) {
            return redirect()->route('admin.mail.index', ['route' => 'inbox']);
        }

        if (! bouncer()->hasPermission('mail.'.request('route'))) {
            abort(401, 'This action is unauthorized');
        }

        if (request('route') === 'inbox' && ! request()->ajax() && ! request('list')) {
            $channel = 'all';
            return $this->conversationInbox($channel);
        }

        switch (request('route')) {
            case 'compose':
                return view('admin::mail.compose');

            default:
                if (request()->ajax()) {
                    return datagrid(EmailDataGrid::class)->process();
                }

                return view('admin::mail.index');
        }
    }

    private function conversationInbox(string $channel): View
    {
        $search = mb_substr(trim((string) request('q')), 0, 150);
        $filter = in_array(request('filter'), ['unread', 'read'], true) ? request('filter') : 'all';
        $model = \Webkul\Email\Models\EmailProxy::modelClass();
        $base = $model::query()->whereNull('parent_id')->where('folders', 'like', '%"inbox"%');
        $unread = (clone $base)->where('is_read', false)->count();
        $emailTotal = (clone $base)->count();
        $emailItems = collect();
        if ($channel !== 'whatsapp') {
            $query = clone $base;
            if ($filter !== 'all') $query->where('is_read', $filter === 'read');
            if ($search !== '') $query->where(function ($q) use ($search) { $q->where('name', 'like', '%'.$search.'%')->orWhere('subject', 'like', '%'.$search.'%')->orWhere('reply', 'like', '%'.$search.'%'); });
            $emailItems = $query->with('emails')->orderByDesc('created_at')->orderByDesc('id')->limit(250)->get()->map(function ($email) {
                return (object) ['key' => 'email|'.$email->id, 'type' => 'email', 'email' => $email, 'name' => $email->name ?: 'Contato', 'subject' => $email->subject ?: '(Sem assunto)', 'preview' => strip_tags($email->reply ?? ''), 'sent_at' => $email->created_at, 'is_read' => (bool) $email->is_read];
            });
        }

        $waItems = collect();
        $waGroups = collect();
        $waTotal = 0;
        $groupTotal = 0;
        $individualTotal = 0;
        $thread = collect();
        $latestMessageId = '';
        $latestRowId = 0;
        $latestIncomingId = 0;
        if ($channel !== 'email') {
            app(\Webkul\Admin\Http\Controllers\Settings\EvolutionSettingsController::class)->syncWhatsappInbox();
            $instanceIds = DB::table('evolution_instance_users')->where('user_id', auth()->id())->pluck('instance_id');
            $instances = DB::table('evolution_instances')->where('is_active', true)->whereIn('id', $instanceIds)->pluck('instance_name');
            $groupEnabledInstances = DB::table('evolution_instances')->whereIn('instance_name', $instances)->where('include_groups', true)->pluck('instance_name')->flip();
            $waRows = DB::table('evolution_messages')->whereIn('instance_name', $instances)->orderByDesc('sent_at')->limit(1000)->get(['id', 'message_id', 'instance_name', 'remote_jid', 'contact_name', 'body', 'from_me', 'sent_at'])->reject(fn ($row) => str_ends_with((string) $row->remote_jid, '@g.us') && !isset($groupEnabledInstances[$row->instance_name]));
            $latestMessageId = $waRows->first()->message_id ?? '';
            $latestRowId = (int) ($waRows->max('id') ?? 0);
            $latestIncomingId = (int) ($waRows->where('from_me', false)->max('id') ?? 0);
            $groups = $waRows->groupBy(fn ($row) => $row->instance_name.'|'.$row->remote_jid);
            if ($search !== '') $groups = $groups->filter(function ($rows) use ($search) { $last = $rows->first(); return str_contains(mb_strtolower(($last->contact_name ?? '').' '.$last->instance_name.' '.$last->remote_jid.' '.$last->body), mb_strtolower($search)); });
            // Project small metadata only; keep media/base64 out of the list.
            $previewMeta = DB::table('evolution_messages')
                ->whereIn('id', $groups->map(fn ($rows) => $rows->first()->id)->values())
                ->select('id')
                ->selectRaw("JSON_UNQUOTE(JSON_EXTRACT(payload, '$.messageType')) as media_type")
                ->selectRaw("JSON_UNQUOTE(JSON_EXTRACT(payload, '$.status')) as delivery_status")
                ->selectRaw("COALESCE(JSON_EXTRACT(payload, '$.message.audioMessage.seconds'), JSON_EXTRACT(payload, '$.message.ephemeralMessage.message.audioMessage.seconds')) as audio_seconds")
                ->selectRaw("JSON_KEYS(JSON_EXTRACT(payload, '$.message')) as message_keys")
                ->get()->keyBy('id');
            $groups->each(function ($rows) use ($previewMeta) {
                $last = $rows->first();
                $meta = $previewMeta->get($last->id);
                $keys = json_decode($meta->message_keys ?? '[]', true) ?: [];
                $last->list_preview = \Webkul\Admin\Support\ConversationPreview::make((string) $last->body, (bool) $last->from_me, [
                    'type' => $meta->media_type ?? (collect($keys)->first(fn ($key) => in_array($key, ['audioMessage', 'imageMessage', 'videoMessage', 'documentMessage', 'stickerMessage', 'contactMessage', 'contactsArrayMessage', 'locationMessage'])) ?? ''),
                    'seconds' => $meta->audio_seconds ?? null,
                    'status' => $meta->delivery_status ?? null,
                ]);
            });
            $waTotal = $groups->count();
            $groupNames = app(\Webkul\Admin\Http\Controllers\Settings\EvolutionSettingsController::class)->groupMetadata($groupEnabledInstances->keys()->all());
            $individualGroups = $groups->filter(fn ($rows) => !str_ends_with((string) $rows->first()->remote_jid, '@g.us'));
            $evolution = app(\Webkul\Admin\Http\Controllers\Settings\EvolutionSettingsController::class);
            $individualProfiles = [];
            foreach ($individualGroups->take(40) as $rows) {
                $last = $rows->first();
                $profile = $evolution->participantProfiles($last->instance_name, [['id' => $last->remote_jid, 'phoneNumber' => $last->remote_jid]], [$last->remote_jid => $last->contact_name])[0] ?? [];
                $individualProfiles[$last->instance_name.'|'.$last->remote_jid] = $profile['picture_url'] ?? null;
            }
            $linkedPeople = DB::table('evolution_contact_links as link')
                ->join('persons as person', 'person.id', '=', 'link.person_id')
                ->whereIn('link.instance_name', $instances)
                ->select('link.instance_name', 'link.remote_jid', 'person.name')
                ->get()
                ->keyBy(fn ($person) => $person->instance_name.'|'.$person->remote_jid);
            $waItems = $individualGroups->map(function ($rows, $key) use ($individualProfiles, $linkedPeople) {
                $last = $rows->first();
                $stableName = $linkedPeople->get($key)?->name
                    ?: $rows->first(fn ($message) => ! $message->from_me && filled($message->contact_name))?->contact_name
                    ?: $rows->first(fn ($message) => filled($message->contact_name))?->contact_name
                    ?: $last->remote_jid;
                return (object) ['key' => 'whatsapp|'.$key, 'type' => 'whatsapp', 'is_group' => false, 'instance_name' => $last->instance_name, 'remote_jid' => $last->remote_jid, 'name' => $stableName, 'picture_url' => $individualProfiles[$key] ?? null, 'subject' => $last->instance_name, 'preview' => $last->body ?: 'Mensagem sem texto', 'sent_at' => $last->sent_at, 'list_preview' => $last->list_preview, 'is_read' => true];
            })->values();
            $waGroups = $groups->filter(fn ($rows) => str_ends_with((string) $rows->first()->remote_jid, '@g.us'))->map(function ($rows, $key) use ($groupNames) {
                $last = $rows->first();
                $metadata = $groupNames[$last->remote_jid] ?? [];
                return (object) ['key' => 'whatsapp|'.$key, 'type' => 'whatsapp', 'is_group' => true, 'instance_name' => $last->instance_name, 'remote_jid' => $last->remote_jid, 'name' => $metadata['subject'] ?? 'Grupo WhatsApp', 'picture_url' => $metadata['picture_url'] ?? null, 'participants' => $metadata['participants'] ?? [], 'subject' => $last->instance_name, 'preview' => ($last->contact_name ? $last->contact_name.': ' : '').($last->body ?: 'Mensagem sem texto'), 'sent_at' => $last->sent_at, 'list_preview' => $last->list_preview, 'is_read' => true];
            })->values();
            $groupTotal = $waGroups->count();
            $individualTotal = $waItems->count();
            $waItems = $waItems->concat($waGroups);
        } else {
            $instanceIds = DB::table('evolution_instance_users')->where('user_id', auth()->id())->pluck('instance_id');
            $instances = DB::table('evolution_instances')->where('is_active', true)->whereIn('id', $instanceIds)->pluck('instance_name');
            $groupEnabledInstances = DB::table('evolution_instances')->whereIn('instance_name', $instances)->where('include_groups', true)->pluck('instance_name')->flip();
            $allWaRows = DB::table('evolution_messages')->whereIn('instance_name', $instances)->orderByDesc('sent_at')->limit(1000)->get(['id', 'message_id', 'instance_name', 'remote_jid', 'contact_name', 'body', 'from_me', 'sent_at'])->reject(fn ($row) => str_ends_with((string) $row->remote_jid, '@g.us') && !isset($groupEnabledInstances[$row->instance_name]));
            $waGroups = $allWaRows->groupBy(fn ($row) => $row->instance_name.'|'.$row->remote_jid);
            $groupTotal = $waGroups->filter(fn ($rows) => str_ends_with((string) $rows->first()->remote_jid, '@g.us'))->count();
            $individualTotal = $waGroups->count() - $groupTotal;
            $waTotal = $waGroups->count();
        }

        $messages = $emailItems->concat($waItems)->sortByDesc(fn ($item) => $item->sent_at ? \Carbon\Carbon::parse($item->sent_at)->getTimestamp() : 0)->values();
        $assignments = DB::table('evolution_conversation_assignments')->whereIn('instance_name', $instances)->get()->keyBy(fn ($row) => $row->instance_name.'|'.$row->remote_jid);
        $messages->each(function ($item) use ($assignments) {
            $item->assigned_user_id = $item->type === 'whatsapp' ? ($assignments->get($item->instance_name.'|'.$item->remote_jid)->assigned_user_id ?? null) : null;
            $item->closed_at = $item->type === 'whatsapp' ? ($assignments->get($item->instance_name.'|'.$item->remote_jid)->closed_at ?? null) : null;
        });
        $active = $messages->filter(fn ($item) => ! $item->closed_at);
        $scopeCounts = ['mine' => $active->filter(fn ($item) => $item->type === 'whatsapp' && (int) $item->assigned_user_id === (int) auth()->id())->count(), 'unassigned' => $active->filter(fn ($item) => $item->type === 'whatsapp' && ! $item->assigned_user_id)->count(), 'all' => $active->count(), 'archived' => $messages->filter(fn ($item) => $item->type === 'whatsapp' && $item->closed_at)->count()];
        $scope = in_array(request('scope'), ['mine', 'unassigned', 'all', 'archived'], true) ? request('scope') : 'all';
        if ($scope === 'archived') $messages = $messages->filter(fn ($item) => $item->type === 'whatsapp' && $item->closed_at)->values();
        else $messages = $active->values();
        if ($scope === 'mine') $messages = $messages->filter(fn ($item) => $item->type === 'whatsapp' && (int) $item->assigned_user_id === (int) auth()->id())->values();
        if ($scope === 'unassigned') $messages = $messages->filter(fn ($item) => $item->type === 'whatsapp' && ! $item->assigned_user_id)->values();
        $total = $messages->count();
        $selectedKey = request('selected');
        if (!$selectedKey && request('message')) $selectedKey = 'email|'.request('message');
        if (!$selectedKey && request('chat')) $selectedKey = 'whatsapp|'.request('chat');
        $assigneeUsers = collect();
        $contact = null;
        $crmLead = null;
        $contactPhone = '';
        $selected = $selectedKey ? $messages->firstWhere('key', $selectedKey) : null;
        if ($selected && $selected->type === 'whatsapp') {
            if ($selectedKey === $selected->key) {
                $latestReadId = (int) DB::table('evolution_messages')->where('instance_name', $selected->instance_name)->where('remote_jid', $selected->remote_jid)->max('id');
                $readKey = ['user_id' => auth()->id(), 'instance_name' => $selected->instance_name, 'remote_jid' => $selected->remote_jid];
                DB::table('evolution_message_reads')->insertOrIgnore($readKey + ['last_read_id' => 0, 'created_at' => now(), 'updated_at' => now()]);
                DB::table('evolution_message_reads')->where($readKey)->where('last_read_id', '<', $latestReadId)->update(['last_read_id' => $latestReadId, 'updated_at' => now()]);
            }
            $assigneeUsers = DB::table('users')->join('evolution_instance_users', 'users.id', '=', 'evolution_instance_users.user_id')->join('evolution_instances', 'evolution_instances.id', '=', 'evolution_instance_users.instance_id')->where('evolution_instances.instance_name', $selected->instance_name)->select('users.id', 'users.name')->orderBy('users.name')->get();
            $selected->connection_status = DB::table('evolution_instances')->where('instance_name', $selected->instance_name)->value('connection_status') ?: 'disconnected';
            $selected->channel_picture_url = app(\Webkul\Admin\Http\Controllers\Settings\EvolutionSettingsController::class)->channelPicture($selected->instance_name);
            $thread = DB::table('evolution_messages')->where('instance_name', $selected->instance_name)->where('remote_jid', $selected->remote_jid)->orderBy('sent_at')->limit(500)->get();
            if ($selected->is_group ?? false) {
                $knownNames = [];
                foreach ($thread as $entry) {
                    $payload = json_decode($entry->payload ?? '', true) ?: [];
                    $messageKey = $payload['key'] ?? [];
                    foreach (['participant', 'participantAlt', 'remoteJidAlt'] as $field) if (!empty($messageKey[$field])) $knownNames[$messageKey[$field]] = $entry->contact_name;
                }
                $metadata = $groupNames[$selected->remote_jid] ?? [];
                $selected->picture_url = $metadata['picture_url'] ?? null;
                $selected->participants = app(\Webkul\Admin\Http\Controllers\Settings\EvolutionSettingsController::class)->participantProfiles($selected->instance_name, $metadata['participants'] ?? [], $knownNames);
            } else {
                $profile = app(\Webkul\Admin\Http\Controllers\Settings\EvolutionSettingsController::class)->participantProfiles($selected->instance_name, [['id' => $selected->remote_jid, 'phoneNumber' => $selected->remote_jid]], [$selected->remote_jid => $selected->name])[0] ?? [];
                $selected->picture_url = $profile['picture_url'] ?? null;
                $contactPhone = preg_replace('/\D/', '', explode('@', $selected->remote_jid)[0]);
                $linkedId = DB::table('evolution_contact_links')->where('instance_name', $selected->instance_name)->where('remote_jid', $selected->remote_jid)->value('person_id');
                if ($linkedId) $contact = \Webkul\Contact\Models\Person::find($linkedId);
                if (! $contact && strlen($contactPhone) >= 8) {
                    $candidates = \Webkul\Contact\Models\Person::where('contact_numbers', 'like', '%'.$contactPhone.'%')->limit(25)->get();
                    $contact = $candidates->first(fn ($person) => collect($person->contact_numbers ?? [])->contains(fn ($number) => preg_replace('/\D/', '', (string) (is_array($number) ? ($number['value'] ?? '') : $number)) === $contactPhone));
                }
                if ($contact) {
                    $crmLead = DB::table('leads as lead')
                        ->leftJoin('lead_pipeline_stages as stage', 'stage.id', '=', 'lead.lead_pipeline_stage_id')
                        ->leftJoin('lead_pipelines as pipeline', 'pipeline.id', '=', 'lead.lead_pipeline_id')
                        ->where('lead.person_id', $contact->id)
                        ->orderByDesc('lead.id')
                        ->select('lead.id', 'lead.title', 'stage.name as stage_name', 'pipeline.name as pipeline_name')
                        ->first();
                }
            }
        }
        $waUnreadCounts = app(\Webkul\Admin\Http\Controllers\Settings\EvolutionSettingsController::class)->whatsappUnreadCounts($instances->all(), $groupEnabledInstances->keys()->all());
        $messages->each(function ($item) use ($waUnreadCounts) {
            $item->unread_count = $item->type === 'whatsapp' ? ($waUnreadCounts[$item->instance_name.'|'.$item->remote_jid] ?? 0) : 0;
        });
        $unreadTotal = $unread + array_sum($waUnreadCounts);
        $waUnreadTotal = array_sum($waUnreadCounts);
        return view('admin::mail.conversations', compact('messages', 'selected', 'thread', 'unread', 'total', 'filter', 'search', 'channel', 'latestMessageId', 'latestRowId', 'latestIncomingId', 'unreadTotal', 'waUnreadTotal', 'emailTotal', 'waTotal', 'waGroups', 'groupTotal', 'individualTotal', 'scope', 'scopeCounts', 'assigneeUsers', 'contact', 'contactPhone', 'crmLead'));
    }

    /**
     * Display a resource.
     *
     * @return \Illuminate\View\View
     */
    public function view()
    {
        $email = $this->emailRepository
            ->with(['emails', 'attachments', 'emails.attachments', 'lead', 'lead.person', 'lead.tags', 'lead.source', 'lead.type', 'person'])
            ->findOrFail(request('id'));

        if ($userIds = bouncer()->getAuthorizedUserIds()) {
            $results = $this->leadRepository->findWhere([
                ['id', '=', $email->lead_id],
                ['user_id', 'IN', $userIds],
            ]);
        } else {
            $results = $this->leadRepository->findWhere([
                ['id', '=', $email->lead_id],
            ]);
        }

        if (empty($results->toArray())) {
            unset($email->lead_id);
        }

        if (request('route') == 'draft') {
            return response()->json([
                'data' => new EmailResource($email),
            ]);
        }

        return view('admin::mail.view', compact('email'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store()
    {
        $this->validate(request(), [
            'reply_to' => 'required|array|min:1',
            'reply'    => 'required',
        ]);

        Event::dispatch('email.create.before');

        $email = $this->emailRepository->create(request()->all());

        if (! request('is_draft')) {
            try {
                Mail::send(new Email($email));

                $this->emailRepository->update([
                    'folders' => ['sent'],
                ], $email->id);
            } catch (\Exception $e) {
            }
        }

        Event::dispatch('email.create.after', $email);

        if (request()->ajax()) {
            return response()->json([
                'data'    => new EmailResource($email),
                'message' => trans('admin::app.mail.create-success'),
            ]);
        }

        if (request('is_draft')) {
            session()->flash('success', trans('admin::app.mail.saved-to-draft'));

            return redirect()->route('admin.mail.index', ['route' => 'draft']);
        }

        session()->flash('success', trans('admin::app.mail.create-success'));

        return redirect()->route('admin.mail.index', ['route'   => 'sent']);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($id)
    {
        Event::dispatch('email.update.before', $id);

        $data = request()->all();

        if (! is_null(request('is_draft'))) {
            $data['folders'] = request('is_draft') ? ['draft'] : ['outbox'];
        }

        $email = $this->emailRepository->update($data, request('id') ?? $id);

        Event::dispatch('email.update.after', $email);

        if (! is_null(request('is_draft')) && ! request('is_draft')) {
            try {
                Mail::send(new Email($email));

                $this->emailRepository->update([
                    'folders' => ['inbox', 'sent'],
                ], $email->id);
            } catch (\Exception $e) {
            }
        }

        if (! is_null(request('is_draft'))) {
            if (request('is_draft')) {
                session()->flash('success', trans('admin::app.mail.saved-to-draft'));

                return redirect()->route('admin.mail.index', ['route' => 'draft']);
            } else {
                session()->flash('success', trans('admin::app.mail.create-success'));

                return redirect()->route('admin.mail.index', ['route' => 'inbox']);
            }
        }

        if (request()->ajax()) {
            return response()->json([
                'data'    => new EmailResource($email->refresh()),
                'message' => trans('admin::app.mail.update-success'),
            ]);
        }

        session()->flash('success', trans('admin::app.mail.update-success'));

        return redirect()->back();
    }

    /**
     * Run process inbound parse email
     *
     * @return \Illuminate\Http\Response
     */
    public function inboundParse()
    {
        $this->emailRepository->processInboundParseMail(request('email'));

        return response()->json([], 200);
    }

    /**
     * Download file from storage
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function download($id)
    {
        $attachment = $this->attachmentRepository->findOrFail($id);

        try {
            return Storage::download($attachment->path);
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());

            return redirect()->back();
        }
    }

    /**
     * Mass Update the specified resources.
     */
    public function massUpdate(MassUpdateRequest $massUpdateRequest): JsonResponse
    {
        $leads = $this->leadRepository->findWhereIn('id', $massUpdateRequest->input('indices'));

        try {
            foreach ($leads as $lead) {
                Event::dispatch('email.update.before', $lead->id);

                $this->emailRepository->update([
                    'folders' => request('folders'),
                ], $lead->id);

                Event::dispatch('email.update.after', $lead->id);
            }

            return response()->json([
                'message' => trans('admin::app.mail.mass-update-success'),
            ]);
        } catch (Exception) {
            return response()->json([
                'message' => trans('admin::app.mail.mass-update-success'),
            ], 400);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse|RedirectResponse
    {
        $email = $this->emailRepository->findOrFail($id);

        try {
            Event::dispatch('email.'.request('type').'.before', $id);

            $parentId = $email->parent_id;

            if (request('type') == 'trash') {
                $this->emailRepository->update([
                    'folders' => ['trash'],
                ], $id);
            } else {
                $this->emailRepository->delete($id);
            }

            Event::dispatch('email.'.request('type').'.after', $id);

            if (request()->ajax()) {
                return response()->json([
                    'message' => trans('admin::app.mail.delete-success'),
                ], 200);
            }

            session()->flash('success', trans('admin::app.mail.delete-success'));

            if ($parentId) {
                return redirect()->back();
            }

            return redirect()->route('admin.mail.index', ['route' => 'inbox']);
        } catch (\Exception $exception) {
            if (request()->ajax()) {
                return response()->json([
                    'message' => trans('admin::app.mail.delete-failed'),
                ], 400);
            }

            session()->flash('error', trans('admin::app.mail.delete-failed'));

            return redirect()->back();
        }
    }

    /**
     * Mass Delete the specified resources.
     */
    public function massDestroy(MassDestroyRequest $massDestroyRequest): JsonResponse
    {
        $mails = $this->emailRepository->findWhereIn('id', $massDestroyRequest->input('indices'));

        try {
            foreach ($mails as $email) {
                Event::dispatch('email.'.$massDestroyRequest->input('type').'.before', $email->id);

                if ($massDestroyRequest->input('type') == 'trash') {
                    $this->emailRepository->update(['folders' => ['trash']], $email->id);
                } else {
                    $this->emailRepository->delete($email->id);
                }

                Event::dispatch('email.'.$massDestroyRequest->input('type').'.after', $email->id);
            }

            return response()->json([
                'message' => trans('admin::app.mail.delete-success'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => trans('admin::app.mail.delete-success'),
            ]);
        }
    }
}

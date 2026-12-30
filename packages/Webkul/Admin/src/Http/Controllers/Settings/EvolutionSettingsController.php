<?php
namespace Webkul\Admin\Http\Controllers\Settings;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Webkul\Admin\Http\Controllers\Controller;

class EvolutionSettingsController extends Controller
{
    private function authorizeSettings(): void
    {
        abort_unless(bouncer()->hasPermission('settings'), 403);
    }

    public function index()
    {
        $this->authorizeSettings();
        $connection = DB::table('evolution_settings')->where('id', 1)->first();
        return view('admin::settings.evolution', compact('connection'));
    }

    public function disconnect()
    {
        $this->authorizeSettings();
        DB::table('evolution_settings')->where('id', 1)->update([
            'server_url' => '', 'api_key_encrypted' => '', 'connection_status' => 'disconnected', 'checked_at' => now(),
            'instances_json' => '[]', 'synced_at' => null, 'updated_at' => now(),
        ]);
        return redirect()->route('admin.settings.evolution')->with('success', 'Servidor desconectado. URL e API Key foram removidas.');
    }

    public function store()
    {
        $this->authorizeSettings();
        $data = request()->validate([
            'server_url' => ['required', 'url', 'max:2048', 'regex:~^https?://~i'],
            'api_key' => ['nullable', 'string', 'max:4096'],
        ]);
        $existing = DB::table('evolution_settings')->where('id', 1)->first();
        if (empty($data['api_key']) && (!$existing || empty($existing->api_key_encrypted))) {
            return back()->withErrors(['api_key' => 'Informe a API Key Global.'])->withInput(request()->only('server_url'));
        }
        $values = ['server_url' => rtrim($data['server_url'], '/'), 'updated_at' => now()];
        if (!empty($data['api_key'])) {
            $values['api_key_encrypted'] = Crypt::encryptString($data['api_key']);
        }
        if (!$existing) $values['created_at'] = now();
        DB::table('evolution_settings')->updateOrInsert(['id' => 1], $values);
        $status = $this->checkConnection();
        session()->flash('success', $status === 'connected' ? 'Conexão com Evolution API validada.' : 'Configuração salva. Não foi possível validar a conexão com o servidor.');
        return redirect()->route('admin.settings.evolution');
    }

    private function fetchInstances(): array
    {
        $saved = DB::table('evolution_settings')->where('id', 1)->first();
        abort_unless($saved && !empty($saved->api_key_encrypted), 422, 'Salve a URL e a API Key antes de sincronizar.');
        $response = \Illuminate\Support\Facades\Http::timeout(20)->withoutRedirecting()
            ->withHeaders(['apikey' => Crypt::decryptString($saved->api_key_encrypted)])
            ->acceptJson()->get(rtrim($saved->server_url, '/').'/instance/fetchInstances');
        if (!$response->successful() || !is_array($response->json())) {
            throw new \RuntimeException('A Evolution API não retornou uma lista válida de instâncias (HTTP '.$response->status().').');
        }

        // Store only display metadata; never persist API tokens returned by the server.
        return collect($response->json())->filter(fn ($item) => is_array($item))->map(function ($item) {
            $instance = $item['instance'] ?? $item;
            if (!is_array($instance)) $instance = [];
            return array_filter([
                'name' => $instance['instanceName'] ?? $instance['name'] ?? null,
                'status' => $instance['status'] ?? $instance['connectionStatus'] ?? null,
                'number' => $instance['owner'] ?? $instance['ownerJid'] ?? $instance['number'] ?? null,
                'profile_name' => $instance['profileName'] ?? null,
                'profile_picture_url' => $instance['profilePicUrl'] ?? $instance['profilePictureUrl'] ?? null,
            ], fn ($value) => is_scalar($value) && $value !== '');
        })->values()->all();
    }

    private function checkConnection(): string
    {
        try {
            $this->fetchInstances();
            $status = 'connected';
        } catch (\Throwable $e) {
            $status = 'error';
        }
        DB::table('evolution_settings')->where('id', 1)->update(['connection_status' => $status, 'checked_at' => now()]);
        return $status;
    }

    public function refresh()
    {
        $this->authorizeSettings();
        $status = $this->checkConnection();
        if (request()->expectsJson()) {
            return response()->json([
                'status'  => $status,
                'message' => $status === 'connected' ? 'Conexão OK' : 'Falha na conexão',
            ], $status === 'connected' ? 200 : 503);
        }
        return redirect()->route('admin.settings.evolution')->with(
            $status === 'connected' ? 'success' : 'error',
            $status === 'connected' ? 'Conexão com Evolution API atualizada.' : 'Não foi possível atualizar a conexão. Confira URL e API Key.'
        );
    }

    public function sync()
    {
        $this->authorizeSettings();
        try {
            $instances = $this->fetchInstances();
            DB::table('evolution_settings')->where('id', 1)->update([
                'instances_json' => json_encode($instances, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'synced_at' => now(), 'checked_at' => now(), 'connection_status' => 'connected',
            ]);
            return redirect()->route('admin.settings.evolution')->with('success', count($instances).' instância(s) sincronizada(s).');
        } catch (\Throwable $e) {
            report($e);
            DB::table('evolution_settings')->where('id', 1)->update(['connection_status' => 'error', 'checked_at' => now()]);
            return redirect()->route('admin.settings.evolution')->with('error', 'Falha ao sincronizar. Confira URL, API Key e disponibilidade da Evolution API.');
        }
    }

    public function connections()
    {
        $this->authorizeSettings();
        $instances = DB::table('evolution_instances')->orderBy('instance_name')->get();
        try {
            $profiles = collect($this->fetchInstances())->keyBy('name');
        } catch (\Throwable $e) {
            $profiles = collect();
        }
        foreach ($instances as $instance) {
            $instance->user_ids = DB::table('evolution_instance_users')->where('instance_id', $instance->id)->pluck('user_id')->all();
            $picture = $profiles->get($instance->instance_name)['profile_picture_url'] ?? null;
            $instance->profile_picture_url = is_string($picture) && filter_var($picture, FILTER_VALIDATE_URL) && in_array(parse_url($picture, PHP_URL_SCHEME), ['https', 'http'], true) ? $picture : null;
        }
        $users = DB::table('users')->select('id', 'name', 'email')->orderBy('name')->get();
        $settings = DB::table('evolution_settings')->where('id', 1)->first();
        return view('admin::settings.evolution-connections', compact('instances', 'users', 'settings'));
    }

    public function saveWebhookUrl()
    {
        $this->authorizeSettings();
        $data = request()->validate(['webhook_url' => ['required', 'url', 'max:2048', 'regex:~^https://~i']]);
        $secret = DB::table('evolution_settings')->where('id', 1)->value('webhook_secret') ?: bin2hex(random_bytes(24));
        DB::table('evolution_settings')->where('id', 1)->update(['webhook_url' => rtrim($data['webhook_url'], '/'), 'webhook_secret' => $secret, 'updated_at' => now()]);
        $results = $this->configureAllWebhooks();
        $failed = collect($results)->where('ok', false)->count();
        return redirect()->route('admin.settings.evolution.connections')->with($failed ? 'error' : 'success', $failed ? 'Endereço salvo, mas não foi possível configurar '.$failed.' canal(is). Confira se a URL pública alcança este CRM.' : 'Webhook configurado para receber mensagens nos canais conectados.');
    }

    private function configureAllWebhooks(): array
    {
        [$url, $key] = $this->evolutionRequest();
        $settings = DB::table('evolution_settings')->where('id', 1)->first();
        abort_unless(!empty($settings->webhook_url), 422, 'Informe antes a URL pública do CRM.');
        $callback = rtrim($settings->webhook_url, '/').'/api/evolution/webhook/'.rawurlencode($settings->webhook_secret);
        return DB::table('evolution_instances')->get()->map(function ($instance) use ($url, $key, $callback) {
            try {
                $response = \Illuminate\Support\Facades\Http::timeout(15)->withHeaders(['apikey' => $key])->acceptJson()->post($url.'/webhook/set/'.rawurlencode($instance->instance_name), [
                    'enabled' => true, 'url' => $callback, 'webhook_by_events' => false, 'webhook_base64' => false,
                    'events' => ['MESSAGES_UPSERT', 'CONNECTION_UPDATE'],
                ]);
                return ['instance' => $instance->instance_name, 'ok' => $response->successful()];
            } catch (\Throwable $e) {
                report($e);
                return ['instance' => $instance->instance_name, 'ok' => false];
            }
        })->all();
    }

    public function whatsappInbox()
    {
        abort_unless(auth()->check(), 401);
        return redirect()->route('admin.mail.index', ['route' => 'inbox', 'channel' => 'whatsapp']);
    }

    public function syncWhatsappInbox()
    {
        abort_unless(auth()->check(), 401);
        $ids = DB::table('evolution_instance_users')->where('user_id', auth()->id())->pluck('instance_id');
        $instances = DB::table('evolution_instances')->where('is_active', true)->whereIn('id', $ids)->get();
        foreach ($instances as $instance) {
            $syncKey = 'evolution-inbox-sync:'.sha1($instance->instance_name);
            if (\Illuminate\Support\Facades\Cache::add($syncKey, true, now()->addSeconds(60))) {
                $this->syncMessagesFromEvolution($instance->instance_name);
            }
        }
        $enabledGroups = $instances->where('include_groups', true)->pluck('instance_name');
        $messages = DB::table('evolution_messages')->whereIn('instance_name', $instances->pluck('instance_name'))
            ->where(fn ($query) => $query->where('remote_jid', 'not like', '%@g.us')->orWhereIn('instance_name', $enabledGroups));
        $latest = (clone $messages)->orderByDesc('id')->first();
        $unread = $this->whatsappUnreadCounts($instances->pluck('instance_name')->all(), $enabledGroups->all());
        return response()->json([
            'latest_row_id' => $latest->id ?? 0,
            'latest_incoming_id' => (clone $messages)->where('from_me', false)->max('id') ?? 0,
            'unread_total' => array_sum($unread),
        ]);
    }

    public function whatsappUnreadCounts(array $instanceNames, array $groupEnabledInstances): array
    {
        if (!$instanceNames || !auth()->check()) return [];
        $rows = DB::table('evolution_messages as message')
            ->leftJoin('evolution_message_reads as message_read', function ($join) {
                $join->on('message_read.instance_name', '=', 'message.instance_name')
                    ->on('message_read.remote_jid', '=', 'message.remote_jid')
                    ->where('message_read.user_id', '=', auth()->id());
            })
            ->whereIn('message.instance_name', $instanceNames)
            ->where('message.from_me', false)
            ->whereRaw('message.id > COALESCE(message_read.last_read_id, 0)')
            ->where(function ($query) use ($groupEnabledInstances) {
                $query->where('message.remote_jid', 'not like', '%@g.us');
                if ($groupEnabledInstances) $query->orWhereIn('message.instance_name', $groupEnabledInstances);
            })
            ->select('message.instance_name', 'message.remote_jid', DB::raw('COUNT(*) as unread_count'))
            ->groupBy('message.instance_name', 'message.remote_jid')->get();
        return $rows->mapWithKeys(fn ($row) => [$row->instance_name.'|'.$row->remote_jid => (int) $row->unread_count])->all();
    }

    public function sendWhatsappMessage()
    {
        abort_unless(auth()->check(), 401);
        $messageType = request()->input('message_type', 'text');
        abort_unless(in_array($messageType, ['text', 'document', 'image_video', 'audio', 'sticker', 'contact', 'poll', 'event'], true), 422);
        $data = request()->validate([
            'instance_name' => ['required', 'string', 'max:80'],
            'remote_jid' => ['required', 'string', 'max:180'],
            'message_type' => ['required', 'in:text,document,image_video,audio,sticker,contact,poll,event'],
            'text' => ['nullable', 'string', 'max:5000'],
            'caption' => ['nullable', 'string', 'max:1000'],
            'file' => ['required_if:message_type,document,image_video,audio,sticker', 'file', 'max:102400'],
            'contact_name' => ['required_if:message_type,contact', 'string', 'max:120'],
            'contact_phone' => ['required_if:message_type,contact', 'string', 'max:30'],
            'poll_question' => ['required_if:message_type,poll', 'string', 'max:255'],
            'poll_options' => ['required_if:message_type,poll', 'string', 'max:1200'],
            'event_title' => ['required_if:message_type,event', 'string', 'max:160'],
            'event_at' => ['required_if:message_type,event', 'date'],
            'event_location' => ['nullable', 'string', 'max:255'],
        ]);
        if ($messageType === 'text' && trim((string) ($data['text'] ?? '')) === '') return back()->with('error', 'Digite uma mensagem antes de enviar.');

        $instance = DB::table('evolution_instances')->where('instance_name', $data['instance_name'])->where('is_active', true)->first();
        abort_unless($instance, 404);
        abort_unless(DB::table('evolution_instance_users')->where('instance_id', $instance->id)->where('user_id', auth()->id())->exists(), 403);

        $isGroup = str_ends_with($data['remote_jid'], '@g.us');
        if ($isGroup && !$instance->include_groups) {
            return back()->with('error', 'O recebimento e o envio para grupos estão desativados neste canal.');
        }

        $conversationExists = DB::table('evolution_messages')->where('instance_name', $instance->instance_name)->where('remote_jid', $data['remote_jid'])->exists();
        abort_unless($conversationExists, 404);
        $assignee = DB::table('evolution_conversation_assignments')->where('instance_name', $instance->instance_name)->where('remote_jid', $data['remote_jid'])->value('assigned_user_id');
        if (! $assignee) return back()->with('error', 'Atribua esta conversa a um atendente antes de responder.');
        abort_unless((int) $assignee === (int) auth()->id(), 403, 'Esta conversa está atribuída a outro atendente.');
        if (DB::table('evolution_conversation_assignments')->where('instance_name', $instance->instance_name)->where('remote_jid', $data['remote_jid'])->whereNotNull('closed_at')->exists()) {
            return back()->with('error', 'Reabra o atendimento antes de responder.');
        }
        if ($instance->connection_status !== 'connected') {
            return back()->with('error', 'Este canal está desconectado. Reconecte o WhatsApp para enviar mensagens.');
        }

        $requestKey = request()->input('idempotency_key');
        $sendLockKey = is_string($requestKey) && \Illuminate\Support\Str::isUuid($requestKey)
            ? 'whatsapp-send-'.sha1(auth()->id().'|'.$requestKey)
            : null;
        if ($sendLockKey && !\Illuminate\Support\Facades\Cache::add($sendLockKey, true, now()->addMinutes(10))) {
            return redirect()->route('admin.mail.index', ['route' => 'inbox', 'selected' => 'whatsapp|'.$instance->instance_name.'|'.$data['remote_jid']]);
        }

        try {
            [$url, $key] = $this->evolutionRequest();
            $http = \Illuminate\Support\Facades\Http::timeout(45)->withHeaders(['apikey' => $key])->acceptJson();
            $base = $url.'/message/';
            $bodyText = (string) ($data['text'] ?? '');
            $file = request()->file('file');
            if (in_array($messageType, ['document', 'image_video', 'audio', 'sticker'], true)) {
                if (!$file || !$file->isValid()) return back()->with('error', 'Não foi possível ler o arquivo selecionado.');
                $detectedMime = strtolower((string) $file->getMimeType());
                $extension = strtolower($file->getClientOriginalExtension());
                // Browsers record voice notes in a WebM container. Fileinfo may
                // classify that container as video/webm even when it carries audio.
                $recordedWebm = $messageType === 'audio' && $extension === 'webm' && $detectedMime === 'video/webm';
                $mime = $recordedWebm ? 'audio/webm' : ($detectedMime ?: 'application/octet-stream');
                $contents = file_get_contents($file->getRealPath());
                $encodedMedia = 'data:'.$mime.';base64,'.base64_encode($contents);
                if ($messageType === 'image_video' && !str_starts_with($mime, 'image/') && !str_starts_with($mime, 'video/')) return back()->with('error', 'Selecione uma foto ou um vídeo.');
                if ($messageType === 'audio' && !str_starts_with($mime, 'audio/')) return back()->with('error', 'Selecione um arquivo de áudio.');
                if ($messageType === 'sticker' && ($mime !== 'image/webp' || $file->getSize() > 1048576)) return back()->with('error', 'A figurinha deve estar em WebP e ter no máximo 1 MB.');
                $filename = $file->getClientOriginalName();
                if ($messageType === 'audio') {
                    // Evolution validates this field as base64. A data URI prefix
                    // is rejected by some versions of sendWhatsAppAudio.
                    $response = $http->post($base.'sendWhatsAppAudio/'.rawurlencode($instance->instance_name), ['number' => $data['remote_jid'], 'audio' => base64_encode($contents)]);
                    $bodyText = 'Áudio: '.$filename;
                } elseif ($messageType === 'sticker') {
                    $response = $http->post($base.'sendSticker/'.rawurlencode($instance->instance_name), ['number' => $data['remote_jid'], 'sticker' => $encodedMedia]);
                    $bodyText = 'Figurinha';
                } else {
                    $mediaType = $messageType === 'document' ? 'document' : (str_starts_with($mime, 'video/') ? 'video' : 'image');
                    $caption = $data['caption'] ?? ($data['text'] ?? '');
                    $response = $http->post($base.'sendMedia/'.rawurlencode($instance->instance_name), [
                        'number' => $data['remote_jid'], 'mediatype' => $mediaType, 'mimetype' => $mime, 'fileName' => $filename, 'media' => $encodedMedia, 'caption' => $caption,
                    ]);
                    $bodyText = trim((string) $caption) ?: ucfirst($mediaType).': '.$filename;
                }
            } elseif ($messageType === 'contact') {
                $phone = preg_replace('/[^0-9+]/', '', $data['contact_phone']);
                $wuid = preg_replace('/\D/', '', $phone);
                $response = $http->post($base.'sendContact/'.rawurlencode($instance->instance_name), ['number' => $data['remote_jid'], 'contact' => [[
                    'fullName' => $data['contact_name'], 'wuid' => $wuid, 'phoneNumber' => $phone,
                ]]]);
                $bodyText = 'Contato: '.$data['contact_name'].' · '.$phone;
            } elseif ($messageType === 'poll') {
                $options = array_values(array_unique(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $data['poll_options'])), fn ($value) => $value !== '')));
                if (count($options) < 2 || count($options) > 12) return back()->with('error', 'A enquete precisa ter entre 2 e 12 opções.');
                $response = $http->post($base.'sendPoll/'.rawurlencode($instance->instance_name), ['number' => $data['remote_jid'], 'name' => $data['poll_question'], 'values' => $options, 'selectableCount' => 1]);
                $bodyText = 'Enquete: '.$data['poll_question'].' · '.implode(', ', $options);
            } elseif ($messageType === 'event') {
                $eventDate = \Carbon\Carbon::parse($data['event_at']);
                $location = trim((string) ($data['event_location'] ?? ''));
                $bodyText = "📅 *Convite para evento*\n*{$data['event_title']}*\nData e hora: ".$eventDate->format('d/m/Y H:i').($location !== '' ? "\nLocal: {$location}" : '');
                $response = $http->post($base.'sendText/'.rawurlencode($instance->instance_name), ['number' => $data['remote_jid'], 'text' => $bodyText]);
            } else {
                $response = $http->post($base.'sendText/'.rawurlencode($instance->instance_name), ['number' => $data['remote_jid'], 'text' => $bodyText]);
            }
            if (!$response->successful()) {
                if ($sendLockKey) \Illuminate\Support\Facades\Cache::forget($sendLockKey);
                report(new \RuntimeException('Evolution '.$messageType.' send returned HTTP '.$response->status().' for an authorized instance.'));
                return back()->with('error', 'A Evolution API não conseguiu enviar a mensagem. Confira a conexão do canal e tente novamente.');
            }

            $result = $response->json() ?: [];
            $messageId = data_get($result, 'key.id') ?: (string) \Illuminate\Support\Str::uuid();
            $contactName = DB::table('evolution_messages')->where('instance_name', $instance->instance_name)->where('remote_jid', $data['remote_jid'])->orderByDesc('sent_at')->value('contact_name');
            $this->storeEvolutionMessage($instance->instance_name, [
                'key' => ['id' => $messageId, 'remoteJid' => data_get($result, 'key.remoteJid', $data['remote_jid']), 'fromMe' => true],
                'message' => $result['message'] ?? ['conversation' => $bodyText],
                'status' => $result['status'] ?? 'PENDING',
                'messageTimestamp' => time(),
                'pushName' => $contactName ?: $instance->instance_name,
            ]);

            $selected = 'whatsapp|'.$instance->instance_name.'|'.$data['remote_jid'];
            return redirect()->route('admin.mail.index', ['route' => 'inbox', 'channel' => 'all', 'selected' => $selected]);
        } catch (\Throwable $e) {
            if ($sendLockKey) \Illuminate\Support\Facades\Cache::forget($sendLockKey);
            report($e);
            return back()->with('error', 'Não foi possível enviar a mensagem. Confira a configuração da Evolution API.');
        }
    }

    public function groupMetadata(array $instanceNames): array
    {
        if (!$instanceNames) return [];
        try {
            [$url, $key] = $this->evolutionRequest();
        } catch (\Throwable $e) {
            return [];
        }
        $names = [];
        foreach ($instanceNames as $instanceName) {
            try {
                $cacheKey = 'evolution.group-metadata.'.sha1($instanceName);
                $groups = \Illuminate\Support\Facades\Cache::remember($cacheKey, now()->addMinutes(10), function () use ($url, $key, $instanceName) {
                    $response = \Illuminate\Support\Facades\Http::timeout(20)->withHeaders(['apikey' => $key])->acceptJson()->get($url.'/group/fetchAllGroups/'.rawurlencode($instanceName), ['getParticipants' => 'true']);
                    return $response->successful() && is_array($response->json()) ? $response->json() : [];
                });
                foreach (is_array($groups) ? $groups : [] as $group) {
                    if (!empty($group['id'])) $names[$group['id']] = [
                        'subject' => $group['subject'] ?? 'Grupo WhatsApp',
                        'picture_url' => $group['pictureUrl'] ?? null,
                        'participants' => is_array($group['participants'] ?? null) ? $group['participants'] : [],
                    ];
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }
        return $names;
    }

    public function participantProfiles(string $instanceName, array $participants, array $knownNames = []): array
    {
        try { [$url, $key] = $this->evolutionRequest(); } catch (\Throwable $e) { return []; }
        $result = [];
        foreach (array_slice($participants, 0, 40) as $participant) {
            $jid = $participant['id'] ?? null;
            $rawNumber = (string) ($participant['phoneNumber'] ?? $jid);
            $number = str_ends_with($rawNumber, '@lid') ? $rawNumber : preg_replace('/[^0-9]/', '', explode('@', $rawNumber)[0]);
            if (!$number) continue;
            $cacheKey = 'evolution.profile-picture.v3.'.sha1($instanceName.'|'.$number);
            $picture = \Illuminate\Support\Facades\Cache::get($cacheKey);
            if ($picture === null) {
                $picture = '';
                // Older Brazilian WhatsApp JIDs can omit the ninth mobile digit.
                $numbers = [$number];
                if (strlen($number) === 12 && str_starts_with($number, '55') && in_array($number[4], ['6', '7', '8', '9'], true)) $numbers[] = substr($number, 0, 4).'9'.substr($number, 4);
                foreach ($numbers as $candidate) {
                    try {
                        $response = \Illuminate\Support\Facades\Http::timeout(8)->withHeaders(['apikey' => $key])->acceptJson()->post($url.'/chat/fetchProfilePictureUrl/'.rawurlencode($instanceName), ['number' => $candidate]);
                        $value = $response->successful() ? $response->json('profilePictureUrl') : null;
                        if ($this->validPictureUrl($value)) { $picture = $value; break; }
                    } catch (\Throwable $e) { /* Retry after the short negative cache. */ }
                }
                if (!$picture && $jid) {
                    try {
                        $response = \Illuminate\Support\Facades\Http::timeout(8)->withHeaders(['apikey' => $key])->acceptJson()->post($url.'/chat/findContacts/'.rawurlencode($instanceName), ['where' => ['remoteJid' => $jid]]);
                        $records = $response->successful() ? $response->json() : [];
                        foreach (is_array($records) ? $records : [] as $record) {
                            if (is_array($record) && ($record['remoteJid'] ?? $record['id'] ?? null) === $jid && $this->validPictureUrl($record['profilePicUrl'] ?? null)) { $picture = $record['profilePicUrl']; break; }
                        }
                    } catch (\Throwable $e) { /* The contact can legitimately have no public photo. */ }
                }
                \Illuminate\Support\Facades\Cache::put($cacheKey, $picture, $picture ? now()->addHours(2) : now()->addMinutes(2));
            }
            $result[] = [
                'name' => $knownNames[$jid] ?? $knownNames[$number] ?? $participant['phoneNumber'] ?? preg_replace('/@.*/', '', (string) $jid),
                'jid' => $jid,
                'picture_url' => $picture ?: null,
                'is_admin' => !empty($participant['admin']),
            ];
        }
        return $result;
    }

    private function validPictureUrl($value): bool
    {
        return is_string($value) && filter_var($value, FILTER_VALIDATE_URL) && in_array(parse_url($value, PHP_URL_SCHEME), ['http', 'https'], true);
    }

    public function channelPicture(string $instanceName): ?string
    {
        // The same display metadata used by Connections; never return API tokens.
        try {
            $profiles = \Illuminate\Support\Facades\Cache::remember('evolution.channel-pictures.v1', now()->addMinutes(5), fn () => $this->fetchInstances());
            $value = collect($profiles)->firstWhere('name', $instanceName)['profile_picture_url'] ?? null;
            return $this->validPictureUrl($value) ? $value : null;
        } catch (\Throwable $e) { return null; }
    }

    private function syncMessagesFromEvolution(string $instanceName): bool
    {
        try {
            [$url, $key] = $this->evolutionRequest();
            $response = \Illuminate\Support\Facades\Http::timeout(20)->withHeaders(['apikey' => $key])->acceptJson()->post($url.'/chat/findMessages/'.rawurlencode($instanceName), []);
            if (!$response->successful()) {
                report(new \RuntimeException('Evolution findMessages returned HTTP '.$response->status().' for '.$instanceName));
                return false;
            }
            $records = $response->json('messages.records', []);
            foreach (is_array($records) ? $records : [] as $record) {
                if (is_array($record)) $this->storeEvolutionMessage($instanceName, $record);
            }
            return true;
        } catch (\Throwable $e) {
            report($e);
            return false;
        }
    }

    private function storeEvolutionMessage(string $instanceName, array $item): void
    {
        $key = $item['key'] ?? [];
        $message = $item['message'] ?? [];
        $messageId = $key['id'] ?? null;
        $remote = $key['remoteJid'] ?? null;
        if (!$messageId || !$remote) return;
        if (str_ends_with($remote, '@lid') && !empty($key['remoteJidAlt'])) $remote = $key['remoteJidAlt'];
        if (str_ends_with($remote, '@g.us') && !DB::table('evolution_instances')->where('instance_name', $instanceName)->value('include_groups')) return;
        $body = $message['conversation'] ?? data_get($message, 'extendedTextMessage.text') ?? data_get($message, 'imageMessage.caption') ?? data_get($message, 'videoMessage.caption') ?? data_get($message, 'documentMessage.caption') ?? ($item['messageType'] ?? 'Mensagem sem texto');
        $timestamp = $item['messageTimestamp'] ?? null;
        try { $sentAt = $timestamp ? \Carbon\Carbon::createFromTimestamp((int) $timestamp) : now(); } catch (\Throwable $e) { $sentAt = now(); }
        $sender = $item['pushName'] ?? $key['participantAlt'] ?? $key['participant'] ?? explode('@', $remote)[0];
        $inserted = DB::table('evolution_messages')->insertOrIgnore([
            'instance_name' => $instanceName, 'message_id' => $messageId, 'remote_jid' => $remote,
            'contact_name' => $sender, 'body' => (string) $body,
            'from_me' => (bool) ($key['fromMe'] ?? false), 'sent_at' => $sentAt,
            'payload' => json_encode($item, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'created_at' => now(),
        ]);
        if (! $inserted && isset($message['audioMessage'])) {
            DB::table('evolution_messages')->where('instance_name', $instanceName)->where('message_id', $messageId)
                ->update(['payload' => json_encode($item, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
        }
        if ($inserted && !($key['fromMe'] ?? false)) {
            DB::table('evolution_conversation_assignments')->where('instance_name', $instanceName)->where('remote_jid', $remote)->whereNotNull('closed_at')->where('closed_at', '<', $sentAt)->delete();
            $this->ensureWhatsappPerson($instanceName, $remote, (string) $sender);
        }
    }

    private function ensureWhatsappPerson(string $instanceName, string $remoteJid, string $name): void
    {
        if (!preg_match('/^([0-9]{8,15})(?::[0-9]+)?@(s\.whatsapp\.net|c\.us)$/', $remoteJid, $matches)) return;
        $phone = $matches[1];
        DB::transaction(function () use ($instanceName, $remoteJid, $name, $phone) {
            $instance = DB::table('evolution_instances')->where('instance_name', $instanceName)->lockForUpdate()->first();
            if (!$instance) return;
            $channelUserIds = DB::table('evolution_instance_users')->where('instance_id', $instance->id)->orderBy('user_id')->pluck('user_id');
            $assignedId = DB::table('evolution_conversation_assignments')->where('instance_name', $instanceName)->where('remote_jid', $remoteJid)->value('assigned_user_id');
            $ownerId = $assignedId && $channelUserIds->contains($assignedId) ? $assignedId : $channelUserIds->first();
            $link = DB::table('evolution_contact_links')->where('instance_name', $instanceName)->where('remote_jid', $remoteJid)->first();
            if ($link) {
                if ($ownerId) DB::table('persons')->where('id', $link->person_id)->whereNull('user_id')->update(['user_id' => $ownerId, 'updated_at' => now()]);
                $this->ensureWhatsappLead((int) $link->person_id, $ownerId);
                return;
            }
            $person = null;
            foreach (\Webkul\Contact\Models\Person::query()->without('organization')->select(['id', 'contact_numbers'])->cursor() as $candidate) {
                foreach ($candidate->contact_numbers ?? [] as $number) {
                    $value = is_array($number) ? ($number['value'] ?? '') : $number;
                    if (preg_replace('/\D/', '', (string) $value) === $phone) { $person = $candidate; break 2; }
                }
            }
            if (!$person) {
                $person = new \Webkul\Contact\Models\Person();
                $person->name = trim($name) ?: $phone;
                $person->emails = [];
                $person->contact_numbers = [['value' => $phone, 'label' => 'mobile']];
                $person->user_id = $ownerId;
                $person->saveQuietly();
            } elseif ($ownerId && !$person->user_id) {
                DB::table('persons')->where('id', $person->id)->whereNull('user_id')->update(['user_id' => $ownerId, 'updated_at' => now()]);
            }
            DB::table('evolution_contact_links')->insert([
                'instance_name' => $instanceName,
                'remote_jid' => $remoteJid,
                'person_id' => $person->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->ensureWhatsappLead((int) $person->id, $ownerId);
        });
    }

    private function ensureWhatsappLead(int $personId, ?int $ownerId): void
    {
        if (!$ownerId || DB::table('leads')->where('person_id', $personId)->exists()) return;
        $pipelineId = DB::table('lead_pipelines')->where('is_default', true)->value('id') ?: DB::table('lead_pipelines')->value('id');
        $stageId = $pipelineId ? DB::table('lead_pipeline_stages')->where('lead_pipeline_id', $pipelineId)->orderBy('sort_order')->value('id') : null;
        $typeId = DB::table('lead_types')->value('id');
        if (!$pipelineId || !$stageId || !$typeId) return;
        $sourceId = DB::table('lead_sources')->where('name', 'WhatsApp')->value('id');
        if (!$sourceId) $sourceId = DB::table('lead_sources')->insertGetId(['name' => 'WhatsApp', 'created_at' => now(), 'updated_at' => now()]);
        $personName = DB::table('persons')->where('id', $personId)->value('name');
        DB::table('leads')->insert([
            'title' => 'WhatsApp · '.($personName ?: 'Novo contato'),
            'description' => 'Contato recebido pelo WhatsApp.',
            'user_id' => $ownerId,
            'person_id' => $personId,
            'lead_source_id' => $sourceId,
            'lead_type_id' => $typeId,
            'lead_pipeline_id' => $pipelineId,
            'lead_pipeline_stage_id' => $stageId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function assignWhatsappConversation()
    {
        $data = request()->validate(['instance_name' => ['required', 'string'], 'remote_jid' => ['required', 'string'], 'assigned_user_id' => ['required', 'integer', 'exists:users,id']]);
        $instance = DB::table('evolution_instances')->where('instance_name', $data['instance_name'])->first();
        abort_unless($instance, 404);
        abort_unless(DB::table('evolution_instance_users')->where('instance_id', $instance->id)->where('user_id', auth()->id())->exists(), 403);
        abort_unless(DB::table('evolution_instance_users')->where('instance_id', $instance->id)->where('user_id', $data['assigned_user_id'])->exists(), 422, 'Atendente sem acesso ao canal.');
        abort_unless(DB::table('evolution_messages')->where('instance_name', $data['instance_name'])->where('remote_jid', $data['remote_jid'])->exists(), 404);
        DB::table('evolution_conversation_assignments')->updateOrInsert(['instance_name' => $data['instance_name'], 'remote_jid' => $data['remote_jid']], ['assigned_user_id' => $data['assigned_user_id'], 'updated_at' => now(), 'created_at' => now()]);
        return back()->with('success', 'Conversa atribuída.');
    }

    public function finishWhatsappConversation()
    {
        $data = request()->validate(['instance_name' => ['required', 'string'], 'remote_jid' => ['required', 'string']]);
        $instance = DB::table('evolution_instances')->where('instance_name', $data['instance_name'])->first();
        abort_unless($instance && DB::table('evolution_instance_users')->where('instance_id', $instance->id)->where('user_id', auth()->id())->exists(), 403);
        $assignment = DB::table('evolution_conversation_assignments')->where('instance_name', $data['instance_name'])->where('remote_jid', $data['remote_jid'])->first();
        abort_unless($assignment && (int) $assignment->assigned_user_id === (int) auth()->id(), 403);
        DB::table('evolution_conversation_assignments')->where('id', $assignment->id)->update(['closed_at' => now(), 'updated_at' => now()]);
        return redirect()->route('admin.mail.index', ['route' => 'inbox', 'scope' => 'archived', 'selected' => 'whatsapp|'.$data['instance_name'].'|'.$data['remote_jid']]);
    }

    public function reopenWhatsappConversation()
    {
        $data = request()->validate(['instance_name' => ['required', 'string'], 'remote_jid' => ['required', 'string']]);
        $instance = DB::table('evolution_instances')->where('instance_name', $data['instance_name'])->first();
        abort_unless($instance && DB::table('evolution_instance_users')->where('instance_id', $instance->id)->where('user_id', auth()->id())->exists(), 403);
        $assignment = DB::table('evolution_conversation_assignments')->where('instance_name', $data['instance_name'])->where('remote_jid', $data['remote_jid'])->first();
        abort_unless($assignment && (int) $assignment->assigned_user_id === (int) auth()->id(), 403);
        DB::table('evolution_conversation_assignments')->where('id', $assignment->id)->delete();
        return redirect()->route('admin.mail.index', ['route' => 'inbox', 'scope' => 'unassigned', 'selected' => 'whatsapp|'.$data['instance_name'].'|'.$data['remote_jid']]);
    }

    public function saveWhatsappContact()
    {
        $data = request()->validate([
            'instance_name' => ['required', 'string', 'max:80'],
            'remote_jid' => ['required', 'string', 'max:160'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);
        abort_if(str_ends_with($data['remote_jid'], '@g.us'), 422);
        $instance = DB::table('evolution_instances')->where('instance_name', $data['instance_name'])->first();
        abort_unless($instance && DB::table('evolution_instance_users')->where('instance_id', $instance->id)->where('user_id', auth()->id())->exists(), 403);
        abort_unless(DB::table('evolution_messages')->where('instance_name', $data['instance_name'])->where('remote_jid', $data['remote_jid'])->exists(), 404);
        $phone = preg_replace('/\D/', '', (string) ($data['phone'] ?? ''));
        if ($phone !== '' && strlen($phone) < 8) return back()->withErrors(['phone' => 'Informe um telefone válido com DDI e DDD.']);

        DB::transaction(function () use ($data, $phone) {
            $link = DB::table('evolution_contact_links')->where('instance_name', $data['instance_name'])->where('remote_jid', $data['remote_jid'])->first();
            $person = $link ? \Webkul\Contact\Models\Person::find($link->person_id) : null;
            if (! $person && $phone !== '') {
                $candidates = \Webkul\Contact\Models\Person::where('contact_numbers', 'like', '%'.$phone.'%')->limit(25)->get();
                $person = $candidates->first(fn ($candidate) => collect($candidate->contact_numbers ?? [])->contains(fn ($number) => preg_replace('/\D/', '', (string) (is_array($number) ? ($number['value'] ?? '') : $number)) === $phone));
            }
            $person ??= new \Webkul\Contact\Models\Person();
            $person->name = trim($data['name']);
            if (!$person->user_id) $person->user_id = auth()->id();
            $numbers = $person->contact_numbers ?? [];
            if ($phone !== '') {
                $numbers = array_values(array_filter($numbers, fn ($number) => preg_replace('/\D/', '', (string) (is_array($number) ? ($number['value'] ?? '') : $number)) !== $phone));
                array_unshift($numbers, ['value' => $phone, 'label' => 'mobile']);
            }
            $person->contact_numbers = $numbers;
            $emails = $person->emails ?? [];
            if (! empty($data['email'])) {
                $emails = array_values(array_filter($emails, fn ($email) => mb_strtolower((string) (is_array($email) ? ($email['value'] ?? '') : $email)) !== mb_strtolower($data['email'])));
                array_unshift($emails, ['value' => $data['email'], 'label' => 'work']);
            }
            $person->emails = $emails;
            $person->save();
            DB::table('evolution_contact_links')->updateOrInsert(
                ['instance_name' => $data['instance_name'], 'remote_jid' => $data['remote_jid']],
                ['person_id' => $person->id, 'updated_at' => now(), 'created_at' => $link->created_at ?? now()]
            );
        });

        return redirect()->route('admin.mail.index', ['route' => 'inbox', 'selected' => 'whatsapp|'.$data['instance_name'].'|'.$data['remote_jid']])->with('success', 'Contato salvo no CRM.');
    }

    public function whatsappMedia(int $id)
    {
        $entry = DB::table('evolution_messages')->where('id', $id)->first();
        abort_unless($entry, 404);
        $instance = DB::table('evolution_instances')->where('instance_name', $entry->instance_name)->first();
        abort_unless($instance && DB::table('evolution_instance_users')->where('instance_id', $instance->id)->where('user_id', auth()->id())->exists(), 403);
        $payload = json_decode($entry->payload ?: '{}', true) ?: [];
        $message = \Webkul\Admin\Support\WhatsappMessage::content($payload);
        if (! isset($message['audioMessage']) && (str_starts_with((string) $entry->body, 'Áudio:') || $entry->body === 'audioMessage')) {
            [$url, $key] = $this->evolutionRequest();
            $found = \Illuminate\Support\Facades\Http::timeout(20)->withHeaders(['apikey' => $key])->acceptJson()
                ->post($url.'/chat/findMessages/'.rawurlencode($entry->instance_name), ['where' => ['key' => ['id' => $entry->message_id]]]);
            abort_unless($found->successful(), 502);
            foreach ((array) $found->json('messages.records', []) as $record) {
                if (($record['key']['id'] ?? null) === $entry->message_id && isset(\Webkul\Admin\Support\WhatsappMessage::content($record)['audioMessage'])) {
                    $payload = $record;
                    $message = \Webkul\Admin\Support\WhatsappMessage::content($record);
                    DB::table('evolution_messages')->where('id', $entry->id)->update(['payload' => json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
                    break;
                }
            }
        }
        $media = $message['imageMessage'] ?? $message['videoMessage'] ?? $message['audioMessage'] ?? null;
        abort_unless(is_array($media), 404);
        $mime = strtolower(trim(explode(';', (string) ($media['mimetype'] ?? (isset($message['audioMessage']) ? 'audio/ogg' : (isset($message['videoMessage']) ? 'video/mp4' : 'image/jpeg'))))[0]));
        abort_unless(in_array($mime, ['image/jpeg', 'image/png', 'image/webp', 'video/mp4', 'video/webm', 'audio/ogg', 'audio/mpeg', 'audio/mp4', 'audio/webm', 'audio/aac', 'audio/wav'], true), 415);
        $cachePath = 'evolution-media/'.$entry->id.'.'.str_replace('/', '-', $mime);
        $disk = \Illuminate\Support\Facades\Storage::disk('local');
        if ($disk->exists($cachePath)) {
            $binary = $disk->get($cachePath);
        } else {
            [$url, $key] = $this->evolutionRequest();
            $result = \Illuminate\Support\Facades\Http::timeout(30)->withHeaders(['apikey' => $key])->post($url.'/chat/getBase64FromMediaMessage/'.rawurlencode($entry->instance_name), ['message' => $payload]);
            abort_unless($result->successful(), 502);
            $encoded = $result->json('base64') ?: $result->json('data.base64');
            abort_unless(is_string($encoded), 502);
            $binary = base64_decode(preg_replace('/^data:[^,]+,/', '', $encoded), true);
            abort_unless($binary !== false, 502);
            $disk->put($cachePath, $binary);
        }
        $size = strlen($binary);
        $headers = ['Content-Type' => $mime, 'Content-Disposition' => 'inline', 'Cache-Control' => 'private, max-age=300', 'X-Content-Type-Options' => 'nosniff', 'Accept-Ranges' => 'bytes'];
        $range = request()->header('Range');
        if ($range && preg_match('/^bytes=(\d+)-(\d*)$/', $range, $matches)) {
            $start = (int) $matches[1];
            abort_if($start >= $size, 416);
            $end = $matches[2] === '' ? $size - 1 : min((int) $matches[2], $size - 1);
            abort_if($end < $start, 416);
            $headers['Content-Range'] = 'bytes '.$start.'-'.$end.'/'.$size;
            $headers['Content-Length'] = (string) ($end - $start + 1);
            return response(substr($binary, $start, $end - $start + 1), 206, $headers);
        }
        $headers['Content-Length'] = (string) $size;
        return response($binary, 200, $headers);
    }

    private function evolutionRequest()
    {
        $saved = DB::table('evolution_settings')->where('id', 1)->first();
        abort_unless($saved && $saved->server_url && $saved->api_key_encrypted, 422, 'Configure a URL e a API Key Global da Evolution primeiro.');
        return [rtrim($saved->server_url, '/'), Crypt::decryptString($saved->api_key_encrypted)];
    }

    public function createInstance()
    {
        $this->authorizeSettings();
        $data = request()->validate(['instance_name' => ['required', 'string', 'max:80', 'regex:/^[A-Za-z0-9_-]+$/'], 'users' => ['array'], 'users.*' => ['integer', 'exists:users,id']]);
        [$url, $key] = $this->evolutionRequest();
        try {
            $response = \Illuminate\Support\Facades\Http::timeout(25)->withHeaders(['apikey' => $key])->acceptJson()->post($url.'/instance/create', ['instanceName' => $data['instance_name'], 'integration' => 'WHATSAPP-BAILEYS', 'qrcode' => true]);
            if (!$response->successful()) throw new \RuntimeException('A Evolution API recusou a criação (HTTP '.$response->status().').');
            $qr = $response->json('qrcode.base64') ?? $response->json('base64') ?? null;
            if (!$qr) {
                $connect = \Illuminate\Support\Facades\Http::timeout(20)->withHeaders(['apikey' => $key])->acceptJson()->get($url.'/instance/connect/'.rawurlencode($data['instance_name']));
                $qr = $connect->json('base64') ?? $connect->json('qrcode.base64') ?? null;
            }
            $instanceId = DB::table('evolution_instances')->insertGetId(['instance_name' => $data['instance_name'], 'connection_status' => $qr ? 'connecting' : 'created', 'qr_code' => $qr, 'created_at' => now(), 'updated_at' => now()]);
            foreach ($data['users'] ?? [] as $userId) DB::table('evolution_instance_users')->insert(['instance_id' => $instanceId, 'user_id' => $userId]);
            if (DB::table('evolution_settings')->where('id', 1)->value('webhook_url')) {
                try { $this->configureAllWebhooks(); } catch (\Throwable $e) { report($e); }
            }
            return redirect()->route('admin.settings.evolution.connections')->with($qr ? 'success' : 'error', $qr ? 'Instância criada. Escaneie o QR Code para conectar.' : 'Instância criada, mas a API ainda não forneceu o QR Code. Clique em atualizar QR.');
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Não foi possível criar/conectar a instância: '.$e->getMessage())->withInput();
        }
    }

    public function refreshQr(int $id)
    {
        $this->authorizeSettings();
        [$url, $key] = $this->evolutionRequest();
        $instance = DB::table('evolution_instances')->find($id);
        abort_unless($instance, 404);
        $response = \Illuminate\Support\Facades\Http::timeout(20)->withHeaders(['apikey' => $key])->acceptJson()->get($url.'/instance/connect/'.rawurlencode($instance->instance_name));
        $qr = $response->json('base64') ?? $response->json('qrcode.base64');
        DB::table('evolution_instances')->where('id', $id)->update(['qr_code' => $qr, 'connection_status' => $qr ? 'connecting' : 'connected', 'updated_at' => now()]);
        return redirect()->route('admin.settings.evolution.connections')->with($qr ? 'success' : 'success', $qr ? 'Novo QR Code carregado.' : 'A API não retornou QR Code; a instância pode já estar conectada.');
    }

    public function instanceState(int $id)
    {
        $this->authorizeSettings();
        [$url, $key] = $this->evolutionRequest();
        $instance = DB::table('evolution_instances')->find($id);
        abort_unless($instance, 404);
        $response = \Illuminate\Support\Facades\Http::timeout(8)->withHeaders(['apikey' => $key])->acceptJson()->get($url.'/instance/connectionState/'.rawurlencode($instance->instance_name));
        $state = $response->json('instance.state') ?? $response->json('state') ?? 'close';
        $connected = $response->successful() && in_array(strtolower((string) $state), ['open', 'connected'], true);
        DB::table('evolution_instances')->where('id', $id)->update(['connection_status' => $connected ? 'connected' : 'connecting', 'qr_code' => $connected ? null : $instance->qr_code, 'updated_at' => now()]);
        return response()->json(['status' => $connected ? 'connected' : 'connecting']);
    }

    public function syncInstance(int $id)
    {
        $this->authorizeSettings();
        $instance = DB::table('evolution_instances')->find($id);
        abort_unless($instance, 404);
        $ok = $this->syncMessagesFromEvolution($instance->instance_name);
        return redirect()->route('admin.settings.evolution.connections')->with($ok ? 'success' : 'error', $ok ? 'Mensagens sincronizadas.' : 'Não foi possível sincronizar este canal.');
    }

    public function reconnectInstance(int $id)
    {
        $this->authorizeSettings();
        $instance = DB::table('evolution_instances')->find($id);
        abort_unless($instance, 404);
        try {
            [$url, $key] = $this->evolutionRequest();
            $http = \Illuminate\Support\Facades\Http::timeout(25)->withHeaders(['apikey' => $key])->acceptJson();
            $path = rawurlencode($instance->instance_name);
            $response = $instance->connection_status === 'connected'
                ? $http->post($url.'/instance/restart/'.$path)
                : $http->get($url.'/instance/connect/'.$path);
            if (!$response->successful()) throw new \RuntimeException('HTTP '.$response->status());
            $qr = $response->json('base64') ?? $response->json('qrcode.base64');
            $state = strtolower((string) ($response->json('instance.state') ?? $response->json('state') ?? ''));
            DB::table('evolution_instances')->where('id', $id)->update([
                'connection_status' => $qr ? 'connecting' : (in_array($state, ['open', 'connected'], true) ? 'connected' : 'connecting'),
                'qr_code' => $qr ?: (in_array($state, ['open', 'connected'], true) ? null : $instance->qr_code),
                'updated_at' => now(),
            ]);
            return redirect()->route('admin.settings.evolution.connections')->with('success', $qr ? 'Leia o QR Code para reconectar.' : 'Reconexão solicitada.');
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('admin.settings.evolution.connections')->with('error', 'Não foi possível reconectar este canal.');
        }
    }

    public function deleteInstance(int $id)
    {
        $this->authorizeSettings();
        $instance = DB::table('evolution_instances')->find($id);
        abort_unless($instance, 404);
        try {
            [$url, $key] = $this->evolutionRequest();
            $response = \Illuminate\Support\Facades\Http::timeout(25)->withHeaders(['apikey' => $key])->acceptJson()
                ->delete($url.'/instance/delete/'.rawurlencode($instance->instance_name));
            if (!$response->successful()) throw new \RuntimeException('HTTP '.$response->status());
            DB::transaction(function () use ($id) {
                DB::table('evolution_instance_users')->where('instance_id', $id)->delete();
                DB::table('evolution_instances')->where('id', $id)->delete();
            });
            return redirect()->route('admin.settings.evolution.connections')->with('success', 'Conexão excluída.');
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('admin.settings.evolution.connections')->with('error', 'Não foi possível excluir este canal.');
        }
    }

    public function updateAccess(int $id)
    {
        $this->authorizeSettings();
        $data = request()->validate(['is_active' => ['nullable', 'boolean'], 'include_groups' => ['nullable', 'boolean'], 'users' => ['array'], 'users.*' => ['integer', 'exists:users,id']]);
        abort_unless(DB::table('evolution_instances')->where('id', $id)->exists(), 404);
        $includeGroups = (bool) ($data['include_groups'] ?? false);
        DB::table('evolution_instances')->where('id', $id)->update(['is_active' => (bool) ($data['is_active'] ?? false), 'include_groups' => $includeGroups, 'updated_at' => now()]);
        $removedGroups = $includeGroups ? 0 : $this->purgeGroupMessages(DB::table('evolution_instances')->where('id', $id)->value('instance_name'));
        DB::table('evolution_instance_users')->where('instance_id', $id)->delete();
        foreach ($data['users'] ?? [] as $userId) DB::table('evolution_instance_users')->insert(['instance_id' => $id, 'user_id' => $userId]);
        return redirect()->route('admin.settings.evolution.connections')->with('success', $includeGroups ? 'Canal e permissões atualizados.' : 'Canal atualizado. Grupos ignorados; '.$removedGroups.' mensagem(ns) de grupo removida(s) do histórico.');
    }

    private function purgeGroupMessages(?string $instanceName = null): int
    {
        $messages = DB::table('evolution_messages')->where('remote_jid', 'like', '%@g.us');
        if ($instanceName) $messages->where('instance_name', $instanceName);
        $removed = $messages->delete();

        $events = DB::table('evolution_webhook_events')->where('event_name', 'like', '%MESSAGES_UPSERT%');
        if ($instanceName) $events->where('instance_name', $instanceName);
        foreach ($events->get(['id', 'payload']) as $event) {
            $payload = json_decode($event->payload ?? '', true) ?: [];
            $data = $payload['data'] ?? [];
            $items = isset($data[0]) ? $data : [$data];
            $isGroupEvent = collect($items)->contains(function ($item) {
                $key = is_array($item) ? ($item['key'] ?? []) : [];
                return str_ends_with((string) ($key['remoteJid'] ?? ''), '@g.us') || str_ends_with((string) ($key['remoteJidAlt'] ?? ''), '@g.us');
            });
            if ($isGroupEvent) DB::table('evolution_webhook_events')->where('id', $event->id)->delete();
        }

        return $removed;
    }

    public function receiveWebhook(?string $secret = null)
    {
        $settings = DB::table('evolution_settings')->where('id', 1)->first();
        if (!$secret || !$settings || !$settings->webhook_secret || !hash_equals((string) $settings->webhook_secret, $secret)) return response()->json(['received' => false], 403);
        $payload = request()->all();
        $instanceName = $payload['instance'] ?? data_get($payload, 'instanceName');
        $event = strtoupper(str_replace('.', '_', (string) ($payload['event'] ?? '')));
        $messageItems = [];
        if ($instanceName && str_contains($event, 'MESSAGES_UPSERT')) {
            $data = $payload['data'] ?? [];
            $messageItems = isset($data[0]) ? $data : [$data];
            $includeGroups = (bool) DB::table('evolution_instances')->where('instance_name', $instanceName)->value('include_groups');
            if (!$includeGroups) {
                $messageItems = array_values(array_filter($messageItems, function ($item) {
                    $key = is_array($item) ? ($item['key'] ?? []) : [];
                    return !str_ends_with((string) ($key['remoteJid'] ?? ''), '@g.us') && !str_ends_with((string) ($key['remoteJidAlt'] ?? ''), '@g.us');
                }));
                if (!$messageItems) return response()->json(['received' => true, 'ignored' => 'group_messages_disabled']);
                $payload['data'] = isset($data[0]) ? $messageItems : $messageItems[0];
            }
        }
        DB::table('evolution_webhook_events')->insert(['event_name' => (string) ($payload['event'] ?? 'unknown'), 'instance_name' => $instanceName, 'remote_id' => data_get($payload, 'data.key.id'), 'payload' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
        if ($instanceName && str_contains($event, 'CONNECTION_UPDATE')) {
            $state = strtolower((string) (data_get($payload, 'data.state') ?? data_get($payload, 'data.status') ?? ''));
            DB::table('evolution_instances')->where('instance_name', $instanceName)->update(['connection_status' => in_array($state, ['open', 'connected'], true) ? 'connected' : 'disconnected', 'updated_at' => now()]);
        }
        if ($instanceName && str_contains($event, 'MESSAGES_UPSERT')) {
            foreach ($messageItems as $item) {
                if (!is_array($item)) continue;
                $this->storeEvolutionMessage($instanceName, $item);
            }
        }
        return response()->json(['received' => true]);
    }
}

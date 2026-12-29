@push('styles')
<style>.evo-form{max-width:1000px;margin:24px auto}.evo-form form{padding:24px!important}.evo-form input{padding:10px 12px!important;border-radius:6px!important;margin-top:8px}.evo-form label{font-size:14px}.evo-form form>div{margin-bottom:24px}.evo-state{padding:18px 24px;margin-bottom:24px;background:#111827;border:1px solid #374151;border-radius:8px;color:#cbd5e1;display:flex;align-items:center;gap:16px}.evo-state img{width:100px;height:45px;object-fit:contain}.evo-state strong{display:block;font-size:16px}.evo-state p{margin-top:8px;font-size:13px}.evo-ok{color:#4ade80}.evo-actions{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-left:auto}.evo-state .evo-actions form{padding:0!important;margin:0!important}.evo-icon{width:36px;height:36px;padding:0!important;display:inline-flex;align-items:center;justify-content:center;border:1px solid #374151;border-radius:8px;background:#1f2937;color:#cbd5e1;cursor:pointer;transition:background .15s,color .15s,border-color .15s}.evo-icon:hover{background:#273449;color:#fff;border-color:#52627a}.evo-icon-danger:hover{background:#451f28;color:#fca5a5;border-color:#7f1d1d}.evo-icon svg{width:17px;height:17px}.evo-refresh-result{color:#86efac;font-size:13px;font-weight:600;white-space:nowrap}.evo-refresh-result.evo-badge-error{color:#fca5a5}.evo-icon.is-loading svg{animation:evo-spin .8s linear infinite}@keyframes evo-spin{to{transform:rotate(360deg)}}.evo-instances{margin-top:20px;padding:20px;background:#111827;border:1px solid #374151;border-radius:8px;color:#cbd5e1}.evo-instances li{padding:10px 0;border-bottom:1px solid #374151}.evo-instances li:last-child{border:0}</style>
@endpush
<x-admin::layouts><div class="evo-form">
    <x-slot:title>Evolution API</x-slot>
    <div class="mb-7 flex items-center justify-between">
        <h1 class="text-xl font-bold dark:text-white">Evolution API</h1>
        <a href="{{ route('admin.settings.evolution.connections') }}" class="secondary-button">Conexões WhatsApp</a>
    </div>
    @if($connection)
<section class="evo-state"><img src="{{ asset('images/integrations/evolution.png') }}" alt="Evolution API"><div><strong class="{{ ($connection->connection_status ?? '') === 'connected' ? 'evo-ok' : '' }}">{{ ($connection->connection_status ?? '') === 'connected' ? '✓ Conectado' : (($connection->connection_status ?? '') === 'error' ? 'Falha na conexão' : (($connection->connection_status ?? '') === 'disconnected' ? 'Desconectado' : 'Configuração salva · aguardando validação')) }}</strong>@if(!empty($connection->server_url) && ($connection->connection_status ?? '') !== 'disconnected')<p>{{ $connection->server_url }}</p>@endif</div>
    @if(!empty($connection->api_key_encrypted) && !empty($connection->server_url))
    <div class="evo-actions">
        @if(($connection->connection_status ?? '') === 'connected')<form method="POST" action="{{ route('admin.settings.evolution.refresh') }}" data-evo-refresh-form>@csrf<button type="submit" class="evo-icon" title="Verificar conexão" aria-label="Verificar conexão" data-evo-refresh><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 7v5h-5M4 17v-5h5"/><path d="M5.6 9A7 7 0 0 1 18 6l2 2M4 16l2 2a7 7 0 0 0 12.4-3"/></svg></button></form><span class="evo-refresh-result" role="status" aria-live="polite" id="evo-connection-status" hidden></span><form method="POST" action="{{ route('admin.settings.evolution.disconnect') }}" onsubmit="return confirm('Desconectar e remover URL e API Key salvas?')">@csrf<button type="submit" class="evo-icon evo-icon-danger" title="Desconectar" aria-label="Desconectar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 15-3 3a4.24 4.24 0 0 1-6-6l3-3" transform="translate(3 0)"/><path d="m15 9 3-3a4.24 4.24 0 0 1 6 6l-3 3" transform="translate(-3 0)"/><path d="m8 16 8-8"/><path d="m9 8 7 7"/></svg></button></form>@endif
    </div>
    @endif
</section>
@endif
@if(!$connection || ($connection->connection_status ?? '') !== 'connected')
<form method="POST" action="{{ route('admin.settings.evolution.save') }}" class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
        @csrf
        @if(session('success'))<p class="mb-4 text-green-600">{{ session('success') }}</p>@endif
        @if(session('error'))<p class="mb-4 text-red-600">{{ session('error') }}</p>@endif
        @if($errors->any())<p class="mb-4 text-red-600">{{ $errors->first() }}</p>@endif
        <div class="mb-5 flex flex-col gap-2">
            <label for="server_url" class="font-medium dark:text-white">Server URL</label>
            <input id="server_url" name="server_url" type="url" required value="{{ old('server_url', $connection->server_url ?? '') }}" placeholder="https://evolution.exemplo.com" class="w-full rounded border border-gray-300 px-3 py-2 dark:border-gray-800 dark:bg-gray-950 dark:text-white">
        </div>
        <div class="mb-5 flex flex-col gap-2">
            <label for="api_key" class="font-medium dark:text-white">API Key Global</label>
            <input id="api_key" name="api_key" type="password" autocomplete="new-password" {{ $connection && !empty($connection->api_key_encrypted) ? '' : 'required' }} placeholder="{{ $connection && !empty($connection->api_key_encrypted) ? 'Chave salva. Preencha para substituir.' : 'Digite a chave global' }}" class="w-full rounded border border-gray-300 px-3 py-2 dark:border-gray-800 dark:bg-gray-950 dark:text-white">
        </div>
        <button type="submit" class="primary-button">Salvar e validar conexão</button>
    </form>
    @endif
    @push('scripts')
    <script>
        document.addEventListener('submit', async (event) => {
            const form = event.target.closest('[data-evo-refresh-form]');
            if (! form) return;

            event.preventDefault();
            const button = form.querySelector('[data-evo-refresh]');
            const badge = document.getElementById('evo-connection-status');
            button.disabled = true;
            button.classList.add('is-loading');
            badge.hidden = false;
            badge.classList.remove('evo-badge-error');
            badge.textContent = 'Verificando conexão…';

            let connected = false;
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    credentials: 'same-origin',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                });
                const result = await response.json();
                connected = response.ok && result.status === 'connected';
                badge.textContent = connected ? 'Conexão OK' : 'Falha na conexão';
                badge.classList.toggle('evo-badge-error', ! connected);
            } catch (error) {
                badge.textContent = 'Falha na conexão';
                badge.classList.add('evo-badge-error');
            } finally {
                button.disabled = false;
                button.classList.remove('is-loading');
            }

            if (! connected) window.setTimeout(() => window.location.reload(), 900);
        });
    </script>
    @endpush
</div></x-admin::layouts>

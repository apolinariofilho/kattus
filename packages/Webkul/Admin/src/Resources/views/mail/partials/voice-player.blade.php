@php
    $audioAvatar = $entry->from_me ? ($selected->channel_picture_url ?? null) : ($selected->picture_url ?? null);
    $audioName = $entry->from_me ? $selected->instance_name : ($selected->name ?: 'Contato');
@endphp
<div class="ki-audio-player" data-voice-player>
    <audio hidden preload="metadata" src="{{ route('admin.mail.whatsapp.media', $entry->id) }}"></audio>
    <span class="ki-voice-avatar">@if($audioAvatar)<img src="{{ $audioAvatar }}" alt="Foto de {{ $audioName }}" loading="lazy">@else<span aria-label="{{ $audioName }}">{{ mb_substr($audioName,0,1) }}</span>@endif<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="9" y="2" width="6" height="12" rx="3"/><path d="M5 10a7 7 0 0 0 14 0M12 17v5"/></svg></span>
    <button class="ki-voice-play" type="button" data-voice-play aria-label="Reproduzir áudio" aria-pressed="false"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path data-voice-symbol d="M8 5v14l11-7z"/></svg></button>
    <div class="ki-voice-track"><input type="range" min="0" max="1000" step="1" value="0" data-voice-seek aria-label="Posição do áudio" disabled><div class="ki-voice-meta"><span data-voice-time>0:00</span><span data-voice-error role="status" hidden></span><button type="button" data-voice-speed aria-label="Velocidade de reprodução: 1 vez">1×</button></div></div>
</div>

@php
    $preview = $message->list_preview;
    $paths = [
        'audio' => 'M9 5a3 3 0 0 1 6 0v7a3 3 0 0 1-6 0V5Zm-3 6v1a6 6 0 0 0 12 0v-1M12 18v4m-3 0h6',
        'image' => 'M3 3h18v18H3z M3 16l5-5 4 4 3-3 6 6 M15 7h.01',
        'video' => 'M3 5h13v14H3z M16 10l5-4v12l-5-4',
        'document' => 'M5 2h9l5 5v15H5z M14 2v6h5 M8 13h8m-8 4h6',
        'sticker' => 'M4 3h16v12l-6 6H4z M14 21v-6h6',
        'contact' => 'M12 3a4 4 0 1 0 0 8 4 4 0 0 0 0-8 M4 22v-3a8 8 0 0 1 16 0v3',
        'location' => 'M12 22S4 13 4 9a8 8 0 0 1 16 0c0 4-8 13-8 13 M12 6a3 3 0 1 0 0 6 3 3 0 0 0 0-6',
    ];
    $statusLabels = ['read'=>'Lida', 'delivered'=>'Entregue', 'sent'=>'Enviada', 'pending'=>'Aguardando envio', 'failed'=>'Falha no envio'];
@endphp
<p class="ki-conversation-preview">
    @if($preview['from_me'] && $preview['status'])
        <span class="ki-delivery {{ $preview['status'] === 'read' ? 'is-read' : '' }}" role="img" aria-label="{{ $statusLabels[$preview['status']] }}" title="{{ $statusLabels[$preview['status']] }}">@if(in_array($preview['status'], ['read','delivered']))✓✓@elseif($preview['status'] === 'sent')✓@elseif($preview['status'] === 'failed')!@else◷@endif</span>
    @endif
    @if($preview['kind'])<svg class="ki-preview-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $paths[$preview['kind']] }}"/></svg>@endif
    <span>{{ $preview['duration'] ?: \Illuminate\Support\Str::limit($preview['text'], 65) }}</span>
    @if($preview['kind'] === 'audio')<span class="ki-sr-only">Áudio</span>@endif
</p>

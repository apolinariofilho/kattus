@php
    $messageTime = $message->sent_at ? \Carbon\Carbon::parse($message->sent_at)->timezone(config('app.timezone')) : null;
    $today = now(config('app.timezone'))->startOfDay();
    $timeLabel = $messageTime ? ($messageTime->isSameDay($today) ? $messageTime->format('H:i') : ($messageTime->isSameDay($today->copy()->subDay()) ? 'Ontem' : $messageTime->format($messageTime->year === $today->year ? 'd/m' : 'd/m/Y'))) : '';
@endphp
@if($messageTime)<time class="ki-conversation-time" datetime="{{ $messageTime->toIso8601String() }}" title="{{ $messageTime->format('d/m/Y H:i') }}">{{ $timeLabel }}</time>@endif

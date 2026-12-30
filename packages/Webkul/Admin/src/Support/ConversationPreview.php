<?php

namespace Webkul\Admin\Support;

final class ConversationPreview
{
    public static function make(string $body, bool $fromMe, array $meta = []): array
    {
        $type = strtolower((string) ($meta['type'] ?? ''));
        $types = ['audiomessage' => ['audio', 'Áudio'], 'imagemessage' => ['image', 'Foto'], 'videomessage' => ['video', 'Vídeo'], 'documentmessage' => ['document', 'Documento'], 'stickermessage' => ['sticker', 'Figurinha'], 'contactmessage' => ['contact', 'Contato'], 'contactsarraymessage' => ['contact', 'Contatos'], 'locationmessage' => ['location', 'Localização']];
        foreach ($types as $technical => $media) {
            if ($type === $technical || $body === $technical || strcasecmp($body, $technical) === 0) {
                [$kind, $label] = $media;
                break;
            }
        }
        if (! isset($kind)) {
            foreach (['Áudio:' => ['audio', 'Áudio'], 'Imagem:' => ['image', 'Foto'], 'Foto:' => ['image', 'Foto'], 'Vídeo:' => ['video', 'Vídeo'], 'Documento:' => ['document', 'Documento'], 'Arquivo:' => ['document', 'Documento']] as $prefix => $media) {
                if (str_starts_with($body, $prefix)) { [$kind, $label] = $media; break; }
            }
        }
        $seconds = $meta['seconds'] ?? null;
        $duration = isset($kind) && $kind === 'audio' && is_numeric($seconds) && $seconds > 0
            ? intdiv((int) $seconds, 60).':'.str_pad((string) ((int) $seconds % 60), 2, '0', STR_PAD_LEFT) : null;
        $status = strtoupper((string) ($meta['status'] ?? ''));
        $state = match ($status) {
            'READ', 'PLAYED', '4', '5' => 'read',
            'DELIVERY_ACK', '3' => 'delivered',
            'SERVER_ACK', 'SENT', '2' => 'sent',
            'PENDING', '1' => 'pending',
            'ERROR', 'FAILED', '0' => 'failed',
            default => null,
        };
        return ['kind' => $kind ?? null, 'text' => $label ?? (preg_match('/^[a-zA-Z]+Message$/', $body) ? 'Mensagem' : ($body ?: 'Mensagem')), 'duration' => $duration, 'status' => $fromMe ? $state : null, 'from_me' => $fromMe];
    }
}

<?php

namespace Webkul\Admin\Support;

final class WhatsappMessage
{
    public static function content(array $payload): array
    {
        $message = $payload['message'] ?? [];
        for ($depth = 0; $depth < 5 && is_array($message); $depth++) {
            $nested = null;
            foreach (['ephemeralMessage', 'viewOnceMessage', 'viewOnceMessageV2', 'documentWithCaptionMessage'] as $wrapper) {
                if (isset($message[$wrapper]['message'])) { $nested = $message[$wrapper]['message']; break; }
            }
            if ($nested === null) break;
            $message = $nested;
        }
        return is_array($message) ? $message : [];
    }
}

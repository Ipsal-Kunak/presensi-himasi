<?php

namespace App\Services;

use App\Models\Event;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;

class QRCodeService
{
    /**
     * Generate QR Code SVG string for an event URL.
     */
    public function generateSvg(string $qrToken, int $size = 400): string
    {
        $url = route('presensi.show', ['qr_token' => $qrToken]);
        return QrCode::size($size)
            ->format('svg')
            ->style('round')
            ->margin(1)
            ->generate($url);
    }

    /**
     * Regenerate unique UUID for event QR token.
     */
    public function regenerateToken(Event $event): Event
    {
        $event->update([
            'qr_token' => (string) Str::uuid(),
        ]);

        return $event->fresh();
    }
}

<?php

namespace App\Services;

use App\Models\Event;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;

class QRCodeService
{
    /**
     * Window duration in seconds for dynamic rotation.
     */
    public const WINDOW_SECONDS = 30;

    /**
     * Generate QR Code SVG string for an event URL.
     */
    public function generateSvg(string $qrToken, int $size = 400): string
    {
        $url = route('presensi.show', ['qr_token' => $qrToken]);
        return QrCode::size($size)
            ->format('svg')
            ->margin(1)
            ->generate($url);
    }

    /**
     * Generate QR Code SVG string for a Member Personal Token.
     */
    public function generateMemberQrSvg(string $personalQrToken, int $size = 300): string
    {
        return QrCode::size($size)
            ->format('svg')
            ->margin(1)
            ->generate($personalQrToken);
    }

    /**
     * Generate 3-Digit PIN deterministically for an event in a 30-second time window.
     */
    public function generate3DigitPin(Event $event, ?int $timestamp = null): string
    {
        $now = $timestamp ?? time();
        $window = (int) floor($now / static::WINDOW_SECONDS);
        $secret = config('app.key', 'HIMASI_PRESENSI_SECRET');
        
        $hash = hash_hmac('sha256', "PIN_{$event->id}_{$window}", $secret);
        $num = hexdec(substr($hash, 0, 6)) % 1000;

        return sprintf('%03d', $num);
    }

    /**
     * Verify user input 3-digit PIN against current and previous 30-second window.
     */
    public function verify3DigitPin(Event $event, string $inputPin): bool
    {
        $inputPin = str_pad(trim($inputPin), 3, '0', STR_PAD_LEFT);
        $now = time();

        // Check current window
        $currentPin = $this->generate3DigitPin($event, $now);
        if (hash_equals($currentPin, $inputPin)) {
            return true;
        }

        // Check previous window for network latency tolerance
        $prevPin = $this->generate3DigitPin($event, $now - static::WINDOW_SECONDS);
        if (hash_equals($prevPin, $inputPin)) {
            return true;
        }

        return false;
    }

    /**
     * Generate 30-second dynamic QR token string.
     */
    public function generateTimeBasedQrToken(Event $event, ?int $timestamp = null): string
    {
        $now = $timestamp ?? time();
        $window = (int) floor($now / static::WINDOW_SECONDS);
        $secret = config('app.key', 'HIMASI_PRESENSI_SECRET');

        return substr(hash_hmac('sha256', "QR_{$event->id}_{$window}", $secret), 0, 32);
    }

    /**
     * Verify time-based QR token.
     */
    public function verifyTimeBasedQrToken(Event $event, string $token): bool
    {
        $now = time();
        $currentToken = $this->generateTimeBasedQrToken($event, $now);
        if (hash_equals($currentToken, $token)) {
            return true;
        }

        $prevToken = $this->generateTimeBasedQrToken($event, $now - static::WINDOW_SECONDS);
        if (hash_equals($prevToken, $token)) {
            return true;
        }

        // Also check event's DB qr_token if fallback
        if ($event->qr_token && hash_equals($event->qr_token, $token)) {
            return true;
        }

        return false;
    }

    /**
     * Get remaining seconds in current 30-second window.
     */
    public function getRemainingSeconds(?int $timestamp = null): int
    {
        $now = $timestamp ?? time();
        $elapsed = $now % static::WINDOW_SECONDS;
        return static::WINDOW_SECONDS - $elapsed;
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

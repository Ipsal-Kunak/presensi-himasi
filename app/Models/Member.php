<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'division_id',
        'kode_presensi',
        'personal_qr_token',
        'nim',
        'phone',
        'photo',
        'status',
    ];

    protected static function booted(): void
    {
        static::creating(function (Member $member) {
            if (empty($member->personal_qr_token)) {
                $member->personal_qr_token = static::generatePersonalQrToken();
            }
        });
    }

    /**
     * Generate a unique 3-digit presensi code.
     */
    public static function generateUniqueKodePresensi(): string
    {
        do {
            $code = sprintf('%03d', rand(1, 999));
        } while (static::where('kode_presensi', $code)->exists());

        return $code;
    }

    /**
     * Generate a unique personal QR token for member card scanning.
     */
    public static function generatePersonalQrToken(): string
    {
        do {
            $token = 'MBR-' . strtoupper(Str::random(12));
        } while (static::where('personal_qr_token', $token)->exists());

        return $token;
    }

    /**
     * Get existing personal QR token or generate a new one if empty.
     */
    public function getOrGeneratePersonalQrToken(): string
    {
        if (empty($this->personal_qr_token)) {
            $token = static::generatePersonalQrToken();
            $this->update(['personal_qr_token' => $token]);
            return $token;
        }

        return $this->personal_qr_token;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'division_id',
        'kode_presensi',
        'nim',
        'phone',
        'photo',
        'status',
    ];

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

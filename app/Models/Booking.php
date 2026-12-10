<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    use HasFactory;

    public const MENUNGGU_PEMBAYARAN  = 'menunggu_pembayaran';
    public const MENUNGGU_VERIFIKASI  = 'menunggu_verifikasi';
    public const TERKONFIRMASI        = 'terkonfirmasi';
    public const DIBATALKAN           = 'dibatalkan';

    protected $fillable = [
        'code', 'user_id', 'trip_id', 'participants_count',
        'price_per_person', 'total_price', 'contact_phone', 'notes', 'status',
    ];

    public static function generateCode(): string
    {
        return 'BK-' . strtoupper(substr(uniqid(), -6)) . '-' . now()->format('ymd');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function participants(): HasMany
    {
        return $this->hasMany(BookingParticipant::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function cancellation(): HasOne
    {
        return $this->hasOne(Cancellation::class);
    }
}

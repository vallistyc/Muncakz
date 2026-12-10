<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cancellation extends Model
{
    use HasFactory;

    public const DIAJUKAN  = 'diajukan';
    public const DISETUJUI = 'disetujui';
    public const DITOLAK   = 'ditolak';

    protected $fillable = [
        'booking_id', 'user_id', 'reason', 'days_before',
        'refund_percent', 'refund_amount', 'status',
        'processed_by', 'processed_at', 'note',
    ];

    protected function casts(): array
    {
        return ['processed_at' => 'datetime'];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trip extends Model
{
    use HasFactory;

    public const BUKA     = 'buka';
    public const PENUH    = 'penuh';
    public const DITUTUP  = 'ditutup';
    public const SELESAI  = 'selesai';

    protected $fillable = [
        'mountain_id', 'title', 'departure_date', 'return_date',
        'meeting_point', 'price', 'quota', 'difficulty', 'description', 'status',
    ];

    protected function casts(): array
    {
        return [
            'departure_date' => 'date',
            'return_date'    => 'date',
        ];
    }

    public function remainingQuota(): int
    {
        return max(0, $this->quota - $this->booked_count);
    }

    public function mountain(): BelongsTo
    {
        return $this->belongsTo(Mountain::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}

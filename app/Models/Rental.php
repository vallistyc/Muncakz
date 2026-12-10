<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Rental extends Model
{
    use HasFactory;

    public const DIAJUKAN    = 'diajukan';
    public const DISETUJUI   = 'disetujui';
    public const DITOLAK     = 'ditolak';
    public const DIKEMBALIKAN = 'dikembalikan';

    protected $fillable = [
        'code', 'user_id', 'start_date', 'end_date', 'days',
        'total_price', 'status', 'approved_by', 'approved_at', 'note',
    ];

    protected function casts(): array
    {
        return [
            'start_date'  => 'date',
            'end_date'    => 'date',
            'approved_at' => 'datetime',
        ];
    }

    public static function generateCode(): string
    {
        return 'RT-' . strtoupper(substr(uniqid(), -6)) . '-' . now()->format('ymd');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(RentalItem::class);
    }

    public function gearReturn(): HasOne
    {
        return $this->hasOne(GearReturn::class);
    }
}

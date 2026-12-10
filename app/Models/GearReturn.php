<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GearReturn extends Model
{
    protected $fillable = [
        'rental_id', 'received_by', 'returned_at', 'late_days',
        'condition', 'damage_fee', 'late_fee', 'fine_amount', 'note',
    ];

    protected function casts(): array
    {
        return ['returned_at' => 'date'];
    }

    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class);
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}

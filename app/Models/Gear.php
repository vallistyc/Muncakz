<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gear extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'category', 'price_per_day', 'stock', 'description'];

    public function rentalItems(): HasMany
    {
        return $this->hasMany(RentalItem::class);
    }

    public function rentals(): BelongsToMany
    {
        return $this->belongsToMany(Rental::class, 'rental_items')
            ->withPivot('qty', 'price_per_day', 'subtotal')
            ->withTimestamps();
    }
}

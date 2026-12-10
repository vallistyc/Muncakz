<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained()->cascadeOnDelete();
            $table->foreignId('gear_id')->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('qty');
            $table->unsignedInteger('price_per_day');
            $table->unsignedInteger('subtotal');
            $table->timestamps();
        });

        DB::statement('ALTER TABLE rental_items ADD CONSTRAINT rental_items_qty_check CHECK (qty > 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_items');
    }
};

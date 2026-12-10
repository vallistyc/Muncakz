<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gears', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('category', 50);
            $table->unsignedInteger('price_per_day');
            $table->integer('stock');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        DB::statement('ALTER TABLE gears ADD CONSTRAINT gears_stock_check CHECK (stock >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('gears');
    }
};

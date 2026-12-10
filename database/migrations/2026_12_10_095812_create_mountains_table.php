<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mountains', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('province', 100);
            $table->string('regency', 100)->nullable();
            $table->unsignedSmallInteger('elevation_masl');
            $table->string('basecamp', 150)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mountains');
    }
};

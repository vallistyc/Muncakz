<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gear_returns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->unique()->constrained()->restrictOnDelete();
            $table->foreignId('received_by')->constrained('users')->restrictOnDelete();
            $table->date('returned_at');
            $table->unsignedSmallInteger('late_days')->default(0);
            $table->string('condition', 20);
            $table->unsignedInteger('damage_fee')->default(0);
            $table->unsignedInteger('late_fee')->default(0);
            $table->unsignedInteger('fine_amount')->default(0);
            $table->string('note', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gear_returns');
    }
};

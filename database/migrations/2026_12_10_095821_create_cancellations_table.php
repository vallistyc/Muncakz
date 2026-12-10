<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cancellations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->unique()->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->text('reason');
            $table->integer('days_before');
            $table->unsignedTinyInteger('refund_percent');
            $table->unsignedInteger('refund_amount');
            $table->string('status', 20)->default('diajukan');
            $table->foreignId('processed_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->dateTime('processed_at')->nullable();
            $table->string('note', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cancellations');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mountain_id')->constrained()->restrictOnDelete();
            $table->string('title', 150);
            $table->date('departure_date');
            $table->date('return_date');
            $table->string('meeting_point', 150);
            $table->unsignedInteger('price');
            $table->unsignedSmallInteger('quota');
            $table->unsignedSmallInteger('booked_count')->default(0);
            $table->string('difficulty', 20)->default('menengah'); // pemula, menengah, sulit
            $table->text('description')->nullable();
            $table->string('status', 20)->default('buka'); // buka, penuh, ditutup, selesai
            $table->timestamps();
            $table->index('status');
        });

        DB::statement('ALTER TABLE trips ADD CONSTRAINT trips_booked_count_check CHECK (booked_count >= 0)');
        DB::statement('ALTER TABLE trips ADD CONSTRAINT trips_quota_check CHECK (quota >= booked_count)');
        DB::statement('ALTER TABLE trips ADD CONSTRAINT trips_dates_check CHECK (return_date >= departure_date)');
    }

    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};

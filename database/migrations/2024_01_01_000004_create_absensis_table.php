<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sesi_id')->constrained('sesis')->cascadeOnDelete();
            $table->foreignId('coach_id')->constrained('coaches')->cascadeOnDelete();
            $table->dateTime('checkin_at');
            $table->decimal('latitude_checkin', 10, 7);
            $table->decimal('longitude_checkin', 10, 7);
            $table->integer('jarak_meter');
            $table->enum('status', ['HADIR', 'TERLAMBAT']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};

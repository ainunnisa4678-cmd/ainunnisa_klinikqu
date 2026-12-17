<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained('pasiens')->cascadeOnDelete();
            $table->foreignId('jadwal_dokter_id')->constrained('jadwal_dokters')->cascadeOnDelete();
            $table->unsignedInteger('nomor_antrian')->nullable();
            $table->text('keluhan')->nullable();
            $table->string('surat_rujukan', 255)->nullable();
            $table->string('status', 20)->default('menunggu');
            $table->timestamps();

            $table->index(['jadwal_dokter_id', 'status']);
            $table->index(['pasien_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasis');
    }
};

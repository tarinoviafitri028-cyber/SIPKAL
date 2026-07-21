<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pergerakan_kapals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kapal_id')->constrained('kapals')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users');
            $table->enum('status_pergerakan', ['IN', 'OUT', 'PASS']);
            $table->dateTime('waktu_kejadian');
            $table->string('pelabuhan_asal', 100)->nullable();
            $table->string('pelabuhan_tujuan', 100)->nullable();
            $table->string('operator_vhf', 10)->nullable();
            $table->dateTime('eta')->nullable();
            $table->unsignedInteger('jumlah_penumpang_dn')->nullable();
            $table->unsignedInteger('jumlah_penumpang_ln')->nullable();
            $table->unsignedInteger('kendaraan_r2')->nullable();
            $table->unsignedInteger('kendaraan_r3')->nullable();
            $table->unsignedInteger('kendaraan_r4')->nullable();
            $table->unsignedInteger('kendaraan_r6')->nullable();
            $table->unsignedInteger('kendaraan_bus')->nullable();
            $table->text('keterangan_muatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pergerakan_kapals');
    }
};

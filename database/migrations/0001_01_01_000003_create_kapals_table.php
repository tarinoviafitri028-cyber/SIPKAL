<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kapals', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kapal', 100);
            $table->string('jenis_kapal', 20);
            $table->string('callsign', 20)->nullable();
            $table->string('mmsi', 20)->unique()->nullable();
            $table->string('flag', 10)->nullable();
            $table->decimal('gt', 10, 2)->nullable();
            $table->decimal('panjang', 8, 2)->nullable();
            $table->decimal('lebar', 8, 2)->nullable();
            $table->string('agen', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kapals');
    }
};

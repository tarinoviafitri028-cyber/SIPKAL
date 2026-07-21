<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catatan_pergerakans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pergerakan_id')->constrained('pergerakan_kapals')->cascadeOnDelete();
            $table->text('isi_catatan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catatan_pergerakans');
    }
};

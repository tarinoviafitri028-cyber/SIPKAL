<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pergerakan_kapals', function (Blueprint $table) {
            $table->foreignId('tk_kapal_id')->nullable()->after('kapal_id')
                ->constrained('kapals')->nullOnDelete();
            $table->string('muatan', 200)->nullable()->after('keterangan_muatan');
        });
    }

    public function down(): void
    {
        Schema::table('pergerakan_kapals', function (Blueprint $table) {
            $table->dropForeign(['tk_kapal_id']);
            $table->dropColumn(['tk_kapal_id', 'muatan']);
        });
    }
};

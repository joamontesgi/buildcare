<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('matriculados', 'periodo_papa')) {
            return;
        }

        Schema::table('matriculados', function (Blueprint $table) {
            $table->dropColumn('periodo_papa');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('matriculados', function (Blueprint $table) {
            $table->string('periodo_papa')->nullable()->after('porcentaje_avance');
        });
    }
};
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
        Schema::table('matriculados', function (Blueprint $table) {
            $table->string('periodo', 16)->nullable()->index()->after('porcentaje_avance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('matriculados', function (Blueprint $table) {
            $table->dropIndex(['periodo']);
            $table->dropColumn('periodo');
        });
    }
};
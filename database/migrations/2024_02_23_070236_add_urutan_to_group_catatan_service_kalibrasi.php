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
        Schema::table('group_catatan_service_kalibrasi', function (Blueprint $table) {
            //
            $table->integer('urutan')->default(0)->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('group_catatan_service_kalibrasi', function (Blueprint $table) {
            //
            $table->dropColumn('urutan');
        });
    }
};

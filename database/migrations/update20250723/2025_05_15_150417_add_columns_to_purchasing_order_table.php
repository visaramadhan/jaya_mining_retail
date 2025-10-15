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
        Schema::table('purchasing_order', function (Blueprint $table) {
            //
            $table->bigInteger('jumlah_dibayar')->nullable()->after('total');
            $table->string('referensi')->nullable()->after('no_seri_faktur');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchasing_order', function (Blueprint $table) {
            //
            $table->dropColumn(['jumlah_dibayar', 'referensi']);
        });
    }
};

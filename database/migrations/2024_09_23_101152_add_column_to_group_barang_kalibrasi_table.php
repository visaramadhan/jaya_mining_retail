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
        Schema::table('group_barang_kalibrasi', function (Blueprint $table) {
            //
            $table->bigInteger('biaya_pengiriman')->nullable()->after('harga');
            $table->bigInteger('jumlah_dibayar')->nullable()->after('biaya_pengiriman');
            $table->bigInteger('selisih')->nullable()->after('jumlah_dibayar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('group_barang_kalibrasi', function (Blueprint $table) {
            //
            $table->dropColumn('biaya_pengiriman');
            $table->dropColumn('jumlah_dibayar');
            $table->dropColumn('selisih');
        });
    }
};

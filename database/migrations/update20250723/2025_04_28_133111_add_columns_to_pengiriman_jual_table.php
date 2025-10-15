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
        Schema::table('pengiriman_jual', function (Blueprint $table) {
            //
            $table->date('tanggal_pengiriman')->nullable()->after('nomor_resi');
            $table->tinyInteger('berat')->default(0)->after('tanggal_pengiriman');
            $table->tinyInteger('jumlah_koli')->default(0)->after('berat');
            $table->tinyInteger('estimasi_perkiraan')->default(1)->after('jumlah_koli');
            $table->integer('harga')->default(0)->after('estimasi_perkiraan');
            $table->tinyInteger('jumlah_hari')->default(0)->after('harga');
            $table->string('lokasi_tujuan')->nullable()->after('harga');
            $table->string('provinsi_tujuan')->nullable()->after('lokasi_tujuan');
            $table->string('keterangan')->nullable()->after('provinsi_tujuan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengiriman_jual', function (Blueprint $table) {
            //
            $table->dropColumns([
                'tanggal_pengiriman',
                'berat',
                'jumlah_koli',
                'estimasi_perkiraan',
                'harga',
                'jumlah_hari',
                'lokasi_tujuan',
                'provinsi_tujuan',
                'keterangan'
            ]);
        });
    }
};

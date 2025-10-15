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
            $table->tinyInteger('status_pengiriman')->default(0)->after('nomor_resi'); //0 = diproses, 1 = dikemas, 2 = diserahkan ke kurir, 3 = dalam perjalanan, 4 = diterima, 5 = cancel, 6 = dikembalikan, 7 = pending
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengiriman_jual', function (Blueprint $table) {
            //
            $table->dropColumn('status_pengiriman');
        });
    }
};

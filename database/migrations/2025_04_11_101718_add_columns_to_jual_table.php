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
        Schema::table('jual', function (Blueprint $table) {
            //
            $table->string('mekanisme_payment')->nullable()->after('status_transaksi');
            $table->string('pihak_pengirim')->nullable()->after('mekanisme_payment');
            $table->string('mekanisme_pengirim')->nullable()->after('pihak_pengirim');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jual', function (Blueprint $table) {
            //
            $table->dropColumns(['mekanisme_payment', 'pihak_pengirim', 'mekanisme_pengirim']);
        });
    }
};

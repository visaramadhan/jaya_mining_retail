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
        Schema::table('nomor_invoices', function (Blueprint $table) {
            //
            $table->date('tgl_cetak_invoice')->nullable()->after('tgl_jatuh_tempo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nomor_invoices', function (Blueprint $table) {
            //
            $table->dropColumn('tgl_cetak_invoice');
        });
    }
};

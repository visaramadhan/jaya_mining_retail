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
            $table->string('no_faktur')->nullable()->after('status_pembayaran');
            $table->date('tgl_faktur')->nullable()->after('no_faktur');
            $table->string('no_bupot')->nullable()->after('tgl_faktur');
            $table->string('status_cash_top')->default('top')->after('no_bupot'); //top, cash
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nomor_invoices', function (Blueprint $table) {
            //
            $table->dropColumn('no_faktur');
            $table->dropColumn('tgl_faktur');
            $table->dropColumn('no_bupot');
            $table->dropColumn('status_cash_top');
        });
    }
};

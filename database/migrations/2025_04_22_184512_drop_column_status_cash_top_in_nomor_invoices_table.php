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
            $table->dropColumn('status_cash_top');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nomor_invoices', function (Blueprint $table) {
            //
            $table->string('status_cash_top')->nullable()->after('no_bupot');
        });
    }
};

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
        Schema::table('group_item_purchasing_order', function (Blueprint $table) {
            //
            $table->bigInteger('jumlah_dibayar')->after('ppn')->nullable();
            $table->text('dokumen_purchase_order')->after('jumlah_dibayar')->nullable();
            $table->text('dokumen_invoice')->after('dokumen_purchase_order')->nullable();
            $table->text('dokumen_faktur')->after('dokumen_invoice')->nullable();
            $table->text('dokumen_delivery_note')->after('dokumen_faktur')->nullable();
            $table->text('dokumen_kwitansi')->after('dokumen_delivery_note')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('group_item_purchasing_order', function (Blueprint $table) {
            //
        });
    }
};

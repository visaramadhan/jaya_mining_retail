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
            $table->dropColumn(['supplier', 'alamat_supplier', 'referensi', 'batas_waktu_pengiriman']);
            $table->foreignId('vendor_id')->after('id')->constrained('vendors')->onDelete('cascade');
            $table->date('tgl_jatuh_tempo')->after('tgl_po')->nullable();
            $table->string('jenis_pembayaran')->after('tgl_jatuh_tempo');
            $table->string('no_invoice')->nullable()->after('jenis_pembayaran');
            $table->string('no_seri_faktur')->nullable()->after('no_invoice');
            $table->string('status_po')->default('draft')->after('no_seri_faktur');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchasing_order', function (Blueprint $table) {
            //
            $table->string('supplier')->after('id');
            $table->string('alamat_supplier')->after('supplier');
            $table->string('referensi')->after('alamat_supplier');
            $table->date('batas_waktu_pengiriman')->after('referensi');
            $table->dropForeign(['vendor_id']);
            $table->dropColumn(['vendor_id', 'tgl_jatuh_tempo', 'jenis_pembayaran', 'no_invoice', 'no_seri_faktur', 'status_po']);
        });
    }
};

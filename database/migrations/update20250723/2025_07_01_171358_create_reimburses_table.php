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
        Schema::create('reimburses', function (Blueprint $table) {
            $table->id();
            $table->date('tgl_reimburse');
            $table->foreignId('user_id')->constrained('users')->nullable();
            $table->foreignId('kode_rfp_reimburse_id')->nullable()->constrained('kode_rfp_reimburses');
            $table->foreignId('purchasing_order_id')->nullable()->constrained('purchasing_order');
            $table->foreignId('nomor_invoice_id')->nullable()->constrained('nomor_invoices');
            $table->foreignId('nomor_proforma_id')->nullable()->constrained('nomor_proforma');
            $table->boolean('status_pkp')->default(0);
            $table->boolean('reimburse_transport')->default(0);
            $table->integer('nomor')->nullable();
            // $table->string('no_reimburse');
            $table->string('nama')->nullable();
            $table->string('perusahaan')->nullable();
            $table->string('deskripsi')->nullable();
            $table->string('payment_type')->nullable();

            // Buat transport
            $table->string('dari')->nullable();
            $table->string('ke')->nullable();
            $table->unsignedInteger('jarak_g_maps')->nullable();

            $table->decimal('pengisian_e_toll', 18, 2)->nullable();
            $table->decimal('pengisian_bensin', 18, 2)->nullable();
            $table->decimal('penggunaan_e_toll', 18, 2)->nullable();
            $table->decimal('penggunaan_bensin', 18, 2)->nullable();

            // Buat marketing
            $table->string('program')->nullable(); //JSI, Geomate, CHCNAV

            $table->decimal('total_nominal', 18, 2);
            $table->string('status_approval')->default('waiting');
            $table->string('nomor_va')->nullable();
            $table->string('nomor_rekening')->nullable();
            $table->string('bank')->nullable();
            $table->text('bukti_request')->nullable(); //ini buat user upload bukti request reimburse
            $table->text('bukti')->nullable(); //ini buat finance or smth upload bukti pembayaran
            $table->string('alasan_reject')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reimburses');
    }
};

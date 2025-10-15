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
        Schema::create('purchasing_order', function (Blueprint $table) {
            $table->id();
            $table->integer('nomor');
            $table->string('no_po');
            $table->date('tgl_po');
            $table->string('supplier');
            $table->string('alamat_supplier');
            $table->string('referensi')->nullable();
            $table->date('batas_waktu_pengiriman');
            $table->bigInteger('total');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchasing_order');
    }
};

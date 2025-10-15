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
        Schema::create('pengiriman_sk', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_kalibrasi_id');
            $table->string('nama_kurir');
            $table->string('nomor_resi');
            $table->timestamps();

            $table->foreign('service_kalibrasi_id')->references('id')->on('service_kalibrasi')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengiriman_sk');
    }
};

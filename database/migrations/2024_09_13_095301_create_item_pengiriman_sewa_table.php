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
        Schema::create('item_pengiriman_sewa', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pengiriman_sewa_id');
            $table->string('nama_barang');
            $table->timestamps();

            $table->foreign('pengiriman_sewa_id')->references('id')->on('pengiriman_sewa')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_pengiriman_sewa');
    }
};

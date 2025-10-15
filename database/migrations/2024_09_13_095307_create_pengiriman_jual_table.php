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
        Schema::create('pengiriman_jual', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('jual_id');
            $table->string('nama_kurir');
            $table->string('nomor_resi');
            $table->timestamps();

            $table->foreign('jual_id')->references('id')->on('jual')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengiriman_jual');
    }
};

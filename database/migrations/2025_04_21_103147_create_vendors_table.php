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
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('vcd')->unique();
            $table->string('nama_vendor');
            $table->boolean('status_ppn'); //0 = non, 1 = ppn
            $table->string('nama');
            $table->string('no_telp');
            $table->string('bank');
            $table->string('no_rekening');
            $table->string('nama_rekening');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};

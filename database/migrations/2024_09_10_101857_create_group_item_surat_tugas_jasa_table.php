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
        Schema::create('group_item_surat_tugas_jasa', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('surat_tugas_jasa_id');
            $table->tinyInteger('urutan');
            $table->string('nama');
            $table->string('jabatan');
            $table->string('bagian');
            $table->timestamps();

            $table->foreign('surat_tugas_jasa_id')->references('id')->on('surat_tugas_jasa')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_item_surat_tugas_jasa');
    }
};

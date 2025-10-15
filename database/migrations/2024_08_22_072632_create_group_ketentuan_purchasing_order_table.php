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
        Schema::create('group_ketentuan_purchasing_order', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('purchasing_order_id');
            $table->tinyInteger('urutan');
            $table->string('ketentuan');
            $table->timestamps();

            $table->foreign('purchasing_order_id')->references('id')->on('purchasing_order')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_ketentuan_purchasing_order');
    }
};

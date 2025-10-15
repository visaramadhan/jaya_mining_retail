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
        Schema::create('group_item_purchasing_order', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchasing_order_id')->constrained('purchasing_order')->onDelete('cascade');
            $table->foreignId('produk_id')->constrained('produk')->onDelete('cascade')->nullable();
            $table->foreignId('aksesoris_id')->constrained('aksesoris')->onDelete('cascade')->nullable();
            $table->smallInteger('qty');
            $table->bigInteger('harga_satuan');
            $table->bigInteger('total');
            $table->bigInteger('rebate')->default(0);
            $table->bigInteger('ongkir')->default(0);
            $table->string('status_pengiriman')->default('menunggu pengiriman');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_item_purchasing_order');
    }
};

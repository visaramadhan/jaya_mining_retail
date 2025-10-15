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
        Schema::table('group_item_purchasing_order', function (Blueprint $table) {
            //
            $table->integer('jumlah_stok_sewa')->after('qty')->nullable();
            $table->integer('jumlah_stok_jual')->after('jumlah_stok_sewa')->nullable();
            $table->bigInteger('ppn')->after('total')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('group_item_purchasing_order', function (Blueprint $table) {
            //
            $table->dropColumn(['jumlah_stok_sewa', 'jumlah_stok_jual', 'ppn']);
        });
    }
};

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
        Schema::table('group_item_termin_sewa', function (Blueprint $table) {
            //
            $table->unsignedBigInteger('biaya_pengiriman')->nullable()->after('group_termin_sewa_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('group_item_termin_sewa', function (Blueprint $table) {
            //
            $table->dropColumn('biaya_pengiriman');
        });
    }
};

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
            $table->decimal('subtotal', 15, 4)->default(0)->after('group_termin_sewa_id');
            $table->decimal('jumlah_dibayar', 15, 4)->default(0)->change();
            $table->decimal('selisih', 15, 4)->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('group_item_termin_sewa', function (Blueprint $table) {
            //
            $table->dropColumn('subtotal');
            $table->bigInteger('jumlah_dibayar')->nullable()->change();
            $table->bigInteger('selisih')->nullable()->change();
        });
    }
};

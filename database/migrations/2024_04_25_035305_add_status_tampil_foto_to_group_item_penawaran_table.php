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
        Schema::table('group_item_penawaran', function (Blueprint $table) {
            //
            $table->boolean('status_tampil_foto')->default(1)->after('penawaran_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('group_item_penawaran', function (Blueprint $table) {
            //
            $table->dropColumn('status_tampil_foto');
        });
    }
};

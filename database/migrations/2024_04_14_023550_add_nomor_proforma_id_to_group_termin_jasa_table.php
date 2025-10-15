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
        Schema::table('group_termin_jasa', function (Blueprint $table) {
            //
            $table->unsignedBigInteger('nomor_proforma_id')->nullable()->after('nomor_invoices_id');
            $table->foreign('nomor_proforma_id')->references('id')->on('nomor_proforma')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('group_termin_jasa', function (Blueprint $table) {
            //
            $table->dropForeign('group_termin_jasa_nomor_proforma_id_foreign');
            $table->dropColumn('nomor_proforma_id');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('topups', function (Blueprint $table) {
            $table->enum('metode_pembayaran', ['qris', 'bca'])->default('qris')->after('harga');
            $table->string('bukti_pembayaran')->nullable()->after('metode_pembayaran');
        });
    }

    public function down(): void
    {
        Schema::table('topups', function (Blueprint $table) {
            $table->dropColumn('metode_pembayaran');
            $table->dropColumn('bukti_pembayaran');
        });
    }
};
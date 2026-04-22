<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pembayaran_history', function (Blueprint $table) {
            // Tambah field custom_order_id untuk custom order
            $table->unsignedBigInteger('custom_order_id')->nullable()->after('pesanan_id');
            
            // Tambah field tipe untuk membedakan DP, Pelunasan, atau Full
            $table->enum('tipe', ['DP', 'Pelunasan', 'Full'])->default('Full')->after('metode');
            
            // Index untuk custom_order_id
            $table->index('custom_order_id', 'idx_pembayaran_history_custom_order_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pembayaran_history', function (Blueprint $table) {
            $table->dropIndex('idx_pembayaran_history_custom_order_id');
            $table->dropColumn(['custom_order_id', 'tipe']);
        });
    }
};


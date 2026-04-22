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
        Schema::table('custom_orders', function (Blueprint $table) {
            // Harga final setelah admin cek desain
            $table->decimal('total_final', 12, 2)->nullable()->after('ukuran_opsional')->comment('Harga final setelah admin cek desain');
            
            // Jumlah DP yang harus dibayar
            $table->decimal('dp', 12, 2)->nullable()->after('total_final')->comment('Jumlah DP yang harus dibayar');
            
            // Status pembayaran custom order
            $table->enum('status_pembayaran', ['pending', 'menunggu_dp', 'dp_terbayar', 'menunggu_pelunasan', 'lunas', 'gagal'])
                ->default('pending')
                ->after('dp')
                ->comment('Status pembayaran: pending, menunggu_dp, dp_terbayar, menunggu_pelunasan, lunas, gagal');
            
            // Status produksi
            $table->enum('status_produksi', ['menunggu_dp', 'desain_disetujui', 'proses_produksi', 'finishing', 'siap_dikirim', 'selesai'])
                ->nullable()
                ->after('status_pembayaran')
                ->comment('Status produksi: menunggu_dp, desain_disetujui, proses_produksi, finishing, siap_dikirim, selesai');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('custom_orders', function (Blueprint $table) {
            $table->dropColumn(['total_final', 'dp', 'status_pembayaran', 'status_produksi']);
        });
    }
};


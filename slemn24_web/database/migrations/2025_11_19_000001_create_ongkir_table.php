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
        // Cek apakah tabel sudah ada, jika sudah ada skip migration
        if (!Schema::hasTable('ongkir')) {
            Schema::create('ongkir', function (Blueprint $table) {
                $table->id('id_ongkir');
                $table->string('kurir', 50)->comment('Nama kurir: JNE, J&T, SiCepat, dll');
                $table->string('layanan', 50)->comment('Layanan: REG, YES, EZ, dll');
                $table->decimal('harga', 12, 2)->comment('Harga ongkir dalam rupiah');
                $table->string('estimasi', 50)->nullable()->comment('Estimasi pengiriman: 2-3 hari, 1 hari, dll');
                $table->timestamp('dibuat_pada')->useCurrent();
                $table->timestamp('diperbarui_pada')->useCurrent()->useCurrentOnUpdate();
                
                // Index untuk optimasi query
                $table->index('kurir', 'idx_ongkir_kurir');
                $table->index('layanan', 'idx_ongkir_layanan');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ongkir');
    }
};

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
        Schema::create('pinjam', function (Blueprint $table) {
            $table->string('id_transaksi', 15)->primary();
            $table->integer('kode_buku');
            $table->unsignedBigInteger('id_anggota');
            $table->timestamp('tanggal_pinjam')->useCurrent();
            $table->date('tanggal_kembali')->nullable();
            
            // Foreign key constraints
            $table->foreign('kode_buku')->references('kode_buku')->on('buku')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
            $table->foreign('id_anggota')->references('id_anggota')->on('anggota')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pinjam');
    }
};

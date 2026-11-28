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
        Schema::create('transaksi', function (Blueprint $table) {
            $table->increments('id');
            $table->string('kode_transaksi', 16)->unique();
            $table->unsignedInteger('rekening_id');
            $table->unsignedInteger('rekening_tujuan_id')->nullable();
            $table->unsignedInteger('teller_id')->nullable();
            $table->enum('jenis', ['setor', 'tarik', 'transfer']);
            $table->decimal('jumlah', 15, 2);
            $table->decimal('saldo_setelah', 15, 2);
            $table->dateTime('waktu');
            $table->enum('status', ['berhasil', 'gagal']);
            $table->string('keterangan', 255)->nullable();

            $table->foreign('rekening_id')
                ->references('id')
                ->on('rekening')
                ->restrictOnDelete();
            $table->foreign('rekening_tujuan_id')
                ->references('id')
                ->on('rekening')
                ->restrictOnDelete();
            $table->foreign('teller_id')
                ->references('id')
                ->on('teller')
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};

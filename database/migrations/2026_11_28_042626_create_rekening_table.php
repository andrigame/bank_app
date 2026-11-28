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
        Schema::create('rekening', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nomor_rekening', 12)->unique();
            $table->unsignedInteger('nasabah_id');
            $table->unsignedInteger('jenis_rekening_id');
            $table->unsignedInteger('cabang_id');
            $table->decimal('saldo', 15, 2);
            $table->date('tanggal_buka');
            $table->enum('status', ['aktif', 'dibekukan', 'ditutup']);

            $table->foreign('nasabah_id')
                ->references('id')
                ->on('nasabah')
                ->restrictOnDelete();
            $table->foreign('jenis_rekening_id')
                ->references('id')
                ->on('jenis_rekening')
                ->restrictOnDelete();
            $table->foreign('cabang_id')
                ->references('id')
                ->on('cabang')
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekening');
    }
};

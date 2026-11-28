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
        Schema::create('jenis_rekening', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nama', 50);
            $table->decimal('setoran_awal_min', 15, 2);
            $table->decimal('saldo_min', 15, 2);
            $table->decimal('biaya_admin_bulanan', 15, 2);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_rekening');
    }
};

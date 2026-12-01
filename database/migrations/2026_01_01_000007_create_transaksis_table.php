<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->unique()->constrained('pesanans')->restrictOnDelete(); // one-to-one
            $table->foreignId('kasir_id')->constrained('users')->restrictOnDelete();
            $table->decimal('total_bayar', 12, 2);
            $table->decimal('uang_diterima', 15, 2);
            $table->decimal('uang_kembalian', 15, 2)->default(0);
            $table->enum('metode_bayar', ['Tunai', 'Qris']);
            $table->string('keterangan', 100)->nullable();
            $table->timestamp('waktu_bayar')->useCurrent();
            $table->timestamps();

            $table->index('waktu_bayar');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            // nullable: kasir dapat membuat pesanan tanpa meja (bawa pulang)
            $table->foreignId('meja_id')->nullable()->constrained('mejas')->nullOnDelete();
            $table->string('nama_pelanggan', 50);
            $table->string('kode_pesanan', 20)->unique();
            // Tabel 3.16 memuat Menunggu, Diproses, Siap Diantar; Siap Diantar dihapus, ditambah Selesai & Dibatalkan
            // agar siklus hidup pesanan (sesuai flowchart 3.3) dapat tercatat.
            $table->enum('status', ['Menunggu', 'Diproses', 'Selesai', 'Dibatalkan'])->default('Menunggu');
            $table->enum('sumber', ['QR', 'Kasir'])->default('QR');
            $table->string('catatan', 255)->nullable();
            $table->decimal('sub_total', 12, 2)->default(0);
            $table->decimal('total_akhir', 12, 2)->default(0);
            $table->timestamp('waktu_pesan')->useCurrent();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'waktu_pesan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};

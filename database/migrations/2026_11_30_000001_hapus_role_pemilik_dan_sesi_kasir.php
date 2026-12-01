<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Menghapus peran Pemilik dan fitur sesi kasir dari basis data yang sudah berjalan.
 * Pada instalasi baru migrasi ini tidak mengubah apa pun, karena tabel sesi_kasir
 * dan peran pemilik sudah tidak dibuat oleh migrasi awal.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('sesi_kasir');

        // Akun pemilik tidak pernah memproses transaksi, sehingga aman dihapus permanen.
        DB::table('users')->where('role', 'pemilik')->delete();

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'kasir') NOT NULL DEFAULT 'kasir'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('pemilik', 'admin', 'kasir') NOT NULL DEFAULT 'kasir'");
        }

        Schema::create('sesi_kasir', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kasir_id')->constrained('users')->restrictOnDelete();
            $table->timestamp('waktu_mulai')->useCurrent();
            $table->timestamp('waktu_selesai')->nullable();
            $table->decimal('modal_awal', 15, 2);
            $table->decimal('total_penjualan_sistem', 15, 2)->default(0);
            $table->decimal('total_uang_fisik', 15, 2)->nullable();
            $table->enum('status', ['Berlangsung', 'Selesai'])->default('Berlangsung');
            $table->timestamps();
        });
    }
};

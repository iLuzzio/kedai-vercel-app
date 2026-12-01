<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Jenis pesanan: makan di tempat atau dibawa pulang (takeaway). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->enum('jenis_pesanan', ['Makan di Sini', 'Takeaway'])->default('Makan di Sini')->after('sumber');
        });

        // Sebelumnya pesanan tanpa meja ditampilkan sebagai "Bawa Pulang"
        DB::table('pesanans')->whereNull('meja_id')->update(['jenis_pesanan' => 'Takeaway']);
    }

    public function down(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropColumn('jenis_pesanan');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Status "Siap Diantar" dihapus: alur pesanan menjadi Menunggu -> Diproses -> Selesai. */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('pesanans')->where('status', 'Siap Diantar')->update(['status' => 'Diproses']);

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE pesanans MODIFY status ENUM('Menunggu', 'Diproses', 'Selesai', 'Dibatalkan') NOT NULL DEFAULT 'Menunggu'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE pesanans MODIFY status ENUM('Menunggu', 'Diproses', 'Siap Diantar', 'Selesai', 'Dibatalkan') NOT NULL DEFAULT 'Menunggu'");
        }
    }
};

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    protected $table = 'transaksis';

    protected $fillable = [
        'pesanan_id', 'kasir_id', 'total_bayar', 'uang_diterima', 'uang_kembalian',
        'metode_bayar', 'keterangan', 'waktu_bayar',
    ];

    protected $casts = [
        'total_bayar'    => 'float',
        'uang_diterima'  => 'float',
        'uang_kembalian' => 'float',
        'waktu_bayar'    => 'datetime',
    ];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id')->withTrashed();
    }

    public function kasir(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kasir_id')->withTrashed();
    }
}

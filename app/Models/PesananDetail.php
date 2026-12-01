<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PesananDetail extends Model
{
    protected $table = 'pesanan_details';

    protected $fillable = ['pesanan_id', 'menu_id', 'jumlah', 'harga_satuan', 'subtotal'];

    protected $casts = [
        'jumlah'       => 'integer',
        'harga_satuan' => 'float',
        'subtotal'     => 'float',
    ];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'menu_id')->withTrashed();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    use SoftDeletes;

    protected $table = 'menus';

    protected $fillable = ['sub_kategori_id', 'nama_menu', 'deskripsi', 'gambar', 'harga', 'stok', 'status', 'populer'];

    protected $casts = [
        'harga' => 'float',
        'stok'  => 'integer',
    ];

    /** Urutan untuk pemesanan: menu populer paling atas, lalu sesuai nama. */
    public function scopeUrutPopuler(Builder $query): Builder
    {
        return $query->orderByRaw("populer = 'Ya' DESC")->orderBy('nama_menu');
    }

    public function subKategori(): BelongsTo
    {
        return $this->belongsTo(SubKategoriMenu::class, 'sub_kategori_id');
    }

    /** Menu dapat dipesan bila berstatus Tersedia dan stok masih ada. */
    public function getBisaDipesanAttribute(): bool
    {
        return $this->status === 'Tersedia' && $this->stok > 0;
    }

    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar ? asset('storage/'.$this->gambar) : null;
    }
}

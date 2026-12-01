<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubKategoriMenu extends Model
{
    protected $table = 'sub_kategori_menus';

    protected $fillable = ['kategori_menu_id', 'nama_sub_kategori'];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriMenu::class, 'kategori_menu_id');
    }

    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class, 'sub_kategori_id');
    }
}

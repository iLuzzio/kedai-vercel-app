<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriMenu extends Model
{
    protected $table = 'kategori_menus';

    protected $fillable = ['nama_kategori'];

    public function subKategoris(): HasMany
    {
        return $this->hasMany(SubKategoriMenu::class, 'kategori_menu_id');
    }
}

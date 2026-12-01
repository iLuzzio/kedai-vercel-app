<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use SoftDeletes;

    protected $table = 'users';

    protected $fillable = ['name', 'username', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];


    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'kasir_id');
    }


    public function labelRole(): string
    {
        return ['admin' => 'Admin', 'kasir' => 'Kasir'][$this->role] ?? ucfirst($this->role);
    }
}

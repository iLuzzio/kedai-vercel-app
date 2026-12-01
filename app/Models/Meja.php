<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Meja extends Model
{
    use SoftDeletes;

    protected $table = 'mejas';

    protected $fillable = ['nomor_meja', 'status', 'qr_code'];

    protected static function booted(): void
    {
        static::creating(function (Meja $meja) {
            if (! $meja->qr_code) {
                $meja->qr_code = Str::random(24);
            }
        });
    }

    public function pesanans(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'meja_id');
    }

    public function pesanansAktif(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'meja_id')
            ->whereIn('status', Pesanan::STATUS_AKTIF)
            ->orderBy('waktu_pesan');
    }

    /** Alamat yang tertanam pada QR Code meja. */
    public function getUrlPesanAttribute(): string
    {
        return route('pelanggan.menu', ['token' => $this->qr_code]);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pesanan extends Model
{
    use SoftDeletes;

    /** Status pesanan yang masih berjalan (belum dibayar / dibatalkan). */
    public const STATUS_AKTIF = ['Menunggu', 'Diproses'];

    /** Jenis pesanan: makan di tempat atau dibawa pulang. */
    public const JENIS = ['Makan di Sini', 'Takeaway'];

    protected $table = 'pesanans';

    protected $fillable = [
        'meja_id', 'nama_pelanggan', 'kode_pesanan', 'status', 'sumber', 'jenis_pesanan', 'catatan',
        'sub_total', 'total_akhir', 'waktu_pesan',
    ];

    protected $casts = [
        'sub_total'   => 'float',
        'total_akhir' => 'float',
        'waktu_pesan' => 'datetime',
    ];

    public function meja(): BelongsTo
    {
        return $this->belongsTo(Meja::class, 'meja_id')->withTrashed();
    }

    public function details(): HasMany
    {
        return $this->hasMany(PesananDetail::class, 'pesanan_id');
    }

    public function transaksi(): HasOne
    {
        return $this->hasOne(Transaksi::class, 'pesanan_id');
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->whereIn('status', self::STATUS_AKTIF);
    }


    public function getJumlahItemAttribute(): int
    {
        return (int) $this->details->sum('jumlah');
    }

    /** Kelas warna Tailwind untuk lencana status. */
    public function getWarnaStatusAttribute(): string
    {
        return match ($this->status) {
            'Menunggu'     => 'bg-yellow-100 text-yellow-800',
            'Diproses'     => 'bg-blue-100 text-blue-800',
            'Selesai'      => 'bg-gray-100 text-gray-700',
            'Dibatalkan'   => 'bg-red-100 text-red-700',
            default        => 'bg-gray-100 text-gray-700',
        };
    }
}

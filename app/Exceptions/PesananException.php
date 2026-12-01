<?php

namespace App\Exceptions;

use RuntimeException;

/** Kesalahan bisnis pada proses pesanan/transaksi (pesan aman ditampilkan ke pengguna). */
class PesananException extends RuntimeException
{
}

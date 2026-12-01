<?php

return [
    // Identitas rumah makan (ubah lewat file .env)
    'nama'   => env('RESTO_NAMA', 'Kedai La Rassa'),
    'alamat' => env('RESTO_ALAMAT', 'Jl. D.I Panjaitan, Cilacap Selatan, Jawa Tengah'),


    // Awalan kode pesanan, contoh: RJ2611300001
    'kode_prefix' => env('POS_KODE_PREFIX', 'PSN'),
];

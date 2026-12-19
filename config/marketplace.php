<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Seller Onboarding
    |--------------------------------------------------------------------------
    |
    | Saat pengujian SUS, semua seller boleh membuka toko tanpa menunggu
    | 10 pelatihan selesai. Ubah flag ini menjadi false untuk mengaktifkan
    | kembali aturan sertifikasi.
    |
    */
    'unlock_seller_onboarding' => (bool) env('BINUSIAN_UNLOCK_SELLER_ONBOARDING', true),
];

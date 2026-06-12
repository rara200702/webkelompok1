<?php

return [
    'server_key' => env('MIDTRANS_SERVER_KEY', ''),
    'client_key' => env('MIDTRANS_CLIENT_KEY', ''),
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    'is_sanitized' => true,
    'is_3ds' => true,
    'shipping_cost' => (int) env('SHIPPING_COST', 25000),

    /*
    | Mode simulasi: aktif otomatis di local jika API key kosong.
    | Untuk Midtrans asli, isi MIDTRANS_SERVER_KEY & MIDTRANS_CLIENT_KEY di .env
    */
    'simulation' => env('MIDTRANS_SIMULATION', null),

    'bank_name' => env('BANK_NAME', 'BCA'),
    'bank_account' => env('BANK_ACCOUNT', '1234567890'),
    'bank_holder' => env('BANK_HOLDER', 'A3 Meuble'),
];

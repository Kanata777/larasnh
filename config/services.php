<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'sim_pegawai' => [
        'url' => env('SIM_PEGAWAI_URL'),
        'key' => env('SIM_PEGAWAI_KEY'),
        'unit_id' => (int) env('SIM_PEGAWAI_UNIT_ID', 5),
        'verify_ssl' => env('SIM_PEGAWAI_VERIFY_SSL', true),
        'hanya_wali_kelas' => env('SIM_PEGAWAI_HANYA_WALI_KELAS', false),

        // Header untuk mengirim API key (samakan dengan yang dipakai SIM Pegawai)
        'key_header' => env('SIM_PEGAWAI_KEY_HEADER', 'X-API-KEY'),

        // Data siswa SD untuk menandai siswa internal
        'sd_endpoint' => env('SIM_PEGAWAI_SD_ENDPOINT', 'siswa'),
        'sd_unit_id' => env('SIM_PEGAWAI_SD_UNIT_ID'),
        'sd_field_nisn' => env('SIM_PEGAWAI_SD_FIELD_NISN', 'nisn'),
        'sd_cache_menit' => (int) env('SIM_PEGAWAI_SD_CACHE_MENIT', 60),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
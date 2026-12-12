<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    // Dipakai sinkronisasi wali kelas (SimPegawaiService) - jangan dihapus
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

    // API semua pegawai SIM - dipakai pencocokan siswa (SimKeluargaService)
    'sim_api' => [
        'url'        => env('SIM_API_URL'),
        'key'        => env('SIM_API_KEY'),
        'auth'       => strtolower((string) env('SIM_API_AUTH', '')),
        'key_name'   => env('SIM_API_KEY_NAME') ?: 'X-API-KEY',
        'verify_ssl' => filter_var(env('SIM_API_VERIFY_SSL', true), FILTER_VALIDATE_BOOLEAN),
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
<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class SimKeluargaService
{
    /**
     * Ambil seluruh data pegawai dari API SIM (SIM_API_*).
     */
    public function ambilPegawai(): array
    {
        $cfg = config('services.sim_api');

        if (empty($cfg['url'])) {
            throw new RuntimeException('SIM_API_URL belum diisi di .env.');
        }

        $client = Http::acceptJson()
            ->timeout(60)
            ->retry(3, 500)
            ->withOptions(['verify' => $cfg['verify_ssl']]);

        if (!empty($cfg['key'])) {
            $key = (string) $cfg['key'];

            // auth=bearer -> Authorization: Bearer ; auth=header -> header khusus ;
            // kosong/lainnya -> kirim keduanya agar aman
            if ($cfg['auth'] !== 'header') {
                $client = $client->withToken($key);
            }
            if ($cfg['auth'] !== 'bearer') {
                $client = $client->withHeaders([$cfg['key_name'] => $key]);
            }
        }

        $response = $client->get($cfg['url']);
        $response->throw();

        $json = $response->json();

        if (is_array($json) && array_key_exists('data', $json)) {
            return is_array($json['data']) ? $json['data'] : [];
        }

        return is_array($json) ? $json : [];
    }
}
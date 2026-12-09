<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Menentukan siswa INTERNAL (berasal dari SD internal) dengan mengambil data
 * siswa SD dari API SIM Pegawai, lalu mencocokkannya lewat NISN.
 *
 * Konfigurasi: config/services.php -> 'sim_pegawai'
 */
class SdInternalService
{
    private const CACHE_KEY      = 'sd_internal_nisn';
    private const CACHE_KEY_LAST = 'sd_internal_nisn_last'; // cadangan bila API mati
    private const MAKS_HALAMAN   = 100;                     // pengaman jika API berhalaman

    /**
     * @return string[] daftar NISN siswa internal
     */
    public function nisnInternal(): array
    {
        if (Cache::has(self::CACHE_KEY)) {
            return Cache::get(self::CACHE_KEY);
        }

        $nisn = $this->ambilDariApi();

        if ($nisn !== null) {
            Cache::put(self::CACHE_KEY, $nisn, now()->addMinutes((int) config('services.sim_pegawai.sd_cache_menit', 60)));
            Cache::forever(self::CACHE_KEY_LAST, $nisn);

            return $nisn;
        }

        // API gagal: pakai data terakhir yang berhasil, coba lagi 5 menit kemudian
        $last = Cache::get(self::CACHE_KEY_LAST, []);
        Cache::put(self::CACHE_KEY, $last, now()->addMinutes(5));

        return $last;
    }

    /** Hapus cache agar data diambil ulang dari API. */
    public function refresh(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * @return string[]|null null jika API gagal
     */
    private function ambilDariApi(): ?array
    {
        $cfg = config('services.sim_pegawai');

        if (empty($cfg['url'])) {
            Log::warning('SIM_PEGAWAI_URL belum diisi, data siswa internal tidak bisa diambil.');
            return null;
        }

        $url = rtrim($cfg['url'], '/') . '/' . ltrim($cfg['sd_endpoint'] ?? 'siswa', '/');
        $params = array_filter(['unit_id' => $cfg['sd_unit_id'] ?? null]);
        $fieldNisn = $cfg['sd_field_nisn'] ?? 'nisn';

        $hasil = [];

        try {
            for ($hal = 0; $url && $hal < self::MAKS_HALAMAN; $hal++) {
                $res = Http::withHeaders([($cfg['key_header'] ?? 'X-API-KEY') => (string) ($cfg['key'] ?? '')])
                    ->withOptions(['verify' => (bool) ($cfg['verify_ssl'] ?? true)])
                    ->acceptJson()
                    ->timeout(15)
                    ->get($url, $hal === 0 ? $params : []);

                if ($res->failed()) {
                    Log::warning('API SIM Pegawai (siswa SD) gagal', ['status' => $res->status(), 'url' => $url]);
                    return null;
                }

                $json = $res->json();
                // Mendukung {"data":[...]} maupun langsung [...]
                $rows = is_array($json) && array_key_exists('data', $json) ? $json['data'] : $json;

                foreach ((array) $rows as $row) {
                    $nilai = trim((string) data_get($row, $fieldNisn, ''));
                    if ($nilai !== '') {
                        $hasil[$nilai] = true;
                    }
                }

                // Ikuti halaman berikutnya jika API memakai pagination Laravel
                $url = data_get($json, 'next_page_url') ?? data_get($json, 'links.next');
            }
        } catch (\Throwable $e) {
            Log::warning('API SIM Pegawai tidak bisa dihubungi', ['error' => $e->getMessage()]);
            return null;
        }

        return array_keys($hasil);
    }
}
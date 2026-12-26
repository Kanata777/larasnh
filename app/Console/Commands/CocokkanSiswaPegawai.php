<?php

namespace App\Console\Commands;

use App\Services\SimKeluargaService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CocokkanSiswaPegawai extends Command
{
    protected $signature = 'sim:cocokkan-siswa
                            {--contoh : Tampilkan ringkasan data pegawai dari API lalu berhenti}
                            {--dry-run : Hitung saja, tanpa menyimpan ke database}';

    protected $description = 'Tandai siswa internal (orang tua pegawai, cocok via NIK atau No. KK) atau eksternal';

    private const KOLOM_NIK = [
        'nik_ayah' => 'ayah',
        'nik_ibu'  => 'ibu',
    ];

    private const KOLOM_HASIL = [
        'status_orang_tua',
        'pegawai_nip',
        'pegawai_nama',
        'pegawai_hubungan',
        'status_dicek_at',
    ];

    private const DUMMY_NOMOR = [
        '1234567890123456',
        '0123456789012345',
    ];

    /**
     * Bersihkan karakter non-digit dan tolak NIK/No. KK yang tidak valid atau dummy
     * (bukan 16 digit, semua digit sama seperti 0000... / 9999..., berurutan, atau diawali 0000).
     */
    public static function nomorValid(mixed $v): ?string
    {
        $d = preg_replace('/\D/', '', (string) $v);

        if (strlen($d) !== 16) {
            return null;
        }

        if (preg_match('/^(\d)\1{15}$/', $d) === 1) {
            return null;
        }

        if (str_starts_with($d, '0000') || in_array($d, self::DUMMY_NOMOR, true)) {
            return null;
        }

        return $d;
    }

    /**
     * Cek apakah data pegawai dari API berstatus aktif.
     * Jika API tidak menyertakan kolom status, dianggap aktif agar tidak membuang data valid.
     */
    public static function pegawaiAktif(array $p): bool
    {
        foreach (['aktif', 'is_active'] as $key) {
            if (array_key_exists($key, $p) && $p[$key] !== null && $p[$key] !== '') {
                if (is_bool($p[$key])) {
                    if (!$p[$key]) {
                        return false;
                    }
                    continue;
                }
                $val = strtolower(trim((string) $p[$key]));
                if (in_array($val, ['0', 'false', 'tidak', 'no', 'n', 'nonaktif', 'non-aktif'], true)) {
                    return false;
                }
            }
        }

        foreach (['status', 'status_aktif', 'status_pegawai'] as $key) {
            if (array_key_exists($key, $p) && $p[$key] !== null && $p[$key] !== '') {
                $val = strtolower(trim((string) $p[$key]));
                foreach (['nonaktif', 'non-aktif', 'tidak aktif', 'resign', 'keluar', 'pensiun', 'berhenti'] as $kata) {
                    if (str_contains($val, $kata)) {
                        return false;
                    }
                }
            }
        }

        return true;
    }

    /**
     * Tentukan database tempat tabel asli `siswa` berada:
     *  - Jika di database utama `siswa` adalah BASE TABLE, pakai database utama.
     *  - Jika `siswa` adalah VIEW (setup 2 database), pakai database koneksi `sekolah`.
     */
    private static function tentukanDbSumber(): string
    {
        $defaultDb = DB::getDatabaseName();

        if ($defaultDb) {
            $type = DB::selectOne(
                'SELECT TABLE_TYPE AS tipe FROM information_schema.TABLES WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?',
                [$defaultDb, 'siswa']
            );

            if ($type && strtoupper((string) $type->tipe) === 'BASE TABLE') {
                return $defaultDb;
            }
        }

        return (string) (config('database.connections.sekolah.database') ?: $defaultDb ?: 'laras_nh');
    }

    private static function daftarKolom(string $db, string $tabel): array
    {
        return collect(DB::select(
            'SELECT COLUMN_NAME AS kolom FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?',
            [$db, $tabel]
        ))->pluck('kolom')->all();
    }

    public function handle(SimKeluargaService $service): int
    {
        DB::disableQueryLog();

        try {
            $pegawai = $service->ambilPegawai();
        } catch (\Throwable $e) {
            $this->error('Gagal menarik data API: ' . $e->getMessage());
            return self::FAILURE;
        }

        if (empty($pegawai)) {
            $this->error('Data pegawai kosong, proses dibatalkan.');
            return self::FAILURE;
        }

        $petaNik = [];
        $petaKk = [];
        $nonaktif = 0;

        foreach ($pegawai as $p) {
            if (!is_array($p)) {
                continue;
            }
            if (!self::pegawaiAktif($p)) {
                $nonaktif++;
                continue;
            }
            $nik = self::nomorValid($p['nik'] ?? null);
            if ($nik !== null) {
                $petaNik[$nik] = $p;
            }
            $kk = self::nomorValid($p['no_kk'] ?? null);
            if ($kk !== null && !isset($petaKk[$kk])) {
                $petaKk[$kk] = $p;
            }
        }

        if ($this->option('contoh')) {
            $this->info('Pegawai dari API : ' . count($pegawai) . ($nonaktif ? " (nonaktif dilewati: {$nonaktif})" : ''));
            $this->line('NIK 16 digit    : ' . count($petaNik));
            $this->line('No. KK 16 digit : ' . count($petaKk));
            return self::SUCCESS;
        }

        if (empty($petaNik) && empty($petaKk)) {
            $this->error('Tidak ada pegawai aktif dengan NIK/No. KK 16 digit valid, proses dibatalkan.');
            return self::FAILURE;
        }

        $db = self::tentukanDbSumber();

        $kolomOrtu = self::daftarKolom($db, 'orang_tua');
        $kolom = array_filter(
            self::KOLOM_NIK,
            fn ($label, $col) => in_array($col, $kolomOrtu, true),
            ARRAY_FILTER_USE_BOTH
        );

        $kurang = array_diff(self::KOLOM_HASIL, self::daftarKolom($db, 'siswa'));
        if (!empty($kurang)) {
            $this->error("Kolom belum ada di {$db}.siswa: " . implode(', ', $kurang) . '. Jalankan SQL ALTER TABLE dulu.');
            return self::FAILURE;
        }

        $this->info(
            "DB: {$db} | Pegawai: " . count($pegawai)
            . ($nonaktif ? " (nonaktif: {$nonaktif})" : '')
            . ' | NIK valid: ' . count($petaNik)
            . ' | No. KK valid: ' . count($petaKk)
        );

        $dryRun = $this->option('dry-run');
        $hitung = ['internal' => 0, 'eksternal' => 0];
        $viaKk = 0;
        $diperbarui = 0;
        $now = now();

        $select = [
            "{$db}.siswa.id as id",
            "{$db}.siswa.no_kk as no_kk_siswa",
            "{$db}.siswa.status_orang_tua as cur_status",
            "{$db}.siswa.pegawai_nip as cur_nip",
            "{$db}.siswa.pegawai_nama as cur_nama",
            "{$db}.siswa.pegawai_hubungan as cur_hubungan",
            "{$db}.siswa.status_dicek_at as cur_dicek_at",
        ];
        foreach (array_keys($kolom) as $col) {
            $select[] = "{$db}.orang_tua.{$col} as {$col}";
        }

        DB::table("{$db}.siswa")
            ->leftJoin("{$db}.orang_tua", "{$db}.orang_tua.siswa_id", '=', "{$db}.siswa.id")
            ->whereNull("{$db}.siswa.deleted_at")
            ->select($select)
            ->orderBy("{$db}.siswa.id")
            ->chunkById(500, function ($rows) use ($petaNik, $petaKk, $kolom, $dryRun, &$hitung, &$viaKk, &$diperbarui, $now, $db) {
                $updates = [];

                foreach ($rows as $row) {
                    $cocok = null;
                    $hubungan = null;

                    // 1) NIK ayah/ibu
                    foreach ($kolom as $col => $label) {
                        $nik = self::nomorValid($row->$col ?? null);
                        if ($nik !== null && isset($petaNik[$nik])) {
                            $cocok = $petaNik[$nik];
                            $hubungan = $label;
                            break;
                        }
                    }

                    // 2) No. KK siswa = No. KK pegawai (berlaku walau data ortu kosong)
                    if (!$cocok) {
                        $kk = self::nomorValid($row->no_kk_siswa ?? null);
                        if ($kk !== null && isset($petaKk[$kk])) {
                            $cocok = $petaKk[$kk];
                            $hubungan = 'satu_kk';
                            $viaKk++;
                        }
                    }

                    $status = $cocok ? 'internal' : 'eksternal';
                    $hitung[$status]++;

                    $nipBaru  = $cocok ? ($cocok['nip_yayasan'] ?? ($cocok['id_sim'] ?? null)) : null;
                    $namaBaru = $cocok ? ($cocok['nama_lengkap'] ?? null) : null;

                    $berubah = $row->cur_dicek_at === null
                        || (string) ($row->cur_status ?? '') !== $status
                        || (string) ($row->cur_nip ?? '') !== (string) ($nipBaru ?? '')
                        || (string) ($row->cur_nama ?? '') !== (string) ($namaBaru ?? '')
                        || (string) ($row->cur_hubungan ?? '') !== (string) ($hubungan ?? '');

                    if (!$dryRun && $berubah) {
                        $updates[] = [
                            'id' => $row->id,
                            'data' => [
                                'status_orang_tua' => $status,
                                'pegawai_nip'      => $nipBaru,
                                'pegawai_nama'     => $namaBaru,
                                'pegawai_hubungan' => $hubungan,
                                'status_dicek_at'  => $now,
                            ],
                        ];
                    }
                }

                if (!empty($updates)) {
                    DB::transaction(function () use ($db, $updates) {
                        foreach ($updates as $u) {
                            DB::table("{$db}.siswa")->where('id', $u['id'])->update($u['data']);
                        }
                    });
                    $diperbarui += count($updates);
                }
            }, "{$db}.siswa.id", 'id');

        $this->info(
            ($dryRun ? '[DRY RUN] ' : '') .
            "Selesai. Internal: {$hitung['internal']} (via KK: {$viaKk}), Eksternal: {$hitung['eksternal']}"
            . ($dryRun ? '' : ", Diperbarui: {$diperbarui}")
        );

        return self::SUCCESS;
    }
}

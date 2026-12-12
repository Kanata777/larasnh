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

    protected $description = 'Cocokkan NIK orang tua / No. KK siswa dengan pegawai SIM (API) untuk menentukan status internal/eksternal';

    /** Database tempat tabel asli siswa berada (laras_bk hanya berisi VIEW). */
    private const DB_SUMBER = 'laras_nh';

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

    private static function digit(mixed $v): string
    {
        return preg_replace('/\D/', '', (string) $v);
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
        foreach ($pegawai as $p) {
            if (!is_array($p)) {
                continue;
            }
            $nik = self::digit($p['nik'] ?? null);
            if (strlen($nik) === 16) {
                $petaNik[$nik] = $p;
            }
            $kk = self::digit($p['no_kk'] ?? null);
            if (strlen($kk) === 16 && !isset($petaKk[$kk])) {
                $petaKk[$kk] = $p;
            }
        }

        if ($this->option('contoh')) {
            $this->info('Pegawai dari API : ' . count($pegawai));
            $this->line('NIK 16 digit    : ' . count($petaNik));
            $this->line('No. KK 16 digit : ' . count($petaKk));
            return self::SUCCESS;
        }

        if (empty($petaNik) && empty($petaKk)) {
            $this->error('Tidak ada pegawai dengan NIK/No. KK 16 digit, proses dibatalkan.');
            return self::FAILURE;
        }

        $db = self::DB_SUMBER;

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

        $this->info('Pegawai: ' . count($pegawai) . ' | NIK valid: ' . count($petaNik) . ' | No. KK valid: ' . count($petaKk));

        $dryRun = $this->option('dry-run');
        $hitung = ['internal' => 0, 'eksternal' => 0, 'data_ortu_kosong' => 0];
        $now = now();

        $select = ["{$db}.siswa.id as id", "{$db}.siswa.no_kk as no_kk_siswa"];
        foreach (array_keys($kolom) as $col) {
            $select[] = "{$db}.orang_tua.{$col} as {$col}";
        }

        DB::table("{$db}.siswa")
            ->leftJoin("{$db}.orang_tua", "{$db}.orang_tua.siswa_id", '=', "{$db}.siswa.id")
            ->whereNull("{$db}.siswa.deleted_at")
            ->select($select)
            ->orderBy("{$db}.siswa.id")
            ->chunkById(500, function ($rows) use ($petaNik, $petaKk, $kolom, $dryRun, &$hitung, $now, $db) {
                foreach ($rows as $row) {
                    $punyaData = false;
                    $cocok = null;
                    $hubungan = null;

                    // 1) NIK ayah/ibu
                    foreach ($kolom as $col => $label) {
                        $nik = self::digit($row->$col ?? null);
                        if (strlen($nik) !== 16) {
                            continue;
                        }
                        $punyaData = true;
                        if (isset($petaNik[$nik])) {
                            $cocok = $petaNik[$nik];
                            $hubungan = $label;
                            break;
                        }
                    }

                    // 2) No. KK siswa = No. KK pegawai
                    $kk = self::digit($row->no_kk_siswa ?? null);
                    if (strlen($kk) === 16) {
                        $punyaData = true;
                        if (!$cocok && isset($petaKk[$kk])) {
                            $cocok = $petaKk[$kk];
                            $hubungan = 'satu_kk';
                        }
                    }

                    $status = !$punyaData ? 'data_ortu_kosong' : ($cocok ? 'internal' : 'eksternal');
                    $hitung[$status]++;

                    if (!$dryRun) {
                        DB::table("{$db}.siswa")->where('id', $row->id)->update([
                            'status_orang_tua' => $status,
                            'pegawai_nip'      => $cocok['nip_yayasan'] ?? ($cocok['id_sim'] ?? null),
                            'pegawai_nama'     => $cocok['nama_lengkap'] ?? null,
                            'pegawai_hubungan' => $hubungan,
                            'status_dicek_at'  => $now,
                        ]);
                    }
                }
            }, "{$db}.siswa.id", 'id');

        $this->info(
            ($dryRun ? '[DRY RUN] ' : '') .
            "Selesai. Internal: {$hitung['internal']}, Eksternal: {$hitung['eksternal']}, Data ortu kosong: {$hitung['data_ortu_kosong']}"
        );

        return self::SUCCESS;
    }
}
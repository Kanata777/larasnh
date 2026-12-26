<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Ringkasan data siswa (1 query agregat, tetap real-time)
        $sejak = now()->subMonth()->startOfDay();
        $hariIni = today()->toDateString();

        $ringkasanSiswa = Siswa::query()
            ->selectRaw(
                "COUNT(*) as total,
                COALESCE(SUM(CASE WHEN status_siswa = 'Aktif' THEN 1 ELSE 0 END), 0) as aktif,
                COALESCE(SUM(CASE WHEN DATE(tanggal_masuk) = ? THEN 1 ELSE 0 END), 0) as baru,
                COALESCE(SUM(CASE WHEN jenis_kelamin = 'L' THEN 1 ELSE 0 END), 0) as laki_laki,
                COALESCE(SUM(CASE WHEN jenis_kelamin = 'P' THEN 1 ELSE 0 END), 0) as perempuan,
                COALESCE(SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END), 0) as sebulan",
                [$hariIni, $sejak]
            )
            ->first();

        $totalSiswa = (int) ($ringkasanSiswa->total ?? 0);
        $siswaAktif = (int) ($ringkasanSiswa->aktif ?? 0);
        $siswaBaru = (int) ($ringkasanSiswa->baru ?? 0);
        $siswaLakiLaki = (int) ($ringkasanSiswa->laki_laki ?? 0);
        $siswaPerempuan = (int) ($ringkasanSiswa->perempuan ?? 0);
        $siswaSebulan = (int) ($ringkasanSiswa->sebulan ?? 0);

        // Total kelas yang aktif
        $totalKelas = Kelas::where(
            'status',
            'aktif'
        )->count();

        // Riwayat kelas aktif, dikelompokkan per kelas.
        // Belum dibatasi tahun pelajaran karena struktur
        // tabel tahun_pelajaran belum diperiksa.
        $jumlahPerKelas = Kelas::query()
            ->leftJoin(
                'riwayat_kelas',
                function ($join) {
                    $join->on(
                        'kelas.id',
                        '=',
                        'riwayat_kelas.kelas_id'
                    )->where(
                        'riwayat_kelas.status',
                        'Aktif'
                    );
                }
            )
            ->select('kelas.id', 'kelas.nama_kelas')
            ->selectRaw(
                'COUNT(DISTINCT riwayat_kelas.siswa_id) as total'
            )
            ->where('kelas.status', 'aktif')
            ->groupBy('kelas.id', 'kelas.nama_kelas')
            ->orderBy('kelas.tingkat')
            ->orderBy('kelas.nama_kelas')
            ->get();

        $maksimumSiswaKelas = $jumlahPerKelas->max('total') ?? 0;

        // ---------------------------------------------------------
        // TAMBAHAN: tahun pelajaran (dari tabel tahun_pelajaran)
        // ---------------------------------------------------------

        // Tahun pelajaran yang sedang aktif
        $tahunAktif = DB::table('tahun_pelajaran')
            ->where('status', 'aktif')
            ->orderByDesc('id')
            ->first();

        // Daftar semua tahun pelajaran (untuk panel "Tahun Pelajaran")
        $daftarTahun = DB::table('tahun_pelajaran')
            ->select(
                'tahun_pelajaran.id',
                'tahun_pelajaran.nama',
                'tahun_pelajaran.status'
            )
            ->selectSub(function ($q) {
                $q->from('kelas')
                    ->whereColumn('kelas.tahun_pelajaran_id', 'tahun_pelajaran.id')
                    ->selectRaw('count(*)');
            }, 'jumlah_kelas')
            ->selectSub(function ($q) {
                $q->from('riwayat_kelas as rk')
                    ->join('kelas as k', 'k.id', '=', 'rk.kelas_id')
                    ->whereColumn('k.tahun_pelajaran_id', 'tahun_pelajaran.id')
                    ->where('rk.status', 'Aktif')
                    ->selectRaw('count(*)');
            }, 'jumlah_siswa')
            ->orderByDesc('tahun_pelajaran.nama')
            ->get();

        // ---------------------------------------------------------
        // TAMBAHAN: siswa yang ditambahkan dalam 1 bulan terakhir
        // ---------------------------------------------------------
        $siswaSebulanList = Siswa::query()
            ->select(
                'siswa.id',
                'siswa.nis',
                'siswa.nama_lengkap as nama',
                'siswa.jenis_kelamin',
                'siswa.status_siswa',
                'siswa.created_at'
            )
            ->selectSub(function ($q) {
                $q->from('riwayat_kelas as rk')
                    ->join('kelas as k', 'k.id', '=', 'rk.kelas_id')
                    ->whereColumn('rk.siswa_id', 'siswa.id')
                    ->where('rk.status', 'Aktif')
                    ->orderByDesc('rk.id')
                    ->limit(1)
                    ->select('k.nama_kelas');
            }, 'nama_kelas')
            ->where('siswa.created_at', '>=', $sejak)
            ->orderByDesc('siswa.created_at')
            ->limit(10)
            ->get();

        // Notifikasi awal
        $notifikasi = [];

        if ($totalSiswa === 0) {
            $notifikasi[] = 'Belum ada data siswa yang tersimpan.';
        }

        return view('super-admin.dashboard', compact(
            'totalSiswa',
            'siswaAktif',
            'siswaBaru',
            'totalKelas',
            'siswaLakiLaki',
            'siswaPerempuan',
            'jumlahPerKelas',
            'maksimumSiswaKelas',
            'tahunAktif',
            'daftarTahun',
            'siswaSebulan',
            'siswaSebulanList',
            'notifikasi'
        ));
    }
}
<?php

namespace App\Http\Controllers\Bk;

use App\Http\Controllers\Controller;
use App\Models\Konseling\LaporanKonseling;
use App\Models\Siswa;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        // Dashboard hanya untuk Guru BK
        abort_unless(auth()->user()->role?->value === 'guru_bk', 403, 'Dashboard hanya untuk Guru BK.');

        $total = Siswa::where('status_siswa', 'Aktif')->count();

        $jk = Siswa::where('status_siswa', 'Aktif')
            ->selectRaw('jenis_kelamin, count(*) as n')
            ->groupBy('jenis_kelamin')->pluck('n', 'jenis_kelamin');

        // Jumlah siswa per kelas, sekaligus dipisah laki-laki (L) dan perempuan (P)
        $perKelas = DB::table('riwayat_kelas as r')
            ->join('kelas as k', 'k.id', '=', 'r.kelas_id')
            ->join('siswa as s', 's.id', '=', 'r.siswa_id')
            ->where('r.status', 'Aktif')
            ->where('s.status_siswa', 'Aktif')
            ->whereNull('s.deleted_at')
            ->groupBy('k.id', 'k.nama_kelas', 'k.tingkat')
            ->orderBy('k.tingkat')->orderBy('k.nama_kelas')
            ->get([
                'k.id', 'k.nama_kelas', 'k.tingkat',
                DB::raw('count(*) as jumlah'),
                DB::raw("sum(case when s.jenis_kelamin = 'L' then 1 else 0 end) as laki"),
                DB::raw("sum(case when s.jenis_kelamin = 'P' then 1 else 0 end) as perempuan"),
            ]);

        $terbaru = Siswa::with('riwayatAktif.kelas')
            ->where('status_siswa', 'Aktif')->latest('id')->limit(8)->get();

        return view('bk.dashboard', [
            'total'     => $total,
            'laki'      => $jk['L'] ?? 0,
            'perempuan' => $jk['P'] ?? 0,
            'perKelas'  => $perKelas,
            'terbaru'   => $terbaru,
            'bk'        => $this->dataBk(),
        ]);
    }

    /**
     * Data untuk dashboard, diambil dari menu Layanan BK:
     *  - Kasus Konseling   -> tabel kasus_konseling
     *  - Laporan Konseling -> tabel laporan_konseling
     */
    private function dataBk(): array
    {
        $bk = ['ada_kasus' => false, 'ada_konseling' => false];

        /* ===== Kasus Konseling ===== */
        if (Schema::hasTable('kasus_konseling')) {
            $bk['ada_kasus'] = true;

            // Model KasusKonseling tidak memakai SoftDeletes, tapi jaga-jaga kalau kolomnya ada
            $punyaHapus = Schema::hasColumn('kasus_konseling', 'deleted_at');
            $kasus = function () use ($punyaHapus) {
                $q = DB::table('kasus_konseling');
                return $punyaHapus ? $q->whereNull('kasus_konseling.deleted_at') : $q;
            };

            $bk['kasus_total'] = $kasus()->count();

            $bk['kasus_bulan_ini'] = $kasus()
                ->whereYear('kasus_konseling.tanggal', now()->year)
                ->whereMonth('kasus_konseling.tanggal', now()->month)
                ->count();

            // Per bidang layanan (Pribadi, Sosial, Belajar, Karir)
            $bk['kasus_per_kategori'] = $kasus()
                ->selectRaw('kasus_konseling.bidang_layanan as kategori, COUNT(*) as jumlah')
                ->groupBy('kasus_konseling.bidang_layanan')
                ->orderByDesc('jumlah')
                ->limit(6)
                ->get();

            // Tren 6 bulan terakhir (bulan tanpa data tampil 0)
            $awal = now()->startOfMonth()->subMonths(5);
            $perBulan = $kasus()
                ->where('kasus_konseling.tanggal', '>=', $awal)
                ->selectRaw("DATE_FORMAT(kasus_konseling.tanggal, '%Y-%m') as bulan, COUNT(*) as jumlah")
                ->groupBy('bulan')
                ->pluck('jumlah', 'bulan');

            $tren = [];
            for ($i = 0; $i < 6; $i++) {
                $b = $awal->copy()->addMonths($i);
                $tren[] = [
                    'label'  => $b->translatedFormat('M'),
                    'jumlah' => (int) ($perBulan[$b->format('Y-m')] ?? 0),
                ];
            }
            $bk['tren_kasus'] = $tren;

            $bk['kasus_terbaru'] = $kasus()
                ->join('siswa', 'siswa.id', '=', 'kasus_konseling.siswa_id')
                ->whereNull('siswa.deleted_at')
                ->select(
                    'kasus_konseling.id',
                    'kasus_konseling.topik_layanan as judul',
                    'kasus_konseling.bidang_layanan as bidang',
                    'kasus_konseling.tanggal',
                    'siswa.id as siswa_id',
                    'siswa.nama_lengkap'
                )
                ->orderByDesc('kasus_konseling.tanggal')
                ->orderByDesc('kasus_konseling.id')
                ->limit(5)
                ->get();

            $bk['siswa_perhatian'] = $kasus()
                ->join('siswa', 'siswa.id', '=', 'kasus_konseling.siswa_id')
                ->whereNull('siswa.deleted_at')
                ->select('siswa.id as siswa_id', 'siswa.nama_lengkap', DB::raw('COUNT(*) as jumlah'))
                ->groupBy('siswa.id', 'siswa.nama_lengkap')
                ->orderByDesc('jumlah')
                ->limit(5)
                ->get();
        }

        /* ===== Laporan Konseling ===== */
        if (Schema::hasTable('laporan_konseling')) {
            $bk['ada_konseling'] = true;

            // Model LaporanKonseling memakai SoftDeletes, jadi yang dihapus otomatis tidak dihitung
            $bk['konseling_hari_ini'] = LaporanKonseling::whereDate('tanggal', today())->count();

            $bk['konseling_bulan_ini'] = LaporanKonseling::whereYear('tanggal', now()->year)
                ->whereMonth('tanggal', now()->month)
                ->count();

            $bk['laporan_terbaru'] = LaporanKonseling::with('siswa')
                ->orderByDesc('tanggal')->orderByDesc('id')
                ->limit(5)
                ->get()
                ->map(fn ($l) => (object) [
                    'id'           => $l->id,
                    'nama_lengkap' => $l->siswa?->nama_lengkap ?? '-',
                    'tanggal'      => $l->tanggal,
                    'topik'        => $l->topik,
                ]);
        }

        return $bk;
    }
}
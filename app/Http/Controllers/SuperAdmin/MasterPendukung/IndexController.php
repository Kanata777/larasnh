<?php

namespace App\Http\Controllers\SuperAdmin\MasterPendukung;

use App\Support\RoleAccess;
use App\Support\RoleRoute;
use App\Support\RoleView;
use App\Support\SiswaData;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class IndexController extends BaseController
{
    private const KETERANGAN_STATUS = [
        'Aktif' => 'Siswa yang sedang belajar di sekolah.',
        'Pindah' => 'Siswa yang pindah ke sekolah lain.',
        'Lulus' => 'Siswa yang telah menyelesaikan pendidikan.',
        'Nonaktif' => 'Siswa yang tidak lagi aktif (berhenti atau cuti).',
    ];

    public function __invoke()
    {
        $tahunPelajaran = DB::table('tahun_pelajaran')->orderByDesc('nama')->get();

        return RoleView::make('master-pendukung.index', [
            'tahunPelajaran' => $tahunPelajaran,
            'tahunAktifId' => $tahunPelajaran->firstWhere('status', 'aktif')->id ?? null,
            'kelas' => $this->daftarKelas(),
            'waliKelasList' => $this->daftarWaliKelas(),
            'waliPerKelas' => $this->daftarWaliPerKelas(),
            'guru' => $this->daftarGuru(),
            'statusSiswa' => $this->daftarStatusSiswa(),
            'akses' => $this->akses(),
        ]);
    }

    /**
     * Hak akses role yang sedang login untuk tiap tab master.
     * Dipakai di view: @if($akses['tahun_ubah']) <tombol tambah/ubah> @endif
     * Nilainya otomatis mengikuti route yang dimiliki role (routes/role/*.php).
     */
    private function akses(): array
    {
        $ada = fn(string $nama) => RoleRoute::has('master-pendukung.' . $nama);

        return [
            'tahun_ubah' => $ada('tahun-pelajaran.store'),
            'kelas_ubah' => $ada('kelas.store'),
            'kelas_import' => $ada('kelas.import.preview'),
            'kelas_wali' => $ada('kelas.wali'),
            'lihat_sensitif' => RoleAccess::lihatDataSensitif(),
        ];
    }

    private function daftarKelas()
    {
        return DB::table('kelas')
            ->join('tahun_pelajaran as tp', 'tp.id', '=', 'kelas.tahun_pelajaran_id')
            ->select('kelas.*', 'tp.nama as tahun_pelajaran_nama')
            ->selectRaw("(select count(*) from riwayat_kelas rk where rk.kelas_id = kelas.id and rk.status = 'Aktif') as jumlah_siswa")
            ->orderByDesc('tp.nama')
            ->orderBy('kelas.tingkat')
            ->orderBy('kelas.nama_kelas')
            ->get();
    }

    /**
     * Daftar wali kelas aktif untuk dropdown di modal "Atur Wali Kelas".
     * jenis_kelamin (L/P) dipakai untuk warna lingkaran: biru = laki-laki, pink = perempuan.
     */
    private function daftarWaliKelas()
    {
        return DB::table('wali_kelas')
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get(['id', 'nama', 'jenis_kelamin']);
    }

    /**
     * Wali per kelas, dikelompokkan menurut kelas_id.
     * Kolom `peran` (utama / asisten) dan `menggantikan` ikut diambil, utama diurutkan lebih dulu.
     * jenis_kelamin ikut diambil agar daftar wali per kelas juga bisa diberi warna.
     */
    private function daftarWaliPerKelas()
    {
        return DB::table('kelas_wali_kelas as kw')
            ->join('wali_kelas as w', 'w.id', '=', 'kw.wali_kelas_id')
            ->orderByRaw("kw.peran = 'utama' DESC")
            ->orderBy('w.nama')
            ->get(['kw.kelas_id', 'w.id', 'w.nama', 'w.jenis_kelamin', 'kw.peran', 'kw.menggantikan'])
            ->groupBy('kelas_id');
    }

    private function daftarGuru()
    {
        return Schema::hasTable('guru')
            ? DB::table('guru')->orderBy('nama')->get(['id', 'nama'])
            : collect();
    }

    private function daftarStatusSiswa()
    {
        $jumlah = DB::table('siswa')
            ->select('status_siswa', DB::raw('count(*) as total'))
            ->groupBy('status_siswa')
            ->pluck('total', 'status_siswa');

        return collect(SiswaData::STATUS)->map(fn($s) => (object) [
            'nama' => $s,
            'keterangan' => self::KETERANGAN_STATUS[$s] ?? '-',
            'jumlah_siswa' => $jumlah[$s] ?? 0,
        ]);
    }
}
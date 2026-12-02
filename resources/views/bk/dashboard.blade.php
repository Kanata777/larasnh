@extends('bk.layouts.app')
@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan siswa, kasus, dan konseling hari ini.')
@section('content')

@php
    use Carbon\Carbon;

    // Data dari DashboardController::dataBk(). Semua punya nilai bawaan
    // supaya halaman tetap jalan walaupun tabelnya belum ada.
    $bk            = $bk ?? [];
    $adaKasus      = $bk['ada_kasus'] ?? false;
    $adaKonseling  = $bk['ada_konseling'] ?? false;

    $kasusTotal    = $bk['kasus_total'] ?? 0;
    $kasusBulanIni = $bk['kasus_bulan_ini'] ?? 0;
    $perKategori   = collect($bk['kasus_per_kategori'] ?? []);
    $tren          = collect($bk['tren_kasus'] ?? []);
    $kasusTerbaru  = collect($bk['kasus_terbaru'] ?? []);
    $perhatian     = collect($bk['siswa_perhatian'] ?? []);

    $konselingHariIni = $bk['konseling_hari_ini'] ?? 0;
    $konselingBulan   = $bk['konseling_bulan_ini'] ?? 0;
    $laporanTerbaru   = collect($bk['laporan_terbaru'] ?? []);

    $persenLaki = $total > 0 ? round($laki / $total * 100, 1) : 0;
    $persenPr   = $total > 0 ? round(100 - $persenLaki, 1) : 0;

    $maks      = max(1, $perKelas->max('jumlah') ?? 1);
    $maksTren  = max(1, $tren->max('jumlah') ?? 1);
    $maksKat   = max(1, $perKategori->max('jumlah') ?? 1);

    $linkKasus     = Route::has('bk.kasus-konseling.index') ? route('bk.kasus-konseling.index') : '#';
    $linkKonseling = Route::has('bk.laporan-konseling.index') ? route('bk.laporan-konseling.index') : '#';
@endphp

<style>
    .bkd { --biru:#2563eb; --laki:#3b82f6; --pr:#ec4899; --merah:#dc2626; --amber:#d97706; --hijau:#16a34a; --abu:#64748b; --garis:#e5e7eb; --teks:#111827; --redup:#6b7280; }

    /* ===== Pembuka ===== */
    .bkd-hero { display:grid; grid-template-columns:minmax(0,1.2fr) minmax(0,2fr); gap:20px; align-items:center;
        padding:22px 24px; margin-bottom:18px; border-radius:16px; background:#0f2a4a; color:#fff; }
    .bkd-hero h2 { margin:0 0 4px; font-size:22px; line-height:1.25; }
    .bkd-hero p  { margin:0; font-size:14px; color:#bcd0ea; }
    .bkd-hero-nums { display:grid; grid-template-columns:repeat(3, minmax(0,1fr)); gap:12px; }
    .bkd-hero-nums a { display:block; padding:12px 14px; border-radius:12px; background:rgba(255,255,255,.08);
        color:#fff; text-decoration:none; }
    .bkd-hero-nums a:hover, .bkd-hero-nums a:focus-visible { background:rgba(255,255,255,.16); outline:2px solid #fff; outline-offset:2px; }
    .bkd-hero-nums b { display:block; font-size:28px; line-height:1.1; }
    .bkd-hero-nums span { font-size:13px; color:#bcd0ea; }

    /* ===== Kartu angka ===== */
    .bkd-kpi { display:grid; grid-template-columns:repeat(4, minmax(0,1fr)); gap:14px; margin-bottom:18px; }
    .bkd-kpi > div { padding:14px 16px; border:1px solid var(--garis); border-left-width:4px; border-radius:12px; background:#fff; }
    .bkd-kpi b { display:block; font-size:26px; line-height:1.15; color:var(--teks); }
    .bkd-kpi span { font-size:13px; color:var(--redup); }
    .bkd-kpi .k-biru  { border-left-color:var(--biru); }
    .bkd-kpi .k-merah { border-left-color:var(--merah); }
    .bkd-kpi .k-amber { border-left-color:var(--amber); }
    .bkd-kpi .k-hijau { border-left-color:var(--hijau); }

    /* ===== Grid dua kolom ===== */
    .bkd-grid { display:grid; grid-template-columns:minmax(0,1.5fr) minmax(0,1fr); gap:18px; margin-bottom:18px; }
    .bkd-grid > .panel, .bkd-full.panel { margin:0; }
    .bkd-col { display:flex; flex-direction:column; gap:18px; min-width:0; }
    .bkd-col > .panel { margin:0; }

    /* ===== Donat gender ===== */
    .donat-wrap { display:flex; align-items:center; gap:20px; flex-wrap:wrap; }
    .donat { position:relative; flex:none; width:128px; height:128px; border-radius:50%; }
    .donat::after { content:""; position:absolute; inset:22px; border-radius:50%; background:#fff; }
    .donat-isi { position:absolute; inset:0; z-index:1; display:grid; place-content:center; text-align:center; }
    .donat-isi b { font-size:24px; line-height:1; color:var(--teks); }
    .donat-isi span { font-size:12px; color:var(--redup); }
    .donat-ket { display:grid; gap:10px; font-size:14px; color:#374151; }
    .donat-ket div { display:flex; align-items:center; gap:8px; }
    .donat-ket i { width:12px; height:12px; border-radius:3px; flex:none; }
    .donat-ket b { color:var(--teks); }

    /* ===== Grafik per kelas ===== */
    .grafik { display:flex; flex-direction:column; gap:10px; }
    .grafik-baris { display:grid; grid-template-columns:72px minmax(0,1fr) 120px; align-items:center; column-gap:14px; }
    .grafik-nama { font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .grafik-garis { display:flex; height:14px; border-radius:999px; background:#eef1f6; overflow:hidden; }
    .grafik-garis i { display:block; flex:none; height:100%; }
    .grafik-garis .laki { background:var(--laki); }
    .grafik-garis .perempuan { background:var(--pr); }
    .grafik-garis .semua { background:#94a3b8; }
    .grafik-angka { min-width:0; text-align:right; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; font-size:13px; color:var(--redup); }
    .grafik-angka b { font-size:15px; color:var(--teks); margin-right:6px; }
    .legenda { display:flex; flex-wrap:wrap; gap:16px; margin:0 0 14px; font-size:13px; color:#374151; }
    .legenda span::before { content:""; display:inline-block; width:12px; height:12px; border-radius:3px; margin-right:6px; vertical-align:-1px; }
    .legenda .l::before { background:var(--laki); }
    .legenda .p::before { background:var(--pr); }

    /* ===== Tren kasus 6 bulan ===== */
    .tren { display:grid; grid-template-columns:repeat(6, minmax(0,1fr)); gap:10px; align-items:end; height:170px; }
    .tren > div { display:flex; flex-direction:column; justify-content:flex-end; align-items:center; height:100%; gap:6px; }
    .tren .bar { width:100%; max-width:44px; min-height:3px; border-radius:8px 8px 3px 3px; background:var(--biru); }
    .tren .bar.kini { background:var(--merah); }
    .tren b { font-size:13px; color:var(--teks); }
    .tren span { font-size:12px; color:var(--redup); }

    /* ===== Batang per bidang ===== */
    .kat { display:grid; gap:12px; }
    .kat-baris { display:grid; grid-template-columns:minmax(0,1fr) auto; row-gap:5px; font-size:14px; }
    .kat-baris b { color:var(--teks); }
    .kat-garis { grid-column:1 / -1; height:8px; border-radius:999px; background:#eef1f6; overflow:hidden; }
    .kat-garis i { display:block; height:100%; background:var(--amber); border-radius:999px; }

    /* ===== Daftar ringkas ===== */
    .daftar { list-style:none; margin:0; padding:0; display:grid; }
    .daftar li { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:11px 0; border-bottom:1px solid #f1f3f7; }
    .daftar li:last-child { border-bottom:0; }
    .daftar .utama { min-width:0; }
    .daftar .utama a, .daftar .utama strong { display:block; font-weight:600; color:var(--teks); text-decoration:none; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .daftar .utama small { color:var(--redup); font-size:12.5px; }
    .daftar .waktu { flex:none; min-width:46px; padding:4px 8px; border-radius:8px; background:#eff6ff; color:var(--biru); font-weight:700; font-size:13px; text-align:center; white-space:nowrap; }

    .lencana { display:inline-block; padding:2px 10px; border-radius:999px; font-size:12px; font-weight:600; white-space:nowrap; }
    .lencana.baru, .lencana.berat { background:#fee2e2; color:#991b1b; }
    .lencana.proses, .lencana.sedang { background:#fef3c7; color:#92400e; }
    .lencana.selesai, .lencana.tuntas { background:#dcfce7; color:#166534; }
    .lencana.berlanjut { background:#ede9fe; color:#5b21b6; }
    .lencana.terjadwal { background:#dbeafe; color:#1e40af; }
    .lencana.batal, .lencana.ringan { background:#f1f5f9; color:#475569; }

    .bkd-info { padding:14px 16px; margin-bottom:18px; border:1px dashed #cbd5e1; border-radius:12px; background:#f8fafc; font-size:14px; color:#475569; }
    .bkd-kosong { margin:0; padding:18px 0; text-align:center; color:var(--redup); font-size:14px; }

    /* ===== Tab ===== */
    .bkd-tabs { display:flex; gap:4px; margin:0 0 18px; border-bottom:1px solid var(--garis); overflow-x:auto; }
    .bkd-tabs button { flex:none; display:flex; align-items:center; gap:8px; padding:10px 16px; margin-bottom:-1px;
        border:0; border-bottom:3px solid transparent; background:none; font:inherit; font-weight:600; color:var(--redup); cursor:pointer; }
    .bkd-tabs button:hover { color:var(--teks); }
    .bkd-tabs button:focus-visible { outline:2px solid var(--biru); outline-offset:-2px; border-radius:6px; }
    .bkd-tabs button[aria-selected="true"] { color:var(--biru); border-bottom-color:var(--biru); }
    .bkd-badge { padding:1px 8px; border-radius:999px; background:var(--merah); color:#fff; font-size:12px; font-style:normal; font-weight:700; }
    .bkd-tab[hidden] { display:none; }

    @media (max-width: 960px) {
        .bkd-hero { grid-template-columns:1fr; }
        .bkd-kpi { grid-template-columns:repeat(2, minmax(0,1fr)); }
        .bkd-grid { grid-template-columns:1fr; }
    }
    @media (max-width: 640px) {
        .bkd-hero-nums { grid-template-columns:1fr; }
        .grafik-baris { grid-template-columns:56px minmax(0,1fr); row-gap:4px; }
        .grafik-angka { grid-column:1 / -1; text-align:left; }
    }
</style>

<div class="bkd">

    {{-- ===== Pembuka ===== --}}
    <section class="bkd-hero">
        <div>
            <h2>Halo, {{ auth()->user()->name ?? 'Guru BK' }}</h2>
            <p>{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>
        <div class="bkd-hero-nums">
            <a href="{{ $linkKonseling }}">
                <b>{{ $adaKonseling ? $konselingHariIni : '-' }}</b>
                <span>Konseling hari ini</span>
            </a>
            <a href="{{ $linkKasus }}">
                <b>{{ $adaKasus ? $kasusTotal : '-' }}</b>
                <span>Kasus</span>
            </a>
            <a href="{{ route('bk.siswa.index') }}">
                <b>{{ $total }}</b>
                <span>Siswa aktif</span>
            </a>
        </div>
    </section>

    @unless($adaKasus && $adaKonseling)
        <div class="bkd-info">
            Data {{ !$adaKasus ? 'kasus' : '' }}{{ (!$adaKasus && !$adaKonseling) ? ' dan ' : '' }}{{ !$adaKonseling ? 'konseling' : '' }}
            belum tersedia, jadi bagian terkait akan muncul setelah tabelnya dibuat.
        </div>
    @endunless

    {{-- ===== Kartu angka ===== --}}
    <div class="bkd-kpi">
        <div class="k-biru"><b>{{ $total }}</b><span>Siswa aktif</span></div>
        <div class="k-amber"><b>{{ $adaKasus ? $kasusBulanIni : '-' }}</b><span>Kasus bulan ini</span></div>
        <div class="k-hijau"><b>{{ $adaKonseling ? $konselingBulan : '-' }}</b><span>Konseling bulan ini</span></div>
        <div class="k-merah"><b>{{ $perKelas->count() }}</b><span>Kelas berisi siswa</span></div>
    </div>

    {{-- ===== Tab ===== --}}
    <nav class="bkd-tabs" role="tablist" aria-label="Bagian dashboard">
        <button type="button" role="tab" id="t-ringkasan" aria-controls="tab-ringkasan" aria-selected="true">Ringkasan</button>
        <button type="button" role="tab" id="t-kasus" aria-controls="tab-kasus" aria-selected="false">
            Kasus @if($adaKasus && $kasusTotal > 0)<em class="bkd-badge">{{ $kasusTotal }}</em>@endif
        </button>
        <button type="button" role="tab" id="t-siswa" aria-controls="tab-siswa" aria-selected="false">Siswa</button>
    </nav>

    <div class="bkd-tab" id="tab-ringkasan" role="tabpanel" aria-labelledby="t-ringkasan">

    {{-- ===== Tren kasus + komposisi siswa ===== --}}
    <div class="bkd-grid">
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h3>Kasus 6 bulan terakhir</h3>
                    <p>Jumlah kasus yang dicatat tiap bulan.</p>
                </div>
            </div>
            @if($adaKasus && $tren->isNotEmpty())
                <div class="tren" role="img" aria-label="Grafik batang jumlah kasus per bulan">
                    @foreach($tren as $i => $t)
                        <div>
                            <b>{{ $t['jumlah'] }}</b>
                            <div class="bar {{ $loop->last ? 'kini' : '' }}" style="height: {{ round($t['jumlah'] / $maksTren * 100) }}%"></div>
                            <span>{{ $t['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="bkd-kosong">Belum ada data kasus untuk ditampilkan.</p>
            @endif
        </div>

        <div class="panel">
            <div class="panel-head"><h3>Komposisi siswa</h3></div>
            <div class="donat-wrap">
                <div class="donat" style="background: conic-gradient(var(--laki) 0 {{ $persenLaki }}%, var(--pr) 0 100%);">
                    <div class="donat-isi"><b>{{ $total }}</b><span>siswa</span></div>
                </div>
                <div class="donat-ket">
                    <div><i style="background:var(--laki)"></i><span>Laki-laki <b>{{ $laki }}</b> ({{ $persenLaki }}%)</span></div>
                    <div><i style="background:var(--pr)"></i><span>Perempuan <b>{{ $perempuan }}</b> ({{ $persenPr }}%)</span></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Kasus per bidang + laporan konseling terbaru ===== --}}
    <div class="bkd-grid">
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h3>Kasus per bidang</h3>
                    <p>Bidang layanan yang paling sering muncul.</p>
                </div>
                <a class="btn btn-light btn-sm" href="{{ $linkKasus }}">Semua kasus</a>
            </div>
            @if($adaKasus && $perKategori->isNotEmpty())
                <div class="kat">
                    @foreach($perKategori as $kat)
                        <div class="kat-baris">
                            <span>{{ ucfirst($kat->kategori ?: 'Lainnya') }}</span>
                            <b>{{ $kat->jumlah }}</b>
                            <div class="kat-garis"><i style="width: {{ round($kat->jumlah / $maksKat * 100) }}%"></i></div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="bkd-kosong">Belum ada kasus yang dicatat.</p>
            @endif
        </div>

        <div class="panel">
            <div class="panel-head">
                <h3>Laporan konseling terbaru</h3>
                <a class="btn btn-light btn-sm" href="{{ $linkKonseling }}">Lihat semua</a>
            </div>
            @if($adaKonseling && $laporanTerbaru->isNotEmpty())
                <ul class="daftar">
                    @foreach($laporanTerbaru as $j)
                        @php $tgl = Carbon::parse($j->tanggal); @endphp
                        <li>
                            <div class="utama">
                                <a href="{{ route('bk.laporan-konseling.show', $j->id) }}">{{ $j->nama_lengkap }}</a>
                                <small>{{ $j->topik ?: '-' }}</small>
                            </div>
                            <span class="waktu">{{ $tgl->isToday() ? 'Hari ini' : $tgl->translatedFormat('d M') }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="bkd-kosong">Belum ada laporan konseling.</p>
            @endif
        </div>
    </div>

    </div>{{-- /tab-ringkasan --}}

    <div class="bkd-tab" id="tab-kasus" role="tabpanel" aria-labelledby="t-kasus" hidden>

    {{-- ===== Kasus terbaru + siswa perlu perhatian ===== --}}
    <div class="bkd-grid">
        <div class="panel">
            <div class="panel-head"><h3>Kasus terbaru</h3></div>
            @if($adaKasus && $kasusTerbaru->isNotEmpty())
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Siswa</th><th>Topik</th><th>Tanggal</th><th>Bidang</th></tr></thead>
                        <tbody>
                        @foreach($kasusTerbaru as $ks)
                            <tr>
                                <td><a href="{{ route('bk.siswa.show', $ks->siswa_id) }}">{{ $ks->nama_lengkap }}</a></td>
                                <td><a href="{{ route('bk.kasus-konseling.show', $ks->id) }}">{{ \Illuminate\Support\Str::limit($ks->judul ?: '-', 40) }}</a></td>
                                <td>{{ Carbon::parse($ks->tanggal)->translatedFormat('d M Y') }}</td>
                                <td><span class="lencana terjadwal">{{ $ks->bidang }}</span></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="bkd-kosong">Belum ada kasus terbaru.</p>
            @endif
        </div>

        <div class="panel">
            <div class="panel-head">
                <div>
                    <h3>Siswa perlu perhatian</h3>
                    <p>Siswa dengan kasus terbanyak.</p>
                </div>
            </div>
            @if($adaKasus && $perhatian->isNotEmpty())
                <ul class="daftar">
                    @foreach($perhatian as $p)
                        <li>
                            <div class="utama">
                                <a href="{{ route('bk.siswa.show', $p->siswa_id) }}">{{ $p->nama_lengkap }}</a>
                                <small>{{ $p->jumlah }} kasus</small>
                            </div>
                            <span class="lencana {{ $p->jumlah >= 3 ? 'berat' : ($p->jumlah == 2 ? 'sedang' : 'ringan') }}">
                                {{ $p->jumlah >= 3 ? 'Prioritas' : ($p->jumlah == 2 ? 'Pantau' : 'Ringan') }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="bkd-kosong">Belum ada siswa yang memiliki kasus.</p>
            @endif
        </div>
    </div>

    </div>{{-- /tab-kasus --}}

    <div class="bkd-tab" id="tab-siswa" role="tabpanel" aria-labelledby="t-siswa" hidden>

    {{-- ===== Siswa per kelas ===== --}}
    <div class="panel">
        <div class="panel-head">
            <div>
                <h3>Jumlah siswa per kelas</h3>
                <p>Klik nama kelas untuk melihat daftar siswanya.</p>
            </div>
        </div>

        <div class="legenda">
            <span class="l">Laki-laki</span>
            <span class="p">Perempuan</span>
        </div>

        <div class="grafik">
            @forelse($perKelas as $k)
                @php
                    $adaRincian = isset($k->laki) && isset($k->perempuan);
                    $lk = (int) ($k->laki ?? 0);
                    $pr = (int) ($k->perempuan ?? 0);
                @endphp
                <div class="grafik-baris">
                    <a class="grafik-nama" href="{{ route('bk.siswa.index', ['kelas' => $k->id]) }}" title="{{ $k->nama_kelas }}">{{ $k->nama_kelas }}</a>
                    <div class="grafik-garis" title="Laki-laki {{ $lk }}, Perempuan {{ $pr }}">
                        @if($adaRincian)
                            <i class="laki" style="width: {{ round($lk / $maks * 100, 2) }}%"></i>
                            <i class="perempuan" style="width: {{ round($pr / $maks * 100, 2) }}%"></i>
                        @else
                            <i class="semua" style="width: {{ round($k->jumlah / $maks * 100, 2) }}%"></i>
                        @endif
                    </div>
                    <div class="grafik-angka">
                        <b>{{ $k->jumlah }}</b>@if($adaRincian){{ $lk }} L · {{ $pr }} P @endif
                    </div>
                </div>
            @empty
                <p class="empty">Belum ada siswa di kelas aktif. Isi data kelas di website sekolah.</p>
            @endforelse
        </div>
    </div>

    {{-- ===== Siswa terbaru ===== --}}
    <div class="panel" style="margin-top:18px">
        <div class="panel-head">
            <h3>Siswa terbaru</h3>
            <a class="btn btn-light btn-sm" href="{{ route('bk.siswa.index') }}">Lihat semua</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nama</th><th>Kelas</th><th>Asal sekolah</th><th style="text-align:right">Aksi</th></tr></thead>
                <tbody>
                @forelse($terbaru as $s)
                    <tr>
                        <td>{{ $s->nama_lengkap }}</td>
                        <td>{{ $s->riwayatAktif?->kelas?->nama_kelas ?? '-' }}</td>
                        <td>{{ $s->asal_sekolah ?: '-' }}</td>
                        <td class="actions"><a class="btn btn-light btn-sm" href="{{ route('bk.siswa.show', $s->id) }}">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty">Belum ada data siswa.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    </div>{{-- /tab-siswa --}}

</div>

<script>
(function () {
    var tabs = Array.prototype.slice.call(document.querySelectorAll('.bkd-tabs [role="tab"]'));
    if (!tabs.length) return;

    function nama(tab) { return tab.id.replace('t-', ''); }

    function tampil(name, ubahHash) {
        var ada = tabs.some(function (t) { return nama(t) === name; });
        if (!ada) name = nama(tabs[0]);
        tabs.forEach(function (t) {
            var aktif = nama(t) === name;
            t.setAttribute('aria-selected', aktif ? 'true' : 'false');
            t.tabIndex = aktif ? 0 : -1;
            document.getElementById(t.getAttribute('aria-controls')).hidden = !aktif;
        });
        if (ubahHash && history.replaceState) history.replaceState(null, '', '#' + name);
    }

    tabs.forEach(function (t, i) {
        t.addEventListener('click', function () { tampil(nama(t), true); });
        t.addEventListener('keydown', function (e) {
            var j = e.key === 'ArrowRight' ? i + 1 : e.key === 'ArrowLeft' ? i - 1 : null;
            if (j === null) return;
            j = (j + tabs.length) % tabs.length;
            tabs[j].focus();
            tampil(nama(tabs[j]), true);
            e.preventDefault();
        });
    });

    window.addEventListener('hashchange', function () { tampil(location.hash.slice(1), false); });
    tampil(location.hash.slice(1), false);
})();
</script>
@endsection
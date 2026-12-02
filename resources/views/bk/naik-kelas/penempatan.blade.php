@extends('bk.layouts.app')
@section('title', 'Penempatan Kelas 1')
@section('subtitle', 'Tempatkan siswa laki-laki dan perempuan hasil pendaftaran ke kelas 1A-1D: pilih semua atau satu per satu.')

@push('styles')
<style>
    .nama-L{color:#1d4ed8;font-weight:600}
    .nama-P{color:#db2777;font-weight:600}
    tr.baris-L{background:#eff6ff}
    tr.baris-P{background:#fdf2f8}
    .badge-L{background:#dbeafe;color:#1d4ed8}
    .badge-P{background:#fce7f3;color:#be185d}
    .btn-L{background:#dbeafe;color:#1d4ed8}
    .btn-L:hover{background:#bfdbfe}
    .btn-P{background:#fce7f3;color:#be185d}
    .btn-P:hover{background:#fbcfe8}
    .ringkas{display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:14px}
    .ringkas .badge{font-size:12px;padding:5px 12px}

    /* Pencarian */
    .cari-wrap{position:relative;flex:1 1 260px;max-width:380px}
    .cari-wrap input{width:100%;padding:9px 34px 9px 12px;border:1px solid #d1d5db;border-radius:10px;font:inherit;background:#fff}
    .cari-wrap input:focus{outline:2px solid #3b82f6;outline-offset:1px;border-color:#3b82f6}
    .cari-hapus{position:absolute;right:6px;top:50%;transform:translateY(-50%);width:26px;height:26px;border:0;border-radius:50%;
        background:#e5e7eb;color:#374151;font-size:16px;line-height:1;cursor:pointer}
    .cari-hapus:hover{background:#d1d5db}
    .cari-hapus[hidden]{display:none}
    tr[hidden]{display:none}
</style>
@endpush

@section('content')

@include('bk.naik-kelas._menu')

<div class="panel">
    <div class="panel-head"><div><h3>Tahun pelajaran tujuan</h3></div></div>
    <form class="filter" method="get" action="{{ route('bk.naik-kelas.penempatan') }}">
        <select name="tahun" aria-label="Tahun pelajaran" onchange="this.form.submit()">
            @foreach($daftarTahun as $t)
                <option value="{{ $t->id }}" @selected($t->id === $tahun)>{{ $t->label }}</option>
            @endforeach
        </select>
    </form>
</div>

<form method="POST" action="{{ route('bk.naik-kelas.penempatan.simpan') }}" id="form-tempat">
    @csrf
    <div class="panel">
        <div class="panel-head">
            <div>
                <h3>Siswa belum ditempatkan</h3>
                <p>{{ $daftarSiswa->count() }} siswa. Centang semua, atau pilih satu per satu (laki-laki maupun perempuan).</p>
            </div>
        </div>

        <div class="ringkas">
            <div class="cari-wrap">
                <input type="search" id="cari" placeholder="Cari nama atau NIS siswa" autocomplete="off" aria-label="Cari siswa">
                <button type="button" class="cari-hapus" id="cari-hapus" aria-label="Hapus pencarian" hidden>&times;</button>
            </div>
            <span class="muted" id="info-cari" aria-live="polite"></span>
        </div>

        @if($daftarSiswa->isNotEmpty())
            <div class="ringkas">
                <span class="badge badge-L">♂ Laki-laki: {{ $daftarSiswa->where('jenis_kelamin', 'L')->count() }}</span>
                <span class="badge badge-P">♀ Perempuan: {{ $daftarSiswa->where('jenis_kelamin', 'P')->count() }}</span>
            </div>

            <div class="ringkas">
                <button type="button" class="btn btn-light btn-sm" id="btn-semua">Centang semua</button>
                <button type="button" class="btn btn-L btn-sm" id="btn-semua-L">Centang semua laki-laki</button>
                <button type="button" class="btn btn-P btn-sm" id="btn-semua-P">Centang semua perempuan</button>
                <button type="button" class="btn btn-light btn-sm" id="btn-kosong">Hapus centang</button>
                <span class="muted">Dipilih: <strong id="jml-dipilih">0</strong> siswa</span>
            </div>
        @endif

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width:40px"><input type="checkbox" id="pilih-semua" aria-label="Pilih semua"></th>
                        <th>Nama</th><th>NIS</th><th>L/P</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($daftarSiswa as $s)
                    <tr class="baris-{{ $s->jenis_kelamin }}" data-cari="{{ mb_strtolower($s->nama_lengkap.' '.($s->nis ?? '')) }}">
                        <td><input type="checkbox" class="cek-siswa" name="siswa_ids[]" value="{{ $s->id }}"
                            data-jk="{{ $s->jenis_kelamin }}"
                            aria-label="Pilih {{ $s->nama_lengkap }}"
                            @checked(is_array(old('siswa_ids')) && in_array($s->id, old('siswa_ids')))></td>
                        <td class="nama-{{ $s->jenis_kelamin }}">{{ $s->nama_lengkap }}</td>
                        <td>{{ $s->nis ?: '-' }}</td>
                        <td>
                            <span class="badge badge-{{ $s->jenis_kelamin }}">
                                {{ $s->jenis_kelamin === 'L' ? '♂ Laki-laki' : '♀ Perempuan' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty">Tidak ada siswa yang belum ditempatkan.</td></tr>
                @endforelse
                    <tr id="tidak-ketemu" hidden><td colspan="4" class="empty">Tidak ada siswa yang cocok dengan pencarian.</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    @if($daftarSiswa->isNotEmpty())
    <div class="panel">
        <div class="panel-head"><div><h3>Kelas tujuan</h3></div></div>
        <div class="form-grid">
            <div class="field">
                <label for="kelas_tujuan_id">Masukkan ke kelas <span class="req">*</span></label>
                <select id="kelas_tujuan_id" name="kelas_tujuan_id" required>
                    <option value="">-- pilih --</option>
                    @foreach($kelasTujuan as $k)
                        <option value="{{ $k->id }}" @selected((int) old('kelas_tujuan_id') === (int) $k->id)>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
                @if($kelasTujuan->isEmpty())
                    <small>Belum ada kelas tingkat 1 di tahun pelajaran ini.</small>
                @endif
            </div>
            <div class="field">
                <label for="tanggal">Tanggal <span class="req">*</span></label>
                <input type="date" id="tanggal" name="tanggal" max="{{ now()->toDateString() }}" value="{{ old('tanggal', now()->toDateString()) }}" required>
            </div>
            <div class="field full">
                <label for="alasan">Catatan (opsional)</label>
                <input type="text" id="alasan" name="alasan" maxlength="500" value="{{ old('alasan') }}">
            </div>
        </div>
        <button type="button" class="btn btn-primary" id="btn-simpan">Tempatkan yang dipilih</button>
    </div>
    @endif
</form>

<script>
(function () {
    var form = document.getElementById('form-tempat');
    var semua = document.getElementById('pilih-semua');
    var jml = document.getElementById('jml-dipilih');
    var cari = document.getElementById('cari');
    var cariHapus = document.getElementById('cari-hapus');
    var info = document.getElementById('info-cari');
    var tidakKetemu = document.getElementById('tidak-ketemu');
    var baris = Array.prototype.slice.call(document.querySelectorAll('tbody tr[data-cari]'));

    var cek = function () { return Array.prototype.slice.call(document.querySelectorAll('.cek-siswa')); };
    var dipilih = function () { return cek().filter(function (c) { return c.checked; }); };
    // Baris yang sedang tampil (tidak tersaring pencarian)
    var terlihat = function () { return cek().filter(function (c) { return !c.closest('tr').hidden; }); };

    var hitung = function () {
        var n = dipilih().length;
        var lihat = terlihat();
        if (jml) jml.textContent = n;
        if (semua) semua.checked = lihat.length > 0 && lihat.every(function (c) { return c.checked; });
    };

    // Atur centang pada baris yang tampil; jk = 'L' / 'P' hanya menyalakan jenis itu
    // (yang lain di baris tampil dimatikan). Baris yang tersaring tidak disentuh.
    var set = function (v, jk) {
        terlihat().forEach(function (c) {
            c.checked = jk ? (v && c.getAttribute('data-jk') === jk) : v;
        });
        hitung();
    };
    var klik = function (id, fn) {
        var el = document.getElementById(id);
        if (el) el.addEventListener('click', fn);
    };

    // ===== Pencarian nama / NIS =====
    var saring = function () {
        if (!cari) return;
        var kata = cari.value.toLowerCase().trim().split(/\s+/).filter(Boolean);
        var tampil = 0;
        baris.forEach(function (tr) {
            var teks = tr.getAttribute('data-cari');
            var cocok = kata.every(function (k) { return teks.indexOf(k) !== -1; });
            tr.hidden = !cocok;
            if (cocok) tampil++;
        });
        if (tidakKetemu) tidakKetemu.hidden = tampil > 0 || baris.length === 0;
        if (cariHapus) cariHapus.hidden = cari.value === '';
        if (info) info.textContent = (kata.length && baris.length) ? ('Menampilkan ' + tampil + ' dari ' + baris.length + ' siswa') : '';
        hitung();
    };

    if (cari) {
        cari.addEventListener('input', saring);
        cari.addEventListener('keydown', function (e) {
            // Enter di kolom cari jangan mengirim form
            if (e.key === 'Enter') { e.preventDefault(); }
            if (e.key === 'Escape') { cari.value = ''; saring(); }
        });
    }
    if (cariHapus) cariHapus.addEventListener('click', function () { cari.value = ''; saring(); cari.focus(); });

    if (semua) semua.addEventListener('change', function () { set(semua.checked); });
    klik('btn-semua', function () { set(true); });
    klik('btn-semua-L', function () { set(true, 'L'); });
    klik('btn-semua-P', function () { set(true, 'P'); });
    // Hapus centang membersihkan semua, termasuk yang sedang tersaring
    klik('btn-kosong', function () { cek().forEach(function (c) { c.checked = false; }); hitung(); });
    cek().forEach(function (c) { c.addEventListener('change', hitung); });
    hitung();

    klik('btn-simpan', function () {
        var pilih = dipilih();
        var n = pilih.length;
        var l = pilih.filter(function (c) { return c.getAttribute('data-jk') === 'L'; }).length;
        var s = document.getElementById('kelas_tujuan_id');
        if (!n) { alert('Centang minimal satu siswa.'); return; }
        if (!s.value) { alert('Pilih kelas tujuan dulu.'); return; }
        if (!confirm('Tempatkan ' + n + ' siswa (' + l + ' laki-laki, ' + (n - l) + ' perempuan) ke ' + s.options[s.selectedIndex].text + '?')) return;
        form.submit();
    });
})();
</script>
@endsection
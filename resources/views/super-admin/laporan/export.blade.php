@extends('super-admin.laporan.layout')

@php
    $urlLengkap = \App\Support\RoleRoute::safe('laporan.export.unduh', 'lengkap');
    $urlDapodik = \App\Support\RoleRoute::safe('laporan.export.unduh', 'dapodik');
@endphp

@section('laporan')
<div class="lap-head">
    <div>
        <h2>Export Data</h2>
        <p class="lap-muted">Preview dan unduh data siswa dalam format <b>Excel (.xlsx)</b> maupun <b>PDF</b> sesuai kebutuhan (Dapodik, arsip, dll.).</p>
    </div>
    <div class="lap-actions"><a class="lap-btn" href="{{ \App\Support\RoleRoute::safe('laporan.index') }}">← Menu laporan</a></div>
</div>

<form id="exportFilterForm" method="GET" class="lap-card">
    <h3>Filter data yang diexport</h3>
    <div class="lap-row">
        <select name="tahun_id">
            @foreach ($tahunOptions as $t)
                <option value="{{ $t->id }}" @selected($tahunId == $t->id)>{{ $t->nama }}</option>
            @endforeach
        </select>
        <select name="kelas_id">
            <option value="">Semua kelas</option>
            @foreach ($kelasOptions as $k)
                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
            @endforeach
        </select>
        <select name="status">
            <option value="">Semua status</option>
            @foreach ($statusOptions as $s)
                <option value="{{ $s }}" @selected($s === 'Aktif')>{{ $s }}</option>
            @endforeach
        </select>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:14px;margin-top:16px">
        <div class="lap-card" style="margin:0;background:#f8fafc">
            <h3 style="margin-bottom:6px">📋 Data Lengkap (Semua Kolom)</h3>
            <p class="lap-muted" style="margin-bottom:12px">
                Memuat identitas siswa, alamat, kontak, data ayah, ibu, wali, bantuan (KPS/KIP/PIP), rekening, data fisik, dan kelas.
                Format Excel mengikuti urutan kolom Dapodik sehingga dapat diimpor kembali. Format PDF disusun rapi per kartu siswa.
            </p>
            <div class="lap-row" style="margin-top:0">
                <button type="button" class="lap-btn" data-export-preview="lengkap" data-format="pdf" data-title="Export Data Lengkap Siswa">👁️ Preview PDF</button>
                <button type="button" class="lap-btn" data-export-preview="lengkap" data-format="excel" data-title="Export Data Lengkap Siswa">📊 Preview Excel</button>
                <button type="submit" class="lap-btn" style="background:#dc2626;border-color:#dc2626;color:#fff" formaction="{{ $urlLengkap }}" name="format" value="pdf">⬇️ Unduh PDF</button>
                <button type="submit" class="lap-btn" style="background:#16a34a;border-color:#16a34a;color:#fff" formaction="{{ $urlLengkap }}" name="format" value="excel">⬇️ Unduh Excel</button>
            </div>
        </div>

        <div class="lap-card" style="margin:0;background:#f8fafc">
            <h3 style="margin-bottom:6px">🏫 Format Dapodik (Kolom Dasar)</h3>
            <p class="lap-muted" style="margin-bottom:12px">
                Memuat 10 kolom dasar (Nama, NIPD, JK, NISN, Tempat/Tanggal Lahir, Nama Ayah, Nama Ibu, Rombel, Alamat).
                Cocokkan urutan kolom dengan template Dapodik resmi sebelum diunggah.
            </p>
            <div class="lap-row" style="margin-top:0">
                <button type="button" class="lap-btn" data-export-preview="dapodik" data-format="pdf" data-title="Export Format Dapodik">👁️ Preview PDF</button>
                <button type="button" class="lap-btn" data-export-preview="dapodik" data-format="excel" data-title="Export Format Dapodik">📊 Preview Excel</button>
                <button type="submit" class="lap-btn" style="background:#dc2626;border-color:#dc2626;color:#fff" formaction="{{ $urlDapodik }}" name="format" value="pdf">⬇️ Unduh PDF</button>
                <button type="submit" class="lap-btn" style="background:#16a34a;border-color:#16a34a;color:#fff" formaction="{{ $urlDapodik }}" name="format" value="excel">⬇️ Unduh Excel</button>
            </div>
        </div>
    </div>
</form>

@include('super-admin.laporan._preview-modal')

<script>
(function () {
    const form = document.getElementById('exportFilterForm');
    const baseUrls = {
        lengkap: @json($urlLengkap),
        dapodik: @json($urlDapodik),
    };

    document.querySelectorAll('[data-export-preview]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const jenis = btn.getAttribute('data-export-preview');
            const format = btn.getAttribute('data-format');
            const title = btn.getAttribute('data-title');
            const params = new URLSearchParams(new FormData(form));
            params.set('format', format);

            const dlUrl = baseUrls[jenis] + '?' + params.toString();
            params.set('preview', '1');
            const pvUrl = baseUrls[jenis] + '?' + params.toString();

            window.bukaPreviewLaporan(pvUrl, dlUrl, title, format);
        });
    });
})();
</script>
@endsection
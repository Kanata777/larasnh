@extends('super-admin.laporan.layout')

@section('laporan')
<div class="lap-head">
    <div>
        <h2>{{ $judul }}</h2>
        <p class="lap-muted">{{ $tahunNama ? 'Tahun pelajaran ' . $tahunNama . ' · ' : '' }}{{ $totalRows ?? count($rows) }} baris</p>
    </div>
    <div class="lap-actions">
        <a class="lap-btn" href="{{ \App\Support\RoleRoute::safe('laporan.index') }}">← Menu laporan</a>
        <button type="button" class="lap-btn"
            data-preview-type="pdf"
            data-preview-title="{{ $judul }}"
            data-preview-url="{{ request()->fullUrlWithQuery(['preview' => 'pdf', 'export' => null, 'cetak' => null, 'page' => null]) }}"
            data-download-url="{{ request()->fullUrlWithQuery(['export' => 'pdf', 'preview' => null, 'cetak' => null, 'page' => null]) }}">
            👁️ Preview PDF
        </button>
        <button type="button" class="lap-btn"
            data-preview-type="excel"
            data-preview-title="{{ $judul }}"
            data-preview-url="{{ request()->fullUrlWithQuery(['preview' => 'excel', 'export' => null, 'cetak' => null, 'page' => null]) }}"
            data-download-url="{{ request()->fullUrlWithQuery(['export' => 1, 'preview' => null, 'cetak' => null, 'page' => null]) }}">
            📊 Preview Excel
        </button>
        <a class="lap-btn" style="background:#dc2626;border-color:#dc2626;color:#fff" href="{{ request()->fullUrlWithQuery(['export' => 'pdf', 'preview' => null, 'cetak' => null, 'page' => null]) }}">⬇️ Unduh PDF</a>
        <a class="lap-btn lap-btn-primary" style="background:#16a34a;border-color:#16a34a;color:#fff" href="{{ request()->fullUrlWithQuery(['export' => 1, 'preview' => null, 'cetak' => null, 'page' => null]) }}">⬇️ Unduh Excel</a>
        <a class="lap-btn" target="_blank" href="{{ request()->fullUrlWithQuery(['cetak' => 1, 'export' => null, 'preview' => null, 'page' => null]) }}">🖨️ Cetak</a>
    </div>
</div>

@include('super-admin.laporan._filter')

@isset($ringkasan)
    <div class="lap-chips">
        @foreach ($ringkasan as $label => $nilai)
            <div class="lap-chip"><b>{{ $nilai }}</b><span>{{ $label }}</span></div>
        @endforeach
    </div>
@endisset

@isset($bar)
    <div class="lap-bar">
        @foreach ($bar as $b)
            <div class="lap-bar-row">
                <span>{{ $b['label'] }}</span>
                <div class="lap-bar-track"><div class="lap-bar-fill" style="width: {{ $b['pct'] }}%"></div></div>
                <strong>{{ $b['n'] }} ({{ $b['pct'] }}%)</strong>
            </div>
        @endforeach
    </div>
@endisset

<div class="lap-scroll">
    <table class="lap-table">
        <thead><tr>@foreach ($head as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
        <tbody>
            @forelse ($rows as $row)
                <tr class="{{ ! empty($total) && $loop->last ? 'lap-total' : '' }}">
                    @foreach ($row as $c)<td>{{ $c }}</td>@endforeach
                </tr>
            @empty
                <tr><td class="lap-empty" colspan="{{ count($head) }}">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($rows instanceof \Illuminate\Pagination\LengthAwarePaginator && $rows->hasPages())
    <div class="lap-actions" style="justify-content: space-between; margin-top: 12px; align-items: center;">
        <span class="lap-muted">Halaman {{ $rows->currentPage() }} dari {{ $rows->lastPage() }} ({{ $rows->firstItem() }}–{{ $rows->lastItem() }} dari {{ $rows->total() }} baris)</span>
        <div style="display: flex; gap: 8px;">
            @if ($rows->previousPageUrl())
                <a class="lap-btn" href="{{ $rows->previousPageUrl() }}">← Sebelumnya</a>
            @endif
            @if ($rows->nextPageUrl())
                <a class="lap-btn" href="{{ $rows->nextPageUrl() }}">Berikutnya →</a>
            @endif
        </div>
    </div>
@endif

@include('super-admin.laporan._preview-modal')
@endsection

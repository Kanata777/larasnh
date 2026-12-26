@extends('super-admin.layout')

@section('title', 'Output & Laporan')
@section('subtitle', 'Laporan data siswa, cetak dokumen, serta preview dan export PDF/Excel')

@section('content')
<style>
    .lap-head{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap;margin-bottom:16px}
    .lap-head h2{margin:0 0 4px;font-size:21px;color:#0f172a}
    .lap-muted{color:#64748b;font-size:13.5px;margin:0;line-height:1.55}
    .lap-actions{display:flex;gap:8px;flex-wrap:wrap}
    .lap-btn{display:inline-block;padding:9px 15px;border-radius:9px;border:1px solid #cbd5e1;background:#fff;color:#0f172a;font-size:13.5px;font-weight:600;text-decoration:none;cursor:pointer;transition:transform .12s ease,box-shadow .12s ease,background .12s ease}
    .lap-btn:hover{background:#f8fafc;box-shadow:0 3px 10px rgba(23,70,120,.08)}
    .lap-btn-primary{background:var(--blue,#0870bd);border-color:var(--blue,#0870bd);color:#fff}
    .lap-btn-primary:hover{background:var(--blue-hover,#06599f);color:#fff}
    .lap-filter{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px}
    .lap-filter input,.lap-filter select,.lap-card input,.lap-card select{padding:9px 12px;border:1px solid #cbd5e1;border-radius:9px;font-size:13.5px;background:#fff}
    .lap-filter input[name=q]{flex:1;min-width:220px}
    .lap-chips{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px}
    .lap-chip{background:var(--accent-soft,#e8f2fb);border:1px solid rgba(8,112,189,.15);border-radius:12px;padding:10px 16px}
    .lap-chip b{display:block;font-size:20px;color:var(--blue,#0870bd)}
    .lap-chip span{font-size:12px;color:#475569}
    .lap-scroll{overflow:auto;max-height:70vh;border:1px solid #e2eaf3;border-radius:14px;background:#fff;box-shadow:0 6px 20px rgba(23,70,120,.05)}
    .lap-table{width:100%;border-collapse:collapse;font-size:13.5px}
    .lap-table th{position:sticky;top:0;background:#f8fafc;text-align:left;padding:11px 12px;border-bottom:1px solid #e2e8f0;white-space:nowrap;color:#334155}
    .lap-table td{padding:9px 12px;border-bottom:1px solid #f1f5f9}
    .lap-total td{font-weight:700;background:#f8fafc}
    .lap-empty{text-align:center;color:#94a3b8;padding:24px!important}
    .lap-bar{margin-bottom:18px;max-width:640px}
    .lap-bar-row{display:grid;grid-template-columns:90px 1fr 120px;align-items:center;gap:10px;margin-bottom:8px;font-size:14px}
    .lap-bar-track{background:#e2e8f0;border-radius:99px;height:14px;overflow:hidden}
    .lap-bar-fill{background:var(--blue,#0870bd);height:100%;border-radius:99px}
    .lap-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(235px,1fr));gap:16px}
    .lap-tile{display:block;border:1px solid #e2eaf3;border-top:4px solid var(--blue,#0870bd);border-radius:16px;padding:20px;text-decoration:none;color:#0f172a;background:#fff;box-shadow:0 6px 18px rgba(23,70,120,.05);transition:transform .16s ease,box-shadow .16s ease}
    .lap-tile:hover{transform:translateY(-3px);box-shadow:0 12px 26px rgba(23,70,120,.12)}
    .lap-tile .ic{display:inline-grid;place-items:center;width:44px;height:44px;border-radius:12px;background:var(--accent-soft,#e8f2fb);font-size:22px}
    .lap-tile b{display:block;margin:12px 0 4px;font-size:15px;color:#0f172a}
    .lap-tile small{color:#64748b;line-height:1.5;display:block}
    .lap-card{border:1px solid #e2eaf3;border-radius:16px;padding:20px;margin-bottom:16px;background:#fff;box-shadow:0 6px 18px rgba(23,70,120,.05)}
    .lap-card h3{margin:0 0 4px;font-size:16px;color:#0f172a}
    .lap-row{display:flex;gap:10px;flex-wrap:wrap;margin-top:12px;align-items:center}
</style>
@yield('laporan')
@endsection

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $judul }}</title>
    @php
        $colCount = count($head);
        $fontSize = $colCount >= 14 ? '7.5px' : ($colCount >= 10 ? '8.5px' : '9.5px');
        $cellPad  = $colCount >= 14 ? '3px 4px' : '4px 6px';
    @endphp
    <style>
        @page {
            margin: 14mm 12mm 16mm 12mm;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: {{ $fontSize }};
            color: #1e293b;
            margin: 0;
        }
        .kop {
            border-bottom: 2px solid #1e3a8a;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }
        .kop-table td {
            border: none;
            padding: 0;
            vertical-align: bottom;
        }
        .instansi {
            font-size: 13px;
            font-weight: bold;
            color: #1e3a8a;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin: 0 0 2px;
        }
        .judul {
            font-size: 11px;
            font-weight: bold;
            color: #0f172a;
            margin: 0;
        }
        .meta {
            text-align: right;
            font-size: 8.5px;
            color: #475569;
            line-height: 1.5;
        }
        .ringkasan {
            width: 100%;
            border-collapse: separate;
            border-spacing: 6px 0;
            margin: 0 -6px 10px -6px;
        }
        .ringkasan td {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 4px;
            padding: 5px 8px;
        }
        .ringkasan .nilai {
            display: block;
            font-size: 12px;
            font-weight: bold;
            color: #1e3a8a;
        }
        .ringkasan .label {
            font-size: 8px;
            color: #475569;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
        }
        table.data thead {
            display: table-header-group;
        }
        table.data th {
            background: #1e3a8a;
            color: #ffffff;
            border: 1px solid #1e3a8a;
            padding: {{ $cellPad }};
            text-align: left;
            font-weight: bold;
        }
        table.data td {
            border: 1px solid #cbd5e1;
            padding: {{ $cellPad }};
            vertical-align: top;
            word-wrap: break-word;
        }
        table.data tbody tr:nth-child(even) td {
            background: #f8fafc;
        }
        table.data tr {
            page-break-inside: avoid;
        }
        table.data tr.total td {
            font-weight: bold;
            background: #e2e8f0;
            color: #0f172a;
            border-top: 1.5px solid #475569;
        }
        .kosong {
            text-align: center;
            color: #64748b;
            padding: 16px;
        }
        .footer {
            position: fixed;
            bottom: -10mm;
            left: 0;
            right: 0;
            font-size: 8px;
            color: #64748b;
            border-top: 1px solid #cbd5e1;
            padding-top: 4px;
        }
        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }
        .footer-table td {
            border: none;
            padding: 0;
        }
        .page-num:after {
            content: "Halaman " counter(page);
        }
    </style>
</head>
<body>
    <div class="footer">
        <table class="footer-table">
            <tr>
                <td>{{ config('app.name') }} — {{ $judul }}{{ $tahunNama ? ' (' . $tahunNama . ')' : '' }}</td>
                <td style="text-align: right;"><span class="page-num"></span></td>
            </tr>
        </table>
    </div>

    <div class="kop">
        <table class="kop-table">
            <tr>
                <td>
                    <div class="instansi">{{ config('app.name') }}</div>
                    <div class="judul">{{ $judul }}</div>
                </td>
                <td class="meta">
                    @if ($tahunNama)
                        <div><strong>Tahun Pelajaran:</strong> {{ $tahunNama }}</div>
                    @endif
                    <div><strong>Total Data:</strong> {{ count($rows) }} baris</div>
                    <div><strong>Dicetak:</strong> {{ $dicetak }}</div>
                </td>
            </tr>
        </table>
    </div>

    @if (!empty($ringkasan))
        <table class="ringkasan">
            <tr>
                @foreach ($ringkasan as $label => $nilai)
                    <td>
                        <span class="nilai">{{ $nilai }}</span>
                        <span class="label">{{ $label }}</span>
                    </td>
                @endforeach
            </tr>
        </table>
    @endif

    <table class="data">
        <thead>
            <tr>
                @foreach ($head as $h)
                    <th>{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr class="{{ !empty($total) && $loop->last ? 'total' : '' }}">
                    @foreach ($row as $c)
                        <td>{{ $c === null || $c === '' ? '-' : $c }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td class="kosong" colspan="{{ max(1, count($head)) }}">Tidak ada data untuk ditampilkan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

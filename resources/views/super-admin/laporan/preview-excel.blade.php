<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Preview Excel — {{ $judul }}</title>
    @php
        $colLetters = [];
        for ($i = 1; $i <= count($head); $i++) {
            $colLetters[] = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i);
        }
        $startRowNum = $denganKop ? 5 : 1;
    @endphp
    <style>
        * { box-sizing: border-box; }
        html, body {
            margin: 0;
            height: 100%;
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 13px;
            color: #0f172a;
            background: #f1f5f9;
            display: flex;
            flex-direction: column;
        }
        .xls-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 10px 16px;
            background: #14532d;
            color: #ffffff;
            flex-shrink: 0;
        }
        .xls-bar-info {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .xls-badge {
            background: rgba(255, 255, 255, 0.16);
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 12px;
        }
        .xls-dl {
            display: inline-block;
            padding: 7px 14px;
            border-radius: 6px;
            background: #22c55e;
            color: #052e16;
            font-weight: 700;
            text-decoration: none;
            font-size: 13px;
        }
        .xls-dl:hover { background: #4ade80; }
        .xls-note {
            background: #fef9c3;
            color: #854d0e;
            padding: 7px 16px;
            font-size: 12px;
            border-bottom: 1px solid #fde047;
            flex-shrink: 0;
        }
        .xls-wrap {
            flex: 1;
            overflow: auto;
            background: #ffffff;
        }
        table.sheet {
            border-collapse: collapse;
            width: max-content;
            min-width: 100%;
            font-size: 12.5px;
        }
        table.sheet th, table.sheet td {
            border: 1px solid #cbd5e1;
            padding: 5px 10px;
            white-space: nowrap;
        }
        table.sheet thead tr.letters th {
            position: sticky;
            top: 0;
            z-index: 3;
            background: #e2e8f0;
            color: #334155;
            font-weight: 600;
            text-align: center;
            font-size: 11px;
            padding: 4px 8px;
        }
        table.sheet .row-num {
            position: sticky;
            left: 0;
            z-index: 2;
            background: #e2e8f0;
            color: #475569;
            text-align: center;
            font-weight: 600;
            font-size: 11px;
            min-width: 38px;
        }
        table.sheet thead tr.letters th.corner {
            left: 0;
            z-index: 4;
        }
        .kop-title {
            font-weight: 700;
            font-size: 14px;
            color: #1e3a8a;
            background: #ffffff;
        }
        .kop-sub {
            font-weight: 600;
            font-size: 12.5px;
            color: #334155;
            background: #ffffff;
        }
        .kop-date {
            font-style: italic;
            font-size: 11px;
            color: #64748b;
            background: #ffffff;
        }
        tr.hdr td {
            background: #1e3a8a;
            color: #ffffff;
            font-weight: 700;
            border-color: #1e3a8a;
        }
        tr.zebra td:not(.row-num) {
            background: #f8fafc;
        }
        tr.total-row td:not(.row-num) {
            background: #e2e8f0;
            font-weight: 700;
            color: #0f172a;
        }
        .xls-tabs {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px 0;
            background: #e2e8f0;
            border-top: 1px solid #cbd5e1;
            flex-shrink: 0;
        }
        .xls-tab {
            background: #ffffff;
            color: #14532d;
            font-weight: 700;
            font-size: 12px;
            padding: 6px 14px;
            border: 1px solid #cbd5e1;
            border-bottom: 2px solid #16a34a;
            border-radius: 6px 6px 0 0;
        }
        .empty-cell {
            text-align: center;
            color: #64748b;
            padding: 20px !important;
        }
    </style>
</head>
<body>
    <div class="xls-bar">
        <div class="xls-bar-info">
            <strong>📊 Preview Excel: {{ $judul }}</strong>
            @if ($tahunNama)
                <span class="xls-badge">TP {{ $tahunNama }}</span>
            @endif
            <span class="xls-badge">{{ count($head) }} kolom · {{ $totalRows }} baris</span>
        </div>
        <a class="xls-dl" href="{{ $downloadUrl }}">⬇️ Unduh Excel (.xlsx)</a>
    </div>

    @if ($terpotong)
        <div class="xls-note">
            Menampilkan <b>{{ $batas }} baris pertama</b> dari total <b>{{ $totalRows }} baris</b> agar pratinjau tetap ringan. File Excel yang diunduh akan berisi seluruh {{ $totalRows }} baris.
        </div>
    @endif

    <div class="xls-wrap">
        <table class="sheet">
            <thead>
                <tr class="letters">
                    <th class="corner"></th>
                    @foreach ($colLetters as $col)
                        <th>{{ $col }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @if ($denganKop)
                    <tr>
                        <td class="row-num">1</td>
                        <td class="kop-title" colspan="{{ count($head) }}">{{ strtoupper(config('app.name')) }}</td>
                    </tr>
                    <tr>
                        <td class="row-num">2</td>
                        <td class="kop-sub" colspan="{{ count($head) }}">{{ $judul }}{{ $tahunNama ? ' · Tahun Pelajaran ' . $tahunNama : '' }}</td>
                    </tr>
                    <tr>
                        <td class="row-num">3</td>
                        <td class="kop-date" colspan="{{ count($head) }}">Diunduh: {{ $dicetak }}</td>
                    </tr>
                    <tr>
                        <td class="row-num">4</td>
                        <td colspan="{{ count($head) }}">&nbsp;</td>
                    </tr>
                @endif

                <tr class="hdr">
                    <td class="row-num">{{ $startRowNum }}</td>
                    @foreach ($head as $h)
                        <td>{{ $h }}</td>
                    @endforeach
                </tr>

                @forelse ($rows as $idx => $row)
                    @php
                        $excelRow = $startRowNum + 1 + $idx;
                        $isTotal = $hasTotal && $loop->last;
                        $isZebra = !$isTotal && $denganKop && ($idx % 2 === 1);
                    @endphp
                    <tr class="{{ $isTotal ? 'total-row' : ($isZebra ? 'zebra' : '') }}">
                        <td class="row-num">{{ $excelRow }}</td>
                        @foreach ($row as $c)
                            <td>{{ $c === null ? '' : $c }}</td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td class="row-num">{{ $startRowNum + 1 }}</td>
                        <td class="empty-cell" colspan="{{ max(1, count($head)) }}">Tidak ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="xls-tabs">
        <div class="xls-tab">{{ $sheetName }}</div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $judul }}</title>
    <style>
        @page {
            margin: 14mm 12mm 16mm 12mm;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 8.5px;
            color: #1e293b;
            margin: 0;
        }
        .kop {
            border-bottom: 2px solid #1e3a8a;
            padding-bottom: 8px;
            margin-bottom: 12px;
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
            margin-bottom: 2px;
        }
        .judul {
            font-size: 11px;
            font-weight: bold;
            color: #0f172a;
        }
        .meta {
            text-align: right;
            font-size: 8px;
            color: #475569;
            line-height: 1.5;
        }
        .card {
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            margin-bottom: 10px;
            page-break-inside: avoid;
        }
        .card-head {
            background: #1e3a8a;
            color: #ffffff;
            padding: 5px 8px;
            font-weight: bold;
            font-size: 9.5px;
        }
        .card-head span {
            font-weight: normal;
            font-size: 8px;
            color: #dbeafe;
        }
        .sec-title {
            background: #eff6ff;
            color: #1e3a8a;
            font-weight: bold;
            font-size: 8px;
            padding: 3px 8px;
            border-top: 1px solid #cbd5e1;
            border-bottom: 1px solid #cbd5e1;
            text-transform: uppercase;
        }
        table.kv {
            width: 100%;
            border-collapse: collapse;
        }
        table.kv td {
            border-bottom: 1px solid #f1f5f9;
            padding: 2.5px 6px;
            vertical-align: top;
        }
        table.kv td.lbl {
            width: 17%;
            color: #475569;
            font-weight: bold;
            background: #f8fafc;
        }
        table.kv td.val {
            width: 33%;
        }
        .kosong {
            text-align: center;
            color: #64748b;
            padding: 20px;
            border: 1px dashed #cbd5e1;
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
    @php
        $v = fn ($val) => ($val !== null && $val !== '') ? $val : '-';
        $tgl = fn ($val) => $val ? \Illuminate\Support\Carbon::parse($val)->format('d-m-Y') : '-';
        $ya = fn ($val) => $val === null ? '-' : ((int) $val === 1 ? 'Ya' : 'Tidak');
    @endphp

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
                    <div><strong>Total Siswa:</strong> {{ count($siswaList) }} siswa</div>
                    <div><strong>Dicetak:</strong> {{ $dicetak }}</div>
                </td>
            </tr>
        </table>
    </div>

    @forelse ($siswaList as $idx => $s)
        <div class="card">
            <div class="card-head">
                {{ $idx + 1 }}. {{ $s->nama_lengkap }}
                <span>&nbsp;|&nbsp; Kelas: {{ $v($s->nama_kelas) }} &nbsp;|&nbsp; NIS: {{ $v($s->nis) }} &nbsp;|&nbsp; NISN: {{ $v($s->nisn) }} &nbsp;|&nbsp; Status: {{ $v($s->status_siswa) }}</span>
            </div>

            <div class="sec-title">Identitas &amp; Data Fisik</div>
            <table class="kv">
                <tr>
                    <td class="lbl">NIK / No. KK</td>
                    <td class="val">{{ $v($s->nik) }} / {{ $v($s->no_kk) }}</td>
                    <td class="lbl">Jenis Kelamin</td>
                    <td class="val">{{ $s->jenis_kelamin === 'L' ? 'Laki-laki' : ($s->jenis_kelamin === 'P' ? 'Perempuan' : '-') }}</td>
                </tr>
                <tr>
                    <td class="lbl">Tempat, Tgl Lahir</td>
                    <td class="val">{{ $v($s->tempat_lahir) }}, {{ $tgl($s->tanggal_lahir) }}</td>
                    <td class="lbl">Agama</td>
                    <td class="val">{{ $v($s->agama) }}</td>
                </tr>
                <tr>
                    <td class="lbl">Asal Sekolah</td>
                    <td class="val">{{ $v($s->asal_sekolah) }}</td>
                    <td class="lbl">Tanggal Masuk</td>
                    <td class="val">{{ $tgl($s->tanggal_masuk) }}</td>
                </tr>
                <tr>
                    <td class="lbl">Anak ke / Saudara</td>
                    <td class="val">{{ $v($s->anak_ke) }} / {{ $v($s->jumlah_saudara) }}</td>
                    <td class="lbl">BB / TB / LK</td>
                    <td class="val">{{ $v($s->berat_badan) }} kg / {{ $v($s->tinggi_badan) }} cm / {{ $v($s->lingkar_kepala) }} cm</td>
                </tr>
            </table>

            <div class="sec-title">Alamat &amp; Kontak</div>
            <table class="kv">
                <tr>
                    <td class="lbl">Alamat</td>
                    <td class="val" colspan="3">
                        {{ $v($s->alamat) }}
                        @if ($s->rt || $s->rw) , RT {{ $v($s->rt) }}/RW {{ $v($s->rw) }} @endif
                        @if ($s->desa_kelurahan) , {{ $s->desa_kelurahan }} @endif
                        @if ($s->kecamatan) , Kec. {{ $s->kecamatan }} @endif
                        @if ($s->kabupaten_kota) , {{ $s->kabupaten_kota }} @endif
                        @if ($s->kode_pos) ({{ $s->kode_pos }}) @endif
                    </td>
                </tr>
                <tr>
                    <td class="lbl">Telp / HP</td>
                    <td class="val">{{ $v($s->telepon_rumah) }} / {{ $v($s->no_hp_siswa) }}</td>
                    <td class="lbl">Email / Jarak</td>
                    <td class="val">{{ $v($s->email_siswa) }} / {{ $v($s->jarak_ke_sekolah) }} km</td>
                </tr>
            </table>

            <div class="sec-title">Orang Tua &amp; Wali</div>
            <table class="kv">
                <tr>
                    <td class="lbl">Ayah</td>
                    <td class="val">{{ $v($s->nama_ayah) }} ({{ $v($s->pekerjaan_ayah) }}, {{ $v($s->pendidikan_ayah) }})</td>
                    <td class="lbl">NIK / Penghasilan</td>
                    <td class="val">{{ $v($s->nik_ayah) }} / {{ $v($s->penghasilan_ayah) }}</td>
                </tr>
                <tr>
                    <td class="lbl">Ibu</td>
                    <td class="val">{{ $v($s->nama_ibu) }} ({{ $v($s->pekerjaan_ibu) }}, {{ $v($s->pendidikan_ibu) }})</td>
                    <td class="lbl">NIK / Penghasilan</td>
                    <td class="val">{{ $v($s->nik_ibu) }} / {{ $v($s->penghasilan_ibu) }}</td>
                </tr>
                @if (!empty($s->nama_wali))
                <tr>
                    <td class="lbl">Wali</td>
                    <td class="val">{{ $v($s->nama_wali) }} ({{ $v($s->pekerjaan_wali) }})</td>
                    <td class="lbl">NIK Wali</td>
                    <td class="val">{{ $v($s->nik_wali) }}</td>
                </tr>
                @endif
            </table>

            <div class="sec-title">Bantuan &amp; Rekening</div>
            <table class="kv">
                <tr>
                    <td class="lbl">KPS / KIP / PIP</td>
                    <td class="val">KPS: {{ $ya($s->penerima_kps) }} ({{ $v($s->no_kps) }}) · KIP: {{ $ya($s->penerima_kip) }} ({{ $v($s->no_kip) }}) · PIP: {{ $ya($s->layak_pip) }}</td>
                    <td class="lbl">Bank / Rekening</td>
                    <td class="val">{{ $v($s->bank) }} {{ $v($s->no_rekening) }} {{ $s->rekening_atas_nama ? 'a.n. ' . $s->rekening_atas_nama : '' }}</td>
                </tr>
            </table>
        </div>
    @empty
        <div class="kosong">Tidak ada data siswa untuk filter yang dipilih.</div>
    @endforelse
</body>
</html>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>LARAS - Layanan Administrasi Rekam Akademik Sekolah</title>

    <style>
        :root {
            --font: Arial, Helvetica, sans-serif;
            --text: #383536;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            min-height: 100%;
            font-family: var(--font);
            color: var(--text);
        }

        body {
            min-height: 100vh;
            background: linear-gradient(160deg, #f6faff 0%, #e6f0fa 55%, #d3e5f5 100%);
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            position: relative;
            overflow-x: hidden;
            isolation: isolate;
        }

        body::before,
        body::after {
            content: "";
            position: fixed;
            z-index: -1;
            border-radius: 50%;
            filter: blur(70px);
            pointer-events: none;
        }

        body::before {
            width: 46vmax;
            height: 46vmax;
            top: -16vmax;
            left: -14vmax;
            background: rgba(23, 108, 175, .26);
        }

        body::after {
            width: 40vmax;
            height: 40vmax;
            right: -14vmax;
            bottom: -16vmax;
            background: rgba(255, 140, 60, .22);
        }

        .wrap {
            width: min(100%, 980px);
            background: #fff;
            border: 1px solid #e5e5e5;
            border-radius: 24px;
            padding: 44px 40px 28px;
            text-align: center;
            box-shadow: 0 24px 60px rgba(23, 70, 120, .18), 0 4px 14px rgba(23, 70, 120, .08);
        }

        .logo-sekolah {
            max-width: 280px;
            width: 100%;
            height: auto;
            margin-bottom: 10px;
        }

        .brand {
            display: block;
            max-width: 220px;
            width: 100%;
            height: auto;
            margin: 0 auto 6px;
        }

        h1 {
            margin: 6px 0 4px;
            font-size: 28px;
        }

        .lead {
            margin: 0 auto 32px;
            max-width: 520px;
            font-size: 15px;
            line-height: 1.6;
            opacity: .75;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .card {
            --c: #0870bd;
            --c-soft: #e8f2fb;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 28px 20px 24px;
            border: 1px solid #e3e6ea;
            border-top: 5px solid var(--c);
            border-radius: 16px;
            background: #fff;
            color: var(--text);
            text-decoration: none;
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .card:hover,
        .card:focus-visible {
            transform: translateY(-4px);
            box-shadow: 0 14px 30px rgba(23, 70, 120, .16);
            outline: none;
        }

        .icon {
            width: 68px;
            height: 68px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--c-soft);
            color: var(--c);
            margin-bottom: 16px;
        }

        .icon svg {
            width: 34px;
            height: 34px;
        }

        .card h2 {
            margin: 0 0 4px;
            font-size: 20px;
            color: var(--c);
        }

        .card .sub {
            margin: 0 0 12px;
            font-size: 13px;
            font-weight: bold;
            opacity: .8;
        }

        .card .desc {
            margin: 0 0 20px;
            font-size: 13px;
            line-height: 1.55;
            opacity: .7;
            flex: 1;
        }

        .btn {
            display: inline-block;
            width: 100%;
            padding: 11px 14px;
            border-radius: 8px;
            background: var(--c);
            color: #fff;
            font-size: 14px;
            font-weight: bold;
        }

        .card:hover .btn {
            filter: brightness(.9);
        }

        /* Warna tiap modul (sama dengan halaman loginnya) */
        .card.tu {
            --c: #0870bd;
            --c-soft: #e8f2fb;
        }

        .card.bk {
            --c: #b4236b;
            --c-soft: #fbe9f2;
        }

        .card.admin {
            --c: #5b3cc4;
            --c-soft: #eee9fa;
        }

        /* Pesan setelah logout */
        .alert-success {
            max-width: 520px;
            margin: 0 auto 24px;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 14px;
            color: #17633c;
            background: #eafaf0;
            border: 1px solid #c9efd8;
        }

        footer {
            margin-top: 28px;
            font-size: 11px;
            opacity: .7;
        }

        @media (max-width: 860px) {
            .grid {
                grid-template-columns: 1fr;
            }

            .wrap {
                padding: 32px 22px 22px;
            }

            h1 {
                font-size: 24px;
            }

            .card {
                padding: 22px 18px 20px;
            }
        }
    </style>
</head>

<body>

    <main class="wrap">

        <img class="logo-sekolah" src="{{ asset('images/logo-gabungan.png') }}" alt="Logo Yayasan dan SDIT Nur Hidayah">

        <h1>Selamat Datang di LARAS</h1>
        <p class="lead">
            Layanan Administrasi Rekam Akademik Sekolah.
            Pilih layanan sesuai peran Anda untuk masuk.
        </p>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="grid">

            {{-- LARAS TU --}}
            <a class="card tu" href="{{ route('login.modul', 'tu') }}">
                <span class="icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6M9 10h.01M15 10h.01" />
                    </svg>
                </span>
                <h2>LARAS TU</h2>
                <p class="sub">Tata Usaha</p>
                <p class="desc">Data siswa, laporan, dan administrasi sekolah. Untuk Kepala TU, Staff TU, Operator,
                    Kepala Sekolah, dan Guru.</p>
                <span class="btn">Masuk ke LARAS TU</span>
            </a>

            {{-- LARAS BK --}}
            <a class="card bk" href="{{ route('login.modul', 'bk') }}">
                <span class="icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z" />
                    </svg>
                </span>
                <h2>LARAS BK</h2>
                <p class="sub">Bimbingan Konseling</p>
                <p class="desc">Konseling, observasi dan potensi, serta rujukan psikolog. Untuk Guru BK, Kesiswaan,
                    dan Wali Kelas.</p>
                <span class="btn">Masuk ke LARAS BK</span>
            </a>

            {{-- LARAS Admin --}}
            <a class="card admin" href="{{ route('login.role', 'super-admin') }}">
                <span class="icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6l8-3z" />
                        <path d="M9 12l2 2 4-4" />
                    </svg>
                </span>
                <h2>LARAS Admin</h2>
                <p class="sub">Administrator Sistem</p>
                <p class="desc">Pengelolaan akun pengguna dan pengaturan sistem. Khusus Super Admin.</p>
                <span class="btn">Masuk ke LARAS Admin</span>
            </a>

        </div>

        <footer>PUSKOMDATIN{{ date('Y') }}</footer>

    </main>

</body>

</html>
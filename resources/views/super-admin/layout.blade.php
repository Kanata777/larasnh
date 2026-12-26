<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — LARAS</title>

    @php
        $isSuperAdmin = auth()->user()?->hasRole(\App\Enums\Role::SuperAdmin) ?? false;
    @endphp
    <style>
        :root {
            --navy: {{ $isSuperAdmin ? '#3d2491' : '#0a4d86' }};
            --navy-dark: {{ $isSuperAdmin ? '#2a166b' : '#06355e' }};
            --blue: {{ $isSuperAdmin ? '#5b3cc4' : '#0870bd' }};
            --blue-hover: {{ $isSuperAdmin ? '#492da8' : '#06599f' }};
            --accent-soft: {{ $isSuperAdmin ? '#eee9fa' : '#e8f2fb' }};
            --green: #10b981;
            --orange: #f59e0b;
            --red: #dc2626;
            --text: #1e293b;
            --muted: #64748b;
            --line: #e2eaf3;
            --bg: #edf4fc;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Segoe UI", Arial, Helvetica, sans-serif;
            background: linear-gradient(160deg, #f6faff 0%, #edf4fc 55%, #e1eef9 100%);
            background-attachment: fixed;
            color: var(--text);
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 252px;
            background: linear-gradient(180deg, var(--navy) 0%, var(--navy-dark) 100%);
            color: #fff;
            padding: 20px 16px 24px;
            overflow-y: auto;
            box-shadow: 4px 0 24px rgba(15, 35, 66, .12);
        }

        .brand {
            padding: 0 0 18px;
            border-bottom: 1px solid rgba(255, 255, 255, .18);
            text-align: center;
        }

        .brand-logo-wrap {
            background: #fff;
            border-radius: 12px;
            padding: 8px 12px;
            margin-bottom: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .14);
        }

        .brand-logo-wrap img {
            display: block;
            width: 100%;
            max-height: 44px;
            object-fit: contain;
            margin: 0 auto;
        }

        .brand-title {
            font-size: 16px;
            font-weight: 700;
            letter-spacing: .02em;
            color: #fff;
        }

        .brand small {
            display: block;
            font-size: 11px;
            font-weight: 400;
            margin-top: 3px;
            color: rgba(255, 255, 255, .78);
        }

        .nav-title {
            font-size: 10.5px;
            color: rgba(255, 255, 255, .62);
            margin: 20px 10px 7px;
            text-transform: uppercase;
            letter-spacing: .06em;
            font-weight: 600;
        }

        .nav-link {
            display: block;
            text-decoration: none;
            color: rgba(255, 255, 255, .88);
            padding: 10px 12px;
            border-radius: 9px;
            margin-bottom: 3px;
            font-size: 13px;
            transition: background .15s ease, color .15s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            background: rgba(255, 255, 255, .16);
            color: #fff;
        }

        /* Penanda menu yang sedang dibuka */
        .nav-link.active {
            box-shadow: inset 3px 0 0 #fff;
            font-weight: 600;
        }

        /* Layout */
        .main {
            margin-left: 252px;
            min-height: 100vh;
        }

        .topbar {
            background: rgba(255, 255, 255, .94);
            backdrop-filter: blur(8px);
            padding: 16px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            border-top: 3px solid var(--blue);
            border-bottom: 1px solid var(--line);
            box-shadow: 0 2px 10px rgba(23, 70, 120, .04);
        }

        .topbar h2 {
            font-size: 20px;
            color: #0f172a;
        }

        .topbar p {
            color: var(--muted);
            font-size: 12.5px;
            margin-top: 3px;
        }

        .user-box {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            flex-wrap: wrap;
        }

        .role-pill {
            display: inline-block;
            padding: 4px 11px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
            background: var(--accent-soft);
            color: var(--blue);
        }

        .logout {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            padding: 8px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 700;
            font-size: 12.5px;
            transition: background .15s ease;
        }

        .logout:hover {
            background: #fecaca;
        }

        .content {
            padding: 26px 28px;
            max-width: 1280px;
        }

        /* Alerts */
        .alert {
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 18px;
            line-height: 1.6;
        }

        .alert-success {
            background: #eafaf0;
            color: #17633c;
            border: 1px solid #c9efd8;
        }

        .alert-error {
            background: #fff0f0;
            color: #a32020;
            border: 1px solid #ffd6d6;
        }

        .alert-error ul {
            margin: 6px 0 0 18px;
        }

        /* Panel & table */
        .panel {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 22px;
            min-width: 0;
            margin-bottom: 18px;
            box-shadow: 0 8px 24px rgba(23, 70, 120, .06);
        }

        .panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .panel-head h3 {
            font-size: 16px;
        }

        .panel-head p,
        .muted {
            font-size: 12px;
            color: var(--muted);
            margin-top: 4px;
            line-height: 1.6;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th {
            text-align: left;
            font-size: 11px;
            color: var(--muted);
            font-weight: 600;
            padding: 0 10px 10px;
            border-bottom: 1px solid var(--line);
            white-space: nowrap;
        }

        td {
            padding: 12px 10px;
            border-bottom: 1px solid #f1f4f8;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        td.actions {
            white-space: nowrap;
            text-align: right;
        }

        .empty {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
            padding: 8px 0;
        }

        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-green {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-gray {
            background: #e2e8f0;
            color: #475569;
        }

        .badge-blue {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-orange {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-red {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Buttons */
        .btn {
            display: inline-block;
            border: none;
            border-radius: 8px;
            padding: 9px 14px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--blue);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--blue-hover);
        }

        .btn-light {
            background: var(--accent-soft);
            color: var(--navy);
        }

        .btn-light:hover {
            filter: brightness(.95);
        }

        .btn-danger {
            background: #fee2e2;
            color: #b91c1c;
        }

        .btn-danger:hover {
            background: #fecaca;
        }

        .btn-sm {
            padding: 6px 10px;
        }

        .btn-row {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .inline-form {
            display: inline;
        }

        .btn:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible,
        a:focus-visible {
            outline: 2px solid var(--blue);
            outline-offset: 2px;
        }

        /* Form */
        label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        input[type=text],
        input[type=date],
        input[type=email],
        input[type=search],
        input[type=number],
        input[type=file],
        select,
        textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13px;
            font-family: inherit;
            background: #fff;
            color: var(--text);
        }

        textarea {
            resize: vertical;
            min-height: 70px;
        }

        .field {
            margin-bottom: 16px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0 18px;
        }

        .full {
            grid-column: 1 / -1;
        }

        .req {
            color: var(--red);
        }

        .err {
            display: block;
            color: #b91c1c;
            font-size: 11px;
            margin-top: 5px;
        }

        .field input.invalid,
        .field select.invalid,
        .field textarea.invalid {
            border-color: #f87171;
        }

        /* Modal */
        dialog {
            border: none;
            border-radius: 14px;
            padding: 0;
            width: min(480px, calc(100% - 32px));
            margin: auto;
            color: var(--text);
        }

        dialog::backdrop {
            background: #0f172a80;
        }

        .modal-head {
            padding: 18px 22px;
            border-bottom: 1px solid var(--line);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-head h3 {
            font-size: 16px;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: var(--muted);
        }

        .modal-body {
            padding: 22px;
        }

        .modal-foot {
            padding: 14px 22px;
            border-top: 1px solid var(--line);
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .pager {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 16px;
            font-size: 12px;
            color: var(--muted);
            flex-wrap: wrap;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 11px;
            margin-top: 30px;
            padding-bottom: 10px;
        }

        @media (max-width: 1100px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                position: static;
                width: 100%;
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                padding: 16px;
                flex-wrap: wrap;
            }

            .content {
                padding: 16px;
            }
        }
    </style>
    @stack('styles')
</head>

<body>

    @include('partials.sidebar')

    <main class="main">

        <header class="topbar">
            <div>
                <h2>@yield('title')</h2>
                <p>@yield('subtitle')</p>
            </div>

            <div class="user-box">
                <span>👤 {{ auth()->user()->name }}</span>
                <span class="role-pill">{{ auth()->user()->role->label() }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout">Logout</button>
                </form>
            </div>
        </header>

        <section class="content">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    Data belum bisa diproses. Periksa hal berikut:
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

            <div class="footer">LARAS — Layanan Administrasi Rekam Akademik Sekolah · PUSKOMDATIN &copy; {{ date('Y') }}</div>

        </section>
    </main>

    <script>
        // Penanda menu "Master pendukung" mengikuti tab yang sedang terbuka.
        (function () {
            const links = document.querySelectorAll('.nav-link[data-master-tab]');
            const tabs = document.querySelectorAll('.tab[data-tab]');
            if (!links.length || !tabs.length) return; // bukan halaman master pendukung

            function tandai(nama) {
                links.forEach(l => l.classList.toggle('active', l.dataset.masterTab === nama));
            }

            function sinkron() {
                const aktif = document.querySelector('.tab.active[data-tab]');
                tandai(aktif ? aktif.dataset.tab : tabs[0].dataset.tab);
            }

            // Klik menu sidebar saat sudah di halaman ini: buka tab tanpa memuat ulang
            links.forEach(l => l.addEventListener('click', e => {
                const tab = document.querySelector('.tab[data-tab="' + l.dataset.masterTab + '"]');
                if (!tab) return;
                e.preventDefault();
                tab.click();
                history.replaceState(null, '', '#' + l.dataset.masterTab);
                sinkron();
            }));

            // Ikuti perubahan tab dari mana pun (klik kartu tab, hash di URL, dll.)
            const pengamat = new MutationObserver(sinkron);
            tabs.forEach(t => pengamat.observe(t, { attributes: true, attributeFilter: ['class'] }));

            sinkron();
            window.addEventListener('load', sinkron);
        })();
    </script>

    @stack('scripts')

</body>

</html>
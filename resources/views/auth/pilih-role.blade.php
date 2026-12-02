<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Pilih Login - LARAS</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; padding: 24px;
            display: flex; align-items: center; justify-content: center;
            font-family: Arial, Helvetica, sans-serif; color: #383536;
            background: linear-gradient(160deg, #f6faff 0%, #e6f0fa 55%, #d3e5f5 100%);
        }
        .box {
            width: min(100%, 640px); background: #fff; border-radius: 22px;
            padding: 36px; text-align: center;
            box-shadow: 0 24px 60px rgba(23, 70, 120, .18);
        }
        .box img { max-width: 260px; margin-bottom: 8px; }
        h1 { margin: 8px 0 4px; font-size: 24px; }
        p { margin: 0 0 24px; font-size: 14px; opacity: .75; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px; }
        .grid a {
            display: block; padding: 22px 16px; border: 1px solid #d6d6d8; border-radius: 12px;
            text-decoration: none; color: #0870bd; font-weight: bold; font-size: 18px;
        }
        .grid a:hover { background: #0870bd; color: #fff; }
        .grid a small { display: block; margin-top: 6px; font-weight: normal; font-size: 12px; opacity: .8; }
    </style>
</head>
<body>
    <div class="box">
        <img src="{{ asset('images/logo-gabungan.png') }}" alt="Logo">
        <h1>Selamat Datang di LARAS</h1>
        <p>Pilih modul untuk masuk</p>

        <div class="grid">
            @foreach ($modul as $kunci => $data)
                <a href="{{ route('login.modul', $kunci) }}">
                    {{ $data['judul'] }}
                    <small>
                        {{ collect($data['roles'])->map(fn ($r) => $r->label())->implode(', ') }}
                    </small>
                </a>
            @endforeach
        </div>
    </div>
</body>
</html>
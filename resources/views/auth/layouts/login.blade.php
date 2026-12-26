<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Login LARAS')</title>

    {{-- Tempat font (Google Fonts / @font-face) per halaman --}}
    @stack('head')

    <style>
        :root {
            --card-width: min(74vw, 1050px, calc(74vh * 1.3407));
            --u: 0.16393cqw;

            /* Font */
            --font: Arial, Helvetica, sans-serif;

            /* Warna panel kiri (di belakang gambar) */
            --top: #ecebe6;
            --middle: #b9cbd4;
            --bottom: #176caf;

            /* Tombol dan teks */
            --button: #0870bd;
            --button-hover: #06599f;
            --text: #383536;
            --border: #d6d6d8;

            /* Latar halaman */
            --bg1: #f6faff;
            --bg2: #e6f0fa;
            --bg3: #d3e5f5;
            --glow1: rgba(23, 108, 175, .26);
            --glow2: rgba(255, 140, 60, .22);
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

        input,
        button {
            font-family: inherit;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(160deg, var(--bg1) 0%, var(--bg2) 55%, var(--bg3) 100%);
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
            background: var(--glow1);
        }

        body::after {
            width: 40vmax;
            height: 40vmax;
            right: -14vmax;
            bottom: -16vmax;
            background: var(--glow2);
        }

        .shell {
            container-type: inline-size;
            width: var(--card-width);
            aspect-ratio: 610 / 455;
            min-width: 560px;
            display: grid;
            grid-template-columns: 50% 50%;
            background: #fff;
            border: 1px solid #e5e5e5;
            border-radius: calc(var(--u) * 22);
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(23, 70, 120, .18), 0 4px 14px rgba(23, 70, 120, .08);
        }

        .visual {
            min-height: 0;
            background: linear-gradient(var(--top), var(--middle) 50%, var(--bottom));
            overflow: hidden;
        }

        .visual img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .panel {
            min-width: 0;
            min-height: 0;
            padding: calc(var(--u) * 22) 6% calc(var(--u) * 14);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .logos {
            width: min(100%, calc(var(--u) * 245));
            height: calc(var(--u) * 76);
            margin: 0 auto calc(var(--u) * 25);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logos img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .content {
            width: min(100%, calc(var(--u) * 268));
        }

        h1 {
            text-align: center;
            font-size: calc(var(--u) * 24);
            margin: 0 0 calc(var(--u) * 22);
        }

        .sub {
            text-align: center;
            font-size: calc(var(--u) * 11);
            margin: calc(var(--u) * -14) 0 calc(var(--u) * 18);
            opacity: .75;
        }

        label {
            display: block;
            font-size: calc(var(--u) * 11);
            margin: 0 0 calc(var(--u) * 4);
        }

        input {
            width: 100%;
            height: calc(var(--u) * 36);
            border: 1px solid var(--border);
            border-radius: calc(var(--u) * 6);
            padding: 0 calc(var(--u) * 10);
            font-size: calc(var(--u) * 14);
            margin-bottom: calc(var(--u) * 9);
            outline: none;
        }

        input:focus {
            border-color: var(--button);
        }

        .pw {
            position: relative;
        }

        .pw input {
            padding-right: calc(var(--u) * 58);
        }

        #toggle {
            position: absolute;
            right: calc(var(--u) * 10);
            top: calc(var(--u) * 9);
            border: 0;
            background: none;
            color: #666;
            font-size: calc(var(--u) * 11);
            cursor: pointer;
        }

        .submit {
            width: 100%;
            height: calc(var(--u) * 36);
            margin-top: calc(var(--u) * 14);
            border: 0;
            border-radius: calc(var(--u) * 6);
            background: var(--button);
            color: white;
            font-size: calc(var(--u) * 14);
            cursor: pointer;
        }

        .submit:hover {
            background: var(--button-hover);
        }

        .alert {
            padding: calc(var(--u) * 5) calc(var(--u) * 7);
            border-radius: calc(var(--u) * 5);
            font-size: calc(var(--u) * 10);
            line-height: 1.5;
            margin-bottom: calc(var(--u) * 8);
        }

        .alert-error {
            color: #a32020;
            background: #fff0f0;
            border: 1px solid #ffd6d6;
        }

        .alert-success {
            color: #17633c;
            background: #eafaf0;
            border: 1px solid #c9efd8;
        }

        footer {
            padding-top: calc(var(--u) * 16);
            font-size: calc(var(--u) * 9);
        }

        @media (max-width: 800px) {
            :root {
                --u: 1px;
            }

            body {
                padding: 16px;
            }

            .shell {
                width: min(100%, 430px);
                aspect-ratio: auto;
                min-width: 0;
                display: block;
            }

            .visual {
                display: none;
            }

            .panel {
                padding: 32px 9% 24px;
            }

            .logos {
                height: 82px;
                width: min(100%, 270px);
                margin-bottom: 22px;
            }

            h1 {
                font-size: 26px;
                margin-bottom: 20px;
            }

            .sub {
                font-size: 13px;
                margin: -12px 0 18px;
            }

            .content {
                width: 100%;
                max-width: 300px;
                margin: 0 auto;
            }

            label {
                font-size: 13px;
            }

            input {
                height: 46px;
                font-size: 16px;
                margin-bottom: 12px;
            }

            #toggle {
                top: 14px;
                font-size: 13px;
            }

            .submit {
                height: 46px;
                font-size: 16px;
                margin-top: 10px;
            }

            .alert {
                font-size: 11px;
                padding: 8px 10px;
            }

            footer {
                padding-top: 17px;
                font-size: 11px;
                text-align: center;
            }
        }
    </style>

    {{-- CSS khusus tiap halaman (menimpa variabel di atas) --}}
    @stack('styles')
</head>

<body>

    <main class="shell">

        <section class="visual">
            <img src="@yield('visual-img', asset('images/panel-kiri.png'))" alt="Ilustrasi LARAS">
        </section>

        <section class="panel">

            <div class="logos">
                <img src="@yield('logo-img', asset('images/logo-gabungan.png'))" alt="Logo">
            </div>

            <div class="content">

                <h1>@yield('heading', 'Login')</h1>

                @hasSection('subheading')
                    <p class="sub">@yield('subheading')</p>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ $formAction ?? route('login.process') }}">
                    @csrf

                    <label for="email">Email Pengguna</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}"
                        autocomplete="username" required autofocus>

                    <label for="password">Password</label>
                    <div class="pw">
                        <input id="password" name="password" type="password"
                            autocomplete="current-password" required>
                        <button id="toggle" type="button">Lihat</button>
                    </div>

                    <button class="submit" type="submit">
                        {{ isset($judul) ? 'Masuk sebagai ' . $judul : 'Masuk' }}
                    </button>
                </form>

            </div>

            <footer>PUSKOMDATIN &middot; {{ date('Y') }}</footer>

        </section>

    </main>

    <script>
        const p = document.getElementById('password'),
            t = document.getElementById('toggle');

        t.addEventListener('click', () => {
            const show = p.type === 'password';
            p.type = show ? 'text' : 'password';
            t.textContent = show ? 'Sembunyi' : 'Lihat';
        });
    </script>

</body>

</html>
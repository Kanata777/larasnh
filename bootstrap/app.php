<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: [
            __DIR__.'/../routes/web.php',
            __DIR__.'/../routes/bk.php',   // modul Bimbingan Konseling (dari larasbk)
        ],
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // Pengguna SUDAH login tetapi membuka halaman login: arahkan ke dashboard role-nya
        $middleware->redirectUsersTo(function (Request $request) {
            $user = $request->user();

            if ($user) {
                foreach (LoginController::HALAMAN as $data) {
                    if ($data['role'] === $user->role) {
                        return route($data['tujuan']);
                    }
                }
            }

            abort(403, 'Role akun ini belum memiliki halaman dashboard.');
        });

        // Pengguna BELUM login membuka halaman terlindungi:
        // /guru/...  -> /guru/login
        // /bk/...    -> /bk/login
        // /tu/...    -> /tu/login
        // selain itu -> landing page
        $middleware->redirectGuestsTo(function (Request $request) {
            $prefix = $request->segment(1);

            if (array_key_exists($prefix, LoginController::HALAMAN)) {
                return route('login.role', $prefix);
            }

            if (array_key_exists($prefix, LoginController::MODUL)) {
                return route('login.modul', $prefix);
            }

            return route('beranda');
        });

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();
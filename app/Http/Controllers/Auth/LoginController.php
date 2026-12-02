<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Halaman login PER ROLE: /guru/login, /operator/login, dst.
     * 'tujuan' = nama route dashboard setelah login berhasil.
     */
    public const HALAMAN = [
        'super-admin'    => ['role' => Role::SuperAdmin,    'judul' => 'Super Admin',    'view' => 'auth.role.super-admin',    'tujuan' => 'super-admin.dashboard'],
        'kepala-tu'      => ['role' => Role::KepalaTU,      'judul' => 'Kepala TU',      'view' => 'auth.role.kepala-tu',      'tujuan' => 'kepala-tu.dashboard'],
        'staff-tu'       => ['role' => Role::StaffTU,       'judul' => 'Staff TU',       'view' => 'auth.role.staff-tu',       'tujuan' => 'staff-tu.dashboard'],
        'operator'       => ['role' => Role::Operator,      'judul' => 'Operator',       'view' => 'auth.role.operator',       'tujuan' => 'operator.dashboard'],
        'kepala-sekolah' => ['role' => Role::KepalaSekolah, 'judul' => 'Kepala Sekolah', 'view' => 'auth.role.kepala-sekolah', 'tujuan' => 'kepala-sekolah.dashboard'],
        'guru'           => ['role' => Role::Guru,          'judul' => 'Guru',           'view' => 'auth.role.guru',           'tujuan' => 'guru.dashboard'],

        // Modul BK
        'guru-bk'        => ['role' => Role::GuruBk,        'judul' => 'Guru BK',        'view' => 'auth.role.guru-bk',        'tujuan' => 'bk.dashboard'],
        'kesiswaan'      => ['role' => Role::Kesiswaan,     'judul' => 'Kesiswaan',      'view' => 'auth.role.kesiswaan',      'tujuan' => 'bk.siswa.index'],
        'wali-kelas'     => ['role' => Role::WaliKelas,     'judul' => 'Wali Kelas',     'view' => 'auth.role.wali-kelas',     'tujuan' => 'bk.siswa.index'],
    ];

    /**
     * Halaman login PER MODUL: /tu/login dan /bk/login.
     */
    public const MODUL = [
        'tu' => [
            'judul' => 'Tata Usaha',
            'view'  => 'auth.modul.tu',
            'roles' => [Role::SuperAdmin, Role::KepalaTU, Role::StaffTU, Role::Operator, Role::KepalaSekolah, Role::Guru],
        ],
        'bk' => [
            'judul' => 'Bimbingan Konseling',
            'view'  => 'auth.modul.bk',
            'roles' => [Role::GuruBk, Role::Kesiswaan, Role::WaliKelas],
        ],
    ];

    /* ------------------------------------------------------------------
     |  Login umum (/login)
     * ------------------------------------------------------------------ */

    public function showLoginForm()
    {
        return $this->tampilkan('auth.login', [
            'roles'      => Role::cases(),
            'formAction' => route('login.process'),
        ]);
    }

    public function login(Request $request)
    {
        return $this->proses($request, null, null);
    }

    /* ------------------------------------------------------------------
     |  Login per role (/guru/login, /guru-bk/login, dst.)
     * ------------------------------------------------------------------ */

    public function showRoleLoginForm(string $rolePrefix)
    {
        $halaman = $this->halaman($rolePrefix);

        return $this->tampilkan($halaman['view'], [
            'judul'      => $halaman['judul'],
            'rolePrefix' => $rolePrefix,
            'formAction' => route('login.role.process', $rolePrefix),
        ]);
    }

    public function roleLogin(Request $request, string $rolePrefix)
    {
        $halaman = $this->halaman($rolePrefix);

        return $this->proses($request, [$halaman['role']], $halaman['judul']);
    }

    /* ------------------------------------------------------------------
     |  Login per modul (/tu/login, /bk/login)
     * ------------------------------------------------------------------ */

    public function showModulLoginForm(string $modul)
    {
        $data = $this->modul($modul);

        return $this->tampilkan($data['view'], [
            'judul'      => $data['judul'],
            'formAction' => route('login.modul.process', $modul),
        ]);
    }

    public function modulLogin(Request $request, string $modul)
    {
        $data = $this->modul($modul);

        return $this->proses($request, $data['roles'], $data['judul']);
    }

    /* ------------------------------------------------------------------
     |  Logout
     * ------------------------------------------------------------------ */

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Setelah logout kembali ke landing page
        return redirect()->route('beranda')
            ->with('success', 'Kamu berhasil logout.');
    }

    /* ------------------------------------------------------------------
     |  Bantuan
     * ------------------------------------------------------------------ */

    /**
     * Tampilkan form. Jika sudah login & aktif, langsung ke dashboard.
     */
    private function tampilkan(string $view, array $data)
    {
        if (Auth::check()) {
            $user = Auth::user();

            if ($user->isActive()) {
                return $this->redirectByRole($user);
            }

            Auth::logout();
        }

        return view($view, $data);
    }

    /**
     * Proses login. $rolesBoleh = null berarti semua role boleh (login umum).
     */
    private function proses(Request $request, ?array $rolesBoleh, ?string $namaHalaman)
    {
        $validated = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = $this->autentikasi(trim($validated['email']), $validated['password']);

        if (!$user) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password salah, atau akun tidak aktif.',
            ]);
        }

        // Akun benar, tetapi bukan untuk halaman login ini
        if ($rolesBoleh !== null && !in_array($user->role, $rolesBoleh, true)) {
            throw ValidationException::withMessages([
                'email' => 'Akun ini tidak terdaftar sebagai ' . $namaHalaman . '. Gunakan halaman login yang sesuai.',
            ]);
        }

        return $this->masukkan($request, $user);
    }

    private function halaman(string $rolePrefix): array
    {
        abort_unless(isset(self::HALAMAN[$rolePrefix]), 404);

        return self::HALAMAN[$rolePrefix];
    }

    private function modul(string $modul): array
    {
        abort_unless(isset(self::MODUL[$modul]), 404);

        return self::MODUL[$modul];
    }

    private function autentikasi(string $email, string $password): ?User
    {
        return $this->cariDiBk($email, $password)
            ?? $this->cariDiSekolah($email, $password);
    }

    private function masukkan(Request $request, User $user)
    {
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        if ($user->isFillable('last_login_at')) {
            $user->last_login_at = now();
            $user->save();
        }

        return $this->redirectByRole($user)
            ->with('success', 'Login berhasil.');
    }

    /**
     * Tujuan setelah login ditentukan oleh ROLE akun (kolom 'tujuan' di HALAMAN),
     * bukan oleh URL halaman login yang dipakai.
     */
    private function redirectByRole(User $user)
    {
        $route = null;

        foreach (self::HALAMAN as $data) {
            if ($data['role'] === $user->role) {
                $route = $data['tujuan'];
                break;
            }
        }

        if (!$route || !Route::has($route)) {
            abort(500, 'Route dashboard untuk role ini belum tersedia.');
        }

        return redirect()->route($route);
    }

    /**
     * Akun milik website BK (laras_bk.users).
     */
    private function cariDiBk(string $email, string $password): ?User
    {
        $user = User::where('email', $email)->first();

        if ($user && $user->isActive() && Hash::check($password, $user->password)) {
            return $user;
        }

        return null;
    }

    /**
     * Akun milik website sekolah (laras_nh.users). Hanya dibaca,
     * lalu disalin / diperbarui di laras_bk.users.
     */
    private function cariDiSekolah(string $email, string $password): ?User
    {
        try {
            $row = DB::connection('sekolah')->table('users')->where('email', $email)->first();
        } catch (\Throwable $e) {
            Log::warning('Login: database sekolah tidak terbaca: ' . $e->getMessage());
            return null;
        }

        if (!$row || ($row->status ?? null) !== 'aktif') {
            return null;
        }

        if (!Hash::check($password, $row->password)) {
            return null;
        }

        // Role dari database sekolah harus dikenal oleh enum Role
        $role = Role::tryFrom((string) ($row->role ?? ''));

        if (!$role) {
            Log::warning('Login: role "' . ($row->role ?? '') . '" tidak dikenal untuk ' . $email);
            return null;
        }

        $sudahAda = DB::table('users')->where('email', $email)->exists();

        $data = [
            'nama'       => $row->nama ?? $row->name ?? $email,
            'password'   => $row->password,
            'role'       => $role->value,
            'aktif'      => 1,
            'updated_at' => now(),
        ];

        if (!$sudahAda) {
            $data['created_at'] = now();
        }

        DB::table('users')->updateOrInsert(['email' => $email], $data);

        return User::where('email', $email)->first();
    }
}
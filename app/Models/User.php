<?php

namespace App\Models;

use App\Enums\Role;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
        'aktif',
        'last_login_at',
        'no_hp',
        'wali_kelas_sekolah_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'role' => Role::class,
            'last_login_at' => 'datetime',
            'aktif' => 'boolean',
        ];
    }

    /**
     * Agar kode lama yang memakai $user->name tetap berfungsi.
     */
    public function getNameAttribute(): ?string
    {
        return $this->attributes['nama'] ?? null;
    }

    /**
     * Memeriksa apakah pengguna memiliki salah satu role.
     */
    public function hasRole(Role ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    /**
     * Memeriksa apakah akun aktif.
     */
    public function isActive(): bool
    {
        return (bool) $this->aktif;
    }

    /**
     * Tambah dan ubah data siswa.
     */
    public function canWrite(): bool
    {
        return $this->isActive()
            && $this->hasRole(
                Role::SuperAdmin,
                Role::KepalaTU,
                Role::StaffTU,
                Role::Operator
            );
    }

    /**
     * Hapus atau nonaktifkan siswa.
     */
    public function canDelete(): bool
    {
        return $this->isActive()
            && $this->hasRole(
                Role::SuperAdmin,
                Role::KepalaTU,
                Role::StaffTU
            );
    }

    /**
     * Kelola master pendukung.
     */
    public function canManageMaster(): bool
    {
        return $this->isActive()
            && $this->hasRole(
                Role::SuperAdmin,
                Role::KepalaTU
            );
    }

    /**
     * Kelola akun pengguna.
     */
    public function canManageUsers(): bool
    {
        return $this->isActive()
            && $this->hasRole(Role::SuperAdmin);
    }
}
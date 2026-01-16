<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $guard = 'admin';

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function attendances()
    {
        return $this->hasMany(\App\Models\Bapenda\Attendance::class, 'admin_id');
    }

    public function karyawans()
    {
        return $this->hasMany(\App\Models\Bapenda\Karyawan::class, 'admin_id');
    }

    public function pengajuans()
    {
        return $this->hasMany(\App\Models\Bapenda\Pengajuan::class, 'admin_id');
    }
}

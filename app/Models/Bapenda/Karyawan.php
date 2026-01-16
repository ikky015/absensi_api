<?php

namespace App\Models\Bapenda;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Bapenda\Attendance;
use App\Models\Bapenda\Pengajuan;

class Karyawan extends Model
{
    protected $fillable = [
        'user_id', 'nama', 'alamat',
        'jenis_kelamin', 'no_hp', 'email', 'profile_picture'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'user_id', 'user_id');
    }

    public function pengajuans()
    {
        return $this->hasMany(Pengajuan::class, 'user_id', 'user_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
}
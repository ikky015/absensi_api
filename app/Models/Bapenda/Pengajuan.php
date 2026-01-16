<?php

namespace App\Models\Bapenda;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Bapenda\Karyawan;

class Pengajuan extends Model
{
    protected $fillable = [
        'user_id', 'jenis', 'tanggal_mulai', 'tanggal_selesai',
        'alasan', 'lampiran', 'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function karyawan()
    {
        return $this->hasOneThrough(
            Karyawan::class,
            User::class,
            'id',        // user.id
            'user_id',   // karyawan.user_id
            'user_id',   // pengajuan.user_id
            'id'         // user.id
        );
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
}

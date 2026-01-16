<?php

namespace App\Models\Bapenda;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Bapenda\Karyawan;

class Attendance extends Model
{
    protected $fillable = [
        'user_id',
        'check_in_time', 'check_in_photo', 'check_in_latitude', 'check_in_longitude',
        'check_out_time', 'check_out_photo', 'check_out_latitude', 'check_out_longitude',
        'status',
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
            'id',           // user.id
            'user_id',      // karyawan.user_id
            'user_id',      // attendance.user_id
            'id'            // user.id
        );
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
}

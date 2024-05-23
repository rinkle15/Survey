<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens, SoftDeletes;

    protected $fillable = [
        'uq_number',
        'name',
        'email',
        'mobile',
        'location',
        'password',
        'role',
        'is_guest_user',
        'is_active',
    ];

    public function findForPassport($identifier)
    {
        return $this->where('uq_number', $identifier)->first();
    }

    public function login_logs()
    {
        return $this->hasMany(LoginLog::class, 'user_id');
    }

    public function vehicle_type_click_logs()
    {
        return $this->hasMany(VehicleTypeClickLogs::class, 'user_id', 'local_key');
    }
}

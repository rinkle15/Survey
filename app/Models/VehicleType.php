<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VehicleType extends Model
{
    use HasFactory, SoftDeletes;

    protected $appends = [
        'icon_url',
    ];

    protected $fillable = [
        'name',
        'icon',
    ];

    public function vehicle_type_click_logs()
    {
        return $this->hasMany(VehicleTypeClickLogs::class, 'vehicle_type_id');
    }

    public function getIconUrlAttribute()
    {
        $url = "";
        if (isset($this->icon)) {
            $url = asset('public/storage/' . $this->icon);
        }
        return $url;
    }
}

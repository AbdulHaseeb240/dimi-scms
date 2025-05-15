<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JadwalPermission extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'role_selection', 'pms_country_id', 'client_id', 'department_id', 'level',
        'hierarchy_levels', 'ad_month', 'ad_year', 'jadwal_permission', 'reason', 'created_by'
    ];

    protected $casts = [
        'hierarchy_levels' => 'array',
    ];

    protected $dates = ['deleted_at'];
}

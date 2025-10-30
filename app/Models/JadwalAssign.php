<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalAssign extends Model
{
    protected $fillable = [
        'year',
        'month',
        'role_selection',
        'role_id',
        'pms_country_id',
        'client_id',
        'department_id',
        'level',
        'jadwal_id',
        'admin_id',
        'created_at',
        'updated_at',
        'hierarchy_levels',
        'hierarchy_detail_id',
        'is_latest',

    ];

    protected $table = 'jadwal_assigns';
}

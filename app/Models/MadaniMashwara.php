<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MadaniMashwara extends Model
{
    protected $fillable = [
        'subject',
        'work_details',
        'location',
        'time_date',
        'role_selection',
        'pms_country_id',
        'client_id',
        'department_id',
        'level',
        'hierarchy_levels',
        'hierarchy_detail_id',
        'admin_id',
        'created_at',
        'updated_at',
        'qr_code_url',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'admin_id', 'id');
    }

    protected $casts = [
        'time_date' => 'datetime',
    ];
}

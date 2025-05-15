<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalPermissionLog extends Model
{
    protected $fillable = [
        'jadwal_permission_id',
        'old_permission',
        'old_reason',
        'new_permission',
        'new_reason',
        'updated_by',
    ];

    public function jadwalPermission()
    {
        return $this->belongsTo(JadwalPermission::class);
    }

    public function updatedByPermission()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
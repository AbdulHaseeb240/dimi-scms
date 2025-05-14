<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalAssignHierarchyDetail extends Model
{
    protected $guarded = [

        'id',
        'created_at',
        'updated_at',
    ];

    protected $table = 'jadwal_assign_hierarchy_detail';

    public function jadwalAssign()
    {
        return $this->belongsTo(JadwalAssign::class);
    }
}

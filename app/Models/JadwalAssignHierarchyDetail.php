<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalAssignHierarchyDetail extends Model
{
    
    protected $fillable = ['jadwal_assign_id', 'hierarchy_detail_id', 'created_at'];

    protected $table = 'jadwal_assign_hierarchy_detail';

    public function jadwalAssign()
    {
        return $this->belongsTo(JadwalAssign::class, 'jadwal_assign_id', 'id');
    }
}


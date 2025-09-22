<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventAttendance extends Model
{
    use HasFactory;

    protected $table = 'event_attendance';

    protected $fillable = [
        'madani_mashwara_id',
        'advance_jd_id',
        'hierarchy_detail_id',
        'status',
        'reason',
        'created_by',
        'created_at',
        'updated_at',
    ];

    public function madni_mashwara()
    {
        return $this->belongsTo(MadaniMashwara::class, 'madani_mashwara_id');
    }

    public function task()
    {
        return $this->belongsTo(AdvanceJadwal::class, 'advance_jd_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

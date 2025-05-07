<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskPointSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'jadwal_task_id',
        'start',
        'end',
        'number_obtain',
        'status',
    ];

    protected $casts = [
        'point_settings' => 'array',
    ];

    public function jadwalTask()
    {
        return $this->belongsTo(JadwalTask::class, 'jadwal_task_id');
    }
}

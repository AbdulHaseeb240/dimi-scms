<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskPointSetting extends Model
{
    protected $table = 'task_point_settings';

    protected $fillable = ['jadwal_task_id', 'number_obtain'];


    public function jadwalTask()
    {
        return $this->belongsTo(JadwalTask::class, 'jadwal_task_id', 'id');
    }
}

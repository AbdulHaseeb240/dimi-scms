<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskDepartment extends Model
{
    use HasFactory;

    protected $table = 'task_departments';

    protected $fillable = [
        'jadwal_task_id', 'department_id',
    ];

    public function jadwalTask()
    {
        return $this->belongsTo(JadwalTask::class, 'jadwal_task_id');
    }
}
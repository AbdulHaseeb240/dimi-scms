<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class jadwalQuestion extends Model
{
    use HasFactory , SoftDeletes;

    protected $table = 'jadwal_questions';

    protected $fillable = [
        'question',
        'is_enable',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
    public function jadwalTasks()
    {
        return $this->belongsToMany(JadwalTask::class, 'task_questions', 'question_id', 'jadwal_task_id')
                    ->withTimestamps();
    }
}

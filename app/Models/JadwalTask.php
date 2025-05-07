<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JadwalTask extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'jadwal_tasks';

    protected $fillable = [
        'heading', 'work_type', 'level_task', 'meeting_type', 'pms_country_id',
        'client_id', 'level', 'work_time', 'reply_option', 'target',
        'travel_expenses', 'numbering_formula', 'duration', 'is_enable',
        'created_by', 'updated_by', 'deleted_by',
    ];

    public function departments()
    {
        return $this->hasMany(TaskDepartment::class, 'jadwal_task_id');
    }

    public function pointSettings()
    {
        return $this->hasMany(TaskPointSetting::class, 'jadwal_task_id');
    }

    public function questions()
    {
        return $this->belongsToMany(JadwalQuestion::class, 'task_questions', 'jadwal_task_id', 'question_id')
                    ->withTimestamps();
    }
    public function enrollerUser()
    {
        return $this->belongsTo(User::class, 'created_by');
    }


    public function pointSettings()
    {
        return $this->hasOne(TaskPointSetting::class, 'jadwal_task_id', 'id');
    }

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $casts = [
        'selected_question' => 'array', // 'question' ki jagah 'selected_question' use kiya kyunki yeh column hai
    ];
}

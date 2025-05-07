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
        'heading',
        'work_type',
        'meeting_type',
        'level_task',
        'countries',
        'client',
        'work_time',
        'reply_option',
        'target',
        'travel_expenses',
        'numbering_formula',
        'duration',
        'point_settings',
        'selected_question',
        'is_enable',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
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

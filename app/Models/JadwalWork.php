<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalWork extends Model
{
    protected $table = 'jadwal_works';
    protected $fillable = ['jadwal_id', 'jadwal_task_id'];

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'jadwal_id', 'id')->withTimestamps();
    }

    public function task()
    {
        return $this->belongsTo(JadwalTask::class, 'jadwal_task_id', 'id');
    }
}

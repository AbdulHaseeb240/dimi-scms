<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $fillable = ['jadwal_title', 'total_number', 'user_id', 'created_at'];

    // public function works()
    // {
    //     return $this->belongsToMany(JadwalTask::class, 'jadwal_works')->withPivot('id')->withTimestamps();
    // }


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

 
    public function works()
    {
        return $this->belongsToMany(JadwalTask::class, 'jadwal_works', 'jadwal_id', 'jadwal_task_id')->withTimestamps();
    }
   
}

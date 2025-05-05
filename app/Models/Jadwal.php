<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $fillable = ['jadwal_title', 'total_number'];

    public function works()
    {
        return $this->belongsToMany(JadwalTask::class, 'jadwal_works')->withPivot('id')->withTimestamps();
    }
}
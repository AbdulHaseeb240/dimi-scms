<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalSubmissionNumber extends Model
{
    use HasFactory;

    protected $table = 'jadwal_submission_numbers';

    protected $fillable = [
        'year',
        'month',
        'role_selection',
        'pms_country_id',
        'client_id',
        'department_id',
        'level',
        'jadwal_type',
        'is_latest',
        'created_by'
    ];

    public function pointSettings()
    {
        return $this->hasMany(JadwalSubmissionNumberPoint::class, 'submission_id');
    }
    public function createdByUser()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalSubmissionNumberPoint extends Model
{
    use HasFactory;

    protected $table = 'jadwal_submission_number_points';

    protected $fillable = [
        'submission_id',
        'day_to',
        'day_from',
        'number_obtain',
        'status',
    ];

    public function submission()
    {
        return $this->belongsTo(JadwalSubmissionNumber::class, 'submission_id');
    }
}

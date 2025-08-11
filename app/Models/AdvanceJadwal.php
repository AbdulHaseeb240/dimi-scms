<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdvanceJadwal extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'advance_jadwals';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'user_id',
        'date',
        'work',
        'task_id',
        'place',
        'start_time',
        'end_time',
        'more_info',
        'is_change',
        'history'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
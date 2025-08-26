<?php

namespace App\Models;

use DiUtil\Config\Constant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use DiUtil\Utilities\Utilities;
use Illuminate\Database\Eloquent\Model;

class ScheduleDelay extends Model
{
    protected $table = 'schedule_delay';


    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
    ];

}

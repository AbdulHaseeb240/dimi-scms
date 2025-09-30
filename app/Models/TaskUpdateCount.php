<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskUpdateCount extends Model
{
    use HasFactory;

    protected $fillable = ['task_id', 'month', 'count'];
}

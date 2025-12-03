<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskUpdateCount extends Model
{
    use HasFactory;

    protected $fillable = ['task_id', 'month', 'count', 'user_id', 'role_id', 'country_id', 'client_id', 'user_dept_id', 'org_hier_level_id', 'hierarchy_details'];
}

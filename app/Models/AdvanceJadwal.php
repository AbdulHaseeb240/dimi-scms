<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Models\Role;

class AdvanceJadwal extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'advance_jadwals';
    protected $dates = ['deleted_at'];
    protected $fillable = ['user_id', 'role_id', 'country_id', 'client_id', 'user_dept_id', 'org_hier_level_id', 'hierarchy_details', 'date', 'work', 'place', 'start_time', 'end_time', 'more_info', 'task_id', 'reply_value', 'comparison_data', 'question_answers', 'is_practical', 'is_change', 'history','madni_mashwara_id','task_selected_hd_id','task_assigned_hd_id','task_dept_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function role(){
        return $this->belongsTo(Role::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinancePermission extends Model
{
    protected $fillable = [
        

        'role_selection',
        'pms_country_id',
        'client_id',
        'department_id',
        'level',
        'finance_user_id',
        'hierarchy_detail_id',
        'admin_id',
        'created_at',
        'updated_at',
    ];
}

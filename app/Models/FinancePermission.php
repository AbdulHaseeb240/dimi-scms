<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinancePermission extends Model
{
    protected $fillable = [
        'finance_user_id',
        'hierarchy_detail_id',
        'admin_id',
    ];
}

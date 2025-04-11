<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PetrolPrice extends Model
{
    protected $fillable = [
        'date',
        'price',
        'month',
        'year',
        'ym_index',
        'is_enable',
        'created_by',
        'updated_by',
        'deleted_by'
    ];
}

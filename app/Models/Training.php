<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Training extends Model
{

    protected $table = 'training_content';
    public $timestamps = false; // Disable automatic timestamps

    protected $guarded = ['id'];
}

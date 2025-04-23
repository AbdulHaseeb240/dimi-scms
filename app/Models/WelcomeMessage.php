<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WelcomeMessage extends Model
{
    protected $table = 'welcome__messages'; 

    protected $fillable = ['message', 'image_path', 'is_enable'];

    
}

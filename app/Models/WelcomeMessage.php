<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WelcomeMessage extends Model
{
    protected $table = 'welcome_messages'; 

    protected $fillable = ['language','message', 'image_path', 'is_enable', 'created_by'];
    
}

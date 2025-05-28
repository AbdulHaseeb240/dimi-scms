<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WelcomeMessageDetail extends Model
{
    protected $table = 'welcome_messages_details'; 

    protected $fillable = ['language','message', 'welcome_message_id'];
    
}

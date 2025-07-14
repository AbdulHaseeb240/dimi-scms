<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WelcomeMessageDetail extends Model
{
    use SoftDeletes;
    protected $table = 'welcome_messages_details'; 

    protected $fillable = ['language','message', 'welcome_message_id'];
    
}

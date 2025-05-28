<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WelcomeMessage extends Model
{
    protected $table = 'welcome_messages';

    protected $fillable = ['image_path', 'is_enable', 'created_by'];


    public function welcome_message_details()
    {
        return $this->hasMany(WelcomeMessageDetail::class, 'welcome_message_id', 'id');
    }
}

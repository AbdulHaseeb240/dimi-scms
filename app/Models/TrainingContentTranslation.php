<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingContentTranslation extends Model
{

    protected $table = 'training_content_translations';
    protected $fillable = ['id', 'training_content_id', 'language', 'title'];

    public $timestamps = false; // Disable automatic timestamps
    

}

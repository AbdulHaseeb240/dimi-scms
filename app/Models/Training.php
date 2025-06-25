<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Training extends Model
{

    protected $table = 'training_content';
    protected $fillable = ['id', 'language', 'title', 'link', 'is_enable', 'created_date', 'created_by', 'modify_date', 'modify_by'];

    public $timestamps = false; // Disable automatic timestamps

    // protected $guarded = ['id', 'language'];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function translations()
    {
        return $this->hasMany(TrainingContentTranslation::class, 'training_content_id' ,'id');
    }
 



}

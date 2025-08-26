<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ScheduleDocument extends Model
{
    use SoftDeletes;

    protected $table = 'schedule_document'; // Explicitly specify the table name

    protected $guarded = ['id','created_at','updated_at'];
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function translations()
    {
        return $this->hasMany(ScheduleDocumentTranslation::class, 'schedule_document_id', 'id');
    }
}

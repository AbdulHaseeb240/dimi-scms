<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ScheduleDocumentTranslation extends Model
{
    use SoftDeletes;

    protected $table = 'schedule_document_translation'; // Explicitly specify the table name
    public $timestamps =false;
    protected $guarded = ['id'];

}

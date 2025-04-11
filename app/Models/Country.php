<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Country extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'pms_country_id', 'client_id', 'department_id', 'image', 'created_by'
    ];

    public function translations()
    {
        return $this->hasMany(CountryTranslation::class);
    }
    
    public function hierarchyFiles()
    {
        return $this->hasMany(HierarchyFile::class, 'country_id', 'id');
    }
}

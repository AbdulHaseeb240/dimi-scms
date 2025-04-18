<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;


    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
    ];

    // Define the relationship for submenus (parent-child relation)
    public function subMenus()
    {
        return $this->hasMany(Menu::class, 'parent_id');
    }
    public function parent()
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

}

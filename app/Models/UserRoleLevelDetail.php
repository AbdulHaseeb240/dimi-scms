<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRoleLevelDetail extends Model
{
    // use HasFactory;
    public $incrementing = false; // No auto-incrementing ID
    public $timestamps = false; // If your table doesn't use timestamps

    protected $primaryKey = null; // No single primary key
    protected $table = 'user_role_level_detail';

    protected $fillable = [
        'user_role_level_id',
        'org_hier_level_id',
        'org_hier_id',
    ];

    public function user_role_levels()
    {
        return $this->belongsTo(AuthUserPerms::class, 'user_role_level_id');
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */

    protected $otherColumnList = [];

    /**
     * The attributes excluded from the model's JSON form.
     *
     * @var array
     */
    protected $hidden = [];

}

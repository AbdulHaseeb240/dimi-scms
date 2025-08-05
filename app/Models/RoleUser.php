<?php
// App\Models\RoleUser.php
namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class RoleUser extends Pivot
{
    protected $table = 'model_has_roles';

    protected $fillable = [
        'role_id',
        'model_type',
        'model_id',
        'role_selection',
        'client_id',
        'department_id',
        'country_id',
        'org_hier_level_id',
    ];
}

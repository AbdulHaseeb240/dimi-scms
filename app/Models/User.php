<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasPermissions;  // This trait provides permission functionality

class User extends Authenticatable
{
    use HasFactory, HasRoles, HasPermissions, Notifiable;
    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
    ];


    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function roles()
    {
        return $this->belongsToMany(
            \Spatie\Permission\Models\Role::class,
            'model_has_roles',
            'model_id',     // Foreign key on pivot table pointing to this model
            'role_id'       // Foreign key on pivot table pointing to Role model
        )
            ->wherePivot('model_type', self::class) // Use 'wherePivot' instead of 'where' for pivot columns
            ->withPivot([
                'id',                  // New primary key (optional to fetch)
                'role_selection',
                'client_id',
                'department_id',
                'country_id',
                'org_hier_level_id',
            ]);
    }
}

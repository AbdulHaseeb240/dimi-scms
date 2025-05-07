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

    // protected $fillable = [
    //     'username', // Ya jo bhi column hai (e.g., 'name')
    //     'email',
    //     'password',
    // ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}

<?php

namespace App\Models;

use DiUtil\Config\Constant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use DiUtil\Utilities\Utilities;
use Illuminate\Database\Eloquent\Model;

class AuthUserPerms extends Model
{
<<<<<<< HEAD
=======

>>>>>>> 7e49159 (set user hierarchy and role  hierarchy)
    protected $table = 'user_role_levels';

    public $timestamps = false;

    protected $fillable = [
        'id',
        'user_id',
        'client_id',
        'user_dept_id',
        'user_type',
        'role_id',
        'org_hier_level_id',
        'hierarchy_details',
        'country_id'
    ];

    protected $casts = [
        'hierarchy_details' => 'array',
    ];

    protected $tableColumnList = [
        'id' => 'id',
        'user_id' => 'user_id',
        'client_id' => 'client_id',
        'user_dept_id' => 'user_dept_id',
        'user_type' => 'user_type',
        'role_id' => 'role_id',
        'org_hier_level_id' => 'org_hier_level_id',
        'hierarchy_details' => 'hierarchy_details',
        'country_id' => 'country_id',
    ];

    protected $otherColumnList = [];

    /**
     * The attributes excluded from the model's JSON form.
     *
     * @var array
     */
    protected $hidden = [];

    public function rules($request, $method = null)
    {
        if ($method == null) {
            $method = $request->method();
        }

        $rules = [];

        $rules = match ($method) {
            'POST' => [
                'user_id' => 'required|integer',
                'permissions' => 'required|array',
                'permissions.*.role' => 'required|integer',
                'permissions.*.role_selection' => 'required|string|in:Nigran,Shuba Zimadar',
                'permissions.*.pms_country_id' => 'required|integer',
                'permissions.*.client_id' => 'required|integer',
                'permissions.*.department_id' => 'nullable|integer',
                'permissions.*.level' => 'required|integer',
                'permissions.*.hierarchy_details' => 'nullable|json',
            ],
            'GET_ONE' => [
                'id' => 'required|integer'
            ],
            'GET_ALL' => [],
        };

        return $rules;
    }

    /**
     * Get the validation custom messages.
     *
     * @return array
     */
    public function messages($request, $method = null)
    {
        if ($method == null) {
            $method = $request->method();
        }

        $messages = [];

        $commonMessages = [
            'user_id.required' => [
                "code" => 10061,
                "message" => "Please provide user id."
            ],
            'user_id.integer' => [
                "code" => 10062,
                "message" => "User id must be an integer."
            ],
            'permissions.required' => [
                "code" => 10063,
                "message" => "Please provide user permissions."
            ],
            'permissions.array' => [
                "code" => 10064,
                "message" => "The user permissions must be an array."
            ],
            'permissions.*.role.required' => [
                "code" => 10065,
                "message" => "Please provide user role permission."
            ],
            'permissions.*.role.integer' => [
                "code" => 10066,
                "message" => "The user role permission must be an integer."
            ],
            'permissions.*.role_selection.required' => [
                "code" => 10067,
                "message" => "Please provide role selection."
            ],
            'permissions.*.role_selection.in' => [
                "code" => 10068,
                "message" => "Role selection must be either Nigran or Shuba Zimadar."
            ],
            'permissions.*.pms_country_id.required' => [
                "code" => 10069,
                "message" => "Please provide country ID."
            ],
            'permissions.*.pms_country_id.integer' => [
                "code" => 10070,
                "message" => "Country ID must be an integer."
            ],
            'permissions.*.client_id.required' => [
                "code" => 10071,
                "message" => "Please provide client ID."
            ],
            'permissions.*.client_id.integer' => [
                "code" => 10072,
                "message" => "Client ID must be an integer."
            ],
            'permissions.*.department_id.integer' => [
                "code" => 10073,
                "message" => "Department ID must be an integer."
            ],
            'permissions.*.level.required' => [
                "code" => 10074,
                "message" => "Please provide hierarchy level ID."
            ],
            'permissions.*.level.integer' => [
                "code" => 10075,
                "message" => "Hierarchy level ID must be an integer."
            ],
            'permissions.*.hierarchy_details.json' => [
                "code" => 10076,
                "message" => "Hierarchy details must be valid JSON."
            ],
        ];

        $idMessages = [
            'id.required' => [
                "code" => 10077,
                "message" => "Please provide user id."
            ],
            'id.integer' => [
                "code" => 10078,
                "message" => "Id must be an integer."
            ]
        ];

        $messages = match ($method) {
            'POST' => $commonMessages,
            'GET_ONE' => $idMessages,
            'GET_ALL' => [],
        };

        return $messages;
    }
}

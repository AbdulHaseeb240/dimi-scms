<?php

namespace App\Models;

use DiUtil\Config\Constant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use DiUtil\Utilities\Utilities;
use Illuminate\Database\Eloquent\Model;

class AuthUserPerms extends Model
{
    // use HasFactory;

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
        'country_id'
    ];

    protected $tableColumnList = [
        'id' => 'id',
        'user_id' => 'user_id',
        'client_id' => 'client_id',
        'user_dept_id' => 'user_dept_id',
        'user_type' => 'user_type',
        'role_id' => 'role_id',
        'org_hier_level_id' => 'org_hier_level_id'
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
                'perms' => 'required|array',
                'perms.*.role' => 'required|integer',
                'perms.*.level' => 'required|array',
                'perms.*.level.*' => 'required|integer',
                'perms.*.level.*.*' => 'required|integer',
            ],
            'GET_ONE' => [
                'id' => 'required|integer'
                // 'fields' => ''
            ],
            'GET_ALL' => [
                // 'fields' => ''
            ]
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

            'perms.required' => [
                "code" => 10063,
                "message" => "Please provide user permission."
            ],
            'perms.array' => [
                "code" => 10064,
                "message" => "The user permission must be in array."
            ],
            'perms.*.role.required' => [
                "code" => 10065,
                "message" => "Please provide user role permission."
            ],
            'perms.*.role.integer' => [
                "code" => 10066,
                "message" => "The user role permission must be an integer."
            ],
            'perms.*.role.distinct' => [
                "code" => 10067,
                "message" => "The user role permission has a duplicate value."
            ],
            'perms.*.level.required' => [
                "code" => 10068,
                "message" => "Please provide user data permission."
            ],
            'perms.*.level.array' => [
                "code" => 10069,
                "message" => "The data must be in array."
            ],
            'perms.*.level.*.required' => [
                "code" => 10070,
                "message" => "Please provide user data id permission level."
            ],
            'perms.*.level.*.integer' => [
                "code" => 10071,
                "message" => "The user data permission level id must be an integer."
            ],
            'perms.*.level.*.distinct' => [
                "code" => 10072,
                "message" => "The user data permission level id has a duplicate value."
            ],
            'perms.*.level.*.*.required' => [
                "code" => 10073,
                "message" => "Please provide user data detail id."
            ],
            'perms.*.level.*.*.integer' => [
                "code" => 10074,
                "message" => "The user data detail id must be an integer."
            ],
            'perms.*.level.*.*.distinct' => [
                "code" => 10075,
                "message" => "The user data detail id has a duplicate value."
            ]
        ];

        $idMessages = [
            'id.required' => [
                "code" => 10076,
                "message" => "Please provide user id."
            ],
            'id.integer' => [
                "code" => 10077,
                "message" => "Id must be an integer."
            ]
        ];

        $messages = match ($method) {
            'POST' => $commonMessages,
            'GET_ONE' => $idMessages,
            'GET_ALL' => $messages = []
        };

        return $messages;
    }
}

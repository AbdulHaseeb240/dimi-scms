<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use App\Models\{User, UserProjects};
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class KeycloakService
{
    public function generate_keycloak_token()
    {
        $KEYCLOAK_URL = env('KEYCLOAK_BASE_URL') . 'realms/' . env('KEYCLOAK_REALM') . '/protocol/openid-connect/token';
        $KEYCLOAK_USERNAME = env('KEYCLOAK_USERNAME');
        $KEYCLOAK_PASSWORD = env('KEYCLOAK_PASSWORD');
        $KEYCLOAK_CLIENT_ID = env('KEYCLOAK_CLIENT_ID');
        if ($KEYCLOAK_URL && $KEYCLOAK_USERNAME && $KEYCLOAK_PASSWORD && $KEYCLOAK_CLIENT_ID) {
            $response = Http::asForm()->post($KEYCLOAK_URL, [
                'grant_type' => 'password',
                'client_id' => $KEYCLOAK_CLIENT_ID,
                'username' => $KEYCLOAK_USERNAME,
                'password' => $KEYCLOAK_PASSWORD,
            ]);

            $data = $response->json();
            if ($response->successful() && isset($data['access_token'])) {
                return $data['access_token'];
            } else {
                Log::error('Keycloak token generation failed', [
                    'status' => $response->status(),
                    'response' => $data
                ]);
                return null;
            }
        }

        Log::error('Missing Keycloak environment variables');
        return null;
    }

    public function store_keycloak_user($user, $token)
    {
        $post_array = [
            'username' => $user->username,
            'enabled' => true,
            'credentials' => [
                [
                    'type' => 'password',
                    'value' => $user->password,
                    'temporary' => false
                ]
            ],
            'attributes' => [
                'type' => 'COMPLAINER'
            ]
        ];


        $KEYCLOAK_BASE_URL = env('KEYCLOAK_URL') . '/admin/realms/' . env('KEYCLOAK_REALM') . '/users';
        //       check user exists
        $keycloak_user = Http::withToken($token)->get($KEYCLOAK_BASE_URL, ['username' => $user->username]);
        $keycloak_user = json_decode($keycloak_user->getBody(), true);

        foreach ($keycloak_user as $key => $val) {

            if ($val['username'] == $user->username) {
                $KEYCLOAK_UPDATE_URL = $KEYCLOAK_BASE_URL . '/' . $val['id'] . '/reset-password';
                Http::withToken($token)->put($KEYCLOAK_UPDATE_URL, $post_array['credentials'][0]);

                $response = [
                    'message' => 'user password changed successfully',
                    'userId' => $user->username
                ];
                return response()->json($response, 201);
            }
        }

        //            Insert user into keycloak
        Http::withToken($token)->post($KEYCLOAK_BASE_URL, $post_array);

        //            Get Back keycloak User ID
        $KEYCLOAK_URL = $KEYCLOAK_BASE_URL . '?username=' . ltrim($user->username, '+');
        $response = Http::withToken($token)->get($KEYCLOAK_URL);
        //            update user keycloak id in DB Table
        $user->keycloak_id = $response[0]['id'];

        $user->password = '0000';
        $user->save();

        $response = [
            'message' => 'Forgot Password Successfully',
            'userId' => $user->keycloak_id
        ];

        return response()->json($response, 201);
    }
}

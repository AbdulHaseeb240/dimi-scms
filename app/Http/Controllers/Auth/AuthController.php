<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\{User, AuthUserPerms};
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function sign_in()
    {
        return view('auth.login');
    }

    /**
     * Redirect the user to Keycloak for authentication.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function redirectToKeycloak()
    {
        $state = Str::uuid()->toString();  // Random state for security
        $nonce = Str::uuid()->toString();  // Random nonce for security

        // Store state and nonce in session
        session(['keycloak_state' => $state]);
        session(['keycloak_nonce' => $nonce]);

        // Build the Keycloak authorization URL
        $query = http_build_query([
            'client_id' => config('services.keycloak.client_id'),
            'redirect_uri' => config('services.keycloak.redirect'),
            'state' => $state,
            'response_mode' => 'query',  // Change from 'fragment' to 'query'
            'response_type' => 'code',
            'scope' => 'openid',
            'nonce' => $nonce,
        ]);

        $url = config('services.keycloak.base_url') . 'realms/' . config('services.keycloak.realm') . '/protocol/openid-connect/auth?' . $query;

        return redirect()->away($url);
    }


    /**
     * Handle the callback from Keycloak after the user has authenticated.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function handleProviderCallback(Request $request)
    {
        // Retrieve state and code from the query string
        $state = $request->query('state');  // Access state from query string
        $code = $request->query('code');    // Access authorization code

        // Verify that the state is correct
        $sessionState = session('keycloak_state');
        if ($state !== $sessionState) {
            return redirect()->route('login')->withErrors(['error' => 'Invalid state']);
        }

        // Exchange the authorization code for an access token
        $token = $this->getKeycloakAccessToken($code);
        if (!isset($token['access_token'])) {
            // Log out from Laravel
            // Clear session data
            session()->flush();
            $redirectUri = config('services.keycloak.logout'); // The page to redirect after logout
            $logoutUrl = config('services.keycloak.base_url') .
                'realms/' . config('services.keycloak.realm') .
                '/protocol/openid-connect/logout?post_logout_redirect_uri=' . urlencode($redirectUri);
            return redirect()->away($logoutUrl);
        }

        // Store the access token in the session
        session(['keycloak_access_token' => $token['access_token']]);

        // You can also store other important user info if needed
        session(['user' => $token]);

        // Get user details from Keycloak
        $user = $this->getUserFromKeycloak();

        // Check if the user exists in your database, or create a new one
        $existingUser = User::where('keycloak_id', $user['sub'])
            ->with('roles') // This will fetch roles from Spatie's roles table
            ->first();
        // Log the user in
        Auth::login($existingUser);
        $roles = $existingUser->roles;
        if ($existingUser->language) {

            session(['app_locale' => $existingUser->language]);
        }
        if ($roles->count() > 1) {
            // Redirect to role selection view with roles
            return redirect()->route('select.role');
        }
	
        if ($roles->count() == 1) {

            $role = $roles->first();


            $authUserPerms = AuthUserPerms::where('user_id', $existingUser->id)
                ->where('role_id', $role->id)
                ->latest('id')
                ->first();
		

            session([
                'active_role_id' => $role->id,
                'active_role_name' => $role->name,
                'user_role_levels' => $authUserPerms,
            ]);


        }
        // Add language in user session
        Session::put('role_selected', true);


        // Redirect to the dashboard
        return redirect()->route('dashboard');
    }


    /**
     * Get the access token from Keycloak.
     *
     * @param string $code
     * @return array
     */
    protected function getKeycloakAccessToken($code)
    {

        // Send a POST request to Keycloak to exchange the code for an access token
        $response = Http::asForm()->post(config('services.keycloak.base_url') . 'realms/' . config('services.keycloak.realm') . '/protocol/openid-connect/token', [
            'grant_type' => 'authorization_code',
            'client_id' => config('services.keycloak.client_id'),
            'code' => $code,
            'redirect_uri' => config('services.keycloak.redirect'),
        ]);

        // Return the response body as an array (contains access_token, refresh_token, etc.)
        return $response->json();
    }

    /**
     * Fetch user information from Keycloak using the access token.
     *
     * @param string $token
     * @return array
     */
    protected function getUserFromKeycloak()
    {
        $token = session('keycloak_access_token');

        // Check if the token exists in the session

        // Ensure the access token exists
        if (!isset($token)) {
            return response()->json(['error' => 'Access token missing'], 400);
        }
        // Send a GET request to Keycloak's userinfo endpoint to fetch user details
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token  // Use access_token from the response
        ])->get(config('services.keycloak.base_url') . 'realms/' . config('services.keycloak.realm') . '/protocol/openid-connect/userinfo');

        // Check for any errors in the response
        if ($response->failed()) {
            return response()->json(['error' => 'Failed to fetch user info'], 500);
        }

        // Return the response body as an array (contains user details like name, email, sub, etc.)
        return $response->json();
    }

    protected function refreshAccessToken()
    {
        $refreshToken = session('keycloak_refresh_token');

        if (!$refreshToken) {
            return response()->json(['error' => 'Refresh token not available'], 401);
        }

        $response = Http::asForm()->post(config('services.keycloak.base_url') . 'realms/' . config('services.keycloak.realm') . '/protocol/openid-connect/token', [
            'grant_type' => 'refresh_token',
            'client_id' => config('services.keycloak.client_id'),
            'client_secret' => config('services.keycloak.client_secret'),
            'refresh_token' => $refreshToken,
        ]);

        $newToken = $response->json();

        if (isset($newToken['access_token'])) {
            // Store the new access token and refresh token
            session(['keycloak_access_token' => $newToken['access_token']]);
            session(['keycloak_refresh_token' => $newToken['refresh_token']]);

            return $newToken['access_token'];
        }

        return response()->json(['error' => 'Unable to refresh token'], 500);
    }

    /**
     * Logout the user and redirect to Keycloak logout endpoint.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout()
    {
        // Log out from Laravel
        Auth::logout();

        // Clear session data
        session()->flush();

        // Build Keycloak logout URL
        $redirectUri = config('services.keycloak.logout'); // The page to redirect after logout
        $logoutUrl = config('services.keycloak.base_url') .
            'realms/' . config('services.keycloak.realm') .
            '/protocol/openid-connect/logout?post_logout_redirect_uri=' . urlencode($redirectUri);

        // Redirect the user to Keycloak's logout URL
        return redirect()->away($logoutUrl);
    }
}

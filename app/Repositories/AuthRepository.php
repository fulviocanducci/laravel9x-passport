<?php namespace App\Repositories;

use Illuminate\Http\Request;

class AuthRepository implements IAuthRepository
{
    public function login(Request $request, $scopes = "*")
    {
        $tokenRequest = Request::create('/oauth/token', 'POST', [
            'grant_type' => 'password',
            'client_id' => env('PASSPORT_PASSWORD_CLIENT_ID'),
            'client_secret' => env('PASSPORT_PASSWORD_CLIENT_SECRET'),
            'username' => $request->email,
            'password' => $request->password,
            'scope' => $scopes,
        ]);
        return app()->handle($tokenRequest);
    }
}
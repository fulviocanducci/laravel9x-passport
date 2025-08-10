<?php namespace App\Repositories;

use Illuminate\Http\Request;

interface IAuthRepository 
{
    public function login(Request $request, $scopes = "*");
}
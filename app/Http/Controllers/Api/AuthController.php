<?php namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AuthLoginRequest;
use App\Repositories\IAuthRepository;

class AuthController extends Controller
{
    private $authRepository;
    public function __construct(IAuthRepository $authRepository) 
    {
        $this->authRepository = $authRepository;
    }

    public function login(AuthLoginRequest $request)
    {       
        return $this->authRepository->login($request);
    }
}
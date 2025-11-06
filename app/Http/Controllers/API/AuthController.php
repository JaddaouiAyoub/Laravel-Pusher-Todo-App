<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\UserService;

class AuthController extends Controller
{
    protected $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    public function register(Request $request)
    {
        return $this->service->register($request->all());
    }

    public function login(Request $request)
    {
        $data = $request->only(['email', 'password']);
        return $this->service->login($data);
    }

    public function me()
    {
        return $this->service->me();
    }

    public function logout()
    {
        return $this->service->logout();
    }

    public function updateProfile(Request $request)
    {
        $userId = auth()->id();
        return $this->service->updateProfile($userId, $request->all());
    }
}

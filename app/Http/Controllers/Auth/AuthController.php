<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\AuthRegisterRequest;
use App\Http\Requests\AuthLoginRequest;
use App\Services\AuthService;
use App\DTOS\Auth\RegisterDTO;
use App\DTOS\Auth\LoginDTO;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct( protected AuthService $authService ) {}

    public function register(AuthRegisterRequest $request)
    {
        [$user, $token] = $this->authService->register(
            RegisterDTO::fromArray($request->validated())
        );

        return response()->json([
            'user' => new UserResource($user),
            'token' => $token,
        ], 201);
    }

    public function login(AuthLoginRequest $request)
    {
        try {
            [$user, $token] = $this->authService->login(
                LoginDTO::fromArray($request->validated())
            );
            return response()->json([
                'user' => new UserResource($user),
                'token' => $token,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 401);
        }
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request->user());

        return response()->json([
            'message' => 'Logged out'
        ]);
    }
}

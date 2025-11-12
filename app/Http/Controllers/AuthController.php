<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use PHPOpenSourceSaver\JWTAuth\JWTGuard;

class AuthController extends Controller
{
    public function register(RegisterRequest $req) {
        $data = $req->validated();
        $data['password'] = Hash::make($data['password']);
        $u = User::create($data);
        return response()->json($u->only('id','name','email','created_at'), 201);
    }

    public function login(LoginRequest $req) {
        /** @var JWTGuard $guard */
        $guard = auth('api');
        if (!$token = $guard->attempt($req->only('email','password'))) {
            return response()->json(['message'=>'Invalid credentials'], 401);
        }
        return $this->tokenResponse($token);
    }

    public function me() {
        return response()->json(auth('api')->user());
    }

    public function logout() {
        /** @var JWTGuard $guard */
        $guard = auth('api');
        $guard->logout();
        return response()->json(['message'=>'Logged out']);
    }

    public function refresh() {
        /** @var JWTGuard $guard */
        $guard = auth('api');
        return $this->tokenResponse($guard->refresh());
    }

    private function tokenResponse(string $token) {
        /** @var JWTGuard $guard */
        $guard = auth('api');
        return response()->json([
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => $guard->factory()->getTTL() * 60,
        ]);
    }
}
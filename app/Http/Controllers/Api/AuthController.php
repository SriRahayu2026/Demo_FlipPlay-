<?php

namespace App\Http\Controllers\Api;

use PHPOpenSourceSaver\JWTAuth\JWTGuard;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Models\User;

class AuthController extends Controller
{
    // Register: mendaftarkan pengguna baru
    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
        ]);

        return response()->json([
            'message' => 'User registered successfully',
            'user' => $user,
        ], 201);
    }

   public function login(LoginRequest $request)
{
    /** @var JWTGuard $guard */
    $guard = auth('api');

    $credentials = $request->only('email', 'password');

    $token = $guard->attempt($credentials);

    if (!$token) {
        return response()->json([
            'message' => 'Invalid email or password',
        ], 401);
    }

    return response()->json([
        'message' => 'Login successfully',
        'user' => $guard->user(),
        'token' => $token,
    ]);
}

    // Me: menampilkan data pengguna yang sedang login
    public function me()
    {
        return response()->json([
            'user' => auth('api')->user(),
        ], 200);
    }

   public function logout()
{
    /** @var JWTGuard $guard */
    $guard = auth('api');

    $guard->logout();

    return response()->json([
        'message' => 'Successfully logged out',
    ]);
}
}

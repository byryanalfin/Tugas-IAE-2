<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = auth()->guard('api')->attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized - Email atau Password Salah'], 401);
        }

        return response()->json([
            'meta' => ['code' => 200, 'message' => 'Login Berhasil'],
            'data' => ['token' => $token]
        ]);
    }
}

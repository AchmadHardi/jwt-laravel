<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //Register
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = auth()->login($user);

        return response()->json([
            'success' => true,
            'message' => "Register Berhasil",
            'token' => $token,
            'token_type' => "Bearer"
        ], 201);
    }

    //Login

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = auth()->attempt($credentials)) {
            return response()->json([
                'success' => false,
                'message' => "Email atau password salah",
            ], 401);
        }

        return response()->json([
            'success' => true,
            'message' => "Login Berhasil",
            'token' => $token,
            'token_type' => "Bearer",
            'expires_in' => auth()->factory()->getTTL() * 60
        ]);
    }

    //profile
    public function profile()
    {
        return response()->json([
            'success' => true,
            'data' => auth()->user()
        ]);
    }

    public function logout() {
        auth()->logout();

        return response()->json([
            'success' => true,
            'message' => "Logout Berhasil"
        ]);
    }


}

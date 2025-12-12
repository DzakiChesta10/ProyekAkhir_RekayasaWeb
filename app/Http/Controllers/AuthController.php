<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        //vaalidasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        //cari user by email
        $user = User::where('email', $request->email)->first();

        //cek password
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Login failed, invalid credentials'
            ], 401);
        }

        //generate token sanctum
        $token = $user->createToken('auth_token')->plainTextToken;

        //return token ke response
        return response()->json([
            'message' => 'Login success',
            'access_token' => $token,
            'token_type' => 'Bearer'
        ]);
    }

    public function logout(Request $request)
    {
        //haous token yang lagi dipake
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logout success']);
    }
}
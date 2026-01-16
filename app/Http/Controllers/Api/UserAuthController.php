<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserAuthController extends Controller
{
public function login(Request $request)
{
    $credentials = $request->validate([
        'nip'      => 'required|string',
        'password' => 'required',
    ]);

    if (Auth::attempt(['nip' => $request->nip, 'password' => $request->password])) {
        $user = Auth::user();
        // Buat token tanpa kedaluwarsa
        $token = $user->createToken('auth_token', ['*'], now()->addYears(10))->plainTextToken;
        
        return response()->json([
            'success' => true,
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'nip' => $user->nip,
                'name' => $user->name,
            ]
        ], 200);
    }

    return response()->json([
        'success' => false,
        'message' => 'NIP atau password salah.'
    ], 401);
}

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.'
        ]);
    }

    public function getUser(Request $request)
    {
        return response()->json([
            'success' => true,
            'user' => $request->user()
        ]);
    }
}
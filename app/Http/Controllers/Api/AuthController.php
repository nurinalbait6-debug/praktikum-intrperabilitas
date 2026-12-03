<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create($data); // password otomatis di-hash oleh casts()

        return response()->json(['user' => $user], 201);
    }

    public function login(Request $request)
    {
         $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'type' => ['nullable', 'in:read,full'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Credentials tidak valid.'],
            ]);
        }

        $abilities = ($data['type'] ?? 'full') === 'read'
            ? ['buku:read']
            : ['buku:read', 'buku:write'];

        return response()->json([
            'token' => $user->createToken('demo-api', $abilities)->plainTextToken,
            'abilities' => $abilities,
        ]);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out']);
    }

    public function logoutAll(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json(['message' => 'Semua token dihapus']);
    }
}
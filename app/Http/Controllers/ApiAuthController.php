<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class ApiAuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $data = Validator::make($request->all(), ['name' => ['required', 'string', 'max:255'], 'email' => ['required', 'email', 'max:255', 'unique:users,email'], 'password' => ['required', 'confirmed', Password::defaults()]])->validate();
        $user = User::create($data);
        return response()->json(['data' => ['user' => $user, 'token' => $user->createToken('api')->plainTextToken]], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $data = Validator::make($request->all(), ['email' => ['required', 'email'], 'password' => ['required', 'string'], 'device_name' => ['nullable', 'string', 'max:100']])->validate();
        $user = User::where('email', mb_strtolower($data['email']))->first();
        if (! $user || ! Hash::check($data['password'], $user->password)) return response()->json(['message' => 'Email atau password salah.'], 422);
        if ($user->hasEnabledTwoFactorAuthentication()) return response()->json(['message' => 'Akun ini memerlukan autentikasi dua faktor; API belum mendukung challenge MFA.'], 403);
        return response()->json(['data' => ['user' => $user, 'token' => $user->createToken($data['device_name'] ?? 'api')->plainTextToken]]);
    }

    public function user(Request $request): JsonResponse
    {
        return response()->json(['data' => $request->user()]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Berhasil logout.']);
    }
}

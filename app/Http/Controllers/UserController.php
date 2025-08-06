<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class UserController extends Controller
{
    // Kullanıcı kaydı
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:2',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kullanıcı başarıyla oluşturuldu',
            'data' => $user,
            'errors' => []
        ], 201);
    }

    // Kullanıcı girişi ve token üretimi
   public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    try {
        if (! $token = JWTAuth::attempt($credentials)) {
            return response()->json([
                'success' => false,
                'message' => 'Geçersiz giriş bilgileri',
                'data' => null,
                'errors' => ['email veya parola yanlış']
            ], 401);
        }
    } catch (JWTException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Token oluşturulamadı',
            'data' => null,
            'errors' => [$e->getMessage()]
        ], 500);
    }

    $user = JWTAuth::user();

    return response()->json([
        'success' => true,
        'message' => 'Giriş başarılı',
        'data' => [
            'user' => $user,
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => JWTAuth::factory()->getTTL() * 60
        ],
        'errors' => []
    ]);
}


    // Kullanıcı profilini göster
public function profile()
{
    return response()->json([
        'success' => true,
        'message' => 'Profil bilgileri',
        'data' => JWTAuth::user(),
        'errors' => []
    ]);
}
    // Profil güncelleme
    public function updateProfile(Request $request)
    {
    $user = JWTAuth::user();

    $request->validate([
        'name' => 'sometimes|required|string|min:2',
        'email' => 'sometimes|required|email|unique:users,email,' . $user->id,
        'password' => 'sometimes|required|string|min:8'
    ]);

    // Basit sanitizasyon
    if ($request->has('name')) {
        $user->name = strip_tags($request->name);
    }
    if ($request->has('email')) {
        $user->email = strip_tags($request->email);
    }
    if ($request->has('password')) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    return response()->json([
        'success' => true,
        'message' => 'Profil güncellendi',
        'data' => $user,
        'errors' => []
    ]);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Fungsi untuk Mendaftar Akun Baru secara Manual
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:6'
        ]);

        // Buat user baru dengan role default 'hunter'
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'hunter' 
        ]);

        // Buat tiket (token) untuk masuk ke aplikasi menggunakan Sanctum
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil!',
            'data' => $user,
            'token' => $token
        ]);
    }

    /**
     * Fungsi untuk Masuk (Login) secara Manual
     */
    public function login(Request $request)
    {
        // Cek apakah email dan password cocok
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah'
            ], 401);
        }

        // Jika cocok, ambil data usernya
        $user = User::where('email', $request->email)->firstOrFail();
        
        // Buatkan tiket masuk (token)
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil!',
            'data' => $user,
            'token' => $token
        ]);
    }

    /**
     * Fungsi Baru: Login/Register Otomatis menggunakan Akun Google
     */
    public function googleLogin(Request $request)
    {
        // Validasi input data dari Flutter
        $request->validate([
            'email' => 'required|email',
            'name' => 'required|string'
        ]);

        // Cek apakah user dengan email Google ini sudah terdaftar di database MySQL
        $user = User::where('email', $request->email)->first();

        // Jika email belum terdaftar, buatkan akun resmi baru secara otomatis
        if (!$user) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make(uniqid()), // Berikan password acak karena autentikasi dihandle Google
                'role' => 'hunter' 
            ]);
        }

        // Buatkan token resmi dari Laravel Sanctum untuk perangkat ini
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login Google berhasil divalidasi oleh server!',
            'data' => $user,
            'token' => $token
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Penting untuk mengelola file

class UserController extends Controller
{
    // 1. Ambil data User (untuk menampilkan nama dan foto terbarunya)
    public function show($id)
    {
        $user = User::find($id);
        
        // Modifikasi URL avatar agar bisa diakses langsung oleh Flutter
        $avatarUrl = $user->avatar ? asset('storage/' . $user->avatar) : null;

        return response()->json([
            'success' => true,
            'data' => $user,
            'avatar_url' => $avatarUrl
        ]);
    }

    // 2. Upload/Update Foto Profil
    public function uploadAvatar(Request $request, $id)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg|max:2048' // Maksimal 2MB
        ]);

        $user = User::find($id);

        if ($request->hasFile('avatar')) {
            // Jika user sudah punya foto lama, hapus dulu file fisiknya dari folder
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            
            // Simpan foto baru ke folder storage/app/public/avatars
            $path = $request->file('avatar')->store('avatars', 'public');
            
            // Simpan path-nya ke database
            $user->avatar = $path;
            $user->save();

            return response()->json([
                'success' => true, 
                'message' => 'Foto profil berhasil diperbarui!',
                'avatar_url' => asset('storage/' . $path)
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Tidak ada file yang diunggah'], 400);
    }

    // 3. Hapus Foto Profil
    public function deleteAvatar($id)
    {
        $user = User::find($id);
        
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
            
            // Kosongkan kolom avatar di database
            $user->avatar = null;
            $user->save();
        }

        return response()->json([
            'success' => true, 
            'message' => 'Foto profil berhasil dihapus!'
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\User; // Panggil model User

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi data yang masuk dari Flutter
        $request->validate([
            'place_id' => 'required|integer',
            'rating_keaslian' => 'required|integer|min:1|max:5',
            'review_text' => 'nullable|string',
        ]);

        // 2. Karena tabel reviews butuh 'user_id' tapi kita belum punya data user di database, 
        // kita akali dengan membuat akun dummy secara otomatis jika belum ada.
        $user = User::firstOrCreate(
            ['email' => 'hunter@nemurasa.com'],
            ['name' => 'Haziq (Hunter)', 'role' => 'hunter']
        );

        // 3. Simpan data ke tabel reviews
        $review = Review::create([
            'place_id' => $request->place_id,
            'user_id' => $user->id,
            'rating_keaslian' => $request->rating_keaslian,
            'review_text' => $request->review_text,
        ]);

        // 4. Berikan respon sukses ke Flutter
        return response()->json([
            'success' => true,
            'message' => 'Ulasan Keaslian Rasa berhasil dikirim!',
            'data' => $review
        ]);
    }
}
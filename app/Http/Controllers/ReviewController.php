<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
// use App\Models\User; // Sudah tidak butuh User dummy lagi

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi data yang masuk dari Flutter
        $request->validate([
            'place_id' => 'required|integer',
            'user_id' => 'required|integer', // Pastikan Laravel mau menerima user_id
            'rating_keaslian' => 'required|integer|min:1|max:5',
            'review_text' => 'nullable|string',
        ]);

        // 2. Simpan data ke tabel reviews menggunakan identitas ASLI dari Flutter
        $review = Review::create([
            'place_id' => $request->place_id,
            'user_id' => $request->user_id, // Pakai user_id yang dikirim dari HP
            'rating_keaslian' => $request->rating_keaslian,
            'review_text' => $request->review_text,
        ]);

        // 3. Berikan respon sukses ke Flutter
        return response()->json([
            'success' => true,
            'message' => 'Ulasan Keaslian Rasa berhasil dikirim!',
            'data' => $review
        ], 201);
    }

    // Mengambil Riwayat Ulasan berdasarkan ID User
    public function indexUser($user_id)
    {
        $reviews = Review::with('place')
                    ->where('user_id', $user_id)
                    ->orderBy('created_at', 'desc')
                    ->get();

        return response()->json([
            'success' => true,
            'data' => $reviews
        ]);
    }

    // Fungsi Update (Edit Ulasan)
    public function update(Request $request, $id)
    {
        $review = Review::find($id);

        if (!$review) {
            return response()->json(['success' => false, 'message' => 'Ulasan tidak ditemukan'], 404);
        }

        $review->update([
            'rating_keaslian' => $request->rating_keaslian ?? $review->rating_keaslian,
            'review_text' => $request->review_text ?? $review->review_text,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ulasan berhasil diperbarui!',
            'data' => $review
        ]);
    }

    // Fungsi Delete (Hapus Ulasan)
    public function destroy($id)
    {
        $review = Review::find($id);

        if (!$review) {
            return response()->json(['success' => false, 'message' => 'Ulasan tidak ditemukan'], 404);
        }

        $review->delete();

        return response()->json([
            'success' => true,
            'message' => 'Ulasan berhasil dihapus!'
        ]);
    }
}
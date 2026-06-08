<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'place_id' => 'required|integer',
            'user_id' => 'required|integer', 
            'rating_keaslian' => 'required|integer|min:1|max:5',
            'review_text' => 'nullable|string',
        ]);

        $review = Review::create([
            'place_id' => $request->place_id,
            'user_id' => $request->user_id, 
            'rating_keaslian' => $request->rating_keaslian,
            'review_text' => $request->review_text,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ulasan Keaslian Rasa berhasil dikirim!',
            'data' => $review
        ], 201);
    }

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

    public function update(Request $request, $id)
    {
        // --- TAMBAHAN REVISI: Keamanan Validasi ---
        $request->validate([
            'rating_keaslian' => 'nullable|integer|min:1|max:5',
            'review_text' => 'nullable|string',
        ]);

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
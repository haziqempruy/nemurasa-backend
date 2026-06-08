<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Place; // Panggil model Place

class PlaceController extends Controller
{
    // Fungsi untuk mengambil semua data tempat kuliner (Read)
// CONTOH DI DALAM PlaceController.php
// CONTOH DI DALAM PlaceController.php
public function index()
{
    // KUNCI JAWABANNYA ADA DI ->with(['reviews', 'reviews.user'])
    // Ini memaksa Laravel untuk mengikutkan data ulasan dan nama user yang membuatnya
    $places = Place::with(['reviews', 'reviews.user'])->get();

    return response()->json([
        'success' => true,
        'data' => $places
    ]);
}
}
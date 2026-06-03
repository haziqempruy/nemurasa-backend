<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Place; // Panggil model Place

class PlaceController extends Controller
{
    // Fungsi untuk mengambil semua data tempat kuliner (Read)
    public function index()
    {
        // Ambil semua data dari tabel places
        $places = Place::all();

        // Kembalikan dalam format JSON agar bisa dibaca oleh Flutter
        return response()->json([
            'success' => true,
            'message' => 'Daftar Kuliner NemuRasa Berhasil Diambil',
            'data'    => $places
        ]);
    }
}
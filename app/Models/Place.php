<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Place extends Model
{
    use HasFactory;

    // Mengizinkan semua kolom untuk diisi secara massal (Mass Assignment)
    protected $guarded = []; 

    // --- FUNGSI INI YANG SEBELUMNYA HILANG ---
    // Fungsi ini memberitahu Laravel bahwa satu tempat kuliner punya banyak ulasan
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
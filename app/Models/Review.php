<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    // PASTIKAN user_id ADA DI DALAM KURUNG SIKU INI!
    protected $fillable = [
        'place_id', 
        'user_id', // <--- INI BIANG KEROKNYA KALAU KELUPAAN
        'rating_keaslian', 
        'review_text'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function place()
    {
        return $this->belongsTo(Place::class);
    }
}
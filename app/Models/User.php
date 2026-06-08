<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar', 
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    protected $appends = ['avatar_url'];

    public function getAvatarUrlAttribute()
    {
        if ($this->avatar) {
            // 1. Bersihkan path jika ada teks 'avatars/avatars/' yang terulang
            $cleanPath = str_replace('avatars/avatars/', 'avatars/', $this->avatar);
            
            // 2. Rakit URL langsung dengan IP (tanpa fungsi asset() agar tidak bentrok)
            return 'http://192.168.0.70:8000/storage/' . $cleanPath; 
        }
        
        return null;
    }
}
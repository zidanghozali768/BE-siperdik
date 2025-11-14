<?php

namespace App\Models;

// ✅ IMPORT YANG BENAR - Perhatikan penulisan lengkapnya
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    
    const ROLE_USER = 'user';
    const ROLE_ADMIN = 'admin';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    
    // Relationship
    public function verifications()
    {
        return $this->hasMany(UserVerification::class);
    }
    
    public function ppids()
    {
        return $this->hasMany(PPID::class);
    }
    
    public function isEmailVerified()
    {
        return !is_null($this->email_verified_at);
    }
    
    public function isAdmin()
    {
        return $this->role === self::ROLE_ADMIN;
    }
    
    public function isUser()
    {
        return $this->role === self::ROLE_USER;
    }
}

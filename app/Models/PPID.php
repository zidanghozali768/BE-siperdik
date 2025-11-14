<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PPID extends Model
{
    use HasFactory;

    protected $table = 'ppid';

    protected $fillable = [
        'user_id',
        'nama',
        'divisi',
        'kategori_informasi',
        'jenis_informasi',
        'file_pdf',
        'file_word',
        'thumnail',
        'status',
    ];

    protected $casts = [
        'jenis_informasi' => 'array',
    ];
    
    const STATUS_MENUNGGU = 'menunggu';
    const STATUS_TERKIRIM = 'terkirim';
    
    // ✅ HANYA SATU method user() saja!
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
    
    // ❌ HAPUS duplicate method user() yang kedua!
}

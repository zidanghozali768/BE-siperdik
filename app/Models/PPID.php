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
    ];

    protected $casts = [
        'jenis_informasi' => 'array',
    ];
}

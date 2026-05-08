<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TentangSekolah extends Model
{
    protected $table = 'tentang_sekolah';
    protected $fillable = [
        'nama_sekolah',
        'tentang_sekolah',
        'logo_sekolah',
        'email',
        'telepon',
        'alamat',
    ];
}

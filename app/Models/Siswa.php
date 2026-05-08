<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $fillable = [
        'nama_siswa',
        'nisn',
        'jenis_kelamin',
        'alamat',
        'foto_siswa',
        'instagram',
        'quotes',
    ];

    public function jurusan(): BelongsToMany
    {
        return $this->belongsToMany(Jurusan::class, 'jurusan_siswa', 'siswa_id', 'jurusan_id');
    }
}

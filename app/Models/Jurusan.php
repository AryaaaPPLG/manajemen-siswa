<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jurusan extends Model
{
    protected $table = 'jurusan';
    protected $fillable = [
        'nama_jurusan',
        'logo_jurusan',
        'tentang_jurusan',
        'kelas',
    ];

    public function siswa(): BelongsToMany
    {
        return $this->belongsToMany(Siswa::class, 'jurusan_siswa', 'jurusan_id', 'siswa_id');
    }

    public function guru(): BelongsToMany
    {
        return $this->belongsToMany(Guru::class, 'jurusan_guru', 'jurusan_id', 'guru_id');
    }

    public function artikel(): HasMany
    {
        return $this->hasMany(Artikel::class, 'jurusan_id');
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jabatan;
use App\Models\TentangSekolah;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Jurusan;
use App\Models\Artikel;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Profil Sekolah
        TentangSekolah::create([
            'nama_sekolah'    => 'SMK Negeri 1 Contoh',
            'tentang_sekolah' => 'SMK Negeri 1 Contoh adalah sekolah menengah kejuruan unggulan yang berdiri sejak tahun 1990. Kami berkomitmen untuk mencetak generasi muda yang terampil, berkarakter, dan berdaya saing tinggi di era global.',
            'email'           => 'smkn1@sekolah.sch.id',
            'telepon'         => '021-1234567',
            'alamat'          => 'Jl. Pendidikan No. 1, Jakarta Pusat, DKI Jakarta 10110',
        ]);

        // Jabatan
        $jabatan = [
            'Kepala Sekolah',
            'Wakil Kepala Sekolah',
            'Guru Tetap',
            'Guru Honorer',
            'Wali Kelas',
            'Ketua Jurusan',
        ];
        $jabatanIds = [];
        foreach ($jabatan as $nama) {
            $jabatanIds[] = Jabatan::create(['nama_jabatan' => $nama])->id;
        }

        // Siswa
        $siswaData = [
            ['nama_siswa' => 'Ahmad Fauzi',       'nisn' => '0012345678', 'jenis_kelamin' => 'Laki-laki',  'alamat' => 'Jl. Merdeka No. 5, Jakarta'],
            ['nama_siswa' => 'Siti Rahayu',        'nisn' => '0012345679', 'jenis_kelamin' => 'Perempuan',  'alamat' => 'Jl. Kebun Raya No. 12, Bogor', 'instagram' => '@sitirahayu', 'quotes' => 'Belajar tanpa henti'],
            ['nama_siswa' => 'Budi Santoso',       'nisn' => '0012345680', 'jenis_kelamin' => 'Laki-laki',  'alamat' => 'Jl. Gatot Subroto No. 8, Jakarta'],
            ['nama_siswa' => 'Dewi Kusuma',        'nisn' => '0012345681', 'jenis_kelamin' => 'Perempuan',  'alamat' => 'Jl. Pahlawan No. 3, Bekasi', 'instagram' => '@dewikusuma'],
            ['nama_siswa' => 'Reza Pratama',       'nisn' => '0012345682', 'jenis_kelamin' => 'Laki-laki',  'alamat' => 'Jl. Diponegoro No. 20, Tangerang', 'quotes' => 'Semangat meraih impian'],
            ['nama_siswa' => 'Farah Nabilah',      'nisn' => '0012345683', 'jenis_kelamin' => 'Perempuan',  'alamat' => 'Jl. Ahmad Yani No. 15, Jakarta'],
        ];
        $siswaIds = [];
        foreach ($siswaData as $data) {
            $siswaIds[] = Siswa::create($data)->id;
        }

        // Guru
        $guruData = [
            ['nama_guru' => 'Drs. Suprapto, M.Pd',    'nip' => '197001011990031001', 'jenis_kelamin' => 'Laki-laki',  'alamat' => 'Jl. Cendana No. 5', 'jabatan_id' => $jabatanIds[0], 'mapel' => null],
            ['nama_guru' => 'Hj. Srikandi, S.Pd',     'nip' => '197205151995032002', 'jenis_kelamin' => 'Perempuan',  'alamat' => 'Jl. Melati No. 10', 'jabatan_id' => $jabatanIds[1], 'mapel' => 'Matematika'],
            ['nama_guru' => 'Bambang Wijaya, S.Kom',  'nip' => '198003202005011003', 'jenis_kelamin' => 'Laki-laki',  'alamat' => 'Jl. Anggrek No. 3', 'jabatan_id' => $jabatanIds[5], 'mapel' => 'Teknik Komputer', 'instagram' => '@bambangwijaya'],
            ['nama_guru' => 'Rina Hasanah, S.E',      'nip' => '198507152010032004', 'jenis_kelamin' => 'Perempuan',  'alamat' => 'Jl. Mawar No. 7',  'jabatan_id' => $jabatanIds[4], 'mapel' => 'Akuntansi'],
        ];
        $guruIds = [];
        foreach ($guruData as $data) {
            $guruIds[] = Guru::create($data)->id;
        }

        // Jurusan
        $jurusan1 = Jurusan::create([
            'nama_jurusan'    => 'Teknik Komputer & Jaringan',
            'tentang_jurusan' => 'Jurusan TKJ mempersiapkan siswa dalam bidang teknologi komputer, jaringan, dan sistem informasi. Lulusan siap berkarir sebagai teknisi, programmer, atau network administrator.',
            'kelas'           => '11',
        ]);
        $jurusan1->siswa()->attach([$siswaIds[0], $siswaIds[2], $siswaIds[4]]);
        $jurusan1->guru()->attach([$guruIds[2]]);

        $jurusan2 = Jurusan::create([
            'nama_jurusan'    => 'Akuntansi & Keuangan Lembaga',
            'tentang_jurusan' => 'Jurusan Akuntansi membekali siswa dengan keahlian pembukuan, laporan keuangan, dan perpajakan sesuai standar nasional dan internasional.',
            'kelas'           => '12',
        ]);
        $jurusan2->siswa()->attach([$siswaIds[1], $siswaIds[3], $siswaIds[5]]);
        $jurusan2->guru()->attach([$guruIds[3]]);

        // Artikel
        Artikel::create([
            'judul_artikel' => 'Selamat Datang di Tahun Ajaran Baru 2025/2026',
            'jurusan_id'    => null,
            'isi_artikel'   => "Tahun ajaran baru telah tiba! SMK Negeri 1 Contoh menyambut seluruh siswa baru dan lama dengan penuh semangat.\n\nBerbagai program unggulan telah disiapkan untuk meningkatkan kualitas pembelajaran. Mari bersama membangun generasi yang berkarakter dan berprestasi.\n\nSelamat belajar dan semangat meraih cita-cita!",
        ]);
        Artikel::create([
            'judul_artikel' => 'Prestasi Gemilang Siswa TKJ di Lomba Nasional',
            'jurusan_id'    => $jurusan1->id,
            'isi_artikel'   => "Siswa jurusan Teknik Komputer dan Jaringan (TKJ) berhasil meraih juara 1 dalam Lomba Kompetensi Siswa (LKS) tingkat nasional.\n\nAhmad Fauzi berhasil menunjukkan kemampuan terbaiknya dalam bidang networking dan berhasil mengalahkan peserta dari 34 provinsi.\n\nPrestasi ini membuktikan kualitas pendidikan di SMK Negeri 1 Contoh.",
        ]);
    }
}

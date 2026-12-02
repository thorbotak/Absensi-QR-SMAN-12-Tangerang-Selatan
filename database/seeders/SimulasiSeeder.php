<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Data dummy untuk simulasi alur absensi QR.
 *
 * Jalankan:  php artisan db:seed --class=SimulasiSeeder
 *
 * - Hanya menambah data milik akun simulasi (email @guru.test / @siswa.test).
 * - Aman dijalankan ulang: data simulasi lama dihapus dulu, lalu dibuat lagi
 *   dengan jadwal kelas pada HARI INI (agar muncul di Home guru & siswa).
 * - Tidak menyentuh akun bawaan (admin/guru/siswa@gmail.com) maupun datanya.
 * - Semua password: 12345
 */
class SimulasiSeeder extends Seeder
{
    private array $guru = [
        ['name' => 'Sari Wulandari', 'email' => 'sari@guru.test', 'nomor' => '198705122010012001'],
        ['name' => 'Budi Santoso',   'email' => 'budi@guru.test', 'nomor' => '199003082015031002'],
    ];

    private array $siswa = [
        ['name' => 'Andi Pratama',    'email' => 'andi@siswa.test',  'nomor' => '0081234501'],
        ['name' => 'Bunga Lestari',   'email' => 'bunga@siswa.test', 'nomor' => '0081234502'],
        ['name' => 'Citra Maharani',  'email' => 'citra@siswa.test', 'nomor' => '0081234503'],
        ['name' => 'Dimas Saputra',   'email' => 'dimas@siswa.test', 'nomor' => '0081234504'],
        ['name' => 'Eka Ramadhani',   'email' => 'eka@siswa.test',   'nomor' => '0081234505'],
        ['name' => 'Fajar Nugroho',   'email' => 'fajar@siswa.test', 'nomor' => '0081234506'],
    ];

    public function run(): void
    {
        // Aplikasi memakai UTC + 7 jam sebagai waktu lokal (WIB); ikuti konvensi yang sama.
        $sekarang = Carbon::now()->addHours(7);
        $namaHari = [1 => 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $hariIni = $namaHari[$sekarang->format('N')];
        $hariLain = $hariIni === 'Senin' ? 'Selasa' : 'Senin';
        $tahunAjaran = $sekarang->month > 6
            ? $sekarang->year . '/' . ($sekarang->year + 1)
            : ($sekarang->year - 1) . '/' . $sekarang->year;

        $this->hapusDataSimulasiLama();
        // Kembalikan penomoran ID kelas ke (ID terbesar + 1) agar ID kelas simulasi tetap kecil.
        // Catatan: pencocokan siswa per kelas di aplikasi masih memakai LIKE '%id%', sehingga
        // ID 1 akan ikut cocok dengan 11, 12, dst. Ini mencegah bentrok itu selama simulasi.
        DB::statement('ALTER TABLE kelas AUTO_INCREMENT = 1');

        DB::transaction(function () use ($sekarang, $hariIni, $hariLain, $tahunAjaran) {

            // 1. Akun guru & siswa
            foreach ($this->guru as $g) {
                User::create($g + ['role' => 'guru', 'password' => bcrypt('12345')]);
            }
            $siswa = collect($this->siswa)->map(fn ($s) => User::create($s + ['role' => 'siswa', 'password' => bcrypt('12345')]));

            // 2. Kelas (3 kelas hari ini untuk XI IPA 1, 1 kelas di hari lain)
            $buatKelas = fn ($ruang, $pelajaran, $hari, $waktu, $guru) => DB::table('kelas')->insertGetId([
                'ruang' => $ruang, 'pelajaran' => $pelajaran, 'hari' => $hari, 'waktu' => $waktu,
                'guru' => $guru, 'tahun_ajaran' => $tahunAjaran, 'code_absen' => null, 'waktu_absen' => null,
                'created_at' => $sekarang, 'updated_at' => $sekarang,
            ]);
            $mtk    = $buatKelas('XI IPA 1', 'Matematika',  $hariIni,  '07:00', 'Sari Wulandari');
            $fisika = $buatKelas('XI IPA 1', 'Fisika',      $hariIni,  '09:30', 'Sari Wulandari');
            $info   = $buatKelas('XI IPA 1', 'Informatika', $hariIni,  '10:30', 'Budi Santoso');
            $buatKelas('XI IPA 2', 'Matematika', $hariLain, '07:00', 'Sari Wulandari');

            // 3. Semua siswa simulasi bergabung ke 3 kelas XI IPA 1
            //    (format sama seperti saat siswa bergabung lewat form: "id,id,id,")
            foreach ($siswa as $s) {
                DB::table('kelasSiswa')->insert([
                    'id_siswa' => $s->id, 'nama' => $s->name, 'kelas' => "$mtk,$fisika,$info,",
                    'created_at' => $sekarang, 'updated_at' => $sekarang,
                ]);
            }

            // 4. Riwayat 2 pertemuan Matematika sebelumnya (7 & 14 hari lalu)
            $pola = [
                ['Hadir', 'Hadir', 'Sakit', 'Hadir', 'Alfa',  'Hadir'],
                ['Hadir', 'Izin',  'Hadir', 'Hadir', 'Hadir', 'Alfa'],
            ];
            foreach ([14, 7] as $i => $hariLalu) {
                $tgl = $sekarang->copy()->subDays($hariLalu);
                DB::table('waktuAbsen')->insert(['id_kelas' => $mtk, 'waktu' => $tgl->copy()->startOfDay()]);
                foreach ($siswa as $n => $s) {
                    DB::table('absensi')->insert([
                        'id_siswa' => $s->id, 'nama' => $s->name, 'id_kelas' => $mtk,
                        'waktu' => $tgl->copy()->setTime(7, 5 + $n), 'status' => $pola[$i][$n],
                    ]);
                }
            }

            // 5. Agenda kelas untuk pertemuan sebelumnya
            foreach ([14 => 'Bab 1: Limit Fungsi', 7 => 'Bab 2: Turunan Fungsi'] as $hariLalu => $bahasan) {
                $tgl = $sekarang->copy()->subDays($hariLalu)->toDateString();
                DB::table('agenda')->insert([
                    ['tanggal' => $tgl, 'tahun_ajaran' => $tahunAjaran, 'kelas' => 'XI IPA 1', 'guru' => 'Sari Wulandari',
                     'jam' => '1-2', 'pelajaran' => 'Matematika', 'bahasan' => $bahasan, 'tugas' => 'Latihan soal halaman 20', 'kehadiran' => 'hadir'],
                    ['tanggal' => $tgl, 'tahun_ajaran' => $tahunAjaran, 'kelas' => 'XI IPA 1', 'guru' => 'Budi Santoso',
                     'jam' => '4-5', 'pelajaran' => 'Informatika', 'bahasan' => 'Algoritma dan Pemrograman', 'tugas' => 'Membuat flowchart',
                     'kehadiran' => $hariLalu === 7 ? 'tidak hadir' : 'hadir'],
                ]);
            }

            $this->command?->info("Data simulasi dibuat. Hari ini: $hariIni. Kelas hari ini: ID $mtk (Matematika), $fisika (Fisika), $info (Informatika).");
        });
    }

    /** Hapus hanya data milik akun simulasi agar seeder bisa dijalankan ulang. */
    private function hapusDataSimulasiLama(): void
    {
        $namaGuru = array_column($this->guru, 'name');
        $emails = array_merge(array_column($this->guru, 'email'), array_column($this->siswa, 'email'));

        $idKelas = DB::table('kelas')->whereIn('guru', $namaGuru)->pluck('id');
        $idSiswa = DB::table('users')->whereIn('email', array_column($this->siswa, 'email'))->pluck('id');

        DB::table('absensi')->whereIn('id_kelas', $idKelas)->orWhereIn('id_siswa', $idSiswa)->delete();
        DB::table('waktuAbsen')->whereIn('id_kelas', $idKelas)->delete();
        DB::table('kelasSiswa')->whereIn('id_siswa', $idSiswa)->delete();
        DB::table('kelas')->whereIn('id', $idKelas)->delete();
        DB::table('agenda')->whereIn('guru', $namaGuru)->delete();
        DB::table('users')->whereIn('email', $emails)->delete();
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SiswaDummySeeder extends Seeder
{
    /**
     * Seed 2 dummy students per class (22 total) for testing purposes only.
     */
    public function run(): void
    {
        $now = now();
        $classes = DB::table('classes')->orderBy('sort_order')->get();

        foreach ($classes as $kelas) {
            $shortClass = str_replace('XII ', '', $kelas->nama);

            for ($i = 1; $i <= 2; $i++) {
                $nama = "Siswa Contoh {$i} {$shortClass}";
                $slug = Str::slug($nama);

                DB::table('students')->updateOrInsert(
                    ['slug' => $slug],
                    [
                        'kelas_id' => $kelas->id,
                        'nama_lengkap' => $nama,
                        'foto' => null,
                        'instagram' => null,
                        'motto' => 'Motto contoh — hapus sebelum import asli',
                        'izin_tampil' => true,
                        'sort_order' => $i,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }
    }
}


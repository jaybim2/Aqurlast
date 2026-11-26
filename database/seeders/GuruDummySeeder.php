<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GuruDummySeeder extends Seeder
{
    /**
     * Seed 3 clearly labeled dummy teachers/staff for T09 testing.
     */
    public function run(): void
    {
        $now = now();

        $teachers = [
            [
                'nama' => 'Guru Contoh 1',
                'slug' => 'guru-contoh-1',
                'peran' => 'Guru',
                'mapel' => 'Contoh Mapel',
                'foto' => null,
                'pesan' => 'Contoh pesan guru.',
                'sort_order' => 1,
                'is_visible' => true,
            ],
            [
                'nama' => 'Guru Contoh 2',
                'slug' => 'guru-contoh-2',
                'peran' => 'Wali Kelas',
                'mapel' => 'Contoh Mapel',
                'foto' => null,
                'pesan' => 'Contoh pesan wali kelas.',
                'sort_order' => 2,
                'is_visible' => true,
            ],
            [
                'nama' => 'Staff Contoh 1',
                'slug' => 'staff-contoh-1',
                'peran' => 'TU',
                'mapel' => null,
                'foto' => null,
                'pesan' => null,
                'sort_order' => 3,
                'is_visible' => true,
            ],
        ];

        foreach ($teachers as $teacher) {
            DB::table('teachers')->updateOrInsert(
                ['slug' => $teacher['slug']],
                array_merge($teacher, [
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );
        }
    }
}


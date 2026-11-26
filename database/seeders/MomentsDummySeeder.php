<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MomentsDummySeeder extends Seeder
{
    /**
     * Seed 3 clearly labeled dummy timeline moments for T08 testing.
     */
    public function run(): void
    {
        $now = now();

        $moments = [
            [
                'tahun' => 2021,
                'judul' => 'Contoh: Awal Masuk SMA',
                'deskripsi' => 'Contoh: awal perjalanan angkatan di SMA Negeri 1 Ciawigebang.',
                'foto' => null,
                'sort_order' => 1,
            ],
            [
                'tahun' => 2022,
                'judul' => 'Contoh: Tahun Kedua',
                'deskripsi' => 'Contoh: kegiatan dan kenangan tahun kedua.',
                'foto' => null,
                'sort_order' => 2,
            ],
            [
                'tahun' => 2024,
                'judul' => 'Contoh: Kelulusan',
                'deskripsi' => 'Contoh: pelepasan angkatan Aqurlast 24.',
                'foto' => null,
                'sort_order' => 3,
            ],
        ];

        foreach ($moments as $moment) {
            DB::table('moments')->updateOrInsert(
                [
                    'tahun' => $moment['tahun'],
                    'sort_order' => $moment['sort_order'],
                ],
                array_merge($moment, [
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );
        }
    }
}


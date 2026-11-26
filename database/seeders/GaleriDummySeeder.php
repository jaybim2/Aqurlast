<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GaleriDummySeeder extends Seeder
{
    /**
     * Seed 1 clearly labeled dummy gallery and 6 placeholder photos for T10 testing.
     */
    public function run(): void
    {
        $now = now();

        DB::table('galleries')->updateOrInsert(
            ['slug' => 'galeri-contoh-kelas'],
            [
                'judul' => 'Galeri Contoh Kelas',
                'kategori' => 'kelas',
                'deskripsi' => 'Contoh galeri untuk testing.',
                'cover' => null,
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        $galleryId = DB::table('galleries')
            ->where('slug', 'galeri-contoh-kelas')
            ->value('id');

        for ($i = 1; $i <= 6; $i++) {
            DB::table('photos')->updateOrInsert(
                [
                    'gallery_id' => $galleryId,
                    'sort_order' => $i,
                ],
                [
                    'path' => '',
                    'caption' => "Foto contoh {$i}",
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}


<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VideoSeeder extends Seeder
{
    /**
     * Seed the 2 Memorial video entries (youtube_id left blank until copied from Google Sites).
     */
    public function run(): void
    {
        $now = now();

        $videos = [
            [
                'judul' => 'Video Memorial 1',
                'youtube_id' => '',
                'deskripsi' => null,
                'sort_order' => 1,
            ],
            [
                'judul' => 'Video Memorial 2',
                'youtube_id' => '',
                'deskripsi' => null,
                'sort_order' => 2,
            ],
        ];

        foreach ($videos as $video) {
            DB::table('videos')->updateOrInsert(
                ['sort_order' => $video['sort_order']],
                array_merge($video, [
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );
        }
    }
}


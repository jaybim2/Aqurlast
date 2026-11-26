<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BerandaController extends Controller
{
    /**
     * Display the public memorial homepage with live database counts and previews.
     */
    public function index(): View
    {
        $jumlahKelas = Kelas::where('is_visible', true)->count();
        $jumlahSiswa = Student::count();
        $jumlahEkskul = 24;

        $previewSiswa = Student::with('kelas')
            ->where('izin_tampil', true)
            ->orderBy('id')
            ->take(6)
            ->get();

        $previewFoto = DB::table('photos')
            ->select('path', 'caption')
            ->orderBy('sort_order')
            ->limit(4)
            ->get();

        if ($previewFoto->isEmpty()) {
            $previewFoto = Kelas::whereNotNull('foto_kelas')
                ->orderBy('sort_order')
                ->limit(4)
                ->get()
                ->map(fn (Kelas $kelas): object => (object) [
                    'path' => $kelas->foto_kelas,
                    'caption' => $kelas->nama,
                ]);
        }

        return view('beranda', [
            'jumlahKelas' => $jumlahKelas,
            'jumlahSiswa' => $jumlahSiswa,
            'jumlahEkskul' => $jumlahEkskul,
            'previewSiswa' => $previewSiswa,
            'previewFoto' => $previewFoto,
        ]);
    }

    /**
     * Display the About page with school info, credits, and archive link.
     */
    public function tentang(): View
    {
        return view('tentang');
    }
}


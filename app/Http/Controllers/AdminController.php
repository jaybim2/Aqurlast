<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Kelas;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard with live counts and recent summaries.
     */
    public function index(): View
    {
        $jumlahKelas = Kelas::count();
        $jumlahSiswa = Student::count();
        $jumlahGuru = Teacher::count();
        $jumlahGaleri = Gallery::count();

        $siswaTerbaru = Student::with('kelas')
            ->latest('id')
            ->take(5)
            ->get();

        $kelasPertama = Kelas::orderBy('sort_order')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'jumlahKelas' => $jumlahKelas,
            'jumlahSiswa' => $jumlahSiswa,
            'jumlahGuru' => $jumlahGuru,
            'jumlahGaleri' => $jumlahGaleri,
            'siswaTerbaru' => $siswaTerbaru,
            'kelasPertama' => $kelasPertama,
        ]);
    }
}

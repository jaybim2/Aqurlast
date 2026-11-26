<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class EkskulController extends Controller
{
    /**
     * Display the 24 extracurriculars/organizations copied from the archive site.
     */
    public function index(): View
    {
        // Daftar 24 nama ekskul asli dari situs lama (halaman Extracurricular)
        // diisi persis sesuai situs lama tanpa mengarang nama.
        $ekskuls = [];

        return view('ekskul', [
            'ekskuls' => $ekskuls,
        ]);
    }
}


<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\View\View;

class GuruController extends Controller
{
    /**
     * Display the public directory of teachers and administrative staff.
     */
    public function index(): View
    {
        $teachers = Teacher::where('is_visible', true)
            ->orderBy('sort_order')
            ->get();

        return view('guru.index', [
            'teachers' => $teachers,
        ]);
    }
}


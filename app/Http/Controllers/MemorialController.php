<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\View\View;

class MemorialController extends Controller
{
    /**
     * Display the Memorial page with cohort videos and story.
     */
    public function index(): View
    {
        $videos = Video::orderBy('sort_order')->get();

        return view('memorial', [
            'videos' => $videos,
        ]);
    }
}


<?php

namespace App\Http\Controllers;

use App\Models\Moment;
use Illuminate\View\View;

class SejarahController extends Controller
{
    /**
     * Display the cohort history timeline and anthem section.
     */
    public function index(): View
    {
        $moments = Moment::orderBy('tahun')
            ->orderBy('sort_order')
            ->get();

        return view('sejarah', [
            'moments' => $moments,
        ]);
    }
}


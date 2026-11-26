<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GaleriController extends Controller
{
    /**
     * Display the gallery directory with optional category filtering.
     */
    public function index(Request $request): View
    {
        $categories = [
            'kelas' => 'Kelas',
            'ekskul' => 'Ekskul',
            'sekolah' => 'Sekolah',
            'momen' => 'Momen',
        ];

        $kategori = trim((string) $request->query('kategori', ''));

        $query = Gallery::withCount('photos')->orderBy('sort_order');

        if ($kategori !== '') {
            $query->where('kategori', $kategori);
        }

        $galleries = $query->get();

        return view('galeri.index', [
            'galleries' => $galleries,
            'categories' => $categories,
            'kategori' => $kategori,
        ]);
    }

    /**
     * Display a single gallery and its photos, or 404 if not found.
     */
    public function show(string $slug): View
    {
        $gallery = Gallery::with(['photos' => fn ($q) => $q->orderBy('sort_order')])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('galeri.show', [
            'gallery' => $gallery,
        ]);
    }
}


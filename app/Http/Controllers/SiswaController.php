<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiswaController extends Controller
{
    /**
     * Display the public list of classes (11 classes).
     */
    public function angkatan(): View
    {
        $classes = Kelas::where('is_visible', true)
            ->withCount(['students' => fn ($query) => $query->where('izin_tampil', true)])
            ->orderBy('sort_order')
            ->get();

        return view('kelas.index', [
            'classes' => $classes,
        ]);
    }

    /**
     * Display searchable, filterable, paginated list of students.
     */
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));
        $kelasSlug = trim((string) $request->query('kelas', ''));

        $classes = Kelas::where('is_visible', true)
            ->orderBy('sort_order')
            ->get();

        $query = Student::with('kelas')
            ->where('izin_tampil', true)
            ->whereHas('kelas', fn ($q) => $q->where('is_visible', true));

        if ($cari !== '') {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], mb_strtolower($cari));
            $query->whereRaw('LOWER(nama_lengkap) LIKE ?', ['%' . $escaped . '%']);
        }

        if ($kelasSlug !== '') {
            $query->whereHas('kelas', fn ($q) => $q->where('slug', $kelasSlug));
        }

        $students = $query
            ->orderBy('kelas_id')
            ->orderBy('sort_order')
            ->paginate(24)
            ->appends($request->query());

        return view('siswa.index', [
            'students' => $students,
            'classes' => $classes,
            'cari' => $cari,
            'kelasSlug' => $kelasSlug,
        ]);
    }

    /**
     * Display a single class and its visible students, or 404 if not found.
     */
    public function showKelas(string $slug): View
    {
        $kelas = Kelas::where('slug', $slug)
            ->where('is_visible', true)
            ->firstOrFail();

        $students = $kelas->students()
            ->with('kelas')
            ->where('izin_tampil', true)
            ->orderBy('sort_order')
            ->get();

        return view('kelas.show', [
            'kelas' => $kelas,
            'students' => $students,
        ]);
    }

    /**
     * Display a single student's public profile by slug, or 404 if hidden/not found.
     */
    public function show(string $slug): View
    {
        $siswa = Student::with('kelas')
            ->where('slug', $slug)
            ->where('izin_tampil', true)
            ->whereHas('kelas', fn ($q) => $q->where('is_visible', true))
            ->firstOrFail();

        $temanSekelas = Student::with('kelas')
            ->where('kelas_id', $siswa->kelas_id)
            ->where('id', '!=', $siswa->id)
            ->where('izin_tampil', true)
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        return view('siswa.show', [
            'siswa' => $siswa,
            'temanSekelas' => $temanSekelas,
        ]);
    }
}


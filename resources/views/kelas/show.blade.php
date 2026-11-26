@extends('layouts.app')

@section('title', $kelas->nama . ' — AQURLAST 24')

@section('content')
    <section class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-6">
        <div class="space-y-3">
            <a
                href="{{ url('/angkatan') }}"
                class="inline-flex items-center gap-1.5 text-sm font-medium text-stone-600 hover:text-stone-900"
            >
                <span>← Kembali ke Daftar Kelas</span>
            </a>

            <div class="bg-white border border-stone-200 rounded-xl p-5 sm:p-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">
                    {{ $kelas->jurusan }}
                </p>
                <h1 class="mt-1 text-2xl sm:text-3xl font-bold text-stone-900">
                    {{ $kelas->nama }}
                </h1>
                <p class="mt-1 text-sm sm:text-base text-stone-600">
                    Tema: {{ $kelas->tema }} · {{ $students->count() }} siswa
                </p>
            </div>
        </div>

        @if ($students->isEmpty())
            <div class="bg-white border border-stone-200 rounded-xl p-8 text-center">
                <p class="text-sm text-stone-600">
                    Belum ada data siswa untuk kelas ini.
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($students as $siswa)
                    @include('siswa._card', ['siswa' => $siswa])
                @endforeach
            </div>
        @endif
    </section>
@endsection


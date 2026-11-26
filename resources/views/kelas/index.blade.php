@extends('layouts.app')

@section('title', 'Angkatan — AQURLAST 24')

@section('content')
    <section class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-stone-900">
                    Angkatan AQURLAST 24
                </h1>
                <p class="mt-1 text-sm text-stone-600">
                    Pilih kelas untuk melihat daftar siswa, atau cari nama teman di seluruh angkatan.
                </p>
            </div>
            <a
                href="{{ url('/siswa') }}"
                class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-[#0B1220] hover:bg-slate-800 text-white text-sm font-semibold transition-colors self-start sm:self-auto"
            >
                Cari Semua Siswa
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($classes as $kelas)
                <a
                    href="{{ url('/angkatan/' . $kelas->slug) }}"
                    class="group bg-white border border-stone-200 rounded-xl p-5 hover:border-amber-500 transition-colors flex flex-col justify-between gap-3"
                >
                    <div>
                        <span class="inline-block text-xs font-semibold uppercase tracking-wider text-amber-700">
                            {{ $kelas->jurusan }}
                        </span>
                        <h2 class="mt-1 text-lg font-bold text-stone-900 group-hover:text-amber-800">
                            {{ $kelas->nama }}
                        </h2>
                        <p class="mt-1 text-sm text-stone-600">
                            Tema: {{ $kelas->tema }}
                        </p>
                    </div>

                    <div class="pt-3 border-t border-stone-100 flex items-center justify-between text-xs text-stone-500">
                        <span>{{ $kelas->students_count }} siswa</span>
                        <span class="font-medium text-stone-700 group-hover:text-amber-800">Lihat kelas →</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endsection


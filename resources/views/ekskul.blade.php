@extends('layouts.app')

@section('title', 'Ekstrakurikuler — AQURLAST 24')

@section('content')
    <section class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-8">
        <header class="max-w-2xl space-y-2 animate-fade-in">
            <p class="text-xs uppercase tracking-[0.2em] font-semibold text-amber-700">
                Organisasi &amp; Kegiatan
            </p>
            <h1 class="text-2xl sm:text-4xl font-extrabold text-stone-900 tracking-tight">
                Ekstrakurikuler
            </h1>
            <p class="text-sm sm:text-base text-stone-600">
                24 organisasi dan ekskul di SMA Negeri 1 Ciawigebang yang diikuti angkatan Aqurlast 24.
            </p>
        </header>

        @if (count($ekskuls) < 24)
            <div class="bg-white border border-stone-200 rounded-xl p-8 text-center space-y-3">
                <p class="text-sm sm:text-base text-stone-600">
                    Daftar ekskul sedang disusun dari situs lama.
                </p>
                <a
                    href="{{ url('/') }}"
                    class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-sm font-medium transition-colors"
                >
                    Kembali ke Beranda
                </a>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
                @foreach ($ekskuls as $namaEkskul)
                    <div
                        class="bg-white border border-stone-200 rounded-xl p-4 sm:p-5 flex items-center justify-center text-center min-h-[5.5rem] shadow-xs"
                        data-scroll-fade
                    >
                        <p class="text-sm sm:text-base font-semibold text-stone-900 break-words">
                            {{ $namaEkskul }}
                        </p>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection


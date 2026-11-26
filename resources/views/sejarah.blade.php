@extends('layouts.app')

@section('title', 'Sejarah Aqurlast 24 — AQURLAST 24')

@section('content')
    <section class="max-w-[720px] mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-12">
        <header class="space-y-3 animate-fade-in">
            <p class="text-xs uppercase tracking-[0.2em] font-semibold text-amber-700">
                Jejak Waktu Angkatan
            </p>
            <h1 class="text-2xl sm:text-4xl font-extrabold text-stone-900 tracking-tight">
                Sejarah Aqurlast 24
            </h1>
            <p class="text-sm sm:text-base text-stone-600 leading-relaxed">
                Perjalanan kebersamaan kami di SMA Negeri 1 Ciawigebang terukir dari hari pertama melangkah sebagai siswa baru hingga tiba di gerbang kelulusan tahun 2024. Setiap tahunnya menyimpan cerita, perjuangan, dan kenangan yang tetap hidup.
            </p>
        </header>

        <div class="space-y-6">
            <h2 class="text-lg sm:text-xl font-bold text-stone-900">
                Timeline Perjalanan
            </h2>

            @if ($moments->isEmpty())
                <div class="bg-white border border-stone-200 rounded-xl p-6 text-center">
                    <p class="text-sm sm:text-base text-stone-600">
                        Timeline sedang disusun.
                    </p>
                </div>
            @else
                <ol class="relative border-l-2 border-stone-300 ml-2.5 pl-6 space-y-8">
                    @foreach ($moments as $moment)
                        <li class="relative" data-scroll-fade>
                            <span
                                aria-hidden="true"
                                class="absolute -left-[33px] top-1.5 w-4 h-4 rounded-full bg-amber-500 border-2 border-stone-50 shadow-xs"
                            ></span>

                            <div class="bg-white border border-stone-200 rounded-xl p-4 sm:p-5 space-y-2.5 shadow-xs">
                                <p class="text-2xl sm:text-3xl font-extrabold text-amber-700 leading-none">
                                    {{ $moment->tahun }}
                                </p>
                                <h3 class="text-base sm:text-lg font-bold text-stone-900">
                                    {{ $moment->judul }}
                                </h3>
                                <p class="text-sm sm:text-base text-stone-600 leading-relaxed break-words">
                                    {{ $moment->deskripsi }}
                                </p>

                                @if (filled($moment->foto))
                                    <div class="pt-2">
                                        <img
                                            src="{{ asset('storage/' . ltrim($moment->foto, '/')) }}"
                                            alt="{{ $moment->judul }}"
                                            class="w-full max-w-sm rounded-lg object-cover border border-stone-200"
                                        >
                                    </div>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>

        <section class="bg-white border border-stone-200 rounded-xl p-5 sm:p-6 space-y-5 shadow-xs" data-scroll-fade>
            <h2 class="text-lg sm:text-xl font-bold text-stone-900">
                Hymne dan Lagu Angkatan
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-stone-50 border border-stone-200 rounded-lg p-4 space-y-1.5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">
                        Hymne
                    </p>
                    <h3 class="font-bold text-stone-900">
                        Hymne AQURLAST 24
                    </h3>
                    <p class="text-xs sm:text-sm text-stone-600">
                        Lirik akan diisi dari situs lama.
                    </p>
                </div>

                <div class="bg-stone-50 border border-stone-200 rounded-lg p-4 space-y-1.5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">
                        Lagu Angkatan
                    </p>
                    <h3 class="font-bold text-stone-900">
                        Lagu Angkatan AQURLAST 24
                    </h3>
                    <p class="text-xs sm:text-sm text-stone-600">
                        Lirik akan diisi dari situs lama.
                    </p>
                </div>
            </div>
        </section>
    </section>
@endsection


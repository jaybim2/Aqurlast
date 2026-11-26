@extends('layouts.app')

@section('title', 'Galeri — AQURLAST 24')

@section('content')
    <section class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-6">
        <header class="space-y-2 animate-fade-in">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 tracking-tight">
                Galeri
            </h1>
            <p class="text-sm sm:text-base text-stone-600">
                Kumpulan dokumentasi kelas, ekstrakurikuler, suasana sekolah, dan momen angkatan AQURLAST 24.
            </p>
        </header>

        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ url('/galeri') }}"
                @class([
                    'px-3.5 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-colors',
                    'bg-[#0B1220] text-white' => $kategori === '',
                    'bg-white border border-stone-300 text-stone-700 hover:bg-stone-100' => $kategori !== '',
                ])
            >
                Semua
            </a>

            @foreach ($categories as $key => $label)
                <a
                    href="{{ url('/galeri?kategori=' . $key) }}"
                    @class([
                        'px-3.5 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-colors',
                        'bg-[#0B1220] text-white' => $kategori === $key,
                        'bg-white border border-stone-300 text-stone-700 hover:bg-stone-100' => $kategori !== $key,
                    ])
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @if ($galleries->isEmpty())
            <div class="bg-white border border-stone-200 rounded-xl p-8 text-center space-y-2">
                <p class="text-sm sm:text-base text-stone-600">
                    Galeri sedang disusun.
                </p>
                @if ($kategori !== '')
                    <div class="flex flex-wrap items-center justify-center gap-2 pt-1">
                        @if ($kategori === 'ekskul')
                            <a
                                href="{{ url('/ekskul') }}"
                                class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-stone-300 hover:border-stone-500 text-stone-800 hover:bg-stone-100 text-xs sm:text-sm font-medium transition-colors"
                            >
                                Lihat 24 Ekskul
                            </a>
                        @endif
                        <a
                            href="{{ url('/galeri') }}"
                            class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-xs sm:text-sm font-medium transition-colors"
                        >
                            Lihat Semua Galeri
                        </a>
                    </div>
                @endif
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                @foreach ($galleries as $gallery)
                    <a
                        href="{{ url('/galeri/' . $gallery->slug) }}"
                        class="group bg-white border border-stone-200 rounded-xl overflow-hidden hover:border-amber-500 transition-colors flex flex-col shadow-xs"
                        data-scroll-fade
                    >
                        <div class="aspect-[4/3] w-full bg-stone-200 overflow-hidden flex items-center justify-center">
                            @if (filled($gallery->cover))
                                <img
                                    src="{{ asset('storage/' . ltrim($gallery->cover, '/')) }}"
                                    alt="{{ $gallery->judul }}"
                                    class="w-full h-full object-cover"
                                >
                            @else
                                <span class="text-xs sm:text-sm font-medium text-stone-600">
                                    Foto angkatan
                                </span>
                            @endif
                        </div>

                        <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between gap-2">
                            <div class="space-y-1.5">
                                <span class="inline-block px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-xs font-semibold text-amber-800">
                                    {{ $categories[$gallery->kategori] ?? ucfirst($gallery->kategori) }}
                                </span>
                                <h2 class="font-bold text-stone-900 group-hover:text-amber-800 break-words">
                                    {{ $gallery->judul }}
                                </h2>
                            </div>

                            <p class="text-xs text-stone-500 pt-2 border-t border-stone-100">
                                {{ $gallery->photos_count }} foto
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
@endsection


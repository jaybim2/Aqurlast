@extends('layouts.app')

@section('title', 'Memorial — AQURLAST 24')

@section('content')
    <section class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-12">
        <header class="max-w-2xl space-y-2 animate-fade-in">
            <p class="text-xs uppercase tracking-[0.2em] font-semibold text-amber-700">
                Kenangan Angkatan
            </p>
            <h1 class="text-2xl sm:text-4xl font-extrabold text-stone-900 tracking-tight">
                Memorial
            </h1>
            <p class="text-sm sm:text-base text-stone-600">
                Mengenang perjalanan bersama AQURLAST 24 selama menempuh masa sekolah di SMA Negeri 1 Ciawigebang.
            </p>
        </header>

        {{-- Video YouTube Angkatan --}}
        <div class="space-y-4">
            <h2 class="text-lg sm:text-xl font-bold text-stone-900">
                Video Angkatan
            </h2>

            @if ($videos->isEmpty())
                <div class="bg-white border border-stone-200 rounded-xl p-8 text-center">
                    <p class="text-sm sm:text-base text-stone-600">
                        Video akan diisi dari situs lama.
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach ($videos as $video)
                        @php
                            $youtubeId = trim((string) $video->youtube_id);
                        @endphp
                        <article class="bg-white border border-stone-200 rounded-xl overflow-hidden shadow-xs flex flex-col" data-scroll-fade>
                            @if ($youtubeId !== '')
                                <div class="aspect-video w-full bg-black">
                                    <iframe
                                        class="w-full h-full"
                                        src="https://www.youtube.com/embed/{{ e($youtubeId) }}"
                                        title="{{ $video->judul }}"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        allowfullscreen
                                        loading="lazy"
                                    ></iframe>
                                </div>
                            @else
                                <div class="aspect-video w-full bg-stone-200 border-b border-stone-200 flex items-center justify-center p-6 text-center">
                                    <p class="text-sm font-medium text-stone-600">
                                        Video akan diisi dari situs lama.
                                    </p>
                                </div>
                            @endif

                            <div class="p-4 sm:p-5 space-y-1.5">
                                <h3 class="font-bold text-stone-900 break-words">
                                    {{ $video->judul }}
                                </h3>
                                @if (filled($video->deskripsi))
                                    <p class="text-xs sm:text-sm text-stone-600 leading-relaxed break-words">
                                        {{ $video->deskripsi }}
                                    </p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Cerita Pendek --}}
        <div class="max-w-[720px] mx-auto space-y-5" data-scroll-fade>
            <blockquote class="bg-stone-100 border-l-4 border-amber-500 rounded-r-xl p-5 text-base sm:text-lg font-medium italic text-stone-800">
                “Kisah kasih di sekolah mengantarkan pada kenangan yang berharga.”
            </blockquote>

            <div class="bg-white border border-stone-200 rounded-xl p-5 sm:p-7 space-y-3 shadow-xs">
                <h2 class="text-xl sm:text-2xl font-bold text-stone-900">
                    Cerita Kami
                </h2>
                <p class="text-sm sm:text-base text-stone-600 leading-relaxed">
                    Cerita akan diisi dari situs lama.
                </p>
            </div>
        </div>
    </section>
@endsection


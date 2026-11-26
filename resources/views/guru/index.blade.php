@extends('layouts.app')

@section('title', 'Guru dan TU — AQURLAST 24')

@section('content')
    <section class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-8">
        <header class="max-w-2xl space-y-2 animate-fade-in">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 tracking-tight">
                Guru dan TU
            </h1>
            <p class="text-sm sm:text-base text-stone-600">
                Guru dan staf tata usaha yang mendampingi perjalanan angkatan Aqurlast 24 di SMA Negeri 1 Ciawigebang.
            </p>
        </header>

        @if ($teachers->isEmpty())
            <div class="bg-white border border-stone-200 rounded-xl p-8 text-center">
                <p class="text-sm sm:text-base text-stone-600">
                    Daftar guru sedang disusun.
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($teachers as $teacher)
                    <article class="bg-white border border-stone-200 rounded-xl p-5 flex flex-col gap-3 shadow-xs" data-scroll-fade>
                        <div class="flex items-start gap-3.5">
                            @if ($teacher->foto)
                                <img
                                    src="{{ asset('storage/' . ltrim($teacher->foto, '/')) }}"
                                    alt="{{ $teacher->nama }}"
                                    class="w-14 h-14 rounded-full object-cover shrink-0 border border-stone-200"
                                >
                            @else
                                <div class="w-14 h-14 rounded-full bg-stone-200 text-stone-700 font-bold text-base flex items-center justify-center shrink-0">
                                    {{ $teacher->initials() }}
                                </div>
                            @endif

                            <div class="min-w-0 flex-1">
                                <span class="inline-block px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-xs font-semibold text-amber-800">
                                    {{ $teacher->peran }}
                                </span>
                                <h2 class="mt-1.5 font-bold text-stone-900 break-words">
                                    {{ $teacher->nama }}
                                </h2>
                                @if (filled($teacher->mapel))
                                    <p class="text-xs sm:text-sm text-stone-600 mt-0.5 break-words">
                                        {{ $teacher->mapel }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        @if (filled($teacher->pesan))
                            <p class="text-xs sm:text-sm text-stone-600 italic leading-relaxed border-t border-stone-100 pt-3 break-words">
                                “{{ $teacher->pesan }}”
                            </p>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection


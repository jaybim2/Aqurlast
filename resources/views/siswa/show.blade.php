@extends('layouts.app')

@section('title', $siswa->nama_lengkap . ' — AQURLAST 24')

@section('content')
    <section class="max-w-5xl mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-10 animate-fade-in">
        <div class="bg-white border border-stone-200 rounded-2xl p-5 sm:p-8 shadow-xs">
            <div class="flex flex-col md:flex-row gap-6 md:gap-8 items-start">
                <div class="w-full max-w-xs mx-auto md:mx-0 md:w-72 shrink-0">
                    <div class="aspect-[3/4] w-full rounded-xl overflow-hidden bg-stone-200 border border-stone-300 flex items-center justify-center">
                        @if ($siswa->foto)
                            <img
                                src="{{ asset('storage/' . ltrim($siswa->foto, '/')) }}"
                                alt="{{ $siswa->nama_lengkap }}"
                                class="w-full h-full object-cover"
                            >
                        @else
                            <span class="text-5xl sm:text-6xl font-bold tracking-wider text-stone-600 select-none">
                                {{ $siswa->initials() }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="flex-1 min-w-0 w-full space-y-5">
                    <div class="space-y-2">
                        <p class="inline-flex items-center px-3 py-1 rounded-full bg-stone-100 border border-stone-200 text-xs sm:text-sm font-medium text-stone-700">
                            {{ $siswa->kelas->nama }} — {{ $siswa->kelas->tema }}
                        </p>
                        <h1 class="text-2xl sm:text-4xl font-extrabold text-stone-900 tracking-tight break-words">
                            {{ $siswa->nama_lengkap }}
                        </h1>
                    </div>

                    @if (filled($siswa->motto))
                        <div class="bg-stone-50 border-l-4 border-amber-500 rounded-r-lg p-4">
                            <p class="text-xs uppercase tracking-wider font-semibold text-stone-500 mb-1">
                                Motto
                            </p>
                            <p class="text-sm sm:text-base text-stone-800 italic leading-relaxed break-words">
                                “{{ $siswa->motto }}”
                            </p>
                        </div>
                    @endif

                    @if ($siswa->izin_tampil && filled($siswa->instagram))
                        @php
                            $igHandle = ltrim(trim($siswa->instagram), '@/');
                        @endphp
                        <div>
                            <a
                                href="https://instagram.com/{{ $igHandle }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-sm font-semibold transition-colors"
                            >
                                <span>Instagram: {{ '@' . $igHandle }}</span>
                            </a>
                        </div>
                    @endif

                    <div class="pt-4 border-t border-stone-200 flex flex-col sm:flex-row gap-3">
                        <a
                            href="{{ url('/angkatan/' . $siswa->kelas->slug) }}"
                            class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-[#0B1220] hover:bg-slate-800 text-white text-sm font-semibold transition-colors"
                        >
                            Kembali ke Kelas
                        </a>
                        <a
                            href="{{ url('/siswa') }}"
                            class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg border border-stone-300 hover:border-stone-500 text-stone-800 hover:bg-stone-100 text-sm font-medium transition-colors"
                        >
                            Lihat Semua Siswa
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @if ($temanSekelas->isNotEmpty())
            <div class="space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-lg sm:text-xl font-bold text-stone-900">
                        Siswa Lain di {{ $siswa->kelas->nama }}
                    </h2>
                    <a
                        href="{{ url('/angkatan/' . $siswa->kelas->slug) }}"
                        class="text-sm font-medium text-amber-700 hover:text-amber-900 shrink-0"
                    >
                        Lihat kelas →
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach ($temanSekelas as $teman)
                        @include('siswa._card', ['siswa' => $teman])
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection


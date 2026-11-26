@extends('layouts.app')

@section('title', 'Beranda — AQURLAST 24')

@section('content')
    {{-- 1. Hero --}}
    <section class="bg-[#0B1220] text-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-16 sm:py-24 animate-fade-in">
            <div class="max-w-2xl space-y-5">
                <p class="text-xs sm:text-sm uppercase tracking-[0.2em] text-amber-300 font-semibold">
                    SMANCI RELEASE 2024 — SMA Negeri 1 Ciawigebang
                </p>
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white">
                    AQURLAST XXIV
                </h1>
                <p class="text-sm sm:text-base text-slate-200 leading-relaxed">
                    Arsip kenangan digital angkatan 2024 SMA Negeri 1 Ciawigebang. Ruang alumni untuk bernostalgia, merangkai ulang jejak masa putih abu-abu, dan menemukan kembali teman sekelas.
                </p>
                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <a
                        href="{{ url('/angkatan') }}"
                        class="inline-flex items-center justify-center px-5 py-3 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-semibold text-sm transition-colors"
                    >
                        Cari Teman Sekelas
                    </a>
                    <a
                        href="{{ url('/memorial') }}"
                        class="inline-flex items-center justify-center px-5 py-3 rounded-lg border border-slate-500 hover:border-slate-300 text-white hover:bg-white/10 font-semibold text-sm transition-colors"
                    >
                        Lihat Memorial
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Statistik Angkatan --}}
    <section class="bg-white border-b border-stone-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
            <div class="grid grid-cols-3 gap-3 sm:gap-6 text-center">
                <div class="p-4 sm:p-6 rounded-xl bg-stone-50 border border-stone-200">
                    <p class="text-2xl sm:text-4xl font-extrabold text-stone-900">{{ $jumlahKelas }}</p>
                    <p class="mt-1 text-xs sm:text-sm font-medium text-stone-600">Kelas</p>
                </div>
                <div class="p-4 sm:p-6 rounded-xl bg-stone-50 border border-stone-200">
                    <p class="text-2xl sm:text-4xl font-extrabold text-stone-900">{{ $jumlahSiswa }}</p>
                    <p class="mt-1 text-xs sm:text-sm font-medium text-stone-600">Siswa</p>
                </div>
                <div class="p-4 sm:p-6 rounded-xl bg-stone-50 border border-stone-200">
                    <p class="text-2xl sm:text-4xl font-extrabold text-stone-900">{{ $jumlahEkskul }}</p>
                    <p class="mt-1 text-xs sm:text-sm font-medium text-stone-600">Ekskul</p>
                </div>
            </div>
            <div class="mt-5 text-center">
                <a
                    href="{{ url('/ekskul') }}"
                    class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-stone-300 hover:border-stone-500 text-stone-800 hover:bg-stone-100 text-xs sm:text-sm font-semibold transition-colors"
                >
                    Lihat 24 Ekskul
                </a>
            </div>
        </div>
    </section>

    {{-- 3. Sambutan Singkat --}}
    <section class="max-w-6xl mx-auto px-4 sm:px-6 py-12">
        <div class="max-w-3xl mx-auto text-center space-y-3">
            <h2 class="text-xl sm:text-2xl font-bold text-stone-900">
                Tentang Arsip Memorial Ini
            </h2>
            <p class="text-sm sm:text-base text-stone-600 leading-relaxed">
                Website AQURLAST 24 dibangun ulang sebagai rumah kenangan bersama bagi lulusan Angkatan 2024 SMA Negeri 1 Ciawigebang. Semua catatan kelas, foto momen, dan profil siswa dirawat dari arsip situs lama agar cerita kebersamaan kita tetap terjaga dan mudah dikunjungi kapan saja.
            </p>
        </div>
    </section>

    {{-- 4. Preview Siswa --}}
    <section class="bg-white border-y border-stone-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-stone-900">
                        Jejak Teman Angkatan
                    </h2>
                    <p class="mt-1 text-sm text-stone-600">
                        Beberapa profil dari keluarga besar AQURLAST 24.
                    </p>
                </div>
                <a
                    href="{{ url('/angkatan') }}"
                    class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-sm font-medium transition-colors self-start sm:self-auto"
                >
                    Lihat Semua Siswa
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($previewSiswa as $siswa)
                    <a
                        href="{{ url('/siswa/' . $siswa->slug) }}"
                        class="group flex items-center gap-4 p-4 rounded-xl bg-stone-50 border border-stone-200 hover:border-amber-500 hover:bg-amber-50/40 transition-colors"
                    >
                        @if ($siswa->foto)
                            <img
                                src="{{ asset('storage/' . ltrim($siswa->foto, '/')) }}"
                                alt="{{ $siswa->nama_lengkap }}"
                                class="w-14 h-14 rounded-full object-cover shrink-0 border border-stone-200"
                            >
                        @else
                            <div class="w-14 h-14 rounded-full bg-[#0B1220] text-amber-300 font-bold text-base flex items-center justify-center shrink-0">
                                {{ $siswa->initials() }}
                            </div>
                        @endif

                        <div class="min-w-0">
                            <p class="font-semibold text-stone-900 group-hover:text-amber-800 truncate">
                                {{ $siswa->nama_lengkap }}
                            </p>
                            <p class="text-xs sm:text-sm text-stone-600 truncate">
                                {{ $siswa->kelas?->nama ?? '-' }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. Preview Foto --}}
    <section class="max-w-6xl mx-auto px-4 sm:px-6 py-12 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-stone-900">
                    Potret Kebersamaan
                </h2>
                <p class="mt-1 text-sm text-stone-600">
                    Cuplikan momen dari perjalanan putih abu-abu angkatan 2024.
                </p>
            </div>
            <a
                href="{{ url('/galeri') }}"
                class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-stone-300 hover:border-stone-500 text-stone-800 hover:bg-stone-100 text-sm font-medium transition-colors self-start sm:self-auto"
            >
                Lihat Galeri
            </a>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            @for ($i = 0; $i < 4; $i++)
                @php($foto = $previewFoto[$i] ?? null)
                @if ($foto && ! empty($foto->path))
                    <div class="aspect-[4/3] rounded-xl overflow-hidden bg-stone-200 border border-stone-200">
                        <img
                            src="{{ asset('storage/' . ltrim($foto->path, '/')) }}"
                            alt="{{ $foto->caption ?? 'Foto angkatan' }}"
                            class="w-full h-full object-cover"
                        >
                    </div>
                @else
                    <div class="aspect-[4/3] rounded-xl bg-stone-200 border border-stone-300 flex items-center justify-center p-3 text-center">
                        <span class="text-xs sm:text-sm font-medium text-stone-600">
                            Foto angkatan
                        </span>
                    </div>
                @endif
            @endfor
        </div>
    </section>

    {{-- 6. Link ke Memorial --}}
    <section class="bg-stone-100 border-t border-stone-200">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 py-12 text-center space-y-5">
            <blockquote class="text-lg sm:text-xl font-medium italic text-stone-800">
                “Kisah kasih di sekolah mengantarkan pada kenangan yang berharga.”
            </blockquote>
            <div>
                <a
                    href="{{ url('/memorial') }}"
                    class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-[#0B1220] hover:bg-slate-800 text-white text-sm font-semibold transition-colors"
                >
                    Buka Memorial
                </a>
            </div>
        </div>
    </section>
@endsection


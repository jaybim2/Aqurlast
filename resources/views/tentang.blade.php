@extends('layouts.app')

@section('title', 'Tentang Aqurlast 24 — AQURLAST 24')

@section('content')
    <section class="max-w-[720px] mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-6 animate-fade-in">
        <header class="space-y-2">
            <h1 class="text-2xl sm:text-4xl font-extrabold text-stone-900 tracking-tight">
                Tentang Aqurlast 24
            </h1>
            <p class="text-sm sm:text-base text-stone-600">
                Informasi singkat mengenai sekolah, arsip angkatan, dan penyusunan memorial ini.
            </p>
        </header>

        <div class="bg-white border border-stone-200 rounded-xl p-5 sm:p-6 space-y-2 shadow-xs">
            <h2 class="text-base sm:text-lg font-bold text-stone-900">
                Sekolah
            </h2>
            <p class="text-sm sm:text-base text-stone-700 font-medium">
                SMA Negeri 1 Ciawigebang, Jl. Siliwangi No. 106
            </p>
            <p class="text-sm text-stone-600">
                Angkatan 2024 — SMANCI RELEASE 2024
            </p>
        </div>

        <div class="bg-white border border-stone-200 rounded-xl p-5 sm:p-6 space-y-2 shadow-xs">
            <h2 class="text-base sm:text-lg font-bold text-stone-900">
                Yearbook Memorial
            </h2>
            <p class="text-sm sm:text-base text-stone-600 leading-relaxed">
                Website ini adalah memorial angkatan yang dibuat untuk alumni bernostalgia, menelusuri kembali kisah selama masa sekolah, dan menemukan teman sekelas dari seluruh keluarga besar AQURLAST 24.
            </p>
        </div>

        <div class="bg-white border border-stone-200 rounded-xl p-5 sm:p-6 space-y-3 shadow-xs">
            <h2 class="text-base sm:text-lg font-bold text-stone-900">
                Tim Penyusun &amp; Arsip
            </h2>
            <p class="text-sm sm:text-base text-stone-700 font-medium">
                Dibuat oleh Kang, panitia Aqurlast Team
            </p>
            <p class="text-sm text-stone-600">
                Project solo, data dari situs lama saja.
            </p>
            <div class="pt-2">
                <a
                    href="https://sites.google.com/view/contoh-website245/beranda"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-[#0B1220] hover:bg-slate-800 text-white text-sm font-semibold transition-colors"
                >
                    Situs lama (Google Sites, arsip)
                </a>
            </div>
        </div>
    </section>
@endsection


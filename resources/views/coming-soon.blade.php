@extends('layouts.app')

@section('title', ($title ?? 'Segera Hadir') . ' — AQURLAST 24')

@section('content')
    <section class="max-w-4xl mx-auto px-4 sm:px-6 py-12 sm:py-16">
        <div class="bg-white border border-stone-200 rounded-xl p-6 sm:p-8 shadow-xs space-y-3">
            <h1 class="text-xl sm:text-2xl font-bold text-stone-900">
                {{ $title ?? 'Segera Hadir' }}
            </h1>
            <p class="text-sm sm:text-base text-stone-600">
                Segera hadir — halaman ini akan dilengkapi pada tahap berikutnya.
            </p>
            <div class="pt-2">
                <a
                    href="{{ url('/') }}"
                    class="inline-flex items-center px-4 py-2 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-sm font-medium transition-colors"
                >
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>
@endsection


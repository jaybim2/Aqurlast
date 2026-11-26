@extends('layouts.app')

@section('title', 'Daftar Siswa — AQURLAST 24')

@section('content')
    <section class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-stone-900">
                    Daftar Siswa AQURLAST 24
                </h1>
                <p class="mt-1 text-sm text-stone-600">
                    Menampilkan {{ $students->total() }} siswa.
                </p>
            </div>
            <a
                href="{{ url('/angkatan') }}"
                class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-stone-300 hover:border-stone-500 text-stone-800 hover:bg-stone-100 text-sm font-medium transition-colors self-start sm:self-auto"
            >
                Lihat 11 Kelas
            </a>
        </div>

        <form method="GET" action="{{ url('/siswa') }}" class="bg-white border border-stone-200 rounded-xl p-4 shadow-xs space-y-3 sm:space-y-0 sm:flex sm:items-center sm:gap-3">
            <div class="flex-1 min-w-0">
                <label for="cari" class="sr-only">Cari nama teman</label>
                <input
                    id="cari"
                    name="cari"
                    type="search"
                    value="{{ $cari }}"
                    placeholder="Cari nama teman..."
                    class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 text-sm text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                >
            </div>

            <div class="sm:w-52">
                <label for="kelas" class="sr-only">Filter kelas</label>
                <select
                    id="kelas"
                    name="kelas"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 text-sm text-stone-900 bg-white focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                >
                    <option value="">Semua Kelas</option>
                    @foreach ($classes as $kelas)
                        <option value="{{ $kelas->slug }}" @selected($kelasSlug === $kelas->slug)>
                            {{ $kelas->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button
                    type="submit"
                    class="flex-1 sm:flex-initial px-5 py-2.5 rounded-lg bg-[#0B1220] hover:bg-slate-800 text-white text-sm font-semibold transition-colors cursor-pointer"
                >
                    Cari
                </button>
                @if ($cari !== '' || $kelasSlug !== '')
                    <a
                        href="{{ url('/siswa') }}"
                        class="px-3.5 py-2.5 rounded-lg border border-stone-300 hover:bg-stone-100 text-stone-700 text-sm font-medium transition-colors"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </form>

        @if ($students->isEmpty())
            <div class="bg-white border border-stone-200 rounded-xl p-8 text-center space-y-3">
                <p class="text-base font-medium text-stone-800">
                    Tidak ditemukan. Coba kata kunci lain.
                </p>
                <a
                    href="{{ url('/siswa') }}"
                    class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-sm font-medium transition-colors"
                >
                    Tampilkan Semua Siswa
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($students as $siswa)
                    @include('siswa._card', ['siswa' => $siswa])
                @endforeach
            </div>

            @if ($students->hasPages())
                <div class="pt-4 overflow-x-auto">
                    {{ $students->links() }}
                </div>
            @endif
        @endif
    </section>
@endsection


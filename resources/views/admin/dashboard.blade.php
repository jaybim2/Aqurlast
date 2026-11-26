@extends('layouts.admin')

@section('title', 'Dashboard Admin — AQURLAST 24')

@section('content')
    <div class="space-y-6">
        <div class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900">
                    Dashboard Admin
                </h1>
                <p class="mt-1 text-sm text-slate-600">
                    Login sebagai <span class="font-semibold text-slate-900">{{ auth()->user()->name }}</span>
                    (<span class="break-all">{{ auth()->user()->email }}</span>)
                </p>
            </div>

            <form method="POST" action="{{ url('/logout') }}">
                @csrf
                <button
                    type="submit"
                    class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-slate-300 hover:bg-rose-50 hover:border-rose-300 text-slate-700 hover:text-rose-700 text-sm font-medium transition-colors cursor-pointer"
                >
                    Keluar
                </button>
            </form>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="bg-white border border-slate-200 rounded-xl p-4 sm:p-5 shadow-xs">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kelas</p>
                <p class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $jumlahKelas }}</p>
            </div>
            <div class="bg-white border border-slate-200 rounded-xl p-4 sm:p-5 shadow-xs">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Siswa</p>
                <p class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $jumlahSiswa }}</p>
            </div>
            <div class="bg-white border border-slate-200 rounded-xl p-4 sm:p-5 shadow-xs">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Guru</p>
                <p class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $jumlahGuru }}</p>
            </div>
            <div class="bg-white border border-slate-200 rounded-xl p-4 sm:p-5 shadow-xs">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Galeri</p>
                <p class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $jumlahGaleri }}</p>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs space-y-3">
            <h2 class="text-base font-bold text-slate-900">Menu Kelola Cepat</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                <a href="{{ url('/admin/siswa') }}" class="px-3.5 py-2.5 rounded-lg bg-slate-100 hover:bg-sky-50 border border-slate-200 hover:border-sky-300 text-sm font-medium text-slate-800 text-center transition-colors">
                    Kelola Siswa
                </a>
                <a href="{{ url('/admin/kelas') }}" class="px-3.5 py-2.5 rounded-lg bg-slate-100 hover:bg-sky-50 border border-slate-200 hover:border-sky-300 text-sm font-medium text-slate-800 text-center transition-colors">
                    Kelola Kelas
                </a>
                <a href="{{ url('/admin/galeri') }}" class="px-3.5 py-2.5 rounded-lg bg-slate-100 hover:bg-sky-50 border border-slate-200 hover:border-sky-300 text-sm font-medium text-slate-800 text-center transition-colors">
                    Kelola Galeri
                </a>
                <a href="{{ url('/admin/guru') }}" class="px-3.5 py-2.5 rounded-lg bg-slate-100 hover:bg-sky-50 border border-slate-200 hover:border-sky-300 text-sm font-medium text-slate-800 text-center transition-colors">
                    Kelola Guru
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
            <section class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-slate-900">5 Siswa Terbaru</h2>
                    <a href="{{ url('/siswa') }}" target="_blank" rel="noopener noreferrer" class="text-xs font-medium text-sky-700 hover:text-sky-900">
                        Lihat publik →
                    </a>
                </div>

                @if ($siswaTerbaru->isEmpty())
                    <p class="text-sm text-slate-500">Belum ada data siswa.</p>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($siswaTerbaru as $siswa)
                            <li class="py-2.5 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-900 truncate">{{ $siswa->nama_lengkap }}</p>
                                    <p class="text-xs text-slate-500">{{ $siswa->kelas?->nama ?? '-' }}</p>
                                </div>
                                <a
                                    href="{{ url('/siswa/' . $siswa->slug) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-xs font-medium text-sky-700 hover:text-sky-900 shrink-0"
                                >
                                    Profil →
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-slate-900">5 Kelas Pertama</h2>
                    <a href="{{ url('/angkatan') }}" target="_blank" rel="noopener noreferrer" class="text-xs font-medium text-sky-700 hover:text-sky-900">
                        Lihat publik →
                    </a>
                </div>

                @if ($kelasPertama->isEmpty())
                    <p class="text-sm text-slate-500">Belum ada data kelas.</p>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($kelasPertama as $kelas)
                            <li class="py-2.5 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-900 truncate">{{ $kelas->nama }}</p>
                                    <p class="text-xs text-slate-500 truncate">{{ $kelas->tema }}</p>
                                </div>
                                <a
                                    href="{{ url('/angkatan/' . $kelas->slug) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-xs font-medium text-sky-700 hover:text-sky-900 shrink-0"
                                >
                                    Buka →
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>
@endsection

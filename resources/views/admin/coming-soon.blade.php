@extends('layouts.admin')

@section('title', ($section ?? 'Halaman Admin') . ' — Admin AQURLAST 24')

@section('content')
    <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-xs">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-900">
            {{ $section ?? 'Halaman Admin' }}
        </h1>
        <p class="mt-2 text-sm text-slate-600">
            Segera hadir — halaman ini akan dibuat pada tahap berikutnya.
        </p>
    </div>
@endsection


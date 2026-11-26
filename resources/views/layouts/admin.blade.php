<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin AQURLAST 24')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col md:flex-row bg-slate-100 text-slate-900 antialiased overflow-x-hidden">
    @php
        $adminNav = [
            ['label' => 'Dashboard', 'url' => '/admin', 'active' => request()->is('admin')],
            ['label' => 'Siswa', 'url' => '/admin/siswa', 'active' => request()->is('admin/siswa*')],
            ['label' => 'Kelas', 'url' => '/admin/kelas', 'active' => request()->is('admin/kelas*')],
            ['label' => 'Galeri', 'url' => '/admin/galeri', 'active' => request()->is('admin/galeri*')],
            ['label' => 'Guru', 'url' => '/admin/guru', 'active' => request()->is('admin/guru*')],
        ];
    @endphp

    <aside class="bg-slate-900 text-slate-100 w-full md:w-64 md:min-h-screen shrink-0 flex flex-col">
        <div class="flex items-center justify-between px-4 py-4 border-b border-slate-800">
            <a href="{{ url('/admin') }}" class="font-bold text-base tracking-tight text-white">
                Admin AQURLAST 24
            </a>

            <button
                type="button"
                data-menu-toggle="mobile-admin-menu"
                aria-controls="mobile-admin-menu"
                aria-expanded="false"
                aria-label="Buka menu admin"
                class="md:hidden inline-flex items-center justify-center p-2 rounded-md text-slate-300 hover:text-white hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-sky-400"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <nav id="mobile-admin-menu" aria-label="Navigasi admin" class="hidden md:flex flex-col flex-1 px-3 py-4 space-y-1">
            @foreach ($adminNav as $item)
                <a
                    href="{{ url($item['url']) }}"
                    @class([
                        'block px-3 py-2.5 rounded-md text-sm font-medium transition-colors',
                        'bg-sky-500/20 text-sky-300 font-semibold border-l-4 border-sky-400' => $item['active'],
                        'text-slate-300 hover:text-white hover:bg-slate-800' => ! $item['active'],
                    ])
                >
                    {{ $item['label'] }}
                </a>
            @endforeach

            <div class="pt-4 mt-4 border-t border-slate-800 space-y-2">
                <a
                    href="{{ url('/') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex items-center justify-center w-full px-3 py-2.5 rounded-md text-sm font-medium bg-sky-600 hover:bg-sky-500 text-white transition-colors"
                >
                    Lihat Website
                </a>

                <form method="POST" action="{{ url('/logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="flex items-center justify-center w-full px-3 py-2.5 rounded-md text-sm font-medium bg-slate-800 hover:bg-rose-700 text-slate-200 hover:text-white transition-colors cursor-pointer"
                    >
                        Keluar
                    </button>
                </form>
            </div>
        </nav>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @yield('content')
        </main>

        <footer class="px-4 sm:px-6 lg:px-8 py-4 border-t border-slate-200 bg-white text-xs text-slate-500">
            Admin — Kang
        </footer>
    </div>

    @stack('scripts')
</body>
</html>


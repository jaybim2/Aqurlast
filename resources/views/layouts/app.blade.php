<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'AQURLAST 24')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-stone-50 text-stone-900 antialiased overflow-x-hidden">
    @php
        $navItems = [
            ['label' => 'Beranda', 'url' => '/', 'active' => request()->is('/')],
            ['label' => 'Sejarah', 'url' => '/sejarah', 'active' => request()->is('sejarah*')],
            ['label' => 'Angkatan', 'url' => '/angkatan', 'active' => request()->is('angkatan*')],
            ['label' => 'Galeri', 'url' => '/galeri', 'active' => request()->is('galeri*')],
            ['label' => 'Guru', 'url' => '/guru', 'active' => request()->is('guru*')],
            ['label' => 'Memorial', 'url' => '/memorial', 'active' => request()->is('memorial*')],
            ['label' => 'Tentang', 'url' => '/tentang', 'active' => request()->is('tentang*')],
        ];
    @endphp

    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-stone-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between h-16 gap-4">
                <a href="{{ url('/') }}" class="font-bold tracking-tight text-lg text-stone-900 shrink-0">
                    AQURLAST 24
                </a>

                <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-1 lg:gap-2">
                    @foreach ($navItems as $item)
                        <a
                            href="{{ url($item['url']) }}"
                            @class([
                                'px-3 py-2 rounded-md text-sm font-medium transition-colors whitespace-nowrap',
                                'text-amber-700 underline underline-offset-8 decoration-2 font-semibold bg-amber-50/70' => $item['active'],
                                'text-stone-600 hover:text-stone-900 hover:bg-stone-100' => ! $item['active'],
                            ])
                        >
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <button
                    type="button"
                    data-menu-toggle="mobile-public-menu"
                    aria-controls="mobile-public-menu"
                    aria-expanded="false"
                    aria-label="Buka menu navigasi"
                    class="md:hidden inline-flex items-center justify-center p-2 rounded-md text-stone-700 hover:text-stone-900 hover:bg-stone-100 focus:outline-none focus:ring-2 focus:ring-amber-600"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            <nav
                id="mobile-public-menu"
                aria-label="Navigasi seluler"
                class="hidden md:hidden pb-4 pt-2 border-t border-stone-200 space-y-1"
            >
                @foreach ($navItems as $item)
                    <a
                        href="{{ url($item['url']) }}"
                        @class([
                            'block px-3 py-2.5 rounded-md text-sm font-medium transition-colors',
                            'text-amber-800 bg-amber-50 font-semibold border-l-4 border-amber-600' => $item['active'],
                            'text-stone-700 hover:text-stone-900 hover:bg-stone-100' => ! $item['active'],
                        ])
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>
    </header>

    <main class="flex-1 w-full">
        @yield('content')
    </main>

    <footer class="bg-stone-900 text-stone-300 border-t border-stone-800 mt-auto">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-3 text-sm">
            <p class="font-semibold text-white">
                AQURLAST 24 — SMA Negeri 1 Ciawigebang, Angkatan 2024
            </p>
            <p class="text-stone-300">
                Dibuat oleh Kang, panitia Aqurlast Team
            </p>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pt-2 border-t border-stone-800">
                <a
                    href="https://sites.google.com/view/contoh-website245/beranda"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="text-amber-400 hover:text-amber-300 underline underline-offset-4 break-words"
                >
                    Situs lama (Google Sites, arsip)
                </a>
                <p class="text-xs text-stone-400">
                    Memorial — data dari situs lama
                </p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>


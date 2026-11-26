@extends('layouts.app')

@section('title', $gallery->judul . ' — AQURLAST 24')

@section('content')
    <section class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-6">
        <div class="space-y-3 animate-fade-in">
            <a
                href="{{ url('/galeri') }}"
                class="inline-flex items-center gap-1.5 text-sm font-medium text-stone-600 hover:text-stone-900"
            >
                <span>← Kembali ke Galeri</span>
            </a>

            <div class="bg-white border border-stone-200 rounded-xl p-5 sm:p-6 space-y-2 shadow-xs">
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-xs font-semibold text-amber-800">
                    {{ ucfirst($gallery->kategori) }}
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 tracking-tight break-words">
                    {{ $gallery->judul }}
                </h1>
                @if (filled($gallery->deskripsi))
                    <p class="text-sm sm:text-base text-stone-600 leading-relaxed break-words">
                        {{ $gallery->deskripsi }}
                    </p>
                @endif
            </div>
        </div>

        @if ($gallery->photos->isEmpty())
            <div class="bg-white border border-stone-200 rounded-xl p-8 text-center">
                <p class="text-sm sm:text-base text-stone-600">
                    Belum ada foto di galeri ini.
                </p>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
                @foreach ($gallery->photos as $index => $photo)
                    <button
                        type="button"
                        data-lightbox-open="{{ $index }}"
                        class="group text-left bg-white border border-stone-200 rounded-xl overflow-hidden hover:border-amber-500 transition-colors focus:outline-none focus:ring-2 focus:ring-amber-500 cursor-pointer"
                    >
                        <div class="aspect-[4/3] w-full bg-stone-200 overflow-hidden flex items-center justify-center p-2 text-center">
                            @if (filled($photo->path))
                                <img
                                    src="{{ asset('storage/' . ltrim($photo->path, '/')) }}"
                                    alt="{{ $photo->caption ?? $gallery->judul }}"
                                    class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300"
                                >
                            @else
                                <span class="text-xs sm:text-sm font-medium text-stone-600">
                                    Foto angkatan
                                </span>
                            @endif
                        </div>

                        @if (filled($photo->caption))
                            <p class="px-3 py-2 text-xs sm:text-sm text-stone-700 truncate">
                                {{ $photo->caption }}
                            </p>
                        @endif
                    </button>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Lightbox sederhana --}}
    <div
        id="gallery-lightbox"
        class="fixed inset-0 z-50 hidden bg-black/85 p-4 items-center justify-center"
        role="dialog"
        aria-modal="true"
        aria-label="Pratinjau foto"
    >
        <div id="lightbox-dialog" class="relative w-full max-w-3xl bg-stone-900 border border-stone-700 rounded-2xl overflow-hidden shadow-2xl">
            <div class="flex items-center justify-between px-4 py-3 border-b border-stone-800 text-stone-200 text-xs sm:text-sm">
                <span id="lightbox-counter">1 / 1</span>
                <button
                    type="button"
                    id="lightbox-close"
                    aria-label="Tutup lightbox"
                    class="w-9 h-9 inline-flex items-center justify-center rounded-lg bg-stone-800 hover:bg-stone-700 text-white font-bold text-lg cursor-pointer"
                >
                    ×
                </button>
            </div>

            <div class="relative bg-black flex items-center justify-center aspect-[4/3] w-full">
                <img
                    id="lightbox-image"
                    src=""
                    alt=""
                    class="hidden max-h-full max-w-full object-contain"
                >
                <div
                    id="lightbox-placeholder"
                    class="hidden w-full h-full bg-stone-800 items-center justify-center p-6 text-center"
                >
                    <span class="text-base sm:text-lg font-semibold text-stone-300">
                        Foto angkatan
                    </span>
                </div>

                <button
                    type="button"
                    id="lightbox-prev"
                    aria-label="Foto sebelumnya"
                    class="absolute left-2 sm:left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/60 hover:bg-black/85 text-white text-2xl flex items-center justify-center cursor-pointer"
                >
                    ‹
                </button>
                <button
                    type="button"
                    id="lightbox-next"
                    aria-label="Foto berikutnya"
                    class="absolute right-2 sm:right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/60 hover:bg-black/85 text-white text-2xl flex items-center justify-center cursor-pointer"
                >
                    ›
                </button>
            </div>

            <div class="px-4 py-3 bg-stone-900 border-t border-stone-800 min-h-[3rem] flex items-center">
                <p id="lightbox-caption" class="text-sm text-stone-200 break-words"></p>
            </div>
        </div>
    </div>

    @php
        $lightboxItems = $gallery->photos->map(fn ($photo): array => [
            'src' => filled($photo->path) ? asset('storage/' . ltrim($photo->path, '/')) : '',
            'caption' => $photo->caption ?? '',
        ])->values();
    @endphp

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const items = @json($lightboxItems);
                if (!items.length) {
                    return;
                }

                const lightbox = document.getElementById('gallery-lightbox');
                const dialog = document.getElementById('lightbox-dialog');
                const img = document.getElementById('lightbox-image');
                const placeholder = document.getElementById('lightbox-placeholder');
                const caption = document.getElementById('lightbox-caption');
                const counter = document.getElementById('lightbox-counter');
                const closeBtn = document.getElementById('lightbox-close');
                const prevBtn = document.getElementById('lightbox-prev');
                const nextBtn = document.getElementById('lightbox-next');

                let currentIndex = 0;

                const render = (index) => {
                    currentIndex = (index + items.length) % items.length;
                    const item = items[currentIndex];

                    if (item.src) {
                        img.src = item.src;
                        img.alt = item.caption || 'Foto angkatan';
                        img.classList.remove('hidden');
                        placeholder.classList.add('hidden');
                        placeholder.classList.remove('flex');
                    } else {
                        img.src = '';
                        img.classList.add('hidden');
                        placeholder.classList.remove('hidden');
                        placeholder.classList.add('flex');
                    }

                    caption.textContent = item.caption || 'Foto angkatan';
                    counter.textContent = `${currentIndex + 1} / ${items.length}`;
                };

                const openLightbox = (index) => {
                    render(index);
                    lightbox.classList.remove('hidden');
                    lightbox.classList.add('flex');
                    document.body.classList.add('overflow-hidden');
                };

                const closeLightbox = () => {
                    lightbox.classList.add('hidden');
                    lightbox.classList.remove('flex');
                    document.body.classList.remove('overflow-hidden');
                };

                document.querySelectorAll('[data-lightbox-open]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        openLightbox(Number(btn.getAttribute('data-lightbox-open')));
                    });
                });

                closeBtn.addEventListener('click', closeLightbox);
                prevBtn.addEventListener('click', () => render(currentIndex - 1));
                nextBtn.addEventListener('click', () => render(currentIndex + 1));

                lightbox.addEventListener('click', (event) => {
                    if (!dialog.contains(event.target)) {
                        closeLightbox();
                    }
                });

                document.addEventListener('keydown', (event) => {
                    if (lightbox.classList.contains('hidden')) {
                        return;
                    }
                    if (event.key === 'Escape') {
                        closeLightbox();
                    } else if (event.key === 'ArrowLeft') {
                        render(currentIndex - 1);
                    } else if (event.key === 'ArrowRight') {
                        render(currentIndex + 1);
                    }
                });
            });
        </script>
    @endpush
@endsection

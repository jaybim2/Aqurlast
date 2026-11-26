<div class="bg-white border border-stone-200 rounded-xl p-4 sm:p-5 flex flex-col justify-between gap-3 hover:border-amber-500 transition-colors">
    <a href="{{ url('/siswa/' . $siswa->slug) }}" class="flex items-start gap-3.5 group min-w-0">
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

        <div class="min-w-0 flex-1">
            <h3 class="font-bold text-stone-900 group-hover:text-amber-800 break-words">
                {{ $siswa->nama_lengkap }}
            </h3>
            <p class="text-xs sm:text-sm text-stone-600 mt-0.5">
                {{ $siswa->kelas?->nama ?? '-' }}
            </p>
            @if ($siswa->motto)
                <p class="text-xs text-stone-500 mt-2 line-clamp-2 italic">
                    “{{ $siswa->motto }}”
                </p>
            @endif
        </div>
    </a>

    @if ($siswa->izin_tampil && $siswa->instagram)
        @php
            $igHandle = ltrim($siswa->instagram, '@/');
        @endphp
        <div class="pt-2 border-t border-stone-100">
            <a
                href="https://instagram.com/{{ $igHandle }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-1.5 text-xs font-medium text-amber-700 hover:text-amber-900"
            >
                <span>{{ '@' . $igHandle }}</span>
            </a>
        </div>
    @endif
</div>


@php
    $footerPages = [
        ['label' => 'Beranda', 'route' => 'beranda'],
        ['label' => 'Tentang', 'route' => 'tentang'],
        ['label' => 'Kepengurusan', 'route' => 'kepengurusan'],
        ['label' => 'Program Kerja', 'route' => 'program-kerja'],
        ['label' => 'Berita', 'route' => 'berita'],
        ['label' => 'Prestasi', 'route' => 'prestasi'],
    ];
@endphp

<footer class="bg-foreground text-white mt-20">
    <div class="max-w-7xl mx-auto px-6 py-14 grid grid-cols-1 md:grid-cols-4 gap-10">
        <div class="md:col-span-2">
            <div class="flex items-center gap-2.5 mb-4">
                <div class="w-9 h-9 rounded-xl bg-accent flex items-center justify-center">
                    <span class="text-white font-bold text-sm">A</span>
                </div>
                <span class="font-bold text-xl tracking-tight">AOWASIANGKO</span>
            </div>
            <p class="text-white/60 text-sm leading-relaxed max-w-xs">
                Organisasi mahasiswa yang berkomitmen mengembangkan potensi akademik, kepemimpinan, dan kewirausahaan anggotanya.
            </p>
            <div class="flex gap-3 mt-5">
                @foreach (['facebook', 'instagram', 'youtube', 'twitter'] as $icon)
                    <button class="w-9 h-9 rounded-full bg-white/10 hover:bg-accent transition-colors flex items-center justify-center">
                        <i data-lucide="{{ $icon }}" class="w-4 h-4"></i>
                    </button>
                @endforeach
            </div>
        </div>
        <div>
            <h4 class="font-semibold mb-4 text-sm uppercase tracking-wider text-white/80">Halaman</h4>
            <div class="space-y-2.5">
                @foreach ($footerPages as $p)
                    <a href="{{ route($p['route']) }}" class="block text-sm text-white/60 hover:text-white transition-colors">
                        {{ $p['label'] }}
                    </a>
                @endforeach
            </div>
        </div>
        <div>
            <h4 class="font-semibold mb-4 text-sm uppercase tracking-wider text-white/80">Kontak</h4>
            <div class="space-y-3">
                <div class="flex items-start gap-2.5">
                    <i data-lucide="mail" class="w-4 h-4 mt-0.5 text-accent flex-shrink-0"></i>
                    <span class="text-sm text-white/60">aowasiangko9@gmail.com</span>
                </div>
                <div class="flex items-start gap-2.5">
                    <i data-lucide="phone" class="w-4 h-4 mt-0.5 text-accent flex-shrink-0"></i>
                    <div class="text-sm text-white/60">
                        <div>Ketua: +62 813-4862-820</div>
                        <div>Sekretaris: +62 813-1357-2137</div>
                    </div>
                </div>
                <div class="flex items-start gap-2.5">
                    <i data-lucide="map-pin" class="w-4 h-4 mt-0.5 text-accent flex-shrink-0"></i>
                    <span class="text-sm text-white/60">Waihaonh</span>
                </div>
            </div>
            
            {{-- Admin Access --}}
            <div class="mt-8 pt-6 border-t border-white/10">
                <a href="{{ route('admin.login') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 bg-accent/20 hover:bg-accent text-white rounded-lg text-sm font-medium transition-all duration-300 group">
                    <i data-lucide="shield-check" class="w-4 h-4 group-hover:scale-110 transition-transform"></i>
                    Panel Admin
                </a>
            </div>
        </div>
    </div>
    <div class="border-t border-white/10 py-5 text-center text-xs text-white/40">
        © {{ date('Y') }} AOWASIANGKO. Seluruh hak cipta dilindungi.
    </div>
</footer>

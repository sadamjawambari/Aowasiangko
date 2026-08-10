@php
    $mainLinks = [
        ['label' => 'Beranda', 'route' => 'beranda'],
        ['label' => 'Tentang', 'route' => 'tentang'],
        ['label' => 'Kepengurusan', 'route' => 'kepengurusan'],
        ['label' => 'Program Kerja', 'route' => 'program-kerja'],
        ['label' => 'Berita', 'route' => 'berita'],
        ['label' => 'Agenda', 'route' => 'agenda'],
        ['label' => 'Galeri', 'route' => 'galeri'],
    ];
    $moreLinks = [
        ['label' => 'Prestasi', 'route' => 'prestasi'],
        ['label' => 'Dokumen', 'route' => 'dokumen'],
        ['label' => 'Pendaftaran', 'route' => 'pendaftaran'],
        ['label' => 'Pengumuman', 'route' => 'pengumuman'],
        ['label' => 'Kontak', 'route' => 'kontak'],
        ['label' => 'FAQ', 'route' => 'faq'],
    ];
@endphp

<nav id="main-nav" class="fixed top-0 left-0 right-0 z-40 transition-all duration-300 bg-white border-b border-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex items-center justify-between h-16">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5" id="logo-link">
                <div class="w-9 h-9 rounded-xl bg-primary flex items-center justify-center">
                    <span class="text-white font-bold text-sm">A</span>
                </div>
                <span class="font-bold text-primary text-lg hidden sm:block tracking-tight">AOWASIANGKO</span>
            </a>

            <div class="hidden lg:flex items-center gap-0.5">
                @foreach ($mainLinks as $link)
                    <a href="{{ route($link['route']) }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs($link['route']) ? 'bg-secondary text-primary' : 'text-foreground hover:bg-muted' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach

                <div class="relative">
                    <button id="more-toggle" class="flex items-center gap-1 px-3 py-2 rounded-lg text-sm font-medium text-foreground hover:bg-muted transition-colors">
                        Lainnya <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                    </button>
                    <div id="more-dropdown" class="hidden absolute right-0 top-full mt-1 bg-card border border-border rounded-xl shadow-xl w-48 py-1 z-50">
                        @foreach ($moreLinks as $link)
                            <a href="{{ route($link['route']) }}" class="block w-full text-left px-4 py-2.5 text-sm text-foreground hover:bg-muted transition-colors">
                                {{ $link['label'] }}
                            </a>
                        @endforeach
                        
                        {{-- Hidden Admin Link --}}
                        <div class="border-t border-border mt-1 pt-1">
                            <a href="{{ route('admin.login') }}" id="admin-link" class="hidden w-full text-left px-4 py-2.5 text-sm text-primary hover:bg-muted transition-colors">
                                <i data-lucide="shield-check" class="w-3.5 h-3.5 inline mr-2"></i>
                                Panel Admin
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <button id="mobile-toggle" class="lg:hidden p-2 rounded-lg hover:bg-muted transition-colors text-foreground">
                <i data-lucide="menu" class="w-6 h-6"></i>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="hidden lg:hidden bg-white border-t border-border shadow-lg max-h-[80vh] overflow-y-auto">
        @foreach (array_merge($mainLinks, $moreLinks) as $link)
            <a href="{{ route($link['route']) }}"
               class="block w-full text-left px-6 py-3.5 text-sm font-medium border-b border-border/50 transition-colors {{ request()->routeIs($link['route']) ? 'bg-secondary text-primary' : 'text-foreground hover:bg-muted' }}">
                {{ $link['label'] }}
            </a>
        @endforeach
        
        {{-- Hidden Admin Link for Mobile --}}
        <a href="{{ route('admin.login') }}" id="mobile-admin-link" class="hidden w-full text-left px-6 py-3.5 text-sm font-medium bg-primary/5 text-primary transition-colors">
            <i data-lucide="shield-check" class="w-4 h-4 inline mr-2"></i>
            Panel Admin
        </a>
    </div>
</nav>

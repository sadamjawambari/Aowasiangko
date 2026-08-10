@extends('layouts.app')

@section('title', 'Galeri - AOWASIANGKO')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-24">
    @include('partials.section-title', ['tag' => 'Galeri', 'title' => 'Galeri Kegiatan', 'subtitle' => 'Dokumentasi visual kegiatan dan momen berharga AOWASIANGKO.'])

    <div class="flex gap-2 mb-8 justify-center">
        <button data-tab-btn="galeri" data-tab-value="foto" class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold transition-colors bg-primary text-white shadow-md">
            <i data-lucide="camera" class="w-4 h-4"></i>Foto
        </button>
        <button data-tab-btn="galeri" data-tab-value="video" class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold transition-colors bg-card border border-border text-foreground hover:bg-muted">
            <i data-lucide="youtube" class="w-4 h-4"></i>Video
        </button>
    </div>

    <div data-tab-panel="galeri" data-tab-value="foto" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
        @foreach ($photos as $p)
            <div class="group relative aspect-square overflow-hidden rounded-2xl bg-muted cursor-pointer">
                <img src="https://images.unsplash.com/{{ $p['src'] }}?w=400&h=400&fit=crop&auto=format" alt="{{ $p['caption'] }}"
                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                <div class="absolute inset-0 bg-foreground/0 group-hover:bg-foreground/55 transition-all flex items-end p-3">
                    <span class="text-white text-xs font-medium opacity-0 group-hover:opacity-100 transition-opacity">{{ $p['caption'] }}</span>
                </div>
            </div>
        @endforeach
    </div>

    <div data-tab-panel="galeri" data-tab-value="video" class="hidden grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach ($videos as $v)
            <div class="group relative bg-card border border-border rounded-2xl overflow-hidden cursor-pointer hover:shadow-lg transition-shadow">
                <div class="relative h-44 bg-muted">
                    <img src="https://images.unsplash.com/{{ $v['thumb'] }}?w=600&h=300&fit=crop&auto=format" alt="{{ $v['title'] }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-foreground/30 flex items-center justify-center">
                        <div class="w-14 h-14 bg-white/90 rounded-full flex items-center justify-center shadow-xl group-hover:scale-110 transition-transform">
                            <div class="w-0 h-0 border-t-8 border-b-8 border-l-[18px] border-transparent border-l-primary ml-1"></div>
                        </div>
                    </div>
                    <span class="absolute bottom-2 right-2 bg-black/70 text-white text-xs px-2 py-0.5 rounded-md">{{ $v['dur'] }}</span>
                </div>
                <div class="p-4">
                    <h4 class="font-semibold text-foreground text-sm">{{ $v['title'] }}</h4>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Berita - AOWASIANGKO')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-24">
    @include('partials.section-title', ['tag' => 'Berita', 'title' => 'Berita & Informasi', 'subtitle' => 'Informasi terkini seputar kegiatan dan perkembangan AOWASIANGKO.'])

    <div class="relative mb-8 max-w-md mx-auto">
        <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground"></i>
        <input type="text" data-search-input placeholder="Cari berita..."
               class="w-full pl-9 pr-4 py-2.5 rounded-xl bg-card border border-border text-sm focus:outline-none focus:ring-2 focus:ring-accent/40 focus:border-accent">
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($news as $n)
            <div data-search-item data-search-text="{{ $n['title'] }}" class="bg-card rounded-2xl border border-border overflow-hidden hover:shadow-xl transition-all duration-300 group">
                <div class="relative h-48 bg-muted overflow-hidden">
                    <img src="https://images.unsplash.com/{{ $n['image'] }}?w=600&h=300&fit=crop&auto=format" alt="{{ $n['title'] }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <span class="absolute top-3 left-3 bg-primary text-white text-xs px-2.5 py-1 rounded-full font-medium">{{ $n['category'] }}</span>
                </div>
                <div class="p-5">
                    <div class="flex items-center gap-1.5 text-xs text-muted-foreground mb-2"><i data-lucide="clock" class="w-3 h-3"></i>{{ $n['date'] }}</div>
                    <h3 class="font-bold text-foreground leading-snug mb-2 group-hover:text-primary transition-colors">{{ $n['title'] }}</h3>
                    <p class="text-sm text-muted-foreground line-clamp-3 leading-relaxed">{{ $n['excerpt'] }}</p>
                    <button class="mt-4 text-sm text-primary font-semibold hover:underline flex items-center gap-1">
                        Baca selengkapnya <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

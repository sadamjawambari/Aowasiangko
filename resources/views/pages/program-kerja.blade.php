@extends('layouts.app')

@section('title', 'Program Kerja - AOWASIANGKO')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-24">
    @include('partials.section-title', ['tag' => 'Program Kerja', 'title' => 'Rencana Kerja 2026', 'subtitle' => 'Berbagai program unggulan yang dirancang untuk memaksimalkan potensi setiap anggota.'])

    <div class="flex flex-wrap gap-2 mb-8 justify-center">
        @foreach (['Semua', 'Pendidikan', 'Keislaman', 'Keperempuanan', 'Infokom', 'Minat dan Bakat', 'Humas'] as $i => $d)
            <button data-filter-btn="{{ $d }}"
                    class="px-4 py-2 rounded-xl text-sm font-semibold transition-colors {{ $i === 0 ? 'bg-primary text-white' : 'bg-card border border-border text-foreground hover:bg-muted' }}">
                {{ $d }}
            </button>
        @endforeach
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach ($programs as $p)
            <div data-filter-item="{{ $p['division'] }}" class="bg-card border border-border rounded-2xl p-5 hover:shadow-md hover:border-accent transition-all">
                <div class="flex items-start justify-between mb-3">
                    <span class="text-xs font-bold text-accent uppercase tracking-wide">{{ $p['division'] }}</span>
                    @php
                        $statusColor = match($p['status']) {
                            'Berjalan' => 'blue',
                            'Selesai' => 'green',
                            'Perencanaan' => 'yellow',
                            default => 'gray',
                        };
                    @endphp
                    @include('partials.badge', ['color' => $statusColor, 'text' => $p['status']])
                </div>
                <h4 class="font-bold text-foreground mb-2">{{ $p['name'] }}</h4>
                <p class="text-sm text-muted-foreground mb-4 leading-relaxed">{{ $p['desc'] }}</p>
                <div class="flex items-center gap-1.5 text-xs text-muted-foreground">
                    <i data-lucide="calendar" class="w-3 h-3"></i>{{ $p['quarter'] }}
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

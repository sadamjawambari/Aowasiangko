@extends('layouts.app')

@section('title', 'Kepengurusan - AOWASIANGKO')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-24">
    @include('partials.section-title', ['tag' => 'Kepengurusan', 'title' => 'Pengurus AOWASIANGKO 2024–2025', 'subtitle' => 'Kenali para pemimpin yang berdedikasi dalam menggerakkan roda organisasi.'])

    <h3 class="text-lg font-bold text-foreground mb-5">Pengurus Inti</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-5 mb-14">
        @foreach ($pengurus as $p)
            <div class="bg-card border border-border rounded-2xl overflow-hidden hover:shadow-lg transition-shadow group">
                <div class="relative h-52 bg-muted overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=300&h=300&fit=crop&auto=format" alt="{{ $p['name'] }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-foreground/80 to-transparent p-3">
                        <span class="text-white/80 text-xs font-medium">{{ $p['period'] }}</span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="text-xs font-bold text-accent uppercase tracking-wide">{{ $p['role'] }}</span>
                    <h4 class="font-bold text-foreground mt-1 mb-2">{{ $p['name'] }}</h4>
                    <p class="text-xs text-muted-foreground leading-relaxed mb-2">{{ $p['bio'] }}</p>
                    <div class="flex items-center gap-1.5 text-xs text-muted-foreground">
                        <i data-lucide="phone" class="w-3 h-3"></i>{{ $p['phone'] }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @php
        $divisions = [
            'Bidang Pendidikan' => $divisiKetua->where('division', 'Bidang Pendidikan'),
            'Bidang Keislaman' => $divisiKetua->where('division', 'Bidang Keislaman'),
            'Bidang Keperempuanan' => $divisiKetua->where('division', 'Bidang Keperempuanan'),
            'Bidang Infokom' => $divisiKetua->where('division', 'Bidang Infokom'),
            'Bidang Minat dan Bakat' => $divisiKetua->where('division', 'Bidang Minat dan Bakat'),
            'Bidang Humas' => $divisiKetua->where('division', 'Bidang Humas'),
        ];
    @endphp

    @foreach ($divisions as $divisionName => $members)
        @if ($members->count() > 0)
            <h3 class="text-lg font-bold text-foreground mb-5 mt-10">{{ $divisionName }}</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($members as $d)
                    <div class="bg-card border border-border rounded-2xl overflow-hidden hover:shadow-lg transition-shadow group">
                        <div class="relative h-40 bg-muted overflow-hidden">
                            <img src="https://images.unsplash.com/{{ $d['photo'] }}?w=300&h=250&fit=crop&auto=format" alt="{{ $d['name'] }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="p-4">
                            <span class="text-xs font-bold text-primary uppercase tracking-wide">{{ $d['position'] }}</span>
                            <h4 class="font-bold text-foreground mt-1 mb-2">{{ $d['name'] }}</h4>
                            <p class="text-xs text-muted-foreground leading-relaxed">{{ $d['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    @endforeach
</div>
@endsection

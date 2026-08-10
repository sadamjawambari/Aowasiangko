@extends('layouts.app')

@section('title', 'Prestasi - AOWASIANGKO')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-24">
    @include('partials.section-title', ['tag' => 'Prestasi', 'title' => 'Capaian & Penghargaan', 'subtitle' => 'Bukti nyata dedikasi dan kerja keras seluruh anggota AOWASIANGKO.'])

    <div class="space-y-4">
        @foreach ($achievements as $a)
            <div class="flex gap-5 bg-card border border-border rounded-2xl p-6 hover:shadow-md hover:border-accent transition-all">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-secondary rounded-xl flex items-center justify-center">
                        <i data-lucide="award" class="w-5.5 h-5.5 text-primary"></i>
                    </div>
                </div>
                <div class="flex-1">
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <h4 class="font-bold text-foreground">{{ $a['title'] }}</h4>
                        @php
                            $levelColor = $a['level'] === 'Nasional' ? 'green' : ($a['level'] === 'Regional' ? 'blue' : 'gray');
                        @endphp
                        @include('partials.badge', ['color' => $levelColor, 'text' => $a['level']])
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-sm text-muted-foreground">
                        <span class="flex items-center gap-1.5"><i data-lucide="calendar" class="w-3.5 h-3.5 text-accent"></i>{{ $a['year'] }}</span>
                        <span class="flex items-center gap-1.5"><i data-lucide="globe" class="w-3.5 h-3.5 text-accent"></i>{{ $a['organizer'] }}</span>
                        <span class="flex items-center gap-1.5"><i data-lucide="users" class="w-3.5 h-3.5 text-accent"></i>{{ $a['members'] }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

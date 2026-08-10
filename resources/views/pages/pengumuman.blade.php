@extends('layouts.app')

@section('title', 'Pengumuman - AOWASIANGKO')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-24">
    @include('partials.section-title', ['tag' => 'Pengumuman', 'title' => 'Pengumuman Resmi', 'subtitle' => 'Informasi penting dan pengumuman terbaru dari pengurus AOWASIANGKO.'])

    @php
        $typeColors = ['Penting' => 'red', 'Info' => 'blue', 'Apresiasi' => 'green', 'Deadline' => 'yellow'];
    @endphp

    <div class="space-y-4">
        @foreach ($announcements as $p)
            <div class="bg-card border border-border rounded-2xl p-6 hover:shadow-md transition-shadow">
                <div class="flex flex-wrap items-start justify-between gap-3 mb-3">
                    <h4 class="font-bold text-foreground">{{ $p['title'] }}</h4>
                    <div class="flex items-center gap-2">
                        @include('partials.badge', ['color' => $typeColors[$p['type']] ?? 'gray', 'text' => $p['type']])
                        <span class="text-xs text-muted-foreground">{{ $p['date'] }}</span>
                    </div>
                </div>
                <p class="text-sm text-muted-foreground leading-relaxed">{{ $p['content'] }}</p>
            </div>
        @endforeach
    </div>
</div>
@endsection

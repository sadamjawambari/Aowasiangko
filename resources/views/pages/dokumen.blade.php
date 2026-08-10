@extends('layouts.app')

@section('title', 'Dokumen - AOWASIANGKO')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-24">
    @include('partials.section-title', ['tag' => 'Dokumen', 'title' => 'Dokumen Organisasi', 'subtitle' => 'Unduh dokumen resmi dan publikasi AOWASIANGKO.'])

    <div class="space-y-3">
        @foreach ($documents as $d)
            <div class="flex items-center gap-4 bg-card border border-border rounded-xl p-4 hover:border-accent transition-colors">
                <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i data-lucide="file-text" class="w-4.5 h-4.5 text-red-600"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <h4 class="font-semibold text-foreground text-sm">{{ $d['name'] }}</h4>
                    <div class="flex flex-wrap gap-3 text-xs text-muted-foreground mt-0.5">
                        <span>{{ $d['type'] }} · {{ $d['size'] }}</span>
                        <span>{{ $d['date'] }}</span>
                        <span>{{ $d['category'] }}</span>
                    </div>
                </div>
                <button class="flex items-center gap-1.5 text-primary text-sm font-semibold hover:underline flex-shrink-0">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i> Unduh
                </button>
            </div>
        @endforeach
    </div>
</div>
@endsection

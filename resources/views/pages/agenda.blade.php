@extends('layouts.app')

@section('title', 'Agenda - AOWASIANGKO')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-24">
    @include('partials.section-title', ['tag' => 'Agenda', 'title' => 'Jadwal Kegiatan', 'subtitle' => 'Daftar lengkap kegiatan dan acara yang akan diselenggarakan oleh AOWASIANGKO.'])

    <div class="space-y-4">
        @foreach ($agenda as $a)
            <div class="flex gap-5 bg-card border border-border rounded-2xl p-5 hover:border-accent transition-colors hover:shadow-md">
                <div class="flex-shrink-0 text-center w-16">
                    <div class="bg-primary text-white text-xs font-bold rounded-t-xl py-1.5">
                        {{ \Illuminate\Support\Carbon::parse($a['date'])->translatedFormat('M') }}
                    </div>
                    <div class="bg-secondary text-primary text-2xl font-extrabold rounded-b-xl py-1.5">
                        {{ \Illuminate\Support\Carbon::parse($a['date'])->format('d') }}
                    </div>
                </div>
                <div class="flex-1">
                    <div class="flex flex-wrap items-start justify-between gap-2 mb-2">
                        <h4 class="font-bold text-foreground">{{ $a['title'] }}</h4>
                        <span class="bg-secondary text-primary text-xs px-2.5 py-1 rounded-full font-medium">{{ $a['category'] }}</span>
                    </div>
                    <div class="flex flex-wrap gap-x-5 gap-y-1 text-sm text-muted-foreground">
                        <span class="flex items-center gap-1.5"><i data-lucide="clock" class="w-3.5 h-3.5 text-accent"></i>{{ $a['time'] }}</span>
                        <span class="flex items-center gap-1.5"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-accent"></i>{{ $a['location'] }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

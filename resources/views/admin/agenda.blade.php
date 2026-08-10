@extends('admin.layouts.app')
@section('title', 'Kelola Agenda')
@section('breadcrumb', 'Agenda')
@section('content')
    <div class="bg-card rounded-2xl border border-border p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-foreground">Kelola Agenda</h1>
                <p class="text-muted-foreground">Jadwal kegiatan organisasi</p>
            </div>
            <button class="px-4 py-2 bg-primary text-white rounded-xl font-medium flex items-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Tambah Agenda
            </button>
        </div>
        <div class="space-y-4">
            @foreach($agenda as $item)
                <div class="border border-border rounded-xl p-4 hover:bg-muted/50">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="font-semibold text-foreground mb-2">{{ $item['title'] }}</h3>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm text-muted-foreground">
                                <div><i data-lucide="calendar" class="w-4 h-4 inline mr-1"></i> {{ date('d M Y', strtotime($item['date'])) }}</div>
                                <div><i data-lucide="clock" class="w-4 h-4 inline mr-1"></i> {{ $item['time'] }} WIB</div>
                                <div><i data-lucide="map-pin" class="w-4 h-4 inline mr-1"></i> {{ $item['location'] }}</div>
                                <div><span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs">{{ $item['category'] }}</span></div>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <button class="p-2 hover:bg-muted rounded-lg">
                                <i data-lucide="edit" class="w-4 h-4 text-blue-600"></i>
                            </button>
                            <button class="p-2 hover:bg-muted rounded-lg">
                                <i data-lucide="trash-2" class="w-4 h-4 text-red-600"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
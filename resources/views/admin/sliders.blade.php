@extends('admin.layouts.app')
@section('title', 'Kelola Slider')
@section('breadcrumb', 'Slider / Banner')
@section('content')
    <div class="bg-card rounded-2xl border border-border p-6 mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-foreground">Slider / Banner</h1>
                <p class="text-muted-foreground">Atur banner slideshow halaman beranda</p>
            </div>
            <button class="px-4 py-2 bg-primary text-white rounded-xl font-medium flex items-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Tambah Slide
            </button>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($sliders as $slider)
            <div class="bg-card rounded-xl border border-border overflow-hidden">
                <div class="aspect-video bg-muted relative">
                    <img src="https://images.unsplash.com/{{ $slider['image'] }}?w=600&h=300&fit=crop" 
                         alt="{{ $slider['title'] }}" 
                         class="w-full h-full object-cover">
                    <div class="absolute top-3 right-3">
                        <span class="px-3 py-1 text-xs font-medium rounded-full {{ $slider['status'] === 'Aktif' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                            {{ $slider['status'] }}
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-foreground mb-3">{{ $slider['title'] }}</h3>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-muted-foreground">Urutan: {{ $slider['order'] }}</span>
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
            </div>
        @endforeach
    </div>
@endsection
@extends('admin.layouts.app')
@section('title', 'Kelola Galeri')
@section('breadcrumb', 'Galeri')
@section('content')
    <div class="bg-card rounded-2xl border border-border p-6 mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-foreground">Kelola Galeri</h1>
                <p class="text-muted-foreground">Upload dan kelola foto dokumentasi kegiatan</p>
            </div>
            <button class="px-4 py-2 bg-primary text-white rounded-xl font-medium flex items-center gap-2">
                <i data-lucide="upload" class="w-4 h-4"></i>
                Upload Foto
            </button>
        </div>
    </div>
    
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($photos as $photo)
            <div class="bg-card rounded-xl border border-border overflow-hidden group hover:shadow-lg transition-shadow">
                <div class="aspect-square bg-muted relative">
                    <img src="https://images.unsplash.com/{{ $photo['src'] }}?w=400&h=400&fit=crop" 
                         alt="{{ $photo['caption'] }}" 
                         class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <button class="p-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
                <div class="p-3">
                    <p class="text-sm font-medium text-foreground">{{ $photo['caption'] }}</p>
                </div>
            </div>
        @endforeach
        
        {{-- Upload Box --}}
        <div class="aspect-square border-2 border-dashed border-border rounded-xl flex items-center justify-center bg-muted/50 hover:bg-muted transition-colors cursor-pointer">
            <div class="text-center">
                <i data-lucide="plus" class="w-8 h-8 text-muted-foreground mx-auto mb-2"></i>
                <p class="text-sm text-muted-foreground font-medium">Upload Foto</p>
            </div>
        </div>
    </div>
@endsection
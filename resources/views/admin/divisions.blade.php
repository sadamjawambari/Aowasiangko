@extends('admin.layouts.app')

@section('title', 'Kelola Divisi')
@section('breadcrumb', 'Divisi')

@section('content')
    <div class="bg-card rounded-2xl border border-border p-6 mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-foreground">Kelola Divisi</h1>
                <p class="text-muted-foreground">Overview divisi dan struktur organisasi AOWASIANGKO</p>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($divisions as $division)
            <div class="bg-card rounded-2xl border border-border p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center">
                        <i data-lucide="building-2" class="w-6 h-6 text-primary"></i>
                    </div>
                    <button class="p-2 hover:bg-muted rounded-lg transition-colors">
                        <i data-lucide="edit" class="w-4 h-4 text-blue-600"></i>
                    </button>
                </div>
                
                <h3 class="text-xl font-bold text-foreground mb-2">{{ $division['name'] }}</h3>
                
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-muted-foreground">Ketua:</span>
                        <span class="font-medium text-foreground">{{ $division['leader'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted-foreground">Anggota:</span>
                        <span class="font-bold text-primary">{{ $division['members'] }} orang</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted-foreground">Program:</span>
                        <span class="font-medium text-accent">{{ $division['programs'] }} program</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
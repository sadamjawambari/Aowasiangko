@extends('layouts.app')

@section('title', 'Akses Admin - AOWASIANGKO')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-primary to-foreground flex items-center justify-center p-6">
    <div class="max-w-md w-full">
        
        {{-- Card --}}
        <div class="bg-card rounded-2xl border border-border p-8 shadow-2xl">
            
            {{-- Header --}}
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-primary rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <span class="text-white font-bold text-2xl">A</span>
                </div>
                <h1 class="text-2xl font-bold text-foreground mb-2">Panel Admin</h1>
                <p class="text-muted-foreground">Akses administratif AOWASIANGKO</p>
            </div>
            
            {{-- Quick Access Buttons --}}
            <div class="space-y-4">
                
                {{-- Admin Login --}}
                <a href="{{ route('admin.login') }}" 
                   class="w-full bg-primary hover:bg-primary/90 text-white font-semibold py-4 px-6 rounded-xl transition-colors flex items-center justify-center gap-3 group">
                    <i data-lucide="shield-check" class="w-5 h-5 group-hover:scale-110 transition-transform"></i>
                    <span>Login Admin</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
                
                {{-- Back to Website --}}
                <a href="{{ route('beranda') }}" 
                   class="w-full bg-muted hover:bg-muted/80 text-foreground font-medium py-3 px-6 rounded-xl transition-colors flex items-center justify-center gap-3">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span>Kembali ke Website</span>
                </a>
                
            </div>
            
            {{-- Info --}}
            <div class="mt-8 pt-6 border-t border-border">
                <div class="bg-accent/10 rounded-xl p-4">
                    <div class="flex items-start gap-3">
                        <i data-lucide="info" class="w-5 h-5 text-accent flex-shrink-0 mt-0.5"></i>
                        <div class="text-sm">
                            <p class="font-medium text-foreground mb-1">Akses Terbatas</p>
                            <p class="text-muted-foreground">
                                Halaman ini khusus untuk administrator AOWASIANGKO. 
                                Gunakan kredensial yang valid untuk mengakses panel admin.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        
        {{-- Footer Info --}}
        <div class="text-center mt-6">
            <p class="text-white/80 text-sm">
                Demo: gunakan password <span class="font-mono bg-white/20 px-2 py-1 rounded font-semibold">"admin123"</span>
            </p>
        </div>
        
    </div>
</div>
@endsection
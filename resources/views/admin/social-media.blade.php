@extends('admin.layouts.app')
@section('title', 'Media Sosial')
@section('breadcrumb', 'Media Sosial')
@section('content')
    <div class="bg-card rounded-2xl border border-border p-6">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-foreground mb-2">Media Sosial</h1>
            <p class="text-muted-foreground">Update link dan kontak resmi organisasi</p>
        </div>
        
        <form class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-medium text-foreground flex items-center gap-2">
                        <i data-lucide="instagram" class="w-4 h-4"></i>
                        Instagram
                    </label>
                    <input type="text" value="{{ $socialData['instagram'] }}" class="w-full px-4 py-3 border border-border rounded-xl bg-background focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>
                
                <div class="space-y-2">
                    <label class="text-sm font-medium text-foreground flex items-center gap-2">
                        <i data-lucide="facebook" class="w-4 h-4"></i>
                        Facebook
                    </label>
                    <input type="text" value="{{ $socialData['facebook'] }}" class="w-full px-4 py-3 border border-border rounded-xl bg-background focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>
                
                <div class="space-y-2">
                    <label class="text-sm font-medium text-foreground flex items-center gap-2">
                        <i data-lucide="youtube" class="w-4 h-4"></i>
                        YouTube
                    </label>
                    <input type="text" value="{{ $socialData['youtube'] }}" class="w-full px-4 py-3 border border-border rounded-xl bg-background focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>
                
                <div class="space-y-2">
                    <label class="text-sm font-medium text-foreground flex items-center gap-2">
                        <i data-lucide="twitter" class="w-4 h-4"></i>
                        Twitter/X
                    </label>
                    <input type="text" value="{{ $socialData['twitter'] }}" class="w-full px-4 py-3 border border-border rounded-xl bg-background focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>
                
                <div class="space-y-2">
                    <label class="text-sm font-medium text-foreground flex items-center gap-2">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                        Email
                    </label>
                    <input type="email" value="{{ $socialData['email'] }}" class="w-full px-4 py-3 border border-border rounded-xl bg-background focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>
                
                <div class="space-y-2">
                    <label class="text-sm font-medium text-foreground flex items-center gap-2">
                        <i data-lucide="phone" class="w-4 h-4"></i>
                        Telepon
                    </label>
                    <input type="tel" value="{{ $socialData['phone'] }}" class="w-full px-4 py-3 border border-border rounded-xl bg-background focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>
            </div>
            
            <div class="flex justify-end pt-6 border-t border-border">
                <button type="submit" class="px-6 py-3 bg-primary hover:bg-primary/90 text-white rounded-xl font-medium flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
@extends('layouts.app')

@section('title', 'Kontak - AOWASIANGKO')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-24">
    @include('partials.section-title', ['tag' => 'Kontak', 'title' => 'Hubungi Kami', 'subtitle' => 'Ada pertanyaan atau ingin berkolaborasi? Kami siap membantu.'])

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
        <div class="lg:col-span-2 space-y-5">
            @foreach ([
                ['icon' => 'mail', 'label' => 'Email', 'value' => 'aowasiangko9@gmail.com'],
                ['icon' => 'phone', 'label' => 'Telepon Ketua', 'value' => '+62 813-4862-820'],
                ['icon' => 'phone', 'label' => 'Telepon Sekretaris', 'value' => '+62 813-1357-2137'],
                ['icon' => 'map-pin', 'label' => 'Alamat', 'value' => 'Waihaonh'],
                ['icon' => 'clock', 'label' => 'Jam Operasional', 'value' => 'Senin–Jumat, 09.00–17.00 WIB'],
            ] as $item)
                <div class="flex gap-4 bg-card border border-border rounded-xl p-4">
                    <div class="w-10 h-10 bg-secondary rounded-xl flex items-center justify-center flex-shrink-0">
                        <i data-lucide="{{ $item['icon'] }}" class="w-4.5 h-4.5 text-primary"></i>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-muted-foreground uppercase mb-0.5">{{ $item['label'] }}</p>
                        <p class="text-sm text-foreground font-medium">{{ $item['value'] }}</p>
                    </div>
                </div>
            @endforeach

            <div class="bg-card border border-border rounded-xl p-5">
                <p class="text-sm font-semibold text-foreground mb-3">Media Sosial</p>
                <div class="flex gap-3">
                    @foreach ([['icon' => 'instagram', 'label' => '@aowasiangko'], ['icon' => 'facebook', 'label' => 'AOWASIANGKO'], ['icon' => 'youtube', 'label' => 'AOWASIANGKO TV']] as $s)
                        <div class="flex items-center gap-2 text-xs text-muted-foreground">
                            <i data-lucide="{{ $s['icon'] }}" class="w-4 h-4 text-primary"></i>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="lg:col-span-3 bg-card border border-border rounded-2xl p-8">
            @if (session('sent'))
                <div class="text-center py-10">
                    <i data-lucide="check-circle" class="w-12 h-12 text-primary mx-auto mb-4"></i>
                    <h3 class="font-bold text-foreground text-lg mb-2">Pesan Terkirim!</h3>
                    <p class="text-muted-foreground text-sm">Kami akan membalas dalam 1×24 jam kerja.</p>
                    <a href="{{ route('kontak') }}" class="inline-block mt-6 px-5 py-2.5 bg-primary text-white rounded-xl text-sm font-semibold">Kirim Pesan Lain</a>
                </div>
            @else
                <form method="POST" action="{{ route('kontak.submit') }}" class="space-y-4">
                    @csrf
                    <h3 class="font-bold text-foreground text-lg mb-1">Kirim Pesan</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-foreground">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name') }}" placeholder="John Doe"
                                   class="w-full px-3 py-2.5 rounded-lg bg-muted border border-border text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-accent/40 focus:border-accent transition-all">
                            @error('name')<p class="text-xs text-destructive">{{ $message }}</p>@enderror
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-foreground">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="email@contoh.com"
                                   class="w-full px-3 py-2.5 rounded-lg bg-muted border border-border text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-accent/40 focus:border-accent transition-all">
                            @error('email')<p class="text-xs text-destructive">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-foreground">Subjek</label>
                        <input type="text" name="subject" value="{{ old('subject') }}" placeholder="Topik pesan Anda"
                               class="w-full px-3 py-2.5 rounded-lg bg-muted border border-border text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-accent/40 focus:border-accent transition-all">
                        @error('subject')<p class="text-xs text-destructive">{{ $message }}</p>@enderror
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-foreground">Pesan</label>
                        <textarea name="message" rows="5" placeholder="Tulis pesan Anda di sini..."
                                  class="w-full px-3 py-2.5 rounded-lg bg-muted border border-border text-sm focus:outline-none focus:ring-2 focus:ring-accent/40 focus:border-accent transition-all resize-none">{{ old('message') }}</textarea>
                        @error('message')<p class="text-xs text-destructive">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="w-full py-3 bg-primary text-white font-bold rounded-xl hover:bg-foreground transition-colors">
                        Kirim Pesan
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection

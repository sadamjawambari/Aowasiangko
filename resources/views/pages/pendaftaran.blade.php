@extends('layouts.app')

@section('title', 'Pendaftaran Anggota - AOWASIANGKO')

@section('content')
@if (session('success'))
    <div class="max-w-xl mx-auto px-6 py-32 text-center">
        <div class="w-20 h-20 bg-secondary rounded-full flex items-center justify-center mx-auto mb-6">
            <i data-lucide="check-circle" class="w-10 h-10 text-primary"></i>
        </div>
        <h2 class="text-2xl font-bold text-foreground mb-3">Pendaftaran Berhasil!</h2>
        <p class="text-muted-foreground leading-relaxed">Terima kasih telah mendaftar. Tim kami akan menghubungi Anda melalui email dalam 3–5 hari kerja untuk informasi selanjutnya.</p>
        <a href="{{ route('pendaftaran') }}" class="inline-block mt-8 px-6 py-2.5 bg-primary text-white font-semibold rounded-xl hover:bg-foreground transition-colors">
            Kembali ke Form
        </a>
    </div>
@else
    <div class="max-w-2xl mx-auto px-6 py-24">
        @include('partials.section-title', ['tag' => 'Pendaftaran', 'title' => 'Daftar Anggota Baru', 'subtitle' => 'Lengkapi formulir berikut untuk bergabung dengan AOWASIANGKO. Gratis!'])

        <div class="bg-card border border-border rounded-2xl p-8 shadow-sm">
            <form method="POST" action="{{ route('pendaftaran.submit') }}" class="space-y-5">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-foreground">Nama Lengkap *</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama sesuai KTP"
                               class="w-full px-3 py-2.5 rounded-lg bg-muted border border-border text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-accent/40 focus:border-accent transition-all">
                        @error('name')<p class="text-xs text-destructive">{{ $message }}</p>@enderror
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-foreground">NIM *</label>
                        <input type="text" name="nim" value="{{ old('nim') }}" placeholder="Nomor Induk Mahasiswa"
                               class="w-full px-3 py-2.5 rounded-lg bg-muted border border-border text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-accent/40 focus:border-accent transition-all">
                        @error('nim')<p class="text-xs text-destructive">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-foreground">Email Aktif *</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="email@contoh.com"
                               class="w-full px-3 py-2.5 rounded-lg bg-muted border border-border text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-accent/40 focus:border-accent transition-all">
                        @error('email')<p class="text-xs text-destructive">{{ $message }}</p>@enderror
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-foreground">No. Handphone *</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="+62 xxx-xxxx-xxxx"
                               class="w-full px-3 py-2.5 rounded-lg bg-muted border border-border text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-accent/40 focus:border-accent transition-all">
                        @error('phone')<p class="text-xs text-destructive">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-foreground">Pilihan Divisi *</label>
                        <select name="division" class="w-full px-3 py-2.5 rounded-lg bg-muted border border-border text-sm text-foreground focus:outline-none focus:ring-2 focus:ring-accent/40 focus:border-accent transition-all">
                            @foreach (['Akademik', 'Humas', 'PSDM', 'Kewirausahaan'] as $div)
                                <option value="{{ $div }}" {{ old('division') === $div ? 'selected' : '' }}>{{ $div }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-foreground">Angkatan / Tahun Masuk *</label>
                        <input type="text" name="year" value="{{ old('year') }}" placeholder="2024"
                               class="w-full px-3 py-2.5 rounded-lg bg-muted border border-border text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-accent/40 focus:border-accent transition-all">
                        @error('year')<p class="text-xs text-destructive">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-foreground">Motivasi Bergabung *</label>
                    <textarea name="motivation" rows="4" placeholder="Ceritakan motivasi Anda bergabung dengan AOWASIANGKO..."
                              class="w-full px-3 py-2.5 rounded-lg bg-muted border border-border text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-accent/40 focus:border-accent transition-all resize-none">{{ old('motivation') }}</textarea>
                    @error('motivation')<p class="text-xs text-destructive">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="w-full py-3 bg-primary text-white font-bold rounded-xl hover:bg-foreground transition-colors shadow-md">
                    Kirim Pendaftaran
                </button>
                <p class="text-xs text-center text-muted-foreground">* Semua field wajib diisi. Data Anda aman bersama kami.</p>
            </form>
        </div>
    </div>
@endif
@endsection

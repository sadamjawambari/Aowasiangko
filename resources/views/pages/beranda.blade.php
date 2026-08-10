@extends('layouts.app')

@section('title', 'AOWASIANGKO - Beranda')

@section('content')
<div>
    {{-- Hero --}}
    <section class="relative min-h-[92vh] flex items-center overflow-hidden">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=1600&h=900&fit=crop&auto=format"
                 alt="AOWASIANGKO Hero" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-foreground/90 via-foreground/70 to-transparent"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-6 py-24">
            <div class="max-w-xl">
                <span class="inline-block bg-accent/20 text-accent border border-accent/30 text-xs font-semibold px-3 py-1.5 rounded-full mb-5 uppercase tracking-widest">
                    Organisasi Mahasiswa
                </span>
                <h1 class="text-5xl md:text-6xl font-extrabold text-white leading-tight mb-5">
                    Tumbuh <span class="text-accent">Bersama</span>,<br>Berkembang Berdampak
                </h1>
                <p class="text-white/75 text-lg leading-relaxed mb-8">
                    AOWASIANGKO adalah wadah pengembangan diri mahasiswa — dari akademik, kepemimpinan, hingga kewirausahaan. Bergabunglah dan jadilah bagian dari perubahan.
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('pendaftaran') }}" class="px-6 py-3 bg-accent text-white font-semibold rounded-xl hover:bg-primary transition-colors shadow-lg">
                        Daftar Sekarang
                    </a>
                    <a href="{{ route('tentang') }}" class="px-6 py-3 bg-white/15 text-white font-semibold rounded-xl border border-white/30 hover:bg-white/25 transition-colors backdrop-blur-sm">
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section class="bg-primary py-14">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-8 text-white text-center">
            @foreach ([['n' => '32', 'l' => 'Anggota Aktif'], ['n' => '6', 'l' => 'Divisi Utama'], ['n' => '16', 'l' => 'Program Kerja'], ['n' => '5+', 'l' => 'Prestasi Nasional']] as $s)
                <div>
                    <div class="text-4xl font-extrabold text-accent">{{ $s['n'] }}</div>
                    <div class="text-white/70 text-sm mt-1 font-medium">{{ $s['l'] }}</div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Latest News --}}
    <section class="max-w-7xl mx-auto px-6 py-20">
        @include('partials.section-title', ['tag' => 'Terbaru', 'title' => 'Berita & Kabar Terkini', 'subtitle' => 'Ikuti perkembangan terbaru dari AOWASIANGKO — kegiatan, prestasi, dan informasi penting.'])
        
        @if(empty($news))
            <div class="text-center py-12">
                <div class="w-16 h-16 bg-muted rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="newspaper" class="w-8 h-8 text-muted-foreground"></i>
                </div>
                <h3 class="text-lg font-medium text-foreground mb-2">Belum Ada Berita</h3>
                <p class="text-muted-foreground">Berita terbaru akan segera hadir di sini</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($news as $n)
                    <a href="{{ route('berita') }}" class="bg-card rounded-2xl border border-border overflow-hidden hover:shadow-xl transition-all duration-300 group block">
                        <div class="relative h-48 bg-muted overflow-hidden">
                            <img src="https://images.unsplash.com/{{ $n['image'] }}?w=600&h=300&fit=crop&auto=format" alt="{{ $n['title'] }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-3 left-3 bg-primary text-white text-xs px-2.5 py-1 rounded-full font-medium">{{ $n['category'] }}</span>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center gap-1.5 text-xs text-muted-foreground mb-2">
                                <i data-lucide="clock" class="w-3 h-3"></i> {{ $n['date'] }}
                            </div>
                            <h3 class="font-bold text-foreground leading-snug mb-2 group-hover:text-primary transition-colors line-clamp-2">{{ $n['title'] }}</h3>
                            <p class="text-sm text-muted-foreground line-clamp-2 leading-relaxed">{{ $n['excerpt'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
            
            <div class="text-center mt-8">
                <a href="{{ route('berita') }}" class="inline-block px-6 py-2.5 border-2 border-primary text-primary font-semibold rounded-xl hover:bg-primary hover:text-white transition-colors text-sm">
                    Lihat Semua Berita →
                </a>
            </div>
        @endif
    </section>

    {{-- Upcoming Agenda --}}
    <section class="bg-card border-y border-border py-20">
        <div class="max-w-7xl mx-auto px-6">
            @include('partials.section-title', ['tag' => 'Agenda', 'title' => 'Kegiatan Mendatang', 'subtitle' => 'Jangan lewatkan berbagai program dan acara menarik yang akan segera hadir.'])
            
            @if(empty($agenda))
                <div class="text-center py-12">
                    <div class="w-16 h-16 bg-muted rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="calendar" class="w-8 h-8 text-muted-foreground"></i>
                    </div>
                    <h3 class="text-lg font-medium text-foreground mb-2">Belum Ada Agenda</h3>
                    <p class="text-muted-foreground">Jadwal kegiatan akan segera diumumkan</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($agenda as $a)
                        <div class="flex gap-4 bg-background rounded-xl p-4 border border-border hover:border-accent transition-colors">
                            <div class="flex-shrink-0 w-14 text-center">
                                <div class="bg-primary text-white text-xs font-bold rounded-t-lg py-1">{{ \Illuminate\Support\Carbon::parse($a['date'])->translatedFormat('M') }}</div>
                                <div class="bg-secondary text-primary text-2xl font-extrabold rounded-b-lg py-1">{{ \Illuminate\Support\Carbon::parse($a['date'])->format('d') }}</div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-semibold text-foreground text-sm leading-snug mb-1.5 line-clamp-2">{{ $a['title'] }}</h4>
                                <div class="flex flex-col gap-0.5 text-xs text-muted-foreground">
                                    <span class="flex items-center gap-1"><i data-lucide="clock" class="w-3 h-3"></i> {{ $a['time'] }}</span>
                                    <span class="flex items-center gap-1"><i data-lucide="map-pin" class="w-3 h-3"></i> <span class="truncate">{{ $a['location'] }}</span></span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div class="text-center mt-8">
                    <a href="{{ route('agenda') }}" class="inline-block px-6 py-2.5 border-2 border-primary text-primary font-semibold rounded-xl hover:bg-primary hover:text-white transition-colors text-sm">
                        Lihat Semua Agenda →
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- Gallery Preview --}}
    <section class="max-w-7xl mx-auto px-6 py-20">
        @include('partials.section-title', ['tag' => 'Galeri', 'title' => 'Momen Bersama Kami'])
        
        @if(empty($gallery))
            <div class="text-center py-12">
                <div class="w-16 h-16 bg-muted rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="image" class="w-8 h-8 text-muted-foreground"></i>
                </div>
                <h3 class="text-lg font-medium text-foreground mb-2">Belum Ada Galeri</h3>
                <p class="text-muted-foreground">Dokumentasi kegiatan akan segera hadir</p>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                @foreach ($gallery as $p)
                    <a href="{{ route('galeri') }}" class="group relative aspect-square overflow-hidden rounded-xl bg-muted block">
                        <img src="https://images.unsplash.com/{{ $p['src'] }}?w=400&h=400&fit=crop&auto=format" alt="{{ $p['caption'] }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-foreground/0 group-hover:bg-foreground/50 transition-all duration-300 flex items-end p-3">
                            <span class="text-white text-xs font-medium opacity-0 group-hover:opacity-100 transition-opacity">{{ $p['caption'] }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
            
            <div class="text-center mt-8">
                <a href="{{ route('galeri') }}" class="inline-block px-6 py-2.5 border-2 border-primary text-primary font-semibold rounded-xl hover:bg-primary hover:text-white transition-colors text-sm">
                    Lihat Semua Galeri →
                </a>
            </div>
        @endif
    </section>
</div>
@endsection

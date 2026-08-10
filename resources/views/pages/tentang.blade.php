@extends('layouts.app')

@section('title', 'Tentang Kami - AOWASIANGKO')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-24">
    @include('partials.section-title', ['tag' => 'Tentang Kami', 'title' => 'Mengenal AOWASIANGKO', 'subtitle' => 'Pelajari sejarah, visi misi, tujuan, dan struktur organisasi kami.'])

    <div class="flex flex-wrap gap-2 mb-10 justify-center">
        <button data-tab-btn="tentang" data-tab-value="sejarah" class="px-5 py-2.5 rounded-xl text-sm font-semibold transition-colors bg-primary text-white shadow-md">Sejarah</button>
        <button data-tab-btn="tentang" data-tab-value="visi-misi" class="px-5 py-2.5 rounded-xl text-sm font-semibold transition-colors bg-card border border-border text-foreground hover:bg-muted">Visi & Misi</button>
        <button data-tab-btn="tentang" data-tab-value="tujuan" class="px-5 py-2.5 rounded-xl text-sm font-semibold transition-colors bg-card border border-border text-foreground hover:bg-muted">Tujuan</button>
        <button data-tab-btn="tentang" data-tab-value="struktur" class="px-5 py-2.5 rounded-xl text-sm font-semibold transition-colors bg-card border border-border text-foreground hover:bg-muted">Struktur Organisasi</button>
    </div>

    <div class="bg-card rounded-2xl border border-border p-8">
        {{-- Sejarah --}}
        <div data-tab-panel="tentang" data-tab-value="sejarah" class="space-y-5 text-foreground leading-relaxed">
            <p class="text-lg font-semibold text-primary">Perjalanan Panjang Sebuah Organisasi</p>
            <p>Asosiasi Mahasiswa Mawasangka Ambon (AOWASIANGKO) merupakan wadah organisasi mahasiswa yang berasal dari Mawasangka, baik Mawasangka Induk, Mawasangka Tengah, maupun Mawasangka Timur, serta mereka yang memiliki ikatan atau garis keturunan dengan Mawasangka. Organisasi ini dibentuk sebagai respons terhadap meningkatnya jumlah mahasiswa asal Mawasangka di Ambon sekaligus sebagai sarana untuk mempererat persatuan, persaudaraan, dan hubungan antara mahasiswa dengan masyarakat Mawasangka.</p>
            <p>AOWASIANGKO secara resmi berdiri pada 6 September 2009 dan dideklarasikan di Perumnas Waiheru, Ambon, di kediaman Bapak Prof. Dr. Ruslin Hadanu, S.Pd., M.Si. Gagasan pembentukan organisasi ini dipelopori oleh Nazaruddin, S.Si., Hasan, S.Pd., Udin, S.T., dan Waode Jumiati, S.Si., sementara nama AOWASIANGKO diusulkan oleh Ummi Azzam. Pada masa awal berdirinya, AOWASIANGKO memiliki sekitar 12 anggota yang berasal dari mahasiswa angkatan 2007–2009.</p>
            <p>Sejak awal, AOWASIANGKO diarahkan untuk membentuk mahasiswa yang beradab, inovatif, kritis, tanggap, serta memiliki wawasan lokal dan nasional dengan berlandaskan nilai-nilai Islam. Organisasi ini juga bersifat independen dan mandiri, dengan tujuan agar mahasiswa mampu mengembangkan potensi serta memberikan kontribusi bagi kemajuan daerah dan bangsa.</p>
            <p>Dalam perkembangannya, AOWASIANGKO tidak hanya berfokus pada penguatan internal organisasi melalui kaderisasi, kajian, diskusi, dan pengembangan minat serta bakat, tetapi juga berperan dalam kehidupan masyarakat melalui kegiatan sosial, penyuluhan, seminar, serta keterlibatan dalam merespons berbagai persoalan yang dihadapi masyarakat Mawasangka dan Buton. Dengan demikian, sejarah AOWASIANGKO merupakan bagian dari perjalanan mahasiswa Mawasangka dalam membangun persatuan, mengembangkan kapasitas diri, serta memberikan kontribusi nyata bagi daerah dan masyarakat.</p>
        </div>

        {{-- Visi & Misi --}}
        <div data-tab-panel="tentang" data-tab-value="visi-misi" class="hidden space-y-8">
            <div class="bg-gradient-to-br from-primary to-foreground rounded-xl p-8 text-white">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center"><i data-lucide="star" class="w-5 h-5"></i></div>
                    <h3 class="text-xl font-bold">Visi</h3>
                </div>
                <p class="text-white/90 leading-relaxed text-lg font-medium italic">
                    "Mewujudkan kader yang semangat belajar, kreatif, inovatif, dan tanggung jawab dalam mengaktualisasikan potensi diri serta berkontribusi aktif bagi organisasi dan lingkungan sosial guna menopang tercapainya cita-cita organisasi."
                </p>
            </div>
            <div>
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 bg-secondary rounded-xl flex items-center justify-center"><i data-lucide="check-circle" class="w-5 h-5 text-primary"></i></div>
                    <h3 class="text-xl font-bold text-foreground">Misi</h3>
                </div>
                <div class="space-y-3">
                    @foreach ([
                        'Menghidupkan budaya keilmuan dan semangat belajar kader.',
                        'Mendorong kreativitas, inovasi, dan tanggung jawab dalam berorganisasi.',
                        'Membentuk kader yang peka sosial dan mampu berperan di ranah akademik, sosial, dan pengembangan diri.',
                    ] as $i => $m)
                        <div class="flex gap-3 p-4 bg-secondary/40 rounded-xl">
                            <span class="w-6 h-6 bg-primary text-white text-xs font-bold rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">{{ $i + 1 }}</span>
                            <p class="text-foreground text-sm leading-relaxed">{{ $m }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Tujuan --}}
        <div data-tab-panel="tentang" data-tab-value="tujuan" class="hidden space-y-4">
            <p class="text-lg font-semibold text-primary mb-4">Tujuan AOWASIANGKO:</p>
            <p class="text-muted-foreground mb-6 italic">"Terwujudnya insan akademis yang beradab, tanggap dan inovatif serta berwawasan nasional dan lokal yang berjiwa islami serta mampu mendarma baktikan segala kemampuannya pada daerah dan bangsa."</p>
            
            <p class="text-muted-foreground mb-6">AOWASIANGKO berkomitmen mewujudkan tujuan mulia melalui program-program terintegrasi:</p>
            @foreach ([
                ['icon' => 'book-open', 't' => 'Pengembangan Insan Akademis', 'd' => 'Membentuk kader yang unggul secara akademis dengan wawasan yang luas dan mendalam.'],
                ['icon' => 'heart', 't' => 'Karakter Beradab dan Islami', 'd' => 'Menumbuhkan akhlak mulia dan nilai-nilai keislaman dalam setiap aspek kehidupan.'],
                ['icon' => 'zap', 't' => 'Sikap Tanggap dan Inovatif', 'd' => 'Mengembangkan kemampuan merespons tantangan zaman dengan solusi kreatif dan inovatif.'],
                ['icon' => 'globe', 't' => 'Wawasan Nasional dan Lokal', 'd' => 'Membangun pemahaman mendalam tentang nilai-nilai kebangsaan dan kearifan lokal.'],
                ['icon' => 'users', 't' => 'Pengabdian untuk Bangsa', 'd' => 'Mendorong kontribusi nyata untuk kemajuan daerah dan pembangunan bangsa.'],
            ] as $item)
                <div class="flex gap-4 p-5 border border-border rounded-xl hover:border-accent transition-colors bg-background">
                    <div class="w-11 h-11 bg-secondary rounded-xl flex items-center justify-center flex-shrink-0">
                        <i data-lucide="{{ $item['icon'] }}" class="w-5 h-5 text-primary"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-foreground mb-1">{{ $item['t'] }}</h4>
                        <p class="text-sm text-muted-foreground leading-relaxed">{{ $item['d'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Struktur --}}
        <div data-tab-panel="tentang" data-tab-value="struktur" class="hidden text-center space-y-6">
            <div class="inline-block bg-primary text-white px-8 py-3 rounded-xl font-bold text-lg">Musyawarah Anggota</div>
            <div class="flex justify-center"><div class="w-px h-8 bg-border"></div></div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                @foreach ([
                    ['role' => 'Sekretaris Umum', 'border' => 'border-accent'],
                    ['role' => 'Ketua Umum', 'border' => 'border-primary'],
                    ['role' => 'Bendahara Umum', 'border' => 'border-accent'],
                ] as $r)
                    <div class="bg-card border-2 {{ $r['border'] }} rounded-xl p-3 text-sm font-semibold text-foreground">{{ $r['role'] }}</div>
                @endforeach
            </div>
            <div class="flex justify-center"><div class="w-px h-8 bg-border"></div></div>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                @foreach (['Bidang Pendidikan', 'Bidang Keislaman', 'Bidang Keperempuanan', 'Bidang Infokom', 'Bidang Minat & Bakat', 'Bidang Humas'] as $d)
                    <div class="bg-secondary border border-border rounded-xl p-3 text-sm font-semibold text-primary">{{ $d }}</div>
                @endforeach
            </div>
            <div class="flex justify-center"><div class="w-px h-8 bg-border"></div></div>
            <div class="bg-muted rounded-xl p-4 text-sm font-medium text-muted-foreground max-w-xs mx-auto">32 Anggota Aktif</div>
        </div>
    </div>
</div>
@endsection

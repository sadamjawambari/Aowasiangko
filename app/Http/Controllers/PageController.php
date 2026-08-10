<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // ── Data contoh (dummy) ──────────────────────────────────────
    // Nantinya data ini sebaiknya dipindahkan ke database (model + migration),
    // tapi untuk saat ini kita simpan sebagai array PHP dulu agar tampilan bisa langsung jalan.

    private function newsData()
    {
        return [];
    }

    private function agendaData()
    {
        return [];
    }

    private function achievementData()
    {
        return [];
    }

    private function programData()
    {
        return [
            // Bidang Pendidikan
            ['division' => 'Pendidikan', 'name' => 'Kajian Mingguan', 'desc' => 'Diskusi rutin mingguan untuk meningkatkan wawasan keilmuan anggota', 'status' => 'Berjalan', 'quarter' => 'Q1-Q4 2024'],
            ['division' => 'Pendidikan', 'name' => 'Mentoring', 'desc' => 'Program bimbingan personal untuk pengembangan akademik anggota', 'status' => 'Berjalan', 'quarter' => 'Q1-Q4 2024'],
            ['division' => 'Pendidikan', 'name' => 'Memperingati Hari Nasional', 'desc' => 'Kegiatan memperingati hari-hari bersejarah nasional Indonesia', 'status' => 'Perencanaan', 'quarter' => 'Q2-Q3 2024'],
            ['division' => 'Pendidikan', 'name' => 'Kaderisasi', 'desc' => 'Program pelatihan kepemimpinan dan pembentukan karakter kader organisasi', 'status' => 'Perencanaan', 'quarter' => 'Q3 2024'],
            
            // Bidang Keislaman
            ['division' => 'Keislaman', 'name' => 'Memperingati Hari-hari Besar Islam', 'desc' => 'Peringatan hari besar Islam dan kajian keislaman rutin', 'status' => 'Berjalan', 'quarter' => 'Q1-Q4 2024'],
            ['division' => 'Keislaman', 'name' => 'Pengajian Aowasiangko', 'desc' => 'Kajian keislaman khusus untuk anggota Aowasiangko', 'status' => 'Berjalan', 'quarter' => 'Q1-Q4 2024'],
            ['division' => 'Keislaman', 'name' => 'Gebyar Ramadan Berkah', 'desc' => 'Rangkaian kegiatan menyambut dan memperingati bulan suci Ramadan', 'status' => 'Selesai', 'quarter' => 'Q1 2024'],
            
            // Bidang Keperempuanan
            ['division' => 'Keperempuanan', 'name' => 'Memperingati Hari-hari Besar Keperempuanan', 'desc' => 'Peringatan hari khusus perempuan dan kajian gender', 'status' => 'Perencanaan', 'quarter' => 'Q2-Q3 2024'],
            ['division' => 'Keperempuanan', 'name' => 'Sekolah Pemberdayaan Keperempuanan', 'desc' => 'Program pelatihan dan pemberdayaan khusus untuk anggota perempuan', 'status' => 'Perencanaan', 'quarter' => 'Q3 2024'],
            
            // Bidang Informasi dan Komunikasi
            ['division' => 'Infokom', 'name' => 'Membuat Website Organisasi', 'desc' => 'Pengembangan dan pemeliharaan website resmi Aowasiangko', 'status' => 'Berjalan', 'quarter' => 'Q1-Q4 2024'],
            ['division' => 'Infokom', 'name' => 'Membuat Konten', 'desc' => 'Produksi konten media sosial dan publikasi kegiatan organisasi', 'status' => 'Berjalan', 'quarter' => 'Q1-Q4 2024'],
            
            // Bidang Minat dan Bakat
            ['division' => 'Minat dan Bakat', 'name' => 'Aowasiangko Inovasi Challenge', 'desc' => 'Kompetisi kreativitas dan inovasi untuk mengasah bakat anggota', 'status' => 'Perencanaan', 'quarter' => 'Q2 2024'],
            ['division' => 'Minat dan Bakat', 'name' => 'Pelatihan Desain Grafis', 'desc' => 'Workshop desain grafis untuk meningkatkan skill digital anggota', 'status' => 'Perencanaan', 'quarter' => 'Q2 2024'],
            ['division' => 'Minat dan Bakat', 'name' => 'Pelatihan Seni dan Public Speaking', 'desc' => 'Workshop seni dan kemampuan berbicara di depan umum', 'status' => 'Perencanaan', 'quarter' => 'Q3 2024'],
            ['division' => 'Minat dan Bakat', 'name' => 'Aowasiangko Aktif', 'desc' => 'Program olahraga rekreatif, healing, dan kompetisi Aowasiangko Champion', 'status' => 'Berjalan', 'quarter' => 'Q1-Q4 2024'],
            
            // Bidang Hubungan Masyarakat
            ['division' => 'Humas', 'name' => 'Kegiatan Advokasi dan Kolaborasi', 'desc' => 'Program advokasi internal-eksternal dan kerjasama dengan pihak lain', 'status' => 'Berjalan', 'quarter' => 'Q1-Q4 2024'],
            ['division' => 'Humas', 'name' => 'Aowasiangko Peduli Lingkungan', 'desc' => 'Program kepedulian lingkungan dan aksi nyata pelestarian alam', 'status' => 'Perencanaan', 'quarter' => 'Q2-Q3 2024'],
        ];
    }

    private function pengurusData()
    {
        return [
            ['role' => 'Ketua Umum', 'name' => '-', 'period' => '2024–2025', 'phone' => '+62 813-4862-820', 'bio' => 'Memimpin organisasi dengan visi besar untuk mengembangkan potensi mahasiswa.'],
            ['role' => 'Sekretaris Umum', 'name' => '-', 'period' => '2024–2025', 'phone' => '+62 813-1357-2137', 'bio' => 'Mengelola administrasi dan komunikasi organisasi dengan baik.'],
        ];
    }

    private function divisiKetuaData()
    {
        return [
            // Bidang Pendidikan
            ['division' => 'Bidang Pendidikan', 'name' => 'Zalfina Tare', 'position' => 'Kabid', 'desc' => 'Memimpin program pendidikan dan pengembangan akademik.', 'photo' => 'photo-1494790108755-2616b612b786'],
            ['division' => 'Bidang Pendidikan', 'name' => 'Agustin Ladia', 'position' => 'Sekbid', 'desc' => 'Sekretaris bidang pendidikan.', 'photo' => 'photo-1438761681033-6461ffad8d80'],
            ['division' => 'Bidang Pendidikan', 'name' => 'Ratman', 'position' => 'Anggota', 'desc' => 'Anggota aktif bidang pendidikan.', 'photo' => 'photo-1507003211169-0a1dd7228f2d'],
            ['division' => 'Bidang Pendidikan', 'name' => 'Atika', 'position' => 'Anggota', 'desc' => 'Anggota aktif bidang pendidikan.', 'photo' => 'photo-1517841905240-472988babdf9'],
            ['division' => 'Bidang Pendidikan', 'name' => 'Nur Saida', 'position' => 'Anggota', 'desc' => 'Anggota aktif bidang pendidikan.', 'photo' => 'photo-1534528741775-53994a69daeb'],
            
            // Bidang Keislaman
            ['division' => 'Bidang Keislaman', 'name' => 'Farah Fadila', 'position' => 'Kabid', 'desc' => 'Memimpin kegiatan keislaman dan spiritual.', 'photo' => 'photo-1544005313-94ddf0286df2'],
            ['division' => 'Bidang Keislaman', 'name' => 'Burhanuddin', 'position' => 'Sekbid', 'desc' => 'Sekretaris bidang keislaman.', 'photo' => 'photo-1472099645785-5658abf4ff4e'],
            ['division' => 'Bidang Keislaman', 'name' => 'Yusni', 'position' => 'Anggota', 'desc' => 'Anggota aktif bidang keislaman.', 'photo' => 'photo-1489424731084-a5d8b219a5bb'],
            ['division' => 'Bidang Keislaman', 'name' => 'Ebi', 'position' => 'Anggota', 'desc' => 'Anggota aktif bidang keislaman.', 'photo' => 'photo-1500648767791-00dcc994a43e'],
            ['division' => 'Bidang Keislaman', 'name' => 'Mestina', 'position' => 'Anggota', 'desc' => 'Anggota aktif bidang keislaman.', 'photo' => 'photo-1524504388940-b1c1722653e1'],
            ['division' => 'Bidang Keislaman', 'name' => 'Amalia Tilahi', 'position' => 'Anggota', 'desc' => 'Anggota aktif bidang keislaman.', 'photo' => 'photo-1531123897727-8f129e1688ce'],
            
            // Bidang Keperempuanan
            ['division' => 'Bidang Keperempuanan', 'name' => 'Rasni', 'position' => 'Kabid', 'desc' => 'Memimpin program pemberdayaan perempuan.', 'photo' => 'photo-1508214751196-bcfd4ca60f91'],
            ['division' => 'Bidang Keperempuanan', 'name' => 'Resti', 'position' => 'Sekbid', 'desc' => 'Sekretaris bidang keperempuanan.', 'photo' => 'photo-1487412720507-e7ab37603c6f'],
            ['division' => 'Bidang Keperempuanan', 'name' => 'Istiqomah', 'position' => 'Anggota', 'desc' => 'Anggota aktif bidang keperempuanan.', 'photo' => 'photo-1520813792240-56fc4a3765a7'],
            ['division' => 'Bidang Keperempuanan', 'name' => 'Arnisa', 'position' => 'Anggota', 'desc' => 'Anggota aktif bidang keperempuanan.', 'photo' => 'photo-1548142813-039e6b10a98a'],
            ['division' => 'Bidang Keperempuanan', 'name' => 'Sonia', 'position' => 'Anggota', 'desc' => 'Anggota aktif bidang keperempuanan.', 'photo' => 'photo-1502764613149-7f1d229e230f'],
            ['division' => 'Bidang Keperempuanan', 'name' => 'Aida', 'position' => 'Anggota', 'desc' => 'Anggota aktif bidang keperempuanan.', 'photo' => 'photo-1529626455594-4ff0802cfb7e'],
            
            // Bidang Infokom
            ['division' => 'Bidang Infokom', 'name' => 'Amria', 'position' => 'Kabid', 'desc' => 'Memimpin bidang informasi dan komunikasi.', 'photo' => 'photo-1506277886164-e25aa3f4ef7f'],
            ['division' => 'Bidang Infokom', 'name' => 'Dina', 'position' => 'Sekbid', 'desc' => 'Sekretaris bidang infokom.', 'photo' => 'photo-1509967419530-da38b4704bc6'],
            ['division' => 'Bidang Infokom', 'name' => 'Romi', 'position' => 'Anggota', 'desc' => 'Anggota aktif bidang infokom.', 'photo' => 'photo-1519085360753-af0119f7cbe7'],
            
            // Bidang Minat dan Bakat
            ['division' => 'Bidang Minat dan Bakat', 'name' => 'Syahdan Ardiansyah', 'position' => 'Kabid', 'desc' => 'Memimpin pengembangan minat dan bakat.', 'photo' => 'photo-1507591064344-4c6ce005b128'],
            ['division' => 'Bidang Minat dan Bakat', 'name' => 'Mukmin', 'position' => 'Sekbid', 'desc' => 'Sekretaris bidang minat dan bakat.', 'photo' => 'photo-1463453091185-61582044d556'],
            ['division' => 'Bidang Minat dan Bakat', 'name' => 'Ikmal', 'position' => 'Anggota', 'desc' => 'Anggota aktif bidang minat dan bakat.', 'photo' => 'photo-1535713875002-d1d0cf377fde'],
            ['division' => 'Bidang Minat dan Bakat', 'name' => 'Olivia', 'position' => 'Anggota', 'desc' => 'Anggota aktif bidang minat dan bakat.', 'photo' => 'photo-1499952127939-4bb7ef50e493'],
            ['division' => 'Bidang Minat dan Bakat', 'name' => 'Apriana Ramli', 'position' => 'Anggota', 'desc' => 'Anggota aktif bidang minat dan bakat.', 'photo' => 'photo-1524250502761-1ac6f2e30d43'],
            ['division' => 'Bidang Minat dan Bakat', 'name' => 'Tania Sahara', 'position' => 'Anggota', 'desc' => 'Anggota aktif bidang minat dan bakat.', 'photo' => 'photo-1527980965255-d3b416303d12'],
            
            // Bidang Humas
            ['division' => 'Bidang Humas', 'name' => 'Syahrudin', 'position' => 'Kabid', 'desc' => 'Memimpin hubungan masyarakat dan kerjasama.', 'photo' => 'photo-1522556189639-b150ed9c4330'],
            ['division' => 'Bidang Humas', 'name' => 'Nengsi', 'position' => 'Sekbid', 'desc' => 'Sekretaris bidang humas.', 'photo' => 'photo-1516239482977-b550ba7253f2'],
            ['division' => 'Bidang Humas', 'name' => 'Azrun', 'position' => 'Anggota', 'desc' => 'Anggota aktif bidang humas.', 'photo' => 'photo-1521572267360-ee0c2909d518'],
            ['division' => 'Bidang Humas', 'name' => 'Silmi', 'position' => 'Anggota', 'desc' => 'Anggota aktif bidang humas.', 'photo' => 'photo-1488426862026-3ee34a7d66df'],
            ['division' => 'Bidang Humas', 'name' => 'Julia Rahmawati', 'position' => 'Anggota', 'desc' => 'Anggota aktif bidang humas.', 'photo' => 'photo-1520423465426-0166b98c9f05'],
            ['division' => 'Bidang Humas', 'name' => 'Kariani', 'position' => 'Anggota', 'desc' => 'Anggota aktif bidang humas.', 'photo' => 'photo-1515161318750-781d6122e367'],
        ];
    }

    private function dokumenData()
    {
        return [];
    }

    private function pengumumanData()
    {
        return [];
    }

    private function faqData()
    {
        return [];
    }

    private function galleryPhotos()
    {
        return [];
    }

    private function galleryVideos()
    {
        return [];
    }

    // ── Halaman Publik ─────────────────────────────────────────────

    public function beranda()
    {
        return view('pages.beranda', [
            'news' => array_slice($this->newsData(), 0, 3),
            'agenda' => array_slice($this->agendaData(), 0, 3),
            'gallery' => array_slice($this->galleryPhotos(), 0, 8),
        ]);
    }

    public function tentang()
    {
        return view('pages.tentang');
    }

    public function kepengurusan()
    {
        return view('pages.kepengurusan', [
            'pengurus' => $this->pengurusData(),
            'divisiKetua' => $this->divisiKetuaData(),
        ]);
    }

    public function programKerja()
    {
        return view('pages.program-kerja', [
            'programs' => $this->programData(),
        ]);
    }

    public function berita()
    {
        return view('pages.berita', [
            'news' => $this->newsData(),
        ]);
    }

    public function agenda()
    {
        return view('pages.agenda', [
            'agenda' => $this->agendaData(),
        ]);
    }

    public function galeri()
    {
        return view('pages.galeri', [
            'photos' => $this->galleryPhotos(),
            'videos' => $this->galleryVideos(),
        ]);
    }

    public function prestasi()
    {
        return view('pages.prestasi', [
            'achievements' => $this->achievementData(),
        ]);
    }

    public function dokumen()
    {
        return view('pages.dokumen', [
            'documents' => $this->dokumenData(),
        ]);
    }

    public function pendaftaranForm()
    {
        return view('pages.pendaftaran');
    }

    public function pendaftaranSubmit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nim' => 'required|string|max:50',
            'email' => 'required|email',
            'phone' => 'required|string|max:30',
            'division' => 'required|string',
            'year' => 'required|string|max:10',
            'motivation' => 'required|string',
        ]);

        // Catatan: data pendaftaran belum disimpan ke database.
        // Kalau nanti sudah ada tabel "registrations", tinggal ganti baris di bawah ini
        // menjadi: Registration::create($validated);

        return redirect()->route('pendaftaran')->with('success', true);
    }

    public function pengumuman()
    {
        return view('pages.pengumuman', [
            'announcements' => $this->pengumumanData(),
        ]);
    }

    public function kontakForm()
    {
        return view('pages.kontak');
    }

    public function kontakSubmit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Catatan: pesan belum disimpan ke database, lihat komentar di pendaftaranSubmit().

        return redirect()->route('kontak')->with('sent', true);
    }

    public function faq()
    {
        return view('pages.faq', [
            'faqs' => $this->faqData(),
        ]);
    }
}

{{-- Mobile Overlay --}}
<div id="mobile-overlay" class="fixed inset-0 bg-black/50 z-40 lg:hidden hidden"></div>

{{-- Sidebar --}}
<aside id="admin-sidebar" class="fixed top-0 left-0 z-50 w-64 h-screen bg-sidebar text-sidebar-foreground transform -translate-x-full lg:translate-x-0 transition-all duration-300">
    
    {{-- Logo & Brand --}}
    <div class="flex items-center gap-3 p-6 border-b border-sidebar-border">
        <div class="w-10 h-10 bg-accent rounded-xl flex items-center justify-center flex-shrink-0">
            <span class="text-sidebar font-bold text-lg">A</span>
        </div>
        <div class="sidebar-text">
            <h1 class="font-bold text-lg leading-tight">AOWASIANGKO</h1>
            <p class="text-xs text-sidebar-foreground/70">Panel Admin</p>
        </div>
    </div>
    
    {{-- Navigation Menu --}}
    <nav class="p-4 space-y-1 h-[calc(100vh-88px)] overflow-y-auto">
        
        {{-- UTAMA --}}
        <div class="mb-6">
            <h3 class="sidebar-text text-xs font-semibold text-sidebar-foreground/50 uppercase tracking-wider mb-3 px-2">
                Utama
            </h3>
            
            <a href="{{ route('admin.dashboard') }}" 
               class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-sidebar-primary text-sidebar-primary-foreground' : 'text-sidebar-foreground hover:bg-sidebar-accent' }}"
               title="Dashboard">
                <i data-lucide="layout-dashboard" class="w-5 h-5 flex-shrink-0"></i>
                <span class="sidebar-text">Dashboard</span>
            </a>
        </div>
        
        {{-- KELOLA DATA --}}
        <div class="mb-6">
            <h3 class="sidebar-text text-xs font-semibold text-sidebar-foreground/50 uppercase tracking-wider mb-3 px-2">
                Kelola Data
            </h3>
            
            <div class="space-y-1">
                <a href="{{ route('admin.admin-users') }}" 
                   class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.admin-users') ? 'bg-sidebar-primary text-sidebar-primary-foreground' : 'text-sidebar-foreground hover:bg-sidebar-accent' }}"
                   title="Pengguna Admin">
                    <i data-lucide="shield-check" class="w-5 h-5 flex-shrink-0"></i>
                    <span class="sidebar-text">Pengguna Admin</span>
                </a>
                
                <a href="{{ route('admin.members') }}" 
                   class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.members') ? 'bg-sidebar-primary text-sidebar-primary-foreground' : 'text-sidebar-foreground hover:bg-sidebar-accent' }}"
                   title="Anggota">
                    <i data-lucide="users" class="w-5 h-5 flex-shrink-0"></i>
                    <span class="sidebar-text">Anggota</span>
                </a>
                
                <a href="{{ route('admin.officers') }}" 
                   class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.officers') ? 'bg-sidebar-primary text-sidebar-primary-foreground' : 'text-sidebar-foreground hover:bg-sidebar-accent' }}"
                   title="Pengurus">
                    <i data-lucide="crown" class="w-5 h-5 flex-shrink-0"></i>
                    <span class="sidebar-text">Pengurus</span>
                </a>
                
                <a href="{{ route('admin.divisions') }}" 
                   class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.divisions') ? 'bg-sidebar-primary text-sidebar-primary-foreground' : 'text-sidebar-foreground hover:bg-sidebar-accent' }}"
                   title="Divisi">
                    <i data-lucide="building-2" class="w-5 h-5 flex-shrink-0"></i>
                    <span class="sidebar-text">Divisi</span>
                </a>
                
                <a href="{{ route('admin.programs') }}" 
                   class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.programs') ? 'bg-sidebar-primary text-sidebar-primary-foreground' : 'text-sidebar-foreground hover:bg-sidebar-accent' }}"
                   title="Program Kerja">
                    <i data-lucide="clipboard-list" class="w-5 h-5 flex-shrink-0"></i>
                    <span class="sidebar-text">Program Kerja</span>
                </a>
            </div>
        </div>
        
        {{-- KELOLA KONTEN --}}
        <div class="mb-6">
            <h3 class="sidebar-text text-xs font-semibold text-sidebar-foreground/50 uppercase tracking-wider mb-3 px-2">
                Kelola Konten
            </h3>
            
            <div class="space-y-1">
                <a href="{{ route('admin.news') }}" 
                   class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.news') ? 'bg-sidebar-primary text-sidebar-primary-foreground' : 'text-sidebar-foreground hover:bg-sidebar-accent' }}"
                   title="Berita">
                    <i data-lucide="newspaper" class="w-5 h-5 flex-shrink-0"></i>
                    <span class="sidebar-text">Berita</span>
                </a>
                
                <a href="{{ route('admin.agenda') }}" 
                   class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.agenda') ? 'bg-sidebar-primary text-sidebar-primary-foreground' : 'text-sidebar-foreground hover:bg-sidebar-accent' }}"
                   title="Agenda">
                    <i data-lucide="calendar" class="w-5 h-5 flex-shrink-0"></i>
                    <span class="sidebar-text">Agenda</span>
                </a>
                
                <a href="{{ route('admin.gallery') }}" 
                   class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.gallery') ? 'bg-sidebar-primary text-sidebar-primary-foreground' : 'text-sidebar-foreground hover:bg-sidebar-accent' }}"
                   title="Galeri">
                    <i data-lucide="image" class="w-5 h-5 flex-shrink-0"></i>
                    <span class="sidebar-text">Galeri</span>
                </a>
                
                <a href="{{ route('admin.documents') }}" 
                   class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.documents') ? 'bg-sidebar-primary text-sidebar-primary-foreground' : 'text-sidebar-foreground hover:bg-sidebar-accent' }}"
                   title="Dokumen">
                    <i data-lucide="file-text" class="w-5 h-5 flex-shrink-0"></i>
                    <span class="sidebar-text">Dokumen</span>
                </a>
                
                <a href="{{ route('admin.announcements') }}" 
                   class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.announcements') ? 'bg-sidebar-primary text-sidebar-primary-foreground' : 'text-sidebar-foreground hover:bg-sidebar-accent' }}"
                   title="Pengumuman">
                    <i data-lucide="megaphone" class="w-5 h-5 flex-shrink-0"></i>
                    <span class="sidebar-text">Pengumuman</span>
                </a>
                
                <a href="{{ route('admin.registrations') }}" 
                   class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.registrations') ? 'bg-sidebar-primary text-sidebar-primary-foreground' : 'text-sidebar-foreground hover:bg-sidebar-accent' }}"
                   title="Pendaftaran Anggota">
                    <i data-lucide="user-plus" class="w-5 h-5 flex-shrink-0"></i>
                    <span class="sidebar-text">Pendaftaran Anggota</span>
                </a>
            </div>
        </div>
        
        {{-- SISTEM --}}
        <div class="mb-6">
            <h3 class="sidebar-text text-xs font-semibold text-sidebar-foreground/50 uppercase tracking-wider mb-3 px-2">
                Sistem
            </h3>
            
            <div class="space-y-1">
                <a href="{{ route('admin.contacts') }}" 
                   class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.contacts') ? 'bg-sidebar-primary text-sidebar-primary-foreground' : 'text-sidebar-foreground hover:bg-sidebar-accent' }}"
                   title="Kontak Masuk">
                    <i data-lucide="mail-open" class="w-5 h-5 flex-shrink-0"></i>
                    <span class="sidebar-text">Kontak Masuk</span>
                </a>
                
                <a href="{{ route('admin.sliders') }}" 
                   class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.sliders') ? 'bg-sidebar-primary text-sidebar-primary-foreground' : 'text-sidebar-foreground hover:bg-sidebar-accent' }}"
                   title="Slider / Banner">
                    <i data-lucide="monitor" class="w-5 h-5 flex-shrink-0"></i>
                    <span class="sidebar-text">Slider / Banner</span>
                </a>
                
                <a href="{{ route('admin.social-media') }}" 
                   class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.social-media') ? 'bg-sidebar-primary text-sidebar-primary-foreground' : 'text-sidebar-foreground hover:bg-sidebar-accent' }}"
                   title="Media Sosial">
                    <i data-lucide="share-2" class="w-5 h-5 flex-shrink-0"></i>
                    <span class="sidebar-text">Media Sosial</span>
                </a>
                
                <a href="{{ route('admin.backup') }}" 
                   class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.backup') ? 'bg-sidebar-primary text-sidebar-primary-foreground' : 'text-sidebar-foreground hover:bg-sidebar-accent' }}"
                   title="Backup Database">
                    <i data-lucide="database" class="w-5 h-5 flex-shrink-0"></i>
                    <span class="sidebar-text">Backup Database</span>
                </a>
                
                <a href="{{ route('admin.logs') }}" 
                   class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.logs') ? 'bg-sidebar-primary text-sidebar-primary-foreground' : 'text-sidebar-foreground hover:bg-sidebar-accent' }}"
                   title="Log Aktivitas">
                    <i data-lucide="activity" class="w-5 h-5 flex-shrink-0"></i>
                    <span class="sidebar-text">Log Aktivitas</span>
                </a>
            </div>
        </div>
        
    </nav>
</aside>

<style>
    /* Collapsed sidebar styles */
    #admin-sidebar.collapsed .sidebar-text {
        display: none;
    }
    
    #admin-sidebar.collapsed .nav-item {
        justify-content: center;
    }
    
    /* Tooltip for collapsed items */
    #admin-sidebar.collapsed .nav-item {
        position: relative;
    }
    
    #admin-sidebar.collapsed .nav-item:hover::after {
        content: attr(title);
        position: absolute;
        left: 100%;
        top: 50%;
        transform: translateY(-50%);
        margin-left: 8px;
        padding: 6px 12px;
        background: #1A2E23;
        color: white;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
        border-radius: 6px;
        z-index: 1000;
        opacity: 0;
        animation: fadeIn 0.2s ease-out forwards;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-50%) translateX(-5px); }
        to { opacity: 1; transform: translateY(-50%) translateX(0); }
    }
</style>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - AOWASIANGKO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        background: '#F4FAF7',
                        foreground: '#1A2E23',
                        card: { DEFAULT: '#FFFFFF', foreground: '#1A2E23' },
                        primary: { DEFAULT: '#2D6A4F', foreground: '#FFFFFF' },
                        secondary: { DEFAULT: '#D8EFE2', foreground: '#1A2E23' },
                        muted: { DEFAULT: '#E8F4ED', foreground: '#4D7A60' },
                        accent: { DEFAULT: '#52B788', foreground: '#FFFFFF' },
                        destructive: { DEFAULT: '#C0392B', foreground: '#FFFFFF' },
                        border: 'rgba(45, 106, 79, 0.15)',
                        sidebar: '#1B4332',
                        'sidebar-foreground': '#D8EFE2',
                        'sidebar-primary': '#52B788',
                        'sidebar-primary-foreground': '#1B4332',
                        'sidebar-accent': '#2D6A4F',
                        'sidebar-border': 'rgba(255,255,255,0.07)'
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-background min-h-screen flex">
    
    {{-- Sisi Kiri - Banner (Hidden di mobile) --}}
    <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-sidebar to-foreground relative overflow-hidden">
        <div class="flex items-center justify-center w-full p-12 relative z-10">
            <div class="max-w-md text-center text-white space-y-8">
                {{-- Logo --}}
                <div class="flex justify-center mb-6">
                    <div class="w-16 h-16 bg-accent rounded-2xl flex items-center justify-center">
                        <span class="text-white font-bold text-2xl">A</span>
                    </div>
                </div>
                
                {{-- Judul --}}
                <div class="space-y-4">
                    <h1 class="text-4xl font-bold leading-tight">
                        Panel Admin<br>AOWASIANGKO
                    </h1>
                    <p class="text-white/70 text-lg leading-relaxed">
                        Kelola seluruh data, konten, dan aktivitas organisasi dengan mudah dalam satu platform terpusat.
                    </p>
                </div>
                
                {{-- Fitur Unggulan --}}
                <div class="space-y-3 text-left">
                    @foreach ([
                        'Manajemen anggota & pengurus',
                        'Publikasi berita & pengumuman',
                        'Monitoring statistik real-time',
                        'Backup & keamanan data'
                    ] as $feature)
                        <div class="flex items-center gap-3">
                            <div class="w-5 h-5 bg-accent rounded-full flex items-center justify-center">
                                <i data-lucide="check" class="w-3 h-3 text-sidebar"></i>
                            </div>
                            <span class="text-white/90">{{ $feature }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        
        {{-- Background Pattern --}}
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-20 left-20 w-32 h-32 bg-white rounded-full"></div>
            <div class="absolute bottom-20 right-20 w-24 h-24 bg-accent rounded-full"></div>
            <div class="absolute top-1/2 right-40 w-16 h-16 bg-white rounded-full"></div>
        </div>
    </div>
    
    {{-- Sisi Kanan - Form Login --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6 lg:p-12">
        <div class="w-full max-w-md space-y-8">
            
            {{-- Logo Mobile --}}
            <div class="lg:hidden text-center mb-8">
                <div class="flex justify-center mb-4">
                    <div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center">
                        <span class="text-white font-bold text-lg">A</span>
                    </div>
                </div>
                <h2 class="text-2xl font-bold text-foreground">AOWASIANGKO</h2>
            </div>
            
            {{-- Header Form --}}
            <div class="text-center lg:text-left space-y-2">
                <h1 class="text-3xl font-bold text-foreground">
                    Masuk sebagai Admin
                </h1>
                <p class="text-muted-foreground">
                    Gunakan kredensial admin untuk mengakses panel kontrol
                </p>
            </div>
            
            {{-- Form Login --}}
            <form id="loginForm" class="space-y-6">
                @csrf
                
                {{-- Email Input --}}
                <div class="space-y-2">
                    <label class="text-sm font-medium text-foreground flex items-center gap-2">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                        Email Admin
                    </label>
                    <input 
                        type="email" 
                        name="email" 
                        required 
                        class="w-full px-4 py-3 rounded-xl border border-border bg-card text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                        placeholder="masukkan@email.anda"
                    >
                </div>
                
                {{-- Password Input --}}
                <div class="space-y-2">
                    <label class="text-sm font-medium text-foreground flex items-center gap-2">
                        <i data-lucide="lock" class="w-4 h-4"></i>
                        Password
                    </label>
                    <input 
                        type="password" 
                        name="password" 
                        required 
                        class="w-full px-4 py-3 rounded-xl border border-border bg-card text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                        placeholder="••••••••"
                    >
                </div>
                
                {{-- Error Message --}}
                <div id="errorMessage" class="hidden p-4 bg-red-50 border border-red-200 rounded-xl">
                    <div class="flex items-center gap-3">
                        <i data-lucide="alert-circle" class="w-5 h-5 text-red-500"></i>
                        <span class="text-red-700 text-sm" id="errorText"></span>
                    </div>
                </div>
                
                {{-- Submit Button --}}
                <button 
                    type="submit" 
                    id="submitBtn"
                    class="w-full bg-primary hover:bg-primary/90 text-white font-semibold py-3 px-6 rounded-xl transition-colors flex items-center justify-center gap-2"
                >
                    <span>Masuk ke Panel Admin</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
                
                {{-- Demo Info --}}
                <div class="text-center">
                    <p class="text-xs text-muted-foreground">
                        Demo: gunakan password <span class="font-mono bg-muted px-2 py-1 rounded font-semibold">"admin123"</span>
                    </p>
                </div>
                
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
            
            const form = document.getElementById('loginForm');
            const submitBtn = document.getElementById('submitBtn');
            const errorMessage = document.getElementById('errorMessage');
            const errorText = document.getElementById('errorText');
            
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                // Reset error
                errorMessage.classList.add('hidden');
                
                // Loading state
                submitBtn.disabled = true;
                submitBtn.innerHTML = `
                    <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></div>
                    <span>Memverifikasi...</span>
                `;
                
                // Simulate network delay
                await new Promise(resolve => setTimeout(resolve, 800));
                
                const formData = new FormData(form);
                
                try {
                    const response = await fetch('{{ route("admin.login.submit") }}', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        // Success - redirect to dashboard
                        window.location.href = '{{ route("admin.dashboard") }}';
                    } else {
                        // Error
                        errorText.textContent = data.message;
                        errorMessage.classList.remove('hidden');
                        
                        // Reset button
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = `
                            <span>Masuk ke Panel Admin</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        `;
                        lucide.createIcons();
                    }
                } catch (error) {
                    errorText.textContent = 'Terjadi kesalahan. Silakan coba lagi.';
                    errorMessage.classList.remove('hidden');
                    
                    // Reset button
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = `
                        <span>Masuk ke Panel Admin</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    `;
                    lucide.createIcons();
                }
            });
        });
    </script>
</body>
</html>
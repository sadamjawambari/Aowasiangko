{{-- Header --}}
<header class="bg-card border-b border-border px-6 py-4">
    <div class="flex items-center justify-between">
        
        {{-- Left Side --}}
        <div class="flex items-center gap-4">
            
            {{-- Mobile Menu Button --}}
            <button id="mobile-menu-btn" class="lg:hidden p-2 rounded-xl hover:bg-muted transition-colors">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>
            
            {{-- Sidebar Toggle (Desktop) --}}
            <button id="sidebar-toggle" class="hidden lg:flex p-2 rounded-xl hover:bg-muted transition-colors">
                <i data-lucide="panel-left-close" class="w-5 h-5"></i>
            </button>
            
            {{-- Breadcrumb --}}
            <nav class="hidden sm:flex items-center gap-2 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="text-muted-foreground hover:text-foreground transition-colors">
                    Admin
                </a>
                @if(!request()->routeIs('admin.dashboard'))
                    <i data-lucide="chevron-right" class="w-4 h-4 text-muted-foreground"></i>
                    <span class="text-foreground font-medium">
                        @yield('breadcrumb', 'Halaman')
                    </span>
                @endif
            </nav>
            
        </div>
        
        {{-- Right Side --}}
        <div class="flex items-center gap-3">
            
            {{-- Notifications --}}
            <div class="relative">
                <button class="p-2 rounded-xl hover:bg-muted transition-colors relative">
                    <i data-lucide="bell" class="w-5 h-5"></i>
                    {{-- Notification Badge --}}
                    <span class="absolute -top-1 -right-1 w-3 h-3 bg-destructive rounded-full flex items-center justify-center">
                        <span class="text-[10px] text-white font-bold">3</span>
                    </span>
                </button>
            </div>
            
            {{-- Admin Profile --}}
            <div class="flex items-center gap-3 pl-3 border-l border-border">
                <div class="text-right hidden sm:block">
                    <div class="text-sm font-medium text-foreground">{{ Auth::user()->name ?? 'Admin' }}</div>
                    <div class="text-xs text-muted-foreground font-mono">{{ Auth::user()->email ?? 'admin@aowasiangko.id' }}</div>
                </div>
                
                <div class="relative">
                    <button class="w-8 h-8 bg-primary rounded-xl flex items-center justify-center text-white font-semibold text-sm hover:bg-primary/90 transition-colors">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </button>
                </div>
                
                {{-- Logout Button --}}
                <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="p-2 rounded-xl hover:bg-muted transition-colors text-muted-foreground hover:text-foreground" title="Logout">
                        <i data-lucide="log-out" class="w-5 h-5"></i>
                    </button>
                </form>
            </div>
            
        </div>
    </div>
</header>
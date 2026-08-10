<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin') - AOWASIANGKO</title>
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-background text-foreground">
    <div class="flex min-h-screen">
        
        {{-- Sidebar --}}
        @include('admin.partials.sidebar')
        
        {{-- Main Content --}}
        <div id="main-content" class="flex-1 flex flex-col transition-all duration-300 ml-64">
            
            {{-- Header --}}
            @include('admin.partials.header')
            
            {{-- Page Content --}}
            <main class="flex-1 p-6 space-y-6">
                @yield('content')
            </main>
            
        </div>
    </div>

    {{-- Admin Scripts --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
            
            // Sidebar toggle
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const sidebar = document.getElementById('admin-sidebar');
            const mainContent = document.getElementById('main-content');
            
            if (sidebarToggle && sidebar && mainContent) {
                sidebarToggle.addEventListener('click', function() {
                    const isCollapsed = sidebar.classList.contains('collapsed');
                    
                    if (isCollapsed) {
                        // Expand
                        sidebar.classList.remove('collapsed');
                        sidebar.classList.remove('w-16');
                        sidebar.classList.add('w-64');
                        mainContent.classList.remove('ml-16');
                        mainContent.classList.add('ml-64');
                    } else {
                        // Collapse
                        sidebar.classList.add('collapsed');
                        sidebar.classList.remove('w-64');
                        sidebar.classList.add('w-16');
                        mainContent.classList.remove('ml-64');
                        mainContent.classList.add('ml-16');
                    }
                });
            }

            // Mobile menu toggle
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const mobileOverlay = document.getElementById('mobile-overlay');
            
            if (mobileMenuBtn && mobileOverlay && sidebar) {
                mobileMenuBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('-translate-x-full');
                    mobileOverlay.classList.toggle('hidden');
                });
                
                mobileOverlay.addEventListener('click', function() {
                    sidebar.classList.add('-translate-x-full');
                    mobileOverlay.classList.add('hidden');
                });
            }
        });
        
        // Helper functions for admin functionality
        window.AdminUtils = {
            showNotification: function(message, type = 'success') {
                // Simple notification implementation
                console.log(`${type.toUpperCase()}: ${message}`);
            },
            
            confirmAction: function(message) {
                return confirm(message);
            },
            
            formatDate: function(dateString) {
                return new Date(dateString).toLocaleDateString('id-ID');
            },
            
            formatTime: function(timeString) {
                return timeString + ' WIB';
            }
        };
    </script>
    
    @stack('scripts')
</body>
</html>
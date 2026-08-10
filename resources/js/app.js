// ── app.js ─────────────────────────────────────────────────────
// Semua interaksi yang dulunya diatur oleh useState() di React,
// sekarang ditulis ulang pakai vanilla JavaScript biasa.

document.addEventListener('DOMContentLoaded', function () {
    // Render ikon Lucide
    if (window.lucide) {
        lucide.createIcons();
    }

    initNavbar();
    initTabs();
    initFilters();
    initSearch();
    initFaq();
    initAdminAccess();
});

// Hidden Admin Access - Double click logo to show admin links
function initAdminAccess() {
    const logoLink = document.getElementById('logo-link');
    const adminLink = document.getElementById('admin-link');
    const mobileAdminLink = document.getElementById('mobile-admin-link');
    
    if (logoLink && adminLink && mobileAdminLink) {
        let clickCount = 0;
        let clickTimer = null;
        
        logoLink.addEventListener('click', function(e) {
            clickCount++;
            
            if (clickCount === 1) {
                clickTimer = setTimeout(function() {
                    clickCount = 0;
                }, 400); // Reset after 400ms
            } else if (clickCount === 2) {
                clearTimeout(clickTimer);
                clickCount = 0;
                e.preventDefault();
                
                // Show admin links
                adminLink.classList.remove('hidden');
                mobileAdminLink.classList.remove('hidden');
                
                // Show notification
                showAdminNotification();
                
                // Hide after 10 seconds
                setTimeout(function() {
                    adminLink.classList.add('hidden');
                    mobileAdminLink.classList.add('hidden');
                }, 10000);
            }
        });
    }
}

// Show admin access notification
function showAdminNotification() {
    const notification = document.createElement('div');
    notification.className = 'fixed top-20 right-4 bg-primary text-white px-4 py-3 rounded-xl shadow-lg z-50 animate-pulse';
    notification.innerHTML = `
        <div class="flex items-center gap-2">
            <i data-lucide="shield-check" class="w-4 h-4"></i>
            <span class="text-sm font-medium">Panel Admin tersedia di menu</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Re-render icons for notification
    if (window.lucide) {
        lucide.createIcons();
    }
    
    // Remove notification after 3 seconds
    setTimeout(function() {
        notification.remove();
    }, 3000);
}

// Navbar: menu mobile, dropdown "Lainnya", efek shadow saat scroll
function initNavbar() {
    var nav = document.getElementById('main-nav');
    var mobileToggle = document.getElementById('mobile-toggle');
    var mobileMenu = document.getElementById('mobile-menu');
    var moreToggle = document.getElementById('more-toggle');
    var moreDropdown = document.getElementById('more-dropdown');

    if (mobileToggle && mobileMenu) {
        mobileToggle.addEventListener('click', function () {
            mobileMenu.classList.toggle('hidden');
            var icon = mobileToggle.querySelector('i');
            if (icon) {
                icon.setAttribute('data-lucide', mobileMenu.classList.contains('hidden') ? 'menu' : 'x');
                lucide.createIcons();
            }
        });
    }

    if (moreToggle && moreDropdown) {
        moreToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            moreDropdown.classList.toggle('hidden');
        });
        document.addEventListener('click', function () {
            moreDropdown.classList.add('hidden');
        });
    }

    if (nav) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 20) {
                nav.classList.add('bg-white/95', 'backdrop-blur', 'shadow-md');
                nav.classList.remove('bg-white');
            } else {
                nav.classList.remove('bg-white/95', 'backdrop-blur', 'shadow-md');
                nav.classList.add('bg-white');
            }
        });
    }
}

// Tab sederhana, dipakai di halaman Tentang & Galeri.
// Markup: [data-tabs="nama"] membungkus tombol [data-tab-btn="nama"][data-tab-value="x"]
// dan panel [data-tab-panel="nama"][data-tab-value="x"]
function initTabs() {
    document.querySelectorAll('[data-tab-btn]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var group = btn.getAttribute('data-tab-btn');
            var value = btn.getAttribute('data-tab-value');

            document.querySelectorAll('[data-tab-btn="' + group + '"]').forEach(function (b) {
                b.classList.remove('bg-primary', 'text-white', 'shadow-md');
                b.classList.add('bg-card', 'border', 'border-border', 'text-foreground');
            });
            btn.classList.add('bg-primary', 'text-white', 'shadow-md');
            btn.classList.remove('bg-card', 'border', 'border-border', 'text-foreground');

            document.querySelectorAll('[data-tab-panel="' + group + '"]').forEach(function (panel) {
                panel.classList.toggle('hidden', panel.getAttribute('data-tab-value') !== value);
            });
        });
    });
}

// Filter kategori, dipakai di halaman Program Kerja.
// Tombol: [data-filter-btn="Nama Divisi"], item: [data-filter-item="Nama Divisi"]
function initFilters() {
    document.querySelectorAll('[data-filter-btn]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var value = btn.getAttribute('data-filter-btn');

            document.querySelectorAll('[data-filter-btn]').forEach(function (b) {
                b.classList.remove('bg-primary', 'text-white');
                b.classList.add('bg-card', 'border', 'border-border', 'text-foreground');
            });
            btn.classList.add('bg-primary', 'text-white');
            btn.classList.remove('bg-card', 'border', 'border-border', 'text-foreground');

            document.querySelectorAll('[data-filter-item]').forEach(function (item) {
                var itemValue = item.getAttribute('data-filter-item');
                item.classList.toggle('hidden', value !== 'Semua' && itemValue !== value);
            });
        });
    });
}

// Pencarian teks sederhana, dipakai di halaman Berita.
// Input: [data-search-input], item: [data-search-item] (dicocokkan dari data-search-text)
function initSearch() {
    var input = document.querySelector('[data-search-input]');
    if (!input) return;

    input.addEventListener('input', function () {
        var q = input.value.toLowerCase();
        document.querySelectorAll('[data-search-item]').forEach(function (item) {
            var text = (item.getAttribute('data-search-text') || '').toLowerCase();
            item.classList.toggle('hidden', !text.includes(q));
        });
    });
}

// Accordion FAQ. Tombol: [data-faq-toggle], panel: [data-faq-panel], keduanya di dalam wadah yang sama.
function initFaq() {
    document.querySelectorAll('[data-faq-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var panel = btn.parentElement.querySelector('[data-faq-panel]');
            var icon = btn.querySelector('i');
            var isOpen = !panel.classList.contains('hidden');

            panel.classList.toggle('hidden');
            if (icon) {
                icon.setAttribute('data-lucide', isOpen ? 'chevron-down' : 'chevron-up');
                icon.classList.toggle('text-primary', !isOpen);
                icon.classList.toggle('text-muted-foreground', isOpen);
                lucide.createIcons();
            }
        });
    });
}

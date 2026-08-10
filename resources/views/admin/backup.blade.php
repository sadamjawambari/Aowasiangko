@extends('admin.layouts.app')

@section('title', 'Backup Database')
@section('breadcrumb', 'Backup Database')

@section('content')
    
    {{-- Page Header --}}
    <div class="bg-card rounded-2xl border border-border p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-foreground">Backup Database</h1>
                <p class="text-muted-foreground">Kelola keamanan dan cadangan data sistem AOWASIANGKO</p>
            </div>
        </div>
    </div>
    
    {{-- Action Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        {{-- Backup Manual --}}
        <div class="bg-card rounded-2xl border border-border overflow-hidden">
            <div class="p-6 bg-primary text-white">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                        <i data-lucide="database" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold">Backup Manual</h3>
                        <p class="text-white/80 text-sm">Buat cadangan sekarang</p>
                    </div>
                </div>
                <p class="text-white/90 text-sm mb-6">
                    Membuat file backup lengkap dari seluruh database termasuk data anggota, berita, dan konfigurasi sistem.
                </p>
                <button onclick="createBackup()" class="w-full bg-white text-primary font-semibold py-3 rounded-xl hover:bg-white/90 transition-colors flex items-center justify-center gap-2">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    Buat Backup Sekarang
                </button>
            </div>
        </div>
        
        {{-- Export CSV --}}
        <div class="bg-card rounded-2xl border border-border overflow-hidden">
            <div class="p-6 bg-accent text-white">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                        <i data-lucide="file-spreadsheet" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold">Export CSV</h3>
                        <p class="text-white/80 text-sm">Data dalam format CSV</p>
                    </div>
                </div>
                <p class="text-white/90 text-sm mb-6">
                    Export data anggota, pengurus, dan aktivitas ke format CSV untuk keperluan analisis atau integrasi eksternal.
                </p>
                <button onclick="exportCsv()" class="w-full bg-white text-accent font-semibold py-3 rounded-xl hover:bg-white/90 transition-colors flex items-center justify-center gap-2">
                    <i data-lucide="file-down" class="w-4 h-4"></i>
                    Export ke CSV
                </button>
            </div>
        </div>
        
        {{-- Restore Backup --}}
        <div class="bg-card rounded-2xl border border-border overflow-hidden">
            <div class="p-6 bg-blue-600 text-white">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                        <i data-lucide="upload" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold">Restore Backup</h3>
                        <p class="text-white/80 text-sm">Pulihkan dari backup</p>
                    </div>
                </div>
                <p class="text-white/90 text-sm mb-6">
                    Mengembalikan database dari file backup yang tersedia. <strong>Peringatan:</strong> Data saat ini akan terganti.
                </p>
                <button onclick="restoreBackup()" class="w-full bg-white text-blue-600 font-semibold py-3 rounded-xl hover:bg-white/90 transition-colors flex items-center justify-center gap-2">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                    Restore Database
                </button>
            </div>
        </div>
        
    </div>
    
    {{-- Backup History --}}
    <div class="bg-card rounded-2xl border border-border overflow-hidden">
        <div class="p-6 border-b border-border">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold text-foreground">Riwayat Backup</h2>
                    <p class="text-muted-foreground">File backup yang tersedia untuk restore</p>
                </div>
                
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="search" class="w-4 h-4 text-muted-foreground"></i>
                        </div>
                        <input type="text" placeholder="Cari file backup..." class="pl-10 pr-4 py-2 border border-border rounded-xl bg-background text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent w-64">
                    </div>
                </div>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-muted">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase tracking-wider">Nama File</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase tracking-wider">Ukuran</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase tracking-wider">Tipe</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach($backupHistory as $backup)
                        <tr class="hover:bg-muted/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-primary/10 rounded-lg flex items-center justify-center">
                                        <i data-lucide="database" class="w-4 h-4 text-primary"></i>
                                    </div>
                                    <span class="font-mono text-sm text-foreground">{{ $backup['name'] }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-foreground">{{ $backup['size'] }}</td>
                            <td class="px-6 py-4 text-sm text-muted-foreground">{{ date('d M Y, H:i', strtotime($backup['date'])) }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-block px-3 py-1 text-xs font-medium rounded-full {{ $backup['type'] === 'Manual' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $backup['type'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-block px-3 py-1 bg-green-100 text-green-700 text-xs font-medium rounded-full">
                                    {{ $backup['status'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <button onclick="downloadBackup('{{ $backup['name'] }}')" class="p-2 hover:bg-muted rounded-lg transition-colors" title="Download">
                                        <i data-lucide="download" class="w-4 h-4 text-blue-600"></i>
                                    </button>
                                    <button onclick="restoreFromFile('{{ $backup['name'] }}')" class="p-2 hover:bg-muted rounded-lg transition-colors" title="Restore">
                                        <i data-lucide="rotate-ccw" class="w-4 h-4 text-green-600"></i>
                                    </button>
                                    <button onclick="deleteBackup('{{ $backup['name'] }}')" class="p-2 hover:bg-muted rounded-lg transition-colors" title="Hapus">
                                        <i data-lucide="trash-2" class="w-4 h-4 text-red-600"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        {{-- Pagination --}}
        <div class="px-6 py-4 border-t border-border">
            <div class="flex items-center justify-between">
                <p class="text-sm text-muted-foreground">
                    Menampilkan 1-{{ count($backupHistory) }} dari {{ count($backupHistory) }} file
                </p>
                
                <div class="flex items-center gap-2">
                    <button class="px-3 py-2 border border-border rounded-lg text-sm text-muted-foreground hover:bg-muted transition-colors">
                        Sebelumnya
                    </button>
                    <button class="px-3 py-2 bg-primary text-white rounded-lg text-sm font-medium">
                        1
                    </button>
                    <button class="px-3 py-2 border border-border rounded-lg text-sm text-muted-foreground hover:bg-muted transition-colors">
                        Selanjutnya
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
function createBackup() {
    if (confirm('Buat backup database sekarang? Proses ini mungkin memakan waktu beberapa menit.')) {
        // Show loading state
        event.target.innerHTML = `
            <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-primary mr-2"></div>
            Memproses...
        `;
        event.target.disabled = true;
        
        // Simulate backup process
        setTimeout(() => {
            window.AdminUtils.showNotification('Backup berhasil dibuat!', 'success');
            location.reload();
        }, 3000);
    }
}

function exportCsv() {
    if (confirm('Export semua data ke format CSV?')) {
        // Show loading state
        event.target.innerHTML = `
            <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-accent mr-2"></div>
            Memproses...
        `;
        event.target.disabled = true;
        
        // Simulate export process
        setTimeout(() => {
            window.AdminUtils.showNotification('Data berhasil di-export ke CSV!', 'success');
            // In real implementation, trigger file download
            location.reload();
        }, 2000);
    }
}

function restoreBackup() {
    if (confirm('PERINGATAN: Restore akan mengganti seluruh data saat ini. Lanjutkan?')) {
        // In real implementation, show file picker modal
        alert('Fitur restore akan membuka dialog pemilihan file backup.');
    }
}

function downloadBackup(filename) {
    // Simulate download
    window.AdminUtils.showNotification(`Mengunduh ${filename}...`, 'info');
    // In real implementation, trigger actual file download
}

function restoreFromFile(filename) {
    if (confirm(`Restore database dari file ${filename}? Ini akan mengganti semua data saat ini.`)) {
        // Show loading
        window.AdminUtils.showNotification('Memulai proses restore...', 'info');
        
        setTimeout(() => {
            window.AdminUtils.showNotification('Database berhasil di-restore!', 'success');
            location.reload();
        }, 4000);
    }
}

function deleteBackup(filename) {
    if (confirm(`Hapus file backup ${filename}? Tindakan ini tidak dapat dibatalkan.`)) {
        setTimeout(() => {
            window.AdminUtils.showNotification('File backup berhasil dihapus', 'success');
            location.reload();
        }, 500);
    }
}
</script>
@endpush
@extends('admin.layouts.app')

@section('title', 'Pendaftaran Anggota')
@section('breadcrumb', 'Pendaftaran Anggota')

@section('content')
    
    {{-- Page Header --}}
    <div class="bg-card rounded-2xl border border-border p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-foreground">Pendaftaran Anggota</h1>
                <p class="text-muted-foreground">Review dan proses pendaftaran anggota baru AOWASIANGKO</p>
            </div>
        </div>
    </div>
    
    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        {{-- Menunggu --}}
        <div class="bg-card rounded-2xl border border-yellow-200 p-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="clock" class="w-6 h-6 text-yellow-600"></i>
                </div>
                <div>
                    <h3 class="text-3xl font-bold text-yellow-600">{{ $summary['pending'] }}</h3>
                    <p class="text-sm font-medium text-yellow-600">Menunggu Review</p>
                </div>
            </div>
        </div>
        
        {{-- Disetujui --}}
        <div class="bg-card rounded-2xl border border-green-200 p-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-6 h-6 text-green-600"></i>
                </div>
                <div>
                    <h3 class="text-3xl font-bold text-green-600">{{ $summary['approved'] }}</h3>
                    <p class="text-sm font-medium text-green-600">Disetujui</p>
                </div>
            </div>
        </div>
        
        {{-- Ditolak --}}
        <div class="bg-card rounded-2xl border border-red-200 p-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="x-circle" class="w-6 h-6 text-red-600"></i>
                </div>
                <div>
                    <h3 class="text-3xl font-bold text-red-600">{{ $summary['rejected'] }}</h3>
                    <p class="text-sm font-medium text-red-600">Ditolak</p>
                </div>
            </div>
        </div>
        
    </div>
    
    {{-- Registrations Table --}}
    <div class="bg-card rounded-2xl border border-border overflow-hidden">
        <div class="p-6 border-b border-border">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <h2 class="font-semibold text-foreground">Daftar Pendaftaran</h2>
                
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="search" class="w-4 h-4 text-muted-foreground"></i>
                        </div>
                        <input type="text" placeholder="Cari nama atau email..." class="pl-10 pr-4 py-2 border border-border rounded-xl bg-background text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent w-full sm:w-64">
                    </div>
                    
                    <select class="px-4 py-2 border border-border rounded-xl bg-background text-foreground focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        <option value="all">Semua Status</option>
                        <option value="pending">Menunggu</option>
                        <option value="approved">Disetujui</option>
                        <option value="rejected">Ditolak</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-muted">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase tracking-wider">Pendaftar</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase tracking-wider">Divisi</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase tracking-wider">Motivasi</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach($registrations as $registration)
                        <tr class="hover:bg-muted/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center text-white text-sm font-semibold">
                                            {{ substr($registration['name'], 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-medium text-foreground">{{ $registration['name'] }}</p>
                                            <p class="text-sm text-muted-foreground">{{ $registration['email'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 text-xs font-medium rounded-full">
                                    {{ $registration['division'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-foreground line-clamp-2 max-w-xs">
                                    {{ $registration['motivation'] }}
                                </p>
                            </td>
                            <td class="px-6 py-4 text-sm text-muted-foreground">
                                {{ date('d M Y', strtotime($registration['date'])) }}
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $statusColors = [
                                        'Menunggu' => 'bg-yellow-100 text-yellow-700',
                                        'Disetujui' => 'bg-green-100 text-green-700',
                                        'Ditolak' => 'bg-red-100 text-red-700'
                                    ];
                                @endphp
                                <span class="inline-block px-3 py-1 text-xs font-medium rounded-full {{ $statusColors[$registration['status']] }}">
                                    {{ $registration['status'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($registration['status'] === 'Menunggu')
                                    <div class="flex items-center gap-2">
                                        <button 
                                            onclick="approveRegistration({{ $registration['id'] }})"
                                            class="px-3 py-1.5 bg-green-100 hover:bg-green-200 text-green-700 rounded-lg text-xs font-medium transition-colors flex items-center gap-1"
                                        >
                                            <i data-lucide="check" class="w-3 h-3"></i>
                                            Setujui
                                        </button>
                                        <button 
                                            onclick="rejectRegistration({{ $registration['id'] }})"
                                            class="px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-700 rounded-lg text-xs font-medium transition-colors flex items-center gap-1"
                                        >
                                            <i data-lucide="x" class="w-3 h-3"></i>
                                            Tolak
                                        </button>
                                    </div>
                                @else
                                    <div class="flex items-center gap-2">
                                        <button class="p-2 hover:bg-muted rounded-lg transition-colors" title="Lihat Detail">
                                            <i data-lucide="eye" class="w-4 h-4 text-blue-600"></i>
                                        </button>
                                    </div>
                                @endif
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
                    Menampilkan 1-{{ count($registrations) }} dari {{ count($registrations) }} data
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
function approveRegistration(id) {
    if (confirm('Setujui pendaftaran ini? Pendaftar akan menjadi anggota aktif.')) {
        // Simulate API call
        setTimeout(() => {
            window.AdminUtils.showNotification('Pendaftaran berhasil disetujui!', 'success');
            location.reload();
        }, 500);
    }
}

function rejectRegistration(id) {
    if (confirm('Tolak pendaftaran ini? Tindakan ini tidak dapat dibatalkan.')) {
        // Simulate API call
        setTimeout(() => {
            window.AdminUtils.showNotification('Pendaftaran ditolak', 'info');
            location.reload();
        }, 500);
    }
}
</script>
@endpush
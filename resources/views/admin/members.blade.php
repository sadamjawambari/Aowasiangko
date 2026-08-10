@extends('admin.layouts.app')

@section('title', 'Kelola Anggota')
@section('breadcrumb', 'Anggota')

@section('content')
    
    {{-- Page Header --}}
    <div class="bg-card rounded-2xl border border-border p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-foreground">Kelola Anggota</h1>
                <p class="text-muted-foreground">Manajemen data anggota organisasi AOWASIANGKO</p>
            </div>
            
            <div class="flex items-center gap-3">
                <button class="px-4 py-2 bg-muted hover:bg-muted/80 text-foreground rounded-xl font-medium transition-colors flex items-center gap-2">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    Export CSV
                </button>
                <button class="px-4 py-2 bg-primary hover:bg-primary/90 text-white rounded-xl font-medium transition-colors flex items-center gap-2">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    Tambah Anggota
                </button>
            </div>
        </div>
    </div>
    
    {{-- Filters --}}
    <div class="bg-card rounded-2xl border border-border p-6">
        <div class="flex flex-wrap items-center gap-3">
            <span class="text-sm font-medium text-foreground">Filter:</span>
            
            @foreach(['Semua', 'Aktif', 'Tidak Aktif', 'Akademik', 'Humas', 'PSDM', 'Kewirausahaan'] as $filter)
                <button class="px-4 py-2 rounded-xl text-sm font-medium transition-colors {{ $filter === 'Semua' ? 'bg-primary text-white' : 'bg-muted hover:bg-muted/80 text-foreground' }}">
                    {{ $filter }}
                </button>
            @endforeach
        </div>
    </div>
    
    {{-- Members Table --}}
    <div class="bg-card rounded-2xl border border-border overflow-hidden">
        <div class="p-6 border-b border-border">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <h2 class="font-semibold text-foreground">Total: {{ count($members) }} anggota</h2>
                </div>
                
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i data-lucide="search" class="w-4 h-4 text-muted-foreground"></i>
                    </div>
                    <input type="text" placeholder="Cari nama, NIM, atau email..." class="pl-10 pr-4 py-2 border border-border rounded-xl bg-background text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent w-full sm:w-80">
                </div>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-muted">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase tracking-wider">NIM</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase tracking-wider">Email</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase tracking-wider">Divisi</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase tracking-wider">Bergabung</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach($members as $index => $member)
                        <tr class="hover:bg-muted/50 transition-colors">
                            <td class="px-6 py-4 text-sm font-medium text-foreground">{{ $index + 1 }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center text-white text-sm font-semibold">
                                        {{ substr($member['name'], 0, 1) }}
                                    </div>
                                    <span class="font-medium text-foreground">{{ $member['name'] }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm font-mono text-foreground">{{ $member['nim'] }}</td>
                            <td class="px-6 py-4 text-sm text-muted-foreground">{{ $member['email'] }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 text-xs font-medium rounded-full">
                                    {{ $member['division'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-block px-3 py-1 text-xs font-medium rounded-full {{ $member['status'] === 'Aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $member['status'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-muted-foreground">{{ date('d M Y', strtotime($member['joined'])) }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <button class="p-2 hover:bg-muted rounded-lg transition-colors" title="Edit">
                                        <i data-lucide="edit" class="w-4 h-4 text-blue-600"></i>
                                    </button>
                                    <button class="p-2 hover:bg-muted rounded-lg transition-colors" title="Hapus">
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
                    Menampilkan 1-{{ count($members) }} dari {{ count($members) }} data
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
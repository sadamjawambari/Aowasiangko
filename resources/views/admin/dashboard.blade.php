@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
    
    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        {{-- Anggota --}}
        <div class="bg-card rounded-2xl border border-border p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center">
                    <i data-lucide="users" class="w-6 h-6 text-primary"></i>
                </div>
                <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-1 rounded-full">+12%</span>
            </div>
            <div class="space-y-1">
                <h3 class="text-2xl font-bold text-foreground">{{ $stats['members'] }}+</h3>
                <p class="text-sm text-muted-foreground">Total Anggota</p>
            </div>
        </div>
        
        {{-- Berita --}}
        <div class="bg-card rounded-2xl border border-border p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-accent/10 rounded-xl flex items-center justify-center">
                    <i data-lucide="newspaper" class="w-6 h-6 text-accent"></i>
                </div>
                <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2 py-1 rounded-full">+3</span>
            </div>
            <div class="space-y-1">
                <h3 class="text-2xl font-bold text-foreground">{{ $stats['news'] }}</h3>
                <p class="text-sm text-muted-foreground">Artikel Berita</p>
            </div>
        </div>
        
        {{-- Agenda --}}
        <div class="bg-card rounded-2xl border border-border p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="calendar" class="w-6 h-6 text-yellow-600"></i>
                </div>
                <span class="text-xs font-medium text-yellow-600 bg-yellow-50 px-2 py-1 rounded-full">Bulan ini</span>
            </div>
            <div class="space-y-1">
                <h3 class="text-2xl font-bold text-foreground">{{ $stats['agenda'] }}</h3>
                <p class="text-sm text-muted-foreground">Agenda Terjadwal</p>
            </div>
        </div>
        
        {{-- Pendaftaran --}}
        <div class="bg-card rounded-2xl border border-border p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="user-plus" class="w-6 h-6 text-red-600"></i>
                </div>
                <span class="text-xs font-medium text-red-600 bg-red-50 px-2 py-1 rounded-full">Menunggu</span>
            </div>
            <div class="space-y-1">
                <h3 class="text-2xl font-bold text-foreground">{{ $stats['registrations'] }}</h3>
                <p class="text-sm text-muted-foreground">Pendaftaran Baru</p>
            </div>
        </div>
        
    </div>
    
    {{-- Charts Section --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        {{-- Line Chart - Pertumbuhan Anggota --}}
        <div class="bg-card rounded-2xl border border-border p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="font-semibold text-foreground">Pertumbuhan Anggota</h3>
                    <p class="text-sm text-muted-foreground">Januari - Juni 2026</p>
                </div>
                <div class="w-8 h-8 bg-primary/10 rounded-lg flex items-center justify-center">
                    <i data-lucide="trending-up" class="w-4 h-4 text-primary"></i>
                </div>
            </div>
            <div class="h-64">
                <canvas id="membersChart"></canvas>
            </div>
        </div>
        
        {{-- Bar Chart - Kegiatan per Bulan --}}
        <div class="bg-card rounded-2xl border border-border p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="font-semibold text-foreground">Kegiatan per Bulan</h3>
                    <p class="text-sm text-muted-foreground">6 bulan terakhir</p>
                </div>
                <div class="w-8 h-8 bg-accent/10 rounded-lg flex items-center justify-center">
                    <i data-lucide="bar-chart-3" class="w-4 h-4 text-accent"></i>
                </div>
            </div>
            <div class="h-64">
                <canvas id="activitiesChart"></canvas>
            </div>
        </div>
        
    </div>
    
    {{-- Bottom Section --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        {{-- Pie Chart & Recent Activity --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            {{-- Pie Chart - Distribusi Divisi --}}
            <div class="bg-card rounded-2xl border border-border p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="font-semibold text-foreground">Distribusi Divisi</h3>
                        <p class="text-sm text-muted-foreground">Per anggota aktif</p>
                    </div>
                </div>
                <div class="h-48">
                    <canvas id="divisionsChart"></canvas>
                </div>
                
                {{-- Legend --}}
                <div class="mt-4 space-y-2">
                    @if(empty($chartData['divisions']))
                        <div class="text-center py-4">
                            <p class="text-sm text-muted-foreground">Belum ada data untuk ditampilkan</p>
                        </div>
                    @else
                        @foreach($chartData['divisions'] as $division)
                            <div class="flex items-center justify-between text-sm">
                                <div class="flex items-center gap-2">
                                    <div class="w-3 h-3 rounded-full" style="background-color: {{ $division['color'] }}"></div>
                                    <span class="text-foreground">{{ $division['name'] }}</span>
                                </div>
                                <span class="font-medium text-muted-foreground">{{ $division['value'] }}</span>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
            
            {{-- Recent Activity --}}
            <div class="bg-card rounded-2xl border border-border p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="font-semibold text-foreground">Aktivitas Terbaru</h3>
                        <p class="text-sm text-muted-foreground">5 log terakhir</p>
                    </div>
                    <a href="{{ route('admin.logs') }}" class="text-xs text-primary hover:text-primary/80 font-medium">
                        Lihat semua
                    </a>
                </div>
                
                @if(empty($recentLogs))
                    <div class="text-center py-8">
                        <div class="w-12 h-12 bg-muted rounded-full flex items-center justify-center mx-auto mb-3">
                            <i data-lucide="activity" class="w-6 h-6 text-muted-foreground"></i>
                        </div>
                        <p class="text-sm text-muted-foreground">Belum ada aktivitas</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach(array_slice($recentLogs, 0, 5) as $log)
                            <div class="flex items-start gap-3 p-3 bg-background rounded-xl">
                                <div class="w-2 h-2 bg-accent rounded-full mt-2 flex-shrink-0"></div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="inline-block px-2 py-1 bg-blue-100 text-blue-700 text-xs font-medium rounded">
                                            {{ $log['action'] }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-foreground mb-1">{{ $log['detail'] }}</p>
                                    <p class="text-xs text-muted-foreground font-mono">{{ $log['admin'] }} • {{ $log['time'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
            
        </div>
        
        {{-- Pendaftaran Terbaru --}}
        <div class="bg-card rounded-2xl border border-border p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="font-semibold text-foreground">Pendaftaran Terbaru</h3>
                    <p class="text-sm text-muted-foreground">3 data terakhir</p>
                </div>
                <a href="{{ route('admin.registrations') }}" class="text-xs text-primary hover:text-primary/80 font-medium">
                    Lihat semua
                </a>
            </div>
            
            @if(empty($recentRegistrations))
                <div class="text-center py-8">
                    <div class="w-12 h-12 bg-muted rounded-full flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="user-plus" class="w-6 h-6 text-muted-foreground"></i>
                    </div>
                    <p class="text-sm text-muted-foreground">Belum ada pendaftaran</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($recentRegistrations as $registration)
                        <div class="flex items-center justify-between p-4 bg-background rounded-xl">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center text-white font-semibold">
                                    {{ substr($registration['name'], 0, 1) }}
                                </div>
                                <div>
                                    <h4 class="font-medium text-foreground">{{ $registration['name'] }}</h4>
                                    <p class="text-sm text-muted-foreground">{{ $registration['email'] }}</p>
                                </div>
                            </div>
                            
                            <div class="text-right">
                                <span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-700 text-xs font-medium rounded-full mb-1">
                                    {{ $registration['division'] }}
                                </span>
                                <p class="text-xs text-muted-foreground">{{ date('d M Y', strtotime($registration['date'])) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
        
    </div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // Members Growth Line Chart
    const membersCtx = document.getElementById('membersChart').getContext('2d');
    new Chart(membersCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Anggota',
                data: {!! json_encode($chartData['members']) !!},
                borderColor: '#2D6A4F',
                backgroundColor: 'rgba(45, 106, 79, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#2D6A4F',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    grid: {
                        color: 'rgba(45, 106, 79, 0.1)'
                    },
                    ticks: {
                        color: '#4D7A60'
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#4D7A60'
                    }
                }
            },
            elements: {
                point: {
                    hoverBorderWidth: 3
                }
            }
        }
    });
    
    // Activities Bar Chart
    const activitiesCtx = document.getElementById('activitiesChart').getContext('2d');
    new Chart(activitiesCtx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Kegiatan',
                data: {!! json_encode($chartData['activities']) !!},
                backgroundColor: '#52B788',
                borderColor: '#52B788',
                borderWidth: 1,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(45, 106, 79, 0.1)'
                    },
                    ticks: {
                        color: '#4D7A60',
                        stepSize: 1
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#4D7A60'
                    }
                }
            }
        }
    });
    
    // Divisions Pie Chart
    const divisionsCtx = document.getElementById('divisionsChart').getContext('2d');
    const divisionsData = {!! json_encode($chartData['divisions']) !!};
    
    if (divisionsData.length > 0) {
        new Chart(divisionsCtx, {
            type: 'doughnut',
            data: {
                labels: divisionsData.map(d => d.name),
                datasets: [{
                    data: divisionsData.map(d => d.value),
                    backgroundColor: divisionsData.map(d => d.color),
                    borderWidth: 0,
                    cutout: '60%'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    } else {
        // Show empty state for pie chart
        divisionsCtx.canvas.style.display = 'none';
        const emptyDiv = document.createElement('div');
        emptyDiv.className = 'flex items-center justify-center h-48 text-muted-foreground text-sm';
        emptyDiv.innerHTML = '<div class="text-center"><i data-lucide="pie-chart" class="w-8 h-8 mx-auto mb-2"></i><p>Belum ada data divisi</p></div>';
        divisionsCtx.canvas.parentNode.appendChild(emptyDiv);
    }
    
});
</script>
@endpush
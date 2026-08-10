@extends('admin.layouts.app')

@section('title', 'Kontak Masuk')
@section('breadcrumb', 'Kontak Masuk')

@section('content')
    
    {{-- Page Header --}}
    <div class="bg-card rounded-2xl border border-border p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-foreground">Kontak Masuk</h1>
                <p class="text-muted-foreground">Pesan dari pengunjung website melalui form kontak</p>
            </div>
            
            <div class="flex items-center gap-3">
                <button class="px-4 py-2 bg-muted hover:bg-muted/80 text-foreground rounded-xl font-medium transition-colors flex items-center gap-2">
                    <i data-lucide="check-check" class="w-4 h-4"></i>
                    Tandai Semua Dibaca
                </button>
            </div>
        </div>
    </div>
    
    {{-- Filter Tabs --}}
    <div class="bg-card rounded-2xl border border-border p-6">
        <div class="flex flex-wrap items-center gap-3">
            <span class="text-sm font-medium text-foreground">Filter:</span>
            
            @foreach(['Semua', 'Belum Dibaca', 'Sudah Dibaca'] as $filter)
                <button class="px-4 py-2 rounded-xl text-sm font-medium transition-colors {{ $filter === 'Semua' ? 'bg-primary text-white' : 'bg-muted hover:bg-muted/80 text-foreground' }}">
                    {{ $filter }}
                    @if($filter === 'Belum Dibaca')
                        <span class="ml-1 px-2 py-0.5 bg-red-100 text-red-600 text-xs rounded-full">
                            {{ collect($contacts)->where('read', false)->count() }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>
    </div>
    
    {{-- Contact Messages --}}
    <div class="space-y-4">
        @foreach($contacts as $contact)
            <div class="bg-card rounded-2xl border {{ !$contact['read'] ? 'border-accent shadow-md' : 'border-border' }} overflow-hidden">
                
                {{-- Header --}}
                <div class="p-6 border-b border-border {{ !$contact['read'] ? 'bg-accent/5' : 'bg-background' }}">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex items-start gap-4 flex-1">
                            <div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center text-white font-semibold text-lg flex-shrink-0">
                                {{ substr($contact['name'], 0, 1) }}
                            </div>
                            
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-3 mb-2">
                                    <h3 class="font-semibold text-foreground">{{ $contact['name'] }}</h3>
                                    <span class="inline-block px-3 py-1 text-xs font-medium rounded-full {{ !$contact['read'] ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-600' }}">
                                        {{ $contact['read'] ? 'Sudah Dibaca' : 'Belum Dibaca' }}
                                    </span>
                                </div>
                                
                                <div class="space-y-1 text-sm text-muted-foreground">
                                    <p class="font-mono">{{ $contact['email'] }}</p>
                                    <p>{{ date('d M Y, H:i', strtotime($contact['date'])) }} WIB</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-2">
                            @if(!$contact['read'])
                                <button onclick="markAsRead({{ $contact['id'] }})" class="p-2 hover:bg-muted rounded-lg transition-colors" title="Tandai sebagai dibaca">
                                    <i data-lucide="check" class="w-4 h-4 text-green-600"></i>
                                </button>
                            @endif
                            
                            <button onclick="viewMessage({{ $contact['id'] }})" class="p-2 hover:bg-muted rounded-lg transition-colors" title="Lihat pesan">
                                <i data-lucide="eye" class="w-4 h-4 text-blue-600"></i>
                            </button>
                            
                            <button onclick="deleteMessage({{ $contact['id'] }})" class="p-2 hover:bg-muted rounded-lg transition-colors" title="Hapus pesan">
                                <i data-lucide="trash-2" class="w-4 h-4 text-red-600"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                {{-- Message Content --}}
                <div class="p-6">
                    <h4 class="font-medium text-foreground mb-3">{{ $contact['subject'] }}</h4>
                    <p class="text-muted-foreground leading-relaxed line-clamp-3">
                        {{ $contact['message'] }}
                    </p>
                    
                    @if(strlen($contact['message']) > 200)
                        <button onclick="toggleMessage(this)" class="text-primary text-sm font-medium mt-2 hover:text-primary/80">
                            Baca selengkapnya
                        </button>
                    @endif
                </div>
                
            </div>
        @endforeach
        
        @if(empty($contacts))
            <div class="bg-card rounded-2xl border border-border p-12 text-center">
                <div class="w-16 h-16 bg-muted rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="inbox" class="w-8 h-8 text-muted-foreground"></i>
                </div>
                <h3 class="text-lg font-medium text-foreground mb-2">Belum Ada Pesan</h3>
                <p class="text-muted-foreground">Pesan dari form kontak akan muncul di sini</p>
            </div>
        @endif
    </div>
    
    {{-- Pagination --}}
    @if(count($contacts) > 0)
        <div class="bg-card rounded-2xl border border-border p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm text-muted-foreground">
                    Menampilkan 1-{{ count($contacts) }} dari {{ count($contacts) }} pesan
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
    @endif

@endsection

@push('scripts')
<script>
function markAsRead(id) {
    // Simulate API call
    setTimeout(() => {
        window.AdminUtils.showNotification('Pesan ditandai sebagai dibaca', 'success');
        location.reload();
    }, 300);
}

function viewMessage(id) {
    // In real implementation, this would open a modal with full message content
    alert('Detail pesan akan ditampilkan dalam modal');
}

function deleteMessage(id) {
    if (confirm('Hapus pesan ini? Tindakan ini tidak dapat dibatalkan.')) {
        setTimeout(() => {
            window.AdminUtils.showNotification('Pesan berhasil dihapus', 'success');
            location.reload();
        }, 300);
    }
}

function toggleMessage(button) {
    const messageElement = button.previousElementSibling;
    const isExpanded = messageElement.classList.contains('line-clamp-3');
    
    if (isExpanded) {
        messageElement.classList.remove('line-clamp-3');
        button.textContent = 'Sembunyikan';
    } else {
        messageElement.classList.add('line-clamp-3');
        button.textContent = 'Baca selengkapnya';
    }
}
</script>
@endpush
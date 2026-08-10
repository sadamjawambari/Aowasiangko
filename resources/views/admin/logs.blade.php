@extends('admin.layouts.app')
@section('title', 'Log Aktivitas')
@section('breadcrumb', 'Log Aktivitas')
@section('content')
    <div class="bg-card rounded-2xl border border-border p-6">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-foreground mb-2">Log Aktivitas Admin</h1>
            <p class="text-muted-foreground">Rekam jejak semua aksi yang dilakukan di panel admin</p>
        </div>
        
        @if(empty($logs))
            <div class="text-center py-12">
                <div class="w-16 h-16 bg-muted rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="activity" class="w-8 h-8 text-muted-foreground"></i>
                </div>
                <h3 class="text-lg font-medium text-foreground mb-2">Belum Ada Log Aktivitas</h3>
                <p class="text-muted-foreground">Log aktivitas admin akan muncul di sini setelah ada aktivitas</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-muted">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">#</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Admin</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Aksi</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Detail</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach($logs as $log)
                            <tr class="hover:bg-muted/50">
                                <td class="px-6 py-4 font-mono text-sm">{{ $log['id'] }}</td>
                                <td class="px-6 py-4 font-mono text-sm">{{ $log['admin'] }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-medium rounded-full">
                                        {{ $log['action'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">{{ $log['detail'] }}</td>
                                <td class="px-6 py-4 text-sm text-muted-foreground">{{ $log['time'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
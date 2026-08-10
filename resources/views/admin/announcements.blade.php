@extends('admin.layouts.app')
@section('title', 'Kelola Pengumuman')
@section('breadcrumb', 'Pengumuman')
@section('content')
    <div class="bg-card rounded-2xl border border-border p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-foreground">Kelola Pengumuman</h1>
                <p class="text-muted-foreground">Pengumuman resmi organisasi</p>
            </div>
            <button class="px-4 py-2 bg-primary text-white rounded-xl font-medium flex items-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Buat Pengumuman
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-muted">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Judul</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Tipe</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Tanggal</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach($announcements as $announcement)
                        <tr class="hover:bg-muted/50">
                            <td class="px-6 py-4 font-medium">{{ $announcement['title'] }}</td>
                            <td class="px-6 py-4">
                                @php
                                    $typeColors = [
                                        'Penting' => 'bg-red-100 text-red-700',
                                        'Info' => 'bg-blue-100 text-blue-700',
                                        'Apresiasi' => 'bg-green-100 text-green-700',
                                        'Deadline' => 'bg-yellow-100 text-yellow-700'
                                    ];
                                @endphp
                                <span class="px-3 py-1 text-xs font-medium rounded-full {{ $typeColors[$announcement['type']] }}">
                                    {{ $announcement['type'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-muted-foreground">{{ date('d M Y', strtotime($announcement['date'])) }}</td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <button class="p-2 hover:bg-muted rounded-lg">
                                        <i data-lucide="edit" class="w-4 h-4 text-blue-600"></i>
                                    </button>
                                    <button class="p-2 hover:bg-muted rounded-lg">
                                        <i data-lucide="trash-2" class="w-4 h-4 text-red-600"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
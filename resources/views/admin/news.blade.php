@extends('admin.layouts.app')

@section('title', 'Kelola Berita')
@section('breadcrumb', 'Berita')

@section('content')
    <div class="bg-card rounded-2xl border border-border p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-foreground">Kelola Berita</h1>
                <p class="text-muted-foreground">Publikasi artikel berita untuk website AOWASIANGKO</p>
            </div>
            <button class="px-4 py-2 bg-primary text-white rounded-xl font-medium flex items-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Buat Berita
            </button>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-muted">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Judul</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Kategori</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Tanggal</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach($news as $item)
                        <tr class="hover:bg-muted/50">
                            <td class="px-6 py-4 font-medium">{{ $item['title'] }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-medium rounded-full">
                                    {{ $item['category'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-muted-foreground">{{ date('d M Y', strtotime($item['date'])) }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 text-xs font-medium rounded-full {{ $item['status'] === 'Dipublikasikan' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ $item['status'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <button class="p-2 hover:bg-muted rounded-lg" title="Lihat">
                                        <i data-lucide="eye" class="w-4 h-4 text-gray-600"></i>
                                    </button>
                                    <button class="p-2 hover:bg-muted rounded-lg" title="Edit">
                                        <i data-lucide="edit" class="w-4 h-4 text-blue-600"></i>
                                    </button>
                                    <button class="p-2 hover:bg-muted rounded-lg" title="Hapus">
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
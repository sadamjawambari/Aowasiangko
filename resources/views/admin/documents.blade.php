@extends('admin.layouts.app')
@section('title', 'Kelola Dokumen')
@section('breadcrumb', 'Dokumen')
@section('content')
    <div class="bg-card rounded-2xl border border-border p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-foreground">Kelola Dokumen</h1>
                <p class="text-muted-foreground">Dokumen resmi organisasi</p>
            </div>
            <button class="px-4 py-2 bg-primary text-white rounded-xl font-medium flex items-center gap-2">
                <i data-lucide="upload" class="w-4 h-4"></i>
                Upload Dokumen
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-muted">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Nama Dokumen</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Tipe</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Ukuran</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Kategori</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Tanggal</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach($documents as $doc)
                        <tr class="hover:bg-muted/50">
                            <td class="px-6 py-4 font-medium">{{ $doc['name'] }}</td>
                            <td class="px-6 py-4"><span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs font-medium rounded">{{ $doc['type'] }}</span></td>
                            <td class="px-6 py-4 text-sm text-muted-foreground">{{ $doc['size'] }}</td>
                            <td class="px-6 py-4"><span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-medium rounded-full">{{ $doc['category'] }}</span></td>
                            <td class="px-6 py-4 text-sm text-muted-foreground">{{ date('d M Y', strtotime($doc['date'])) }}</td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <button class="p-2 hover:bg-muted rounded-lg"><i data-lucide="download" class="w-4 h-4 text-blue-600"></i></button>
                                    <button class="p-2 hover:bg-muted rounded-lg"><i data-lucide="trash-2" class="w-4 h-4 text-red-600"></i></button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
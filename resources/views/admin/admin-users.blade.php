@extends('admin.layouts.app')

@section('title', 'Pengguna Admin')
@section('breadcrumb', 'Pengguna Admin')

@section('content')
    <div class="bg-card rounded-2xl border border-border p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-foreground">Pengguna Admin</h1>
                <p class="text-muted-foreground">Kelola akun yang dapat mengakses panel admin</p>
            </div>
            <button class="px-4 py-2 bg-primary text-white rounded-xl font-medium flex items-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Tambah Admin
            </button>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-muted">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Nama</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Email</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Role</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Login Terakhir</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-muted-foreground uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach($admins as $admin)
                        <tr class="hover:bg-muted/50">
                            <td class="px-6 py-4 font-medium">{{ $admin['name'] }}</td>
                            <td class="px-6 py-4 font-mono text-sm">{{ $admin['email'] }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-medium rounded-full">
                                    {{ $admin['role'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 text-xs font-medium rounded-full {{ $admin['status'] === 'Aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $admin['status'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-muted-foreground">{{ $admin['last_login'] }}</td>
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
@extends('layouts.app')

@section('title', 'Kelola Users')
@section('page-title', 'Kelola Users')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-bold text-gray-800">Kelola Users</h2>
    <a href="{{ route('admin.users.create') }}" 
       class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-md shadow">
       + Tambah User Baru
    </a>
</div>

<!-- Statistik Users -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-blue-50 p-4 rounded-lg shadow">
        <p class="text-sm text-gray-600">Total Users</p>
        <p class="text-2xl font-bold">{{ $totalUsers ?? 0 }}</p>
    </div>
    <div class="bg-green-50 p-4 rounded-lg shadow">
        <p class="text-sm text-gray-600">Aktif</p>
        <p class="text-2xl font-bold">{{ $activeUsers ?? 0 }}</p>
    </div>
    <div class="bg-yellow-50 p-4 rounded-lg shadow">
        <p class="text-sm text-gray-600">Pending</p>
        <p class="text-2xl font-bold">{{ $pendingUsers ?? 0 }}</p>
    </div>
    <div class="bg-red-50 p-4 rounded-lg shadow">
        <p class="text-sm text-gray-600">Nonaktif</p>
        <p class="text-2xl font-bold">{{ $inactiveUsers ?? 0 }}</p>
    </div>
</div>

<!-- Tabel Users -->
<div class="bg-white shadow rounded-lg overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($users as $user)
            <tr>
                <td class="px-6 py-4 text-sm font-medium text-gray-800">
                    <div class="flex items-center gap-2">
                        <img src="{{ $user->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) }}" 
                             alt="{{ $user->name }}" 
                             class="h-8 w-8 rounded-full">
                        {{ $user->name }}
                    </div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ $user->email }}</td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ $user->role->nama ?? 'User' }}</td>
                <td class="px-6 py-4">
                    @if($user->status == 'aktif')
                        <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-green-100 text-green-800">
                            Aktif
                        </span>
                    @elseif($user->status == 'pending')
                        <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                            Pending
                        </span>
                    @else
                        <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-red-100 text-red-800">
                            Nonaktif
                        </span>
                    @endif
                </td>
                <td class="px-6 py-4 text-right text-sm font-medium space-x-2">
                    <a href="{{ route('admin.users.edit', $user->id) }}" 
                       class="text-blue-600 hover:text-blue-800">Edit</a>
                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin ingin menghapus user ini?')" 
                                class="text-red-600 hover:text-red-800">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                    Tidak ada user. Tambahkan user baru terlebih dahulu.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="mt-4">
    {{ $users->links() }}
</div>
@endsection

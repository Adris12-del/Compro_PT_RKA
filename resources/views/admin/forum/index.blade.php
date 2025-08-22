@extends('admin.layouts.app')

@section('title', 'Kelola Forum')
@section('page-title', 'Forum Diskusi')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">Daftar Topik Forum</h1>
        <a href="{{ route('admin.forum.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            + Tambah Topik
        </a>
    </div>

    {{-- Filter & Search --}}
    <form method="GET" action="{{ route('admin.forum.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <select name="category" class="border-gray-300 rounded-lg shadow-sm">
            <option value="">-- Semua Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                    {{ $category->nama }}
                </option>
            @endforeach
        </select>

        <input type="text" name="search" class="border-gray-300 rounded-lg shadow-sm"
               placeholder="Cari topik..." value="{{ request('search') }}">

        <button type="submit"
                class="bg-blue-600 text-white rounded-lg px-4 py-2 hover:bg-blue-700">
            Cari
        </button>
    </form>

    {{-- Tabel Topik --}}
    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-700">Judul</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-700">Kategori</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-700">Dibuat Oleh</th>
                    <th class="px-4 py-3 text-center font-medium text-gray-700">Balasan</th>
                    <th class="px-4 py-3 text-center font-medium text-gray-700">Status</th>
                    <th class="px-4 py-3 text-right font-medium text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($topics as $topic)
                    <tr>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.forum.show', $topic->id) }}" 
                               class="font-medium text-blue-600 hover:underline">
                                {{ $topic->judul }}
                            </a>
                            <div class="text-xs text-gray-500">
                                {{ $topic->created_at->diffForHumans() }}
                            </div>
                        </td>
                        <td class="px-4 py-3">{{ $topic->category->nama ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $topic->user->nama_lengkap ?? $topic->user->name ?? 'Anonim' }}</td>
                        <td class="px-4 py-3 text-center">{{ $topic->replies_count ?? 0 }}</td>
                        <td class="px-4 py-3 text-center">
                            @if($topic->is_pinned)
                                <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-800 rounded">📌 Pinned</span>
                            @endif
                            @if($topic->is_locked)
                                <span class="px-2 py-1 text-xs bg-red-100 text-red-800 rounded">🔒 Locked</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.forum.edit', $topic->id) }}" 
                               class="text-blue-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.forum.destroy', $topic->id) }}" method="POST"
                                  class="inline-block"
                                  onsubmit="return confirm('Yakin ingin menghapus topik ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                            Belum ada topik ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $topics->withQueryString()->links() }}
    </div>
</div>
@endsection

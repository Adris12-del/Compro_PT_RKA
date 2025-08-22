@extends('admin.layouts.app')

@section('title', 'Kelola Komentar')
@section('page-title', 'Kelola Komentar')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-semibold text-gray-900">Manajemen Komentar</h2>
    </div>

    <!-- Tabel Komentar -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Konten</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Artikel</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse ($comments as $comment)
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            {{ $comment->user->nama_lengkap ?? 'Guest' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">
                            {{ Str::limit($comment->konten, 50) }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">
                            {{ $comment->post->judul ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            @if($comment->status === 'approved')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Disetujui
                                </span>
                            @elseif($comment->status === 'pending')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    Pending
                                </span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                    Ditolak
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-right space-x-2">
                            @if($comment->status !== 'approved')
                                <form method="POST" action="{{ route('admin.comments.update', $comment->id) }}" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="approved">
                                    <button class="text-green-600 hover:text-green-900">Setujui</button>
                                </form>
                            @endif

                            @if($comment->status !== 'rejected')
                                <form method="POST" action="{{ route('admin.comments.update', $comment->id) }}" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="rejected">
                                    <button class="text-yellow-600 hover:text-yellow-900">Tolak</button>
                                </form>
                            @endif

                            <form method="POST" action="{{ route('admin.comments.destroy', $comment->id) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:text-red-900">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                            Belum ada komentar
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection

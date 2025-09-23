@extends('admin.layouts.app')

@section('title', 'Kelola Artikel')
@section('page-title', 'Kelola Artikel')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kelola Artikel</h1>
            <p class="text-gray-600">Manage semua artikel blog</p>
        </div>
        <a href="{{ route('admin.blog.create') }}"
           class="inline-flex items-center px-4 py-2 bg-blue-600 rounded-lg font-semibold text-sm text-white shadow hover:bg-blue-700 focus:outline-none">
            <i class="fas fa-plus mr-2"></i> Buat Artikel Baru
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white shadow rounded-lg p-5 flex items-center">
            <i class="fas fa-newspaper text-2xl text-blue-600"></i>
            <div class="ml-4">
                <p class="text-sm text-gray-500">Total Artikel</p>
                <p class="text-lg font-semibold">{{ $posts->total() }}</p>
            </div>
        </div>
        <div class="bg-white shadow rounded-lg p-5 flex items-center">
            <i class="fas fa-eye text-2xl text-green-600"></i>
            <div class="ml-4">
                <p class="text-sm text-gray-500">Views Hari Ini</p>
                <p class="text-lg font-semibold">{{ $todayViews ?? 0 }}</p>
            </div>
        </div>
        <div class="bg-white shadow rounded-lg p-5 flex items-center">
            <i class="fas fa-calendar text-2xl text-yellow-600"></i>
            <div class="ml-4">
                <p class="text-sm text-gray-500">Views Bulan Ini</p>
                <p class="text-lg font-semibold">{{ $monthViews ?? 0 }}</p>
            </div>
        </div>
        <div class="bg-white shadow rounded-lg p-5 flex items-center">
            <i class="fas fa-clock text-2xl text-gray-600"></i>
            <div class="ml-4">
                <p class="text-sm text-gray-500">Views Tahun Ini</p>
                <p class="text-lg font-semibold">{{ $yearViews ?? 0 }}</p>
            </div>
        </div>
    </div>

    <!-- Articles List -->
    <div class="bg-white shadow rounded-lg p-4">
        @if($posts->count() > 0)
            <ul class="space-y-3">
                @foreach($posts as $post)
                    <li class="bg-white border rounded-lg shadow-sm hover:shadow-md transition p-4">
                        <div class="flex items-start">
                            <!-- Thumbnail -->
                            <div class="flex-shrink-0 h-16 w-16">
                                @if($post->thumbnail)
                                    <img class="h-16 w-16 rounded-lg object-cover"
                                         src="{{ asset('storage/'.$post->thumbnail) }}"
                                         alt="{{ $post->judul }}">
                                @else
                                    <div class="h-16 w-16 rounded-lg bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                                        <i class="fas fa-image text-gray-500 text-xl"></i>
                                    </div>
                                @endif
                            </div>

                            <!-- Content -->
                            <div class="ml-4 flex-1 min-w-0">
                                <a href="{{ route('admin.blog.show',$post) }}"
                                   class="text-blue-600 font-medium hover:underline">
                                   {{ $post->judul }}
                                </a>
                                <div class="mt-2 flex flex-wrap gap-4 text-sm text-gray-500">
                                    <span><i class="fas fa-user mr-1"></i>{{ $post->author->nama_lengkap ?? 'Admin' }}</span>
                                    <span><i class="fas fa-folder mr-1"></i>{{ $post->category->nama ?? 'Tanpa Kategori' }}</span>
                                    <span><i class="fas fa-eye mr-1"></i>{{ $post->views_count ?? 0 }} views</span>
                                    <span><i class="fas fa-calendar mr-1"></i>{{ $post->created_at->format('d M Y') }}</span>
                                </div>
                                @if($post->excerpt)
                                    <p class="mt-2 text-sm text-gray-600 line-clamp-2">
                                        {{ \Illuminate\Support\Str::limit($post->excerpt, 120) }}
                                    </p>
                                @endif
                            </div>

                            <!-- Actions -->
                            <div class="ml-4 flex-shrink-0 flex items-center space-x-2">
                                <a href="{{ route('admin.blog.show',$post) }}" class="text-indigo-600 hover:text-indigo-900">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.blog.edit',$post) }}" class="text-green-600 hover:text-green-900">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.blog.destroy',$post) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $posts->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-newspaper text-gray-400 text-6xl mb-4"></i>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada artikel</h3>
                <p class="mt-1 text-sm text-gray-500">Mulai buat artikel pertama Anda sekarang.</p>
                <div class="mt-6">
                    <a href="{{ route('admin.blog.create') }}"
                       class="inline-flex items-center px-6 py-3 bg-blue-600 text-white text-sm font-semibold rounded-lg shadow hover:bg-blue-700">
                        <i class="fas fa-plus mr-2"></i> Buat Artikel Baru
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

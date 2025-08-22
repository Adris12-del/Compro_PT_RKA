@extends('admin.layouts.app')

@section('title', 'Kelola Artikel')
@section('page-title', 'Kelola Artikel')

@section('content')
<div class="space-y-6">
    <!-- Header with Add Button -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kelola Artikel</h1>
            <p class="text-gray-600">Manage semua artikel blog</p>
        </div>
        <a href="{{ route('admin.blog.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
            <i class="fas fa-plus mr-2"></i>
            Buat Artikel Baru
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-newspaper text-2xl text-blue-600"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $posts->total() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-eye text-2xl text-green-600"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Published</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $posts->where('status', 'published')->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-edit text-2xl text-yellow-600"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Draft</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $posts->where('status', 'draft')->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-archive text-2xl text-gray-600"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Archived</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $posts->where('status', 'archived')->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4">
            <form method="GET" class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-0">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Cari artikel..." 
                           class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                </div>
                <div>
                    <select name="status" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        <option value="">Semua Status</option>
                        <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>
                <div>
                    <select name="category" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        <option value="">Semua Kategori</option>
                        <!-- Add categories here -->
                    </select>
                </div>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                    <i class="fas fa-search mr-2"></i>
                    Filter
                </button>
                @if(request()->hasAny(['search', 'status', 'category']))
                    <a href="{{ route('admin.blog.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 active:bg-gray-500 focus:outline-none focus:border-gray-500 focus:ring ring-gray-200 disabled:opacity-25 transition ease-in-out duration-150">
                        Reset
                    </a>
                @endif
            </form>
        </div>
    </div>

    <!-- Articles Table -->
    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        @if($posts->count() > 0)
            <ul role="list" class="divide-y divide-gray-200">
                @foreach($posts as $post)
                    <li>
                        <div class="px-4 py-4 flex items-center justify-between">
                            <div class="flex items-center flex-1 min-w-0">
                                <!-- Featured Image -->
                                <div class="flex-shrink-0 h-16 w-16">
                                    @if($post->featured_image)
                                        <img class="h-16 w-16 rounded-lg object-cover" src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->judul }}">
                                    @else
                                        <div class="h-16 w-16 rounded-lg bg-gray-300 flex items-center justify-center">
                                            <i class="fas fa-image text-gray-500 text-xl"></i>
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Content -->
                                <div class="ml-4 flex-1 min-w-0">
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm font-medium text-blue-600 truncate">
                                            <a href="{{ route('admin.blog.show', $post) }}" class="hover:underline">
                                                {{ $post->judul }}
                                            </a>
                                        </p>
                                        <div class="ml-2 flex-shrink-0 flex space-x-2">
                                            <!-- Status Badge -->
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                @if($post->status === 'published') bg-green-100 text-green-800
                                                @elseif($post->status === 'draft') bg-yellow-100 text-yellow-800
                                                @else bg-gray-100 text-gray-800 @endif">
                                                {{ ucfirst($post->status) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="mt-2 flex items-center text-sm text-gray-500">
                                        <div class="flex items-center">
                                            <i class="fas fa-user mr-1"></i>
                                            {{ $post->author->nama_lengkap ?? 'Unknown' }}
                                        </div>
                                        @if($post->category)
                                            <div class="ml-4 flex items-center">
                                                <i class="fas fa-folder mr-1"></i>
                                                {{ $post->category->nama }}
                                            </div>
                                        @endif
                                        <div class="ml-4 flex items-center">
                                            <i class="fas fa-eye mr-1"></i>
                                            {{ $post->views_count }} views
                                        </div>
                                        <div class="ml-4 flex items-center">
                                            <i class="fas fa-calendar mr-1"></i>
                                            {{ $post->created_at->format('d M Y') }}
                                        </div>
                                    </div>
                                    @if($post->excerpt)
                                        <p class="mt-2 text-sm text-gray-600 line-clamp-2">
                                            {{ Str::limit($post->excerpt, 100) }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Actions -->
                            <div class="ml-4 flex-shrink-0 flex items-center space-x-2">
                                <a href="{{ route('admin.blog.show', $post) }}" class="text-indigo-600 hover:text-indigo-900 text-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.blog.edit', $post) }}" class="text-green-600 hover:text-green-900 text-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.blog.destroy', $post) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 text-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
            
            <!-- Pagination -->
            <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                {{ $posts->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-newspaper text-gray-400 text-6xl mb-4"></i>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada artikel</h3>
                <p class="mt-1 text-sm text-gray-500">Mulai dengan membuat artikel pertama Anda.</p>
                <div class="mt-6">
                    <a href="{{ route('admin.blog.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-plus mr-2"></i>
                        Buat Artikel Baru
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
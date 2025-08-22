@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">

    <!-- Welcome Message -->
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-500 text-white">
                    <i class="fas fa-user-shield text-xl"></i>
                </div>
                <div>
                    <h2 class="text-sm text-gray-500">Selamat datang kembali,</h2>
                    <p class="text-lg font-medium text-gray-900">
                        {{ auth()->user()->nama_lengkap }}
                    </p>
                </div>
            </div>
            <div class="text-sm text-gray-500">
                {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Users -->
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="p-5 flex items-center gap-4">
                <div class="flex items-center justify-center h-10 w-10 rounded-md bg-indigo-500 text-white">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Users</p>
                    <p class="text-lg font-medium text-gray-900">{{ $stats['total_users'] ?? 0 }}</p>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <a href="{{ route('admin.users.index') }}" class="text-sm font-medium text-indigo-700 hover:text-indigo-900">
                    Kelola Users
                </a>
            </div>
        </div>

        <!-- Blog -->
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="p-5 flex items-center gap-4">
                <div class="flex items-center justify-center h-10 w-10 rounded-md bg-green-500 text-white">
                    <i class="fas fa-newspaper"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Artikel</p>
                    <p class="text-lg font-medium text-gray-900">{{ $stats['total_blog_posts'] ?? 0 }}</p>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <a href="{{ route('admin.blog.index') }}" class="text-sm font-medium text-green-700 hover:text-green-900">
                    Kelola Artikel
                </a>
            </div>
        </div>

        <!-- Forum -->
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="p-5 flex items-center gap-4">
                <div class="flex items-center justify-center h-10 w-10 rounded-md bg-yellow-500 text-white">
                    <i class="fas fa-comments"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Forum Topics</p>
                    <p class="text-lg font-medium text-gray-900">{{ $stats['total_forum_topics'] ?? 0 }}</p>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <a href="{{ route('admin.forum.index') }}" class="text-sm font-medium text-yellow-700 hover:text-yellow-900">
                    Kelola Forum
                </a>
            </div>
        </div>

        <!-- Komentar Pending -->
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="p-5 flex items-center gap-4">
                <div class="flex items-center justify-center h-10 w-10 rounded-md bg-red-500 text-white">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Komentar Pending</p>
                    <p class="text-lg font-medium text-gray-900">{{ $stats['pending_comments'] ?? 0 }}</p>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <a href="{{ route('admin.comments.index') }}" class="text-sm font-medium text-red-700 hover:text-red-900">
                    Review Komentar
                </a>
            </div>
        </div>
    </div>

</div>
@endsection

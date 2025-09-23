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

        <!-- Blog Views -->
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="p-5 flex items-center gap-4">
                <div class="flex items-center justify-center h-10 w-10 rounded-md bg-blue-600 text-white">
                    <i class="fas fa-eye"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Blog Views</p>
                    <p class="text-lg font-medium text-gray-900">{{ $stats['blog_views'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Forum Interactions -->
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="p-5 flex items-center gap-4">
                <div class="flex items-center justify-center h-10 w-10 rounded-md bg-purple-500 text-white">
                    <i class="fas fa-hand-pointer"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Forum Interactions</p>
                    <p class="text-lg font-medium text-gray-900">{{ $stats['forum_interactions'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Website Views -->
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="p-5 flex items-center gap-4">
                <div class="flex items-center justify-center h-10 w-10 rounded-md bg-teal-500 text-white">
                    <i class="fas fa-globe"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Website Views</p>
                    <p class="text-lg font-medium text-gray-900">{{ $stats['website_views'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Total Logins -->
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="p-5 flex items-center gap-4">
                <div class="flex items-center justify-center h-10 w-10 rounded-md bg-pink-500 text-white">
                    <i class="fas fa-sign-in-alt"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Logins</p>
                    <p class="text-lg font-medium text-gray-900">{{ $stats['total_logins'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Blog Logins -->
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="p-5 flex items-center gap-4">
                <div class="flex items-center justify-center h-10 w-10 rounded-md bg-indigo-600 text-white">
                    <i class="fas fa-blog"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Blog Logins</p>
                    <p class="text-lg font-medium text-gray-900">{{ $stats['blog_logins'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Forum Logins -->
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="p-5 flex items-center gap-4">
                <div class="flex items-center justify-center h-10 w-10 rounded-md bg-yellow-600 text-white">
                    <i class="fas fa-user-friends"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Forum Logins</p>
                    <p class="text-lg font-medium text-gray-900">{{ $stats['forum_logins'] ?? 0 }}</p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

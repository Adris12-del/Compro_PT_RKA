<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-50">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard') - PT RKA</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/image/image.png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom Styles -->
    <style>
        .sidebar-link:hover {
            @apply bg-blue-700 text-white;
        }
        .sidebar-link.active {
            @apply bg-blue-700 text-white border-r-4 border-blue-300;
        }
    </style>

    @stack('styles')
</head>

<body class="h-full">
<div class="min-h-full flex">

    <!-- Sidebar -->
    <div id="sidebar"
         class="fixed inset-y-0 left-0 z-50 w-72 transform -translate-x-full transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0 bg-blue-600 flex flex-col">
        <div class="flex grow flex-col gap-y-5 overflow-y-auto px-6 pb-4">
            <!-- Logo -->
            <div class="flex h-16 shrink-0 items-center">
                <h1 class="text-white text-xl font-bold">
                    <i class="fas fa-cog mr-2"></i>
                    Admin PT RKA
                </h1>
            </div>

            <!-- Navigation -->
            <nav class="flex flex-1 flex-">
                <ul class="flex flex-1 flex-col gap-y-7">

                    <!-- Dashboard -->
                    <li>
                        <a href="{{ route('admin.dashboard') }}"
                           class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} flex items-center gap-x-3 rounded-md p-2 text-sm font-semibold text-blue-200">
                            <i class="fas fa-home w-6"></i> Dashboard
                        </a>
                    </li>

                    <!-- Blog Management -->
                    <li>
                        <div class="text-xs font-semibold text-blue-200 mt-6 mb-2">BLOG MANAGEMENT</div>
                        <ul class="space-y-1">
                            <li>
                                <a href="{{ route('admin.blog.index') }}"
                                   class="sidebar-link {{ request()->routeIs('admin.blog.*') ? 'active' : '' }} flex items-center gap-x-3 rounded-md p-2 text-sm font-semibold text-blue-200">
                                    <i class="fas fa-newspaper w-6"></i> Artikel
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.categories.index') }}"
                                   class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }} flex items-center gap-x-3 rounded-md p-2 text-sm font-semibold text-blue-200">
                                    <i class="fas fa-folder w-6"></i> Kategori Blog
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.comments.index') }}"
                                   class="sidebar-link {{ request()->routeIs('admin.comments.*') ? 'active' : '' }} flex items-center gap-x-3 rounded-md p-2 text-sm font-semibold text-blue-200">
                                    <i class="fas fa-comments w-6"></i> Komentar
                                    @if (isset($pendingCommentsCount) && $pendingCommentsCount > 0)
                                        <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-0.5">
                                            {{ $pendingCommentsCount }}
                                        </span>
                                    @endif
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Forum Management -->
                    <li>
                        <div class="text-xs font-semibold text-blue-200 mt-6 mb-2">FORUM MANAGEMENT</div>
                        <ul class="space-y-1">
                            <li>
                                <a href="{{ route('admin.forum.index') }}"
                                   class="sidebar-link {{ request()->routeIs('admin.forum.*') ? 'active' : '' }} flex items-center gap-x-3 rounded-md p-2 text-sm font-semibold text-blue-200">
                                    <i class="fas fa-users w-6"></i> Forum
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.categories.index') }}"
                                   class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }} flex items-center gap-x-3 rounded-md p-2 text-sm font-semibold text-blue-200">
                                    <i class="fas fa-list w-6"></i> Kategori Forum
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- User Management -->
                    <li>
                        <div class="text-xs font-semibold text-blue-200 mt-6 mb-2">USER MANAGEMENT</div>
                        <a href="{{ route('admin.users.index') }}"
                           class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }} flex items-center gap-x-3 rounded-md p-2 text-sm font-semibold text-blue-200">
                            <i class="fas fa-user-friends w-6"></i> Users
                        </a>
                    </li>

                    <!-- Settings -->
                    <li>
                        <div class="text-xs font-semibold text-blue-200 mt-6 mb-2">SYSTEM</div>
                        <ul class="space-y-1">
                            <li>
                                <a href="{{ route('admin.settings.index') }}"
                                   class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }} flex items-center gap-x-3 rounded-md p-2 text-sm font-semibold text-blue-200">
                                    <i class="fas fa-cog w-6"></i> Pengaturan
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/') }}" target="_blank"
                                   class="sidebar-link flex items-center gap-x-3 rounded-md p-2 text-sm font-semibold text-blue-200">
                                    <i class="fas fa-external-link-alt w-6"></i> Lihat Website
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- User Info & Logout -->
                    <li class="mt-auto">
                        <div class="flex items-center gap-x-3 px-2 py-3 text-sm font-semibold text-white">
                            <img class="h-8 w-8 rounded-full bg-blue-700 border border-white"
                                 src="{{ auth()->user()->avatar_url }}"
                                 alt="{{ auth()->user()->nama_lengkap }}">
                            <div class="flex flex-col">
                                <span>{{ auth()->user()->nama_lengkap }}</span>
                                <span class="text-blue-200 text-xs">{{ auth()->user()->role->nama ?? 'User' }}</span>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="px-2">
                            @csrf
                            <button type="submit"
                                    class="w-full text-left sidebar-link flex items-center gap-x-3 rounded-md p-2 text-sm font-semibold text-blue-200 hover:bg-blue-700 hover:text-white">
                                <i class="fas fa-sign-out-alt w-6"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 lg:pl-0">
        <!-- Top Navbar -->
        <div class="sticky top-0 z-40 flex h-16 items-center gap-x-4 border-b bg-white px-4 shadow-sm sm:px-6 lg:px-8">
            <!-- Mobile menu button -->
            <button type="button" class="-m-2.5 p-2.5 text-gray-700 lg:hidden" onclick="toggleMobileMenu()">
                <span class="sr-only">Open sidebar</span>
                <i class="fas fa-bars h-6 w-6"></i>
            </button>
            <h1 class="text-lg font-semibold text-gray-900">@yield('page-title', 'Dashboard')</h1>
        </div>

        <!-- Page Content -->
        <main class="py-6">
            <div class="mx-auto max-w-1xl px-4 sm:px-6 lg:px-8">
                @yield('content')
            </div>
        </main>
    </div>
</div>

<!-- JS -->
<script>
    function toggleMobileMenu() {
        const sidebar = document.getElementById('sidebar');
        if (sidebar.classList.contains('-translate-x-full')) {
            sidebar.classList.remove('-translate-x-full');
            sidebar.classList.add('translate-x-0');
        } else {
            sidebar.classList.add('-translate-x-full');
            sidebar.classList.remove('translate-x-0');
        }
    }
</script>

@stack('scripts')
</body>
</html>

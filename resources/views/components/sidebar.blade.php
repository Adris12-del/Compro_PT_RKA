<aside class="w-64 bg-gradient-to-b from-blue-900 to-blue-600 text-white min-h-screen p-6">
    <h2 class="text-2xl font-bold mb-8 flex items-center">
        🚀 Admin Panel
    </h2>
    <ul class="space-y-4">
        <li>
            <a href="{{ route('admin.dashboard') }}" 
               class="block py-2 px-4 rounded hover:bg-blue-500 transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-700' : '' }}">
               📊 Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('admin.blogs.index') }}" 
               class="block py-2 px-4 rounded hover:bg-blue-500 transition {{ request()->routeIs('admin.blogs.*') ? 'bg-blue-700' : '' }}">
               ✍️ Blogs
            </a>
        </li>
        <li>
            <a href="{{ route('admin.forums.index') }}" 
               class="block py-2 px-4 rounded hover:bg-blue-500 transition {{ request()->routeIs('admin.forums.*') ? 'bg-blue-700' : '' }}">
               💬 Forums
            </a>
        </li>
        <li>
            <a href="{{ route('admin.settings') }}" 
               class="block py-2 px-4 rounded hover:bg-blue-500 transition {{ request()->routeIs('admin.settings') ? 'bg-blue-700' : '' }}">
               ⚙️ Settings
            </a>
        </li>
    </ul>
</aside>

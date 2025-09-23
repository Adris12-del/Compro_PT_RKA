<aside id="sidebar"
    class="w-64 bg-gradient-to-b from-blue-900 to-blue-700 text-white min-h-screen p-6 flex flex-col shadow-xl transition-transform duration-300 ease-in-out transform md:translate-x-0 -translate-x-full md:relative fixed z-50">

    <!-- Logo / Judul -->
    <div class="flex items-center space-x-2 mb-10">
        <div class="w-10 h-10 flex items-center justify-center bg-white rounded-full shadow">
            <span class="text-blue-700 font-bold text-xl">A</span>
        </div>
        <h2 class="text-2xl font-extrabold tracking-wide">Admin Panel</h2>
    </div>

    <!-- Menu -->
    <ul class="flex-1 space-y-2">
        <li>
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center px-4 py-3 rounded-lg font-medium transition-all border-l-4
                      {{ request()->routeIs('admin.dashboard') 
                          ? 'bg-blue-600 border-white text-white shadow-lg' 
                          : 'border-transparent hover:bg-blue-500 hover:shadow hover:border-blue-200' }}">
                <i class="fas fa-chart-line mr-3 w-5"></i> Dashboard
            </a>
        </li>

        <li>
            <a href="{{ route('admin.blog.index') }}"
               class="flex items-center px-4 py-3 rounded-lg font-medium transition-all border-l-4
                      {{ request()->routeIs('admin.blog.*') 
                          ? 'bg-blue-600 border-white text-white shadow-lg' 
                          : 'border-transparent hover:bg-blue-500 hover:shadow hover:border-blue-200' }}">
                <i class="fas fa-pen-nib mr-3 w-5"></i> Blogs
            </a>
        </li>

        <li>
            <a href="{{ route('admin.forum.index') }}"
               class="flex items-center px-4 py-3 rounded-lg font-medium transition-all border-l-4
                      {{ request()->routeIs('admin.forum.*') 
                          ? 'bg-blue-600 border-white text-white shadow-lg' 
                          : 'border-transparent hover:bg-blue-500 hover:shadow hover:border-blue-200' }}">
                <i class="fas fa-comments mr-3 w-5"></i> Forums
            </a>
        </li>

        <li>
            <a href="{{ route('admin.settings.index') }}"
               class="flex items-center px-4 py-3 rounded-lg font-medium transition-all border-l-4
                      {{ request()->routeIs('admin.settings.*') 
                          ? 'bg-blue-600 border-white text-white shadow-lg' 
                          : 'border-transparent hover:bg-blue-500 hover:shadow hover:border-blue-200' }}">
                <i class="fas fa-cogs mr-3 w-5"></i> Settings
            </a>
        </li>
    </ul>

    <!-- Footer -->
    <div class="mt-6 border-t border-blue-500 pt-4">
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center px-4 py-2 rounded-lg font-medium text-red-200 hover:bg-red-600 hover:text-white transition">
                <i class="fas fa-sign-out-alt mr-3 w-5"></i> Logout
            </button>
        </form>
    </div>
</aside>

<!-- Backdrop (untuk mobile) -->
<div id="sidebar-backdrop" 
     class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden"></div>

<!-- Toggle Sidebar Button (Mobile) -->
<button id="toggle-sidebar"
    class="md:hidden fixed top-4 left-4 z-50 bg-blue-700 text-white p-2 rounded-lg shadow-lg transition-all">
    <i class="fas fa-bars" id="sidebar-icon"></i>
</button>

<script>
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('toggle-sidebar');
    const sidebarIcon = document.getElementById('sidebar-icon');
    const backdrop = document.getElementById('sidebar-backdrop');

    function toggleSidebar() {
        sidebar.classList.toggle('-translate-x-full');
        backdrop.classList.toggle('hidden');
        sidebarIcon.classList.toggle('fa-bars');
        sidebarIcon.classList.toggle('fa-times');
    }

    toggleBtn.addEventListener('click', toggleSidebar);
    backdrop.addEventListener('click', toggleSidebar);
</script>

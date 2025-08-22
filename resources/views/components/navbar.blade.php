    <!-- Mobile Overlay -->
    <div id="mobile-overlay" class="fixed inset-0 bg-black/50 z-40 hidden opacity-0 transition-all duration-300 ease-in-out">
    </div>

    <!-- Navbar -->
    <nav class="bg-white shadow-xl fixed top-0 left-0 w-full z-50 transition-all duration-300 border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">

                <!-- Logo & Brand -->
                <div class="flex items-center space-x-3">
                    <!-- Logo & Brand -->
                    <div class="flex items-center space-x-3">
                        <div class="relative">
                            <img src="{{ asset('image/image.png') }}" alt="Logo" class="h-10 w-auto">
                        </div>
                        <span class="text-lg font-bold text-gray-900 tracking-wide">
                            Rekan Kinerja Abadi
                        </span>
                    </div>

                </div>

                <!-- Fixed Desktop Navigation -->
                <div class="hidden lg:flex items-center space-x-2">
                    @php
                        $menuItems = [
                            'Beranda' => 'beranda',
                            'Tentang Kami' => 'tentang-kami',
                            'Layanan' => 'layanan',
                            'Mitra Kerja' => 'mitra-kerja',
                            'Blog' => 'blog',
                            'Hubungi Kami' => 'hubungi-kami',
                        ];

                        $isHomepage = request()->is('/') || request()->is('');
                    @endphp

                    @foreach ($menuItems as $menu => $section)
                        <div class="nav-container relative">
                            @if ($isHomepage)
                                <!-- On homepage: smooth scroll to section -->
                                <a href="#{{ $section }}"
                                    class="nav-link relative block px-4 py-3 text-gray-800 font-medium transition-all duration-300 hover:text-blue-600 group rounded-lg overflow-hidden">
                                @else
                                    <!-- Not on homepage: redirect to homepage with section -->
                                    <a href="{{ url('/') }}#{{ $section }}"
                                        class="nav-link relative block px-4 py-3 text-gray-800 font-medium transition-all duration-300 hover:text-blue-600 group rounded-lg overflow-hidden">
                            @endif

                            <!-- Hover background -->
                            <div
                                class="absolute inset-0 bg-blue-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-lg">
                            </div>

                            <!-- Text -->
                            <span class="relative z-10">{{ $menu }}</span>

                            <!-- Hover underline (only shows on hover) -->
                            <div
                                class="hover-underline absolute bottom-0 left-4 right-4 h-0.5 bg-blue-400 scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left rounded-full opacity-0 group-hover:opacity-100">
                            </div>
                            </a>

                            <!-- Active indicator (controlled by JavaScript, always visible when active) -->
                            <div
                                class="nav-active-indicator absolute bottom-0 left-4 right-4 h-0.5 bg-blue-600 scale-x-0 transition-transform duration-300 origin-left rounded-full">
                            </div>
                        </div>
                    @endforeach

                    <!-- Login Button -->
                    <div class="ml-6 pl-6 border-l border-gray-300">
                        <a href="{{ url('auth/login') }}"
                            class="inline-flex items-center px-6 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 hover:-translate-y-0.5">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013 3v1" />
                            </svg>
                            Login
                        </a>
                    </div>
                </div>


                <!-- Mobile Menu Button -->
                <div class="lg:hidden">
                    <button id="mobile-menu-toggle" type="button"
                        class="relative p-2 text-gray-800 hover:text-blue-600 hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-lg transition-all duration-300 transform hover:scale-105"
                        aria-expanded="false" aria-label="Toggle navigation menu">

                        <!-- Burger Icon -->
                        <svg id="burger-icon" class="w-6 h-6 block transition-all duration-300" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>

                        <!-- Close Icon -->
                        <svg id="close-icon" class="w-6 h-6 hidden transition-all duration-300" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div id="mobile-menu"
        class="fixed top-0 right-0 h-full w-80 max-w-sm bg-white shadow-2xl z-50 transform translate-x-full opacity-0 transition-all duration-500 ease-in-out lg:hidden">

        <!-- Mobile Menu Header -->
        <div
            class="flex items-center justify-between p-6 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-indigo-50">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('image/image.png') }}" alt="Logo" class="h-8 w-auto">
                <span class="font-bold text-gray-800">RKA</span>
            </div>
            <button id="close-mobile-menu" type="button"
                class="p-2 text-gray-500 hover:text-red-500 hover:bg-red-50 rounded-lg transition-all duration-200 transform hover:scale-110"
                aria-label="Close menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Mobile Menu Links -->
        <div class="flex flex-col py-6">
            @foreach ($menuItems as $menu => $section)
                @php
                    $href = $isHomepage ? "#$section" : url('/') . "#$section";
                @endphp
                <div class="nav-container relative">
                    <a href="{{ $href }}"
                        class="nav-link relative flex items-center px-6 py-4 text-gray-800 hover:text-blue-600 hover:bg-blue-50 font-medium transition-all duration-300 group">

                        <!-- Menu item indicator -->
                        <div
                            class="w-2 h-2 bg-gray-400 rounded-full mr-4 transition-all duration-300 group-hover:bg-blue-500 group-hover:scale-125">
                        </div>

                        <!-- Menu text -->
                        <span class="flex-1">{{ $menu }}</span>

                        <!-- Hover arrow -->
                        <svg class="w-4 h-4 opacity-0 transform translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>

                    <!-- Mobile active indicator (controlled by JavaScript) -->
                    <div
                        class="mobile-nav-active-indicator absolute left-0 top-0 bottom-0 w-1 bg-blue-600 scale-y-0 transition-transform duration-300 origin-center rounded-r-full">
                    </div>
                </div>
            @endforeach

            <!-- Mobile Login Button -->
            <div class="px-6 pt-6 mt-6 border-t border-gray-100">
                <a href="{{ url('auth/login') }}"
                    class="flex items-center justify-center w-full px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 hover:-translate-y-1">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013 3v1" />
                    </svg>
                    Login
                </a>
            </div>
        </div>
    </div>

    <!-- Forum Button -->
    @if (!request()->is('show*'))
        <div id="forum-container">
            <a href="{{ url('/show') }}"
                class="fixed bottom-6 right-6 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white p-4 rounded-full shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-110 hover:-translate-y-1 z-50 group animate-pulse hover:animate-none">
                <!-- Icon -->
                <svg class="h-6 w-6 transition-transform duration-300 group-hover:scale-110" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                </svg>

                <!-- Tooltip -->
                <div
                    class="absolute bottom-full right-0 mb-2 px-3 py-1 bg-gray-900 text-white text-sm rounded-lg opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap transform translate-y-2 group-hover:translate-y-0">
                    Forum Diskusi
                    <div
                        class="absolute top-full right-3 w-0 h-0 border-l-4 border-r-4 border-t-4 border-transparent border-t-gray-900">
                    </div>
                </div>
            </a>
        </div>
    @endif

    <!-- Smooth animation styles for dropdown content -->
    <style>
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        #layanan-content {
            transition: opacity 0.25s ease-in-out;
        }
    </style>

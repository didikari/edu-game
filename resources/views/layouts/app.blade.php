<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Edu-Game - Platform Pembelajaran Interaktif')</title>
    <meta name="description" content="Platform pembelajaran interaktif berbasis gamifikasi untuk siswa sekolah dasar">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bottom-nav.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mobile-enhancements.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dropdown.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tailwind-override.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar-visible.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">

    @stack('styles')
</head>

<body class="bg-gray-50 min-h-screen">
    <!-- Top Navigation - Hidden on mobile, shown on desktop -->
    <nav class="bg-blue-600 shadow-lg hidden md:block">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex-shrink-0 flex items-center">
                        <i class="fas fa-gamepad text-white text-2xl mr-2"></i>
                        <span class="text-white font-bold text-xl">Edu-Game</span>
                    </a>
                </div>

                <div class="flex items-center space-x-4">
                    @guest
                        <!-- Menu for guests (not logged in) -->
                        <a href="{{ route('home') }}"
                            class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                            Beranda
                        </a>
                        <a href="{{ route('student.index') }}"
                            class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                            Main Game
                        </a>
                        <a href="{{ route('about') }}"
                            class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                            Tentang
                        </a>
                        <a href="{{ route('contact') }}"
                            class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                            Kontak
                        </a>
                        <a href="{{ route('login') }}"
                            class="bg-white text-blue-600 hover:bg-blue-50 px-4 py-2 rounded-md text-sm font-medium transition-colors">
                            Login
                        </a>
                    @else
                        <!-- Menu for authenticated users -->
                        @if (Auth::user()->isAdmin())
                            <!-- Admin Menu -->
                            <a href="{{ route('admin.dashboard') }}"
                                class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                            </a>
                            <a href="{{ route('admin.users.index') }}"
                                class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                <i class="fas fa-users mr-2"></i>User
                            </a>
                            <a href="{{ route('admin.classrooms.index') }}"
                                class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                <i class="fas fa-chalkboard-teacher mr-2"></i>Kelas
                            </a>
                            <a href="{{ route('admin.materials.index') }}"
                                class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                <i class="fas fa-book mr-2"></i>Materi
                            </a>
                            <a href="{{ route('admin.questions.index') }}"
                                class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                <i class="fas fa-question-circle mr-2"></i>Soal
                            </a>
                            <a href="{{ route('admin.games.index') }}"
                                class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                <i class="fas fa-gamepad mr-2"></i>Game
                            </a>
                            <a href="{{ route('admin.results') }}"
                                class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                <i class="fas fa-chart-line mr-2"></i>Hasil & Laporan
                            </a>
                        @else
                            <!-- Guru Menu -->
                            <a href="{{ route('guru.dashboard') }}"
                                class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                <i class="fas fa-chalkboard-teacher mr-2"></i>Dashboard
                            </a>
                            <a href="{{ route('guru.materials.index') }}"
                                class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                <i class="fas fa-book mr-2"></i>Materi
                            </a>
                            <a href="{{ route('guru.questions.index') }}"
                                class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                <i class="fas fa-question-circle mr-2"></i>Soal
                            </a>
                            <a href="{{ route('guru.games.index') }}"
                                class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                <i class="fas fa-gamepad mr-2"></i>Game
                            </a>
                            <a href="{{ route('guru.results.index') }}"
                                class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                <i class="fas fa-chart-line mr-2"></i>Hasil
                            </a>
                        @endif

                        <!-- User Menu Dropdown -->
                        <div class="relative">
                            <button id="userMenuBtn"
                                class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                <i class="fas fa-user-circle mr-2"></i>{{ Auth::user()->name }}
                                <i class="fas fa-chevron-down ml-1"></i>
                            </button>
                            <div id="userMenu"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 hidden">
                                @if (Auth::user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                        <i class="fas fa-tachometer-alt mr-2"></i>Dashboard Admin
                                    </a>
                                    <a href="{{ route('admin.users.index') }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                        <i class="fas fa-users mr-2"></i>User
                                    </a>
                                    <a href="{{ route('admin.classrooms.index') }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                        <i class="fas fa-chalkboard-teacher mr-2"></i>Kelas
                                    </a>
                                    <a href="{{ route('admin.results') }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                        <i class="fas fa-chart-line mr-2"></i>Hasil & Laporan
                                    </a>
                                @else
                                    <a href="{{ route('guru.dashboard') }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                        <i class="fas fa-chalkboard-teacher mr-2"></i>Dashboard Guru
                                    </a>
                                @endif
                                <a href="{{ route('home') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                    <i class="fas fa-home mr-2"></i>Beranda
                                </a>
                                <a href="{{ route('student.index') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                    <i class="fas fa-gamepad mr-2"></i>Main Game
                                </a>
                                <a href="{{ route('about') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                    <i class="fas fa-info-circle mr-2"></i>Tentang
                                </a>
                                <a href="{{ route('contact') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                    <i class="fas fa-envelope mr-2"></i>Kontak
                                </a>
                                <div class="border-t border-gray-200 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}" class="block">
                                    @csrf
                                    <button type="submit"
                                        class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Header - Shown only on mobile -->
    <div class="bg-blue-600 shadow-lg md:hidden">
        <div class="px-4 py-3">
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center">
                    <i class="fas fa-gamepad text-white text-xl mr-2"></i>
                    <span class="text-white font-bold text-lg">Edu-Game</span>
                </a>
                @auth
                    <div class="flex items-center space-x-2">
                        @if (Auth::user()->isAdmin())
                            <!-- Admin Quick Actions -->
                            <a href="{{ route('admin.users.index') }}"
                                class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded-md transition-colors">
                                <i class="fas fa-users text-sm"></i>
                            </a>
                            <a href="{{ route('admin.classrooms.index') }}"
                                class="bg-green-500 hover:bg-green-600 text-white p-2 rounded-md transition-colors">
                                <i class="fas fa-book text-sm"></i>
                            </a>
                        @else
                            <!-- Guru Quick Actions -->
                            <a href="{{ route('guru.materials.create') }}"
                                class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded-md transition-colors">
                                <i class="fas fa-plus text-sm"></i>
                            </a>
                            <a href="{{ route('guru.games.create') }}"
                                class="bg-green-500 hover:bg-green-600 text-white p-2 rounded-md transition-colors">
                                <i class="fas fa-gamepad text-sm"></i>
                            </a>
                        @endif

                        <!-- User Menu Button -->
                        <div class="relative">
                            <button id="mobileUserMenuBtn"
                                class="text-white hover:text-blue-200 p-2 rounded-md transition-colors">
                                <i class="fas fa-user text-lg"></i>
                            </button>
                            <div id="mobileUserMenu"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 hidden">
                                @if (Auth::user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                        <i class="fas fa-tachometer-alt mr-2"></i>Dashboard Admin
                                    </a>
                                    <a href="{{ route('admin.users.index') }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                        <i class="fas fa-users mr-2"></i>User
                                    </a>
                                    <a href="{{ route('admin.classrooms.index') }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                        <i class="fas fa-chalkboard-teacher mr-2"></i>Kelas
                                    </a>
                                    <a href="{{ route('admin.results') }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                        <i class="fas fa-chart-line mr-2"></i>Hasil & Laporan
                                    </a>
                                @else
                                    <a href="{{ route('guru.dashboard') }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                        <i class="fas fa-chalkboard-teacher mr-2"></i>Dashboard Guru
                                    </a>
                                    <a href="{{ route('guru.materials.index') }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                        <i class="fas fa-book mr-2"></i>Materi
                                    </a>
                                    <a href="{{ route('guru.questions.index') }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                        <i class="fas fa-question-circle mr-2"></i>Soal
                                    </a>
                                    <a href="{{ route('guru.games.index') }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                        <i class="fas fa-gamepad mr-2"></i>Game
                                    </a>
                                    <a href="{{ route('guru.results.index') }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                        <i class="fas fa-chart-line mr-2"></i>Hasil
                                    </a>
                                @endif
                                <a href="{{ route('home') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                    <i class="fas fa-home mr-2"></i>Beranda
                                </a>
                                <a href="{{ route('student.index') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                    <i class="fas fa-gamepad mr-2"></i>Main Game
                                </a>
                                <form method="POST" action="{{ route('logout') }}" class="block">
                                    @csrf
                                    <button type="submit"
                                        class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                        class="bg-white text-blue-600 hover:bg-blue-50 px-3 py-1 rounded-md text-sm font-medium transition-colors">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Main Content with proper spacing for bottom nav -->
    <main class="flex-1 pb-20 md:pb-0">
        @if (session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Bottom Navigation Bar - Mobile Only -->
    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-lg md:hidden z-50">
        <div class="flex justify-around items-center h-16">
            <a href="{{ route('home') }}"
                class="flex flex-col items-center justify-center flex-1 py-2 text-gray-600 hover:text-blue-600 transition-colors">
                <i class="fas fa-home text-lg mb-1"></i>
                <span class="text-xs">Beranda</span>
            </a>

            <a href="{{ route('student.index') }}"
                class="flex flex-col items-center justify-center flex-1 py-2 text-gray-600 hover:text-blue-600 transition-colors">
                <i class="fas fa-gamepad text-lg mb-1"></i>
                <span class="text-xs">Game</span>
            </a>

            <a href="{{ route('about') }}"
                class="flex flex-col items-center justify-center flex-1 py-2 text-gray-600 hover:text-blue-600 transition-colors">
                <i class="fas fa-info-circle text-lg mb-1"></i>
                <span class="text-xs">Tentang</span>
            </a>

            <a href="{{ route('contact') }}"
                class="flex flex-col items-center justify-center flex-1 py-2 text-gray-600 hover:text-blue-600 transition-colors">
                <i class="fas fa-envelope text-lg mb-1"></i>
                <span class="text-xs">Kontak</span>
            </a>
        </div>
    </nav>

    <!-- Footer - Visible on all devices -->
    <footer class="bg-gray-800 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">Edu-Game</h3>
                    <p class="text-gray-300">
                        Platform pembelajaran interaktif berbasis gamifikasi untuk siswa sekolah dasar.
                    </p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Fitur</h3>
                    <ul class="text-gray-300 space-y-2">
                        <li><i class="fas fa-check mr-2"></i>Materi Pembelajaran</li>
                        <li><i class="fas fa-check mr-2"></i>Game Interaktif</li>
                        <li><i class="fas fa-check mr-2"></i>Soal & Kuis</li>
                        <li><i class="fas fa-check mr-2"></i>Laporan Hasil</li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Kontak</h3>
                    <div class="text-gray-300 space-y-2">
                        <p><i class="fas fa-envelope mr-2"></i>info@didikari.my.id</p>
                        <p><i class="fas fa-phone mr-2"></i>+62 852 151 77089</p>
                        <p><i class="fas fa-map-marker-alt mr-2"></i>Bojonegoro, Jawa Timur</p>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-300">
                <p>&copy; {{ date('Y') }} Edu-Game. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>

    <!-- Mobile Navigation Script -->
    <script>
        // Add active state to bottom navigation
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.fixed.bottom-0 a');

            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('text-blue-600');
                    link.classList.remove('text-gray-600');
                }
            });
        });
    </script>

    @stack('scripts')
</body>

</html>

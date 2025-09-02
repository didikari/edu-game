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

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @stack('styles')
</head>

<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-blue-600 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex-shrink-0 flex items-center">
                        <i class="fas fa-gamepad text-white text-2xl mr-2"></i>
                        <span class="text-white font-bold text-xl">Edu-Game</span>
                    </a>
                </div>

                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}"
                        class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium">
                        Beranda
                    </a>
                    <a href="{{ route('student.index') }}"
                        class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium">
                        Main Game
                    </a>
                    <a href="{{ route('about') }}"
                        class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium">
                        Tentang
                    </a>
                    <a href="{{ route('contact') }}"
                        class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium">
                        Kontak
                    </a>

                    @auth
                        <div class="relative">
                            <button class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium">
                                {{ Auth::user()->name }}
                                <i class="fas fa-chevron-down ml-1"></i>
                            </button>
                            <div class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                                @if (Auth::user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-tachometer-alt mr-2"></i>Dashboard Admin
                                    </a>
                                @else
                                    <a href="{{ route('guru.dashboard') }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-chalkboard-teacher mr-2"></i>Dashboard Guru
                                    </a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}" class="block">
                                    @csrf
                                    <button type="submit"
                                        class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}"
                            class="bg-white text-blue-600 hover:bg-blue-50 px-4 py-2 rounded-md text-sm font-medium">
                            Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1">
        @if (session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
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
    @stack('scripts')
</body>

</html>

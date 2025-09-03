@extends('layouts.app')

@section('title', 'Edu-Game - Platform Pembelajaran Interaktif')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">
                Belajar Jadi Menyenangkan
            </h1>
            <p class="text-xl md:text-2xl mb-8 text-blue-100">
                Platform pembelajaran interaktif berbasis gamifikasi untuk siswa sekolah dasar
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('student.index') }}"
                    class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold text-lg hover:bg-blue-50 transition duration-300">
                    <i class="fas fa-gamepad mr-2"></i>Mulai Main Game
                </a>

                @guest
                    <!-- Show login button for guests -->
                    <a href="{{ route('login') }}"
                        class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold text-lg hover:bg-white hover:text-blue-600 transition duration-300">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login Guru/Admin
                    </a>
                @else
                    <!-- Show dashboard button for authenticated users -->
                    @if (Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                            class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold text-lg hover:bg-white hover:text-blue-600 transition duration-300">
                            <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                        </a>
                    @else
                        <a href="{{ route('guru.dashboard') }}"
                            class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold text-lg hover:bg-white hover:text-blue-600 transition duration-300">
                            <i class="fas fa-chalkboard-teacher mr-2"></i>Dashboard
                        </a>
                    @endif
                @endguest
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Fitur Unggulan
                </h2>
                <p class="text-xl text-gray-600">
                    Nikmati pengalaman belajar yang berbeda dengan fitur-fitur canggih
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-6">
                    <div class="bg-blue-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-book-open text-3xl text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Materi Pembelajaran</h3>
                    <p class="text-gray-600">
                        Akses materi pembelajaran dalam berbagai format: teks, gambar, video, dan PDF
                    </p>
                </div>

                <div class="text-center p-6">
                    <div class="bg-green-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-gamepad text-3xl text-green-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Game Interaktif</h3>
                    <p class="text-gray-600">
                        Mainkan game edukasi yang menyenangkan sambil belajar dan menguji kemampuan
                    </p>
                </div>

                <div class="text-center p-6">
                    <div class="bg-purple-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chart-line text-3xl text-purple-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Laporan Hasil</h3>
                    <p class="text-gray-600">
                        Pantau perkembangan belajar dengan laporan hasil yang detail dan informatif
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Cara Kerja
                </h2>
                <p class="text-xl text-gray-600">
                    Langkah-langkah sederhana untuk memulai pembelajaran
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div
                        class="bg-blue-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 text-xl font-bold">
                        1
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Pilih Kelas</h3>
                    <p class="text-gray-600">Pilih kelas sesuai dengan tingkat pendidikan Anda</p>
                </div>

                <div class="text-center">
                    <div
                        class="bg-blue-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 text-xl font-bold">
                        2
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Main Game</h3>
                    <p class="text-gray-600">Pilih dan mainkan game yang tersedia</p>
                </div>

                <div class="text-center">
                    <div
                        class="bg-blue-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 text-xl font-bold">
                        3
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Jawab Soal</h3>
                    <p class="text-gray-600">Jawab soal-soal dalam game dengan teliti</p>
                </div>

                <div class="text-center">
                    <div
                        class="bg-blue-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 text-xl font-bold">
                        4
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Lihat Hasil</h3>
                    <p class="text-gray-600">Lihat skor dan hasil pembelajaran Anda</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Game Preview Section -->
    @if ($publishedGames->count() > 0)
        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                        Game Tersedia
                    </h2>
                    <p class="text-xl text-gray-600">
                        Pilih game yang ingin Anda mainkan
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($publishedGames as $game)
                        <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                            <div class="bg-gradient-to-r from-blue-500 to-purple-500 p-6 text-white">
                                <h3 class="text-xl font-semibold mb-2">{{ $game->title }}</h3>
                                <p class="text-blue-100">{{ $game->description }}</p>
                            </div>
                            <div class="p-6">
                                <div class="flex items-center justify-between mb-4">
                                    <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">
                                        {{ $game->game_type }}
                                    </span>
                                    <span class="text-sm text-gray-500">{{ $game->classroom->name }}</span>
                                </div>
                                <a href="{{ route('student.play-game', $game) }}"
                                    class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-300 text-center block">
                                    Main Game
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-8">
                    <a href="{{ route('student.index') }}"
                        class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                        Lihat Semua Game
                    </a>
                </div>
            </div>
        </section>
    @endif

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-green-600 to-blue-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-6">
                Siap Memulai Petualangan Belajar?
            </h2>
            <p class="text-xl mb-8 text-green-100">
                Bergabunglah dengan ribuan siswa yang sudah merasakan keseruan belajar dengan game
            </p>
            <a href="{{ route('student.index') }}"
                class="bg-white text-green-600 px-8 py-3 rounded-lg font-semibold text-lg hover:bg-green-50 transition duration-300">
                Mulai Sekarang
            </a>
        </div>
    </section>
@endsection

@extends('layouts.app')

@section('title', 'Dashboard Guru - Edu-Game')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">Dashboard Guru</h1>
                        <p class="text-gray-600">Selamat datang, {{ Auth::user()->name }}!</p>
                    </div>

                    <div class="flex space-x-4 mt-4 md:mt-0">
                        <a href="{{ route('guru.materials.create') }}"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                            <i class="fas fa-plus mr-2"></i>Buat Materi
                        </a>
                        <a href="{{ route('guru.games.create') }}"
                            class="bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition duration-300">
                            <i class="fas fa-gamepad mr-2"></i>Buat Game
                        </a>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <div class="flex items-center">
                        <div class="bg-blue-100 w-12 h-12 rounded-full flex items-center justify-center">
                            <i class="fas fa-book text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Materi</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_materials'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <div class="flex items-center">
                        <div class="bg-green-100 w-12 h-12 rounded-full flex items-center justify-center">
                            <i class="fas fa-question-circle text-green-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Soal</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_questions'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <div class="flex items-center">
                        <div class="bg-purple-100 w-12 h-12 rounded-full flex items-center justify-center">
                            <i class="fas fa-gamepad text-purple-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Game</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_games'] }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Aksi Cepat</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <a href="{{ route('guru.materials.create') }}"
                        class="bg-blue-600 text-white p-6 rounded-xl text-center hover:bg-blue-700 transition duration-300">
                        <div
                            class="bg-white bg-opacity-20 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-plus text-white text-2xl"></i>
                        </div>
                        <h3 class="font-semibold text-lg">Buat Materi</h3>
                        <p class="text-blue-100 text-sm mt-2">Tambah materi baru</p>
                    </a>

                    <a href="{{ route('guru.questions.create') }}"
                        class="bg-green-600 text-white p-6 rounded-xl text-center hover:bg-green-700 transition duration-300">
                        <div
                            class="bg-white bg-opacity-20 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-question text-white text-2xl"></i>
                        </div>
                        <h3 class="font-semibold text-lg">Buat Soal</h3>
                        <p class="text-green-100 text-sm mt-2">Tambah soal baru</p>
                    </a>

                    <a href="{{ route('guru.games.create') }}"
                        class="bg-purple-600 text-white p-6 rounded-xl text-center hover:bg-purple-700 transition duration-300">
                        <div
                            class="bg-white bg-opacity-20 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-gamepad text-white text-2xl"></i>
                        </div>
                        <h3 class="font-semibold text-lg">Buat Game</h3>
                        <p class="text-purple-100 text-sm mt-2">Buat game baru</p>
                    </a>

                    <a href="{{ route('guru.results.index') }}"
                        class="bg-orange-600 text-white p-6 rounded-xl text-center hover:bg-orange-700 transition duration-300">
                        <div
                            class="bg-white bg-opacity-20 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-chart-line text-white text-2xl"></i>
                        </div>
                        <h3 class="font-semibold text-lg">Lihat Hasil</h3>
                        <p class="text-orange-100 text-sm mt-2">Monitor siswa</p>
                    </a>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Aktivitas Terbaru</h2>

                <div class="space-y-4">
                    <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                        <div class="bg-blue-100 w-10 h-10 rounded-full flex items-center justify-center">
                            <i class="fas fa-book text-blue-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="font-semibold text-gray-900">Materi baru dibuat</p>
                            <p class="text-sm text-gray-600">2 jam yang lalu</p>
                        </div>
                    </div>

                    <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                        <div class="bg-green-100 w-10 h-10 rounded-full flex items-center justify-center">
                            <i class="fas fa-question text-green-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="font-semibold text-gray-900">Soal baru ditambahkan</p>
                            <p class="text-sm text-gray-600">5 jam yang lalu</p>
                        </div>
                    </div>

                    <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                        <div class="bg-purple-100 w-10 h-10 rounded-full flex items-center justify-center">
                            <i class="fas fa-gamepad text-purple-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="font-semibold text-gray-900">Game baru dipublish</p>
                            <p class="text-sm text-gray-600">1 hari yang lalu</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tips for Teachers -->
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Tips untuk Guru</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex items-start space-x-3">
                        <div class="bg-blue-100 w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-lightbulb text-blue-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-1">Buat Materi Menarik</h4>
                            <p class="text-sm text-gray-600">Gunakan gambar, video, dan konten multimedia untuk membuat
                                materi lebih menarik</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3">
                        <div class="bg-green-100 w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-star text-green-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-1">Variasi Soal</h4>
                            <p class="text-sm text-gray-600">Buat berbagai jenis soal (PG, benar-salah, isian) untuk menguji
                                pemahaman siswa</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3">
                        <div class="bg-purple-100 w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-trophy text-purple-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-1">Sistem Reward</h4>
                            <p class="text-sm text-gray-600">Gunakan sistem poin dan ranking untuk memotivasi siswa</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3">
                        <div class="bg-orange-100 w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-chart-line text-orange-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-1">Monitor Progress</h4>
                            <p class="text-sm text-gray-600">Pantau perkembangan siswa melalui laporan hasil yang detail
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

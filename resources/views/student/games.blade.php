@extends('layouts.app')

@section('title', 'Daftar Game - Edu-Game')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <div class="text-center md:text-left mb-4 md:mb-0">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">
                        Selamat Datang, {{ session('student_name') }}!
                    </h1>
                    <p class="text-gray-600">
                        Kelas: {{ \App\Models\Classroom::find(session('classroom_id'))->name }} - 
                        {{ \App\Models\Classroom::find(session('classroom_id'))->school_name }}
                    </p>
                </div>
                
                <div class="flex space-x-4">
                    <a href="{{ route('student.results') }}" 
                       class="bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition duration-300">
                        <i class="fas fa-chart-line mr-2"></i>Lihat Hasil
                    </a>
                    <form method="POST" action="{{ route('student.logout') }}" class="inline">
                        @csrf
                        <button type="submit" 
                                class="bg-red-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-red-700 transition duration-300">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Games List -->
        @if($games->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($games as $game)
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition duration-300 transform hover:-translate-y-2">
                    <div class="bg-gradient-to-r from-blue-500 to-purple-500 p-6 text-white">
                        <div class="flex items-center justify-between mb-4">
                            <span class="bg-white bg-opacity-20 text-white text-xs font-medium px-3 py-1 rounded-full">
                                {{ ucfirst($game->game_type) }}
                            </span>
                            <span class="text-sm opacity-90">{{ $game->classroom->name }}</span>
                        </div>
                        <h3 class="text-xl font-bold mb-2">{{ $game->title }}</h3>
                        <p class="text-blue-100 text-sm">{{ Str::limit($game->description, 100) }}</p>
                    </div>
                    
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center text-sm text-gray-500">
                                <i class="fas fa-question-circle mr-1"></i>
                                <span>{{ $game->questions->count() }} Soal</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-500">
                                <i class="fas fa-clock mr-1"></i>
                                <span>~{{ $game->questions->count() * 2 }} menit</span>
                            </div>
                        </div>
                        
                        <a href="{{ route('student.play-game', $game) }}" 
                           class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 px-4 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition duration-300 text-center block">
                            <i class="fas fa-play mr-2"></i>Mulai Game
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-2xl shadow-xl p-12 text-center">
                <div class="bg-yellow-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-gamepad text-yellow-600 text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">
                    Belum Ada Game Tersedia
                </h3>
                <p class="text-gray-600 mb-6">
                    Guru Anda belum mempublish game untuk kelas ini. Silakan cek kembali nanti.
                </p>
                <a href="{{ route('student.index') }}" 
                   class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali ke Pilihan Kelas
                </a>
            </div>
        @endif

        <!-- Game Tips -->
        <div class="mt-12 bg-white rounded-2xl shadow-xl p-8">
            <h3 class="text-2xl font-bold text-gray-900 mb-6 text-center">
                Tips Bermain Game
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center p-4">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-book text-2xl text-blue-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Baca Soal dengan Teliti</h4>
                    <p class="text-sm text-gray-600">Pastikan Anda memahami pertanyaan sebelum menjawab</p>
                </div>
                
                <div class="text-center p-4">
                    <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-clock text-2xl text-green-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Kelola Waktu</h4>
                    <p class="text-sm text-gray-600">Jangan terlalu lama di satu soal</p>
                </div>
                
                <div class="text-center p-4">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-check-circle text-2xl text-purple-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Periksa Jawaban</h4>
                    <p class="text-sm text-gray-600">Review jawaban sebelum submit</p>
                </div>
                
                <div class="text-center p-4">
                    <div class="bg-orange-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-trophy text-2xl text-orange-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Target Skor Tinggi</h4>
                    <p class="text-sm text-gray-600">Berusaha mendapatkan skor terbaik</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

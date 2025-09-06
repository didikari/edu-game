@extends('layouts.app')

@section('title', 'Hasil Game - ' . $game->title)

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50 py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Result Header -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8 text-center">
                @if (isset($message))
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                        <div class="flex items-center justify-center">
                            <i class="fas fa-clock text-yellow-600 mr-2"></i>
                            <span class="text-yellow-800 font-semibold">{{ $message }}</span>
                        </div>
                    </div>
                @endif

                <div class="mb-6">
                    <div class="bg-green-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-trophy text-3xl text-green-600"></i>
                    </div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Selamat!</h1>
                    <p class="text-gray-600">Anda telah menyelesaikan game "{{ $game->title }}"</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-blue-50 p-6 rounded-xl">
                        <div class="text-3xl font-bold text-blue-600 mb-2">{{ $score }}</div>
                        <div class="text-sm text-blue-600">Jawaban Benar</div>
                    </div>

                    <div class="bg-purple-50 p-6 rounded-xl">
                        <div class="text-3xl font-bold text-purple-600 mb-2">{{ $totalQuestions }}</div>
                        <div class="text-sm text-purple-600">Total Soal</div>
                    </div>

                    <div class="bg-green-50 p-6 rounded-xl">
                        <div class="text-3xl font-bold text-green-600 mb-2">{{ number_format($percentage, 1) }}%</div>
                        <div class="text-sm text-green-600">Skor Akhir</div>
                    </div>
                </div>

                <!-- Performance Rating -->
                <div class="mb-8">
                    @if ($percentage >= 90)
                        <div class="bg-yellow-100 border border-yellow-200 rounded-lg p-4">
                            <div class="flex items-center justify-center">
                                <i class="fas fa-star text-yellow-600 text-2xl mr-2"></i>
                                <span class="text-yellow-800 font-semibold text-lg">Excellent! Anda luar biasa!</span>
                            </div>
                        </div>
                    @elseif($percentage >= 80)
                        <div class="bg-green-100 border border-green-200 rounded-lg p-4">
                            <div class="flex items-center justify-center">
                                <i class="fas fa-thumbs-up text-green-600 text-2xl mr-2"></i>
                                <span class="text-green-800 font-semibold text-lg">Bagus! Pertahankan!</span>
                            </div>
                        </div>
                    @elseif($percentage >= 70)
                        <div class="bg-blue-100 border border-blue-200 rounded-lg p-4">
                            <div class="flex items-center justify-center">
                                <i class="fas fa-check-circle text-blue-600 text-2xl mr-2"></i>
                                <span class="text-blue-800 font-semibold text-lg">Cukup baik, terus belajar!</span>
                            </div>
                        </div>
                    @elseif($percentage >= 60)
                        <div class="bg-orange-100 border border-orange-200 rounded-lg p-4">
                            <div class="flex items-center justify-center">
                                <i class="fas fa-exclamation-triangle text-orange-600 text-2xl mr-2"></i>
                                <span class="text-orange-800 font-semibold text-lg">Perlu lebih giat belajar</span>
                            </div>
                        </div>
                    @else
                        <div class="bg-red-100 border border-red-200 rounded-lg p-4">
                            <div class="flex items-center justify-center">
                                <i class="fas fa-times-circle text-red-600 text-2xl mr-2"></i>
                                <span class="text-red-800 font-semibold text-lg">Jangan menyerah, coba lagi!</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="bg-white rounded-2xl shadow-xl p-8 text-center">
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('student.games') }}"
                        class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                        <i class="fas fa-gamepad mr-2"></i>Main Game Lain
                    </a>

                    <a href="{{ route('student.results') }}"
                        class="bg-green-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-700 transition duration-300">
                        <i class="fas fa-chart-line mr-2"></i>Lihat Semua Hasil
                    </a>

                    <a href="{{ route('student.index') }}"
                        class="bg-gray-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-gray-700 transition duration-300">
                        <i class="fas fa-home mr-2"></i>Kembali ke Beranda
                    </a>
                </div>
            </div>

            <!-- Tips for Improvement -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mt-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-6 text-center">
                    Tips untuk Meningkatkan Skor
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex items-start space-x-3">
                        <div class="bg-blue-100 w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-book text-blue-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-1">Pelajari Materi</h4>
                            <p class="text-sm text-gray-600">Baca dan pahami materi sebelum menjawab soal</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3">
                        <div class="bg-green-100 w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-clock text-green-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-1">Kelola Waktu</h4>
                            <p class="text-sm text-gray-600">Jangan terlalu lama di satu soal</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3">
                        <div class="bg-purple-100 w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-check-circle text-purple-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-1">Periksa Jawaban</h4>
                            <p class="text-sm text-gray-600">Review jawaban sebelum submit</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3">
                        <div class="bg-orange-100 w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-redo text-orange-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-1">Latihan Rutin</h4>
                            <p class="text-sm text-gray-600">Mainkan game secara rutin untuk meningkatkan kemampuan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

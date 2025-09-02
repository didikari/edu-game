@extends('layouts.app')

@section('title', 'Hasil Game - Edu-Game')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div class="text-center md:text-left mb-4 md:mb-0">
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">
                            Hasil Game Anda
                        </h1>
                        <p class="text-gray-600">
                            {{ session('student_name') }} - {{ \App\Models\Classroom::find(session('classroom_id'))->name }}
                        </p>
                    </div>

                    <div class="flex space-x-4">
                        <a href="{{ route('student.games') }}"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                            <i class="fas fa-gamepad mr-2"></i>Main Game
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

            <!-- Results Summary -->
            @if ($results->count() > 0)
                <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6 text-center">
                        Ringkasan Performa
                    </h3>

                    @php
                        $totalGames = $results->count();
                        $averageScore = $results->avg('score');
                        $bestScore = $results->max('score');
                        $totalTime = $results->sum('time_spent');
                    @endphp

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        <div class="bg-blue-50 p-6 rounded-xl text-center">
                            <div class="text-3xl font-bold text-blue-600 mb-2">{{ $totalGames }}</div>
                            <div class="text-sm text-blue-600">Total Game</div>
                        </div>

                        <div class="bg-green-50 p-6 rounded-xl text-center">
                            <div class="text-3xl font-bold text-green-600 mb-2">{{ number_format($averageScore, 1) }}%</div>
                            <div class="text-sm text-green-600">Rata-rata Skor</div>
                        </div>

                        <div class="bg-purple-50 p-6 rounded-xl text-center">
                            <div class="text-3xl font-bold text-purple-600 mb-2">{{ number_format($bestScore, 1) }}%</div>
                            <div class="text-sm text-purple-600">Skor Tertinggi</div>
                        </div>

                        <div class="bg-orange-50 p-6 rounded-xl text-center">
                            <div class="text-3xl font-bold text-orange-600 mb-2">{{ floor($totalTime / 60) }}m</div>
                            <div class="text-sm text-orange-600">Total Waktu</div>
                        </div>
                    </div>
                </div>

                <!-- Results List -->
                <div class="bg-white rounded-2xl shadow-xl p-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">
                        Daftar Hasil Game
                    </h3>

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="text-left py-3 px-4 font-semibold text-gray-900">Game</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-900">Skor</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-900">Waktu</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-900">Tanggal</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-900">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($results as $result)
                                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                                        <td class="py-4 px-4">
                                            <div>
                                                <div class="font-semibold text-gray-900">{{ $result->game->title }}</div>
                                                <div class="text-sm text-gray-500">{{ $result->game->classroom->name }}
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="flex items-center">
                                                <span
                                                    class="text-lg font-semibold
                                            @if ($result->score >= 90) text-green-600
                                            @elseif($result->score >= 80) text-blue-600
                                            @elseif($result->score >= 70) text-yellow-600
                                            @elseif($result->score >= 60) text-orange-600
                                            @else text-red-600 @endif">
                                                    {{ number_format($result->score, 1) }}%
                                                </span>
                                            </div>
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="text-gray-600">
                                                @if ($result->time_spent)
                                                    {{ floor($result->time_spent / 60) }}m {{ $result->time_spent % 60 }}s
                                                @else
                                                    -
                                                @endif
                                            </div>
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="text-gray-600">
                                                {{ $result->created_at->format('d/m/Y H:i') }}
                                            </div>
                                        </td>
                                        <td class="py-4 px-4">
                                            <span
                                                class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                        @if ($result->score >= 90) bg-green-100 text-green-800
                                        @elseif($result->score >= 80) bg-blue-100 text-blue-800
                                        @elseif($result->score >= 70) bg-yellow-100 text-yellow-800
                                        @elseif($result->score >= 60) bg-orange-100 text-orange-800
                                        @else bg-red-100 text-red-800 @endif">
                                                @if ($result->score >= 90)
                                                    Excellent
                                                @elseif($result->score >= 80)
                                                    Bagus
                                                @elseif($result->score >= 70)
                                                    Cukup
                                                @elseif($result->score >= 60)
                                                    Kurang
                                                @else
                                                    Perlu Perbaikan
                                                @endif
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-2xl shadow-xl p-12 text-center">
                    <div class="bg-blue-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-gamepad text-blue-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">
                        Belum Ada Hasil Game
                    </h3>
                    <p class="text-gray-600 mb-6">
                        Anda belum memainkan game apapun. Mulailah dengan memainkan game yang tersedia!
                    </p>
                    <a href="{{ route('student.games') }}"
                        class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                        <i class="fas fa-play mr-2"></i>Mulai Main Game
                    </a>
                </div>
            @endif

            <!-- Performance Chart -->
            @if ($results->count() > 1)
                <div class="bg-white rounded-2xl shadow-xl p-8 mt-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6 text-center">
                        Grafik Performa
                    </h3>

                    <div class="h-64 flex items-end justify-center space-x-2">
                        @foreach ($results->take(10) as $result)
                            <div class="flex flex-col items-center">
                                <div class="w-8 bg-blue-600 rounded-t"
                                    style="height: {{ ($result->score / 100) * 200 }}px;"></div>
                                <div class="text-xs text-gray-500 mt-2 text-center">
                                    {{ $result->created_at->format('d/m') }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="text-center mt-4">
                        <p class="text-sm text-gray-500">
                            Grafik menunjukkan perkembangan skor Anda dari waktu ke waktu
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

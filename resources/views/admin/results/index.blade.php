@extends('layouts.app')

@section('title', 'Hasil Siswa - Admin Dashboard')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">Hasil Siswa</h1>
                        <p class="text-gray-600">Monitor performa semua siswa dalam game pembelajaran</p>
                    </div>

                    <div class="mt-4 md:mt-0">
                        <a href="{{ route('admin.dashboard') }}"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            </div>

            <!-- Results Summary -->
            @if ($results->count() > 0)
                <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6 text-center">
                        Ringkasan Hasil Game
                    </h3>

                    @php
                        $totalGames = $results->count();
                        $averageScore = $results->avg('score');
                        $bestScore = $results->max('score');
                        $totalStudents = $results->unique('student_id')->count();
                        $totalGurus = $results->unique('game.user_id')->count();
                    @endphp

                    <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
                        <div class="bg-blue-50 p-6 rounded-xl text-center">
                            <div class="text-3xl font-bold text-blue-600 mb-2">{{ $totalGames }}</div>
                            <div class="text-sm text-blue-600">Total Game Dimainkan</div>
                        </div>

                        <div class="bg-green-50 p-6 rounded-xl text-center">
                            <div class="text-3xl font-bold text-green-600 mb-2">{{ $totalStudents }}</div>
                            <div class="text-sm text-green-600">Total Siswa</div>
                        </div>

                        <div class="bg-purple-50 p-6 rounded-xl text-center">
                            <div class="text-3xl font-bold text-purple-600 mb-2">{{ $totalGurus }}</div>
                            <div class="text-sm text-purple-600">Total Guru</div>
                        </div>

                        <div class="bg-yellow-50 p-6 rounded-xl text-center">
                            <div class="text-3xl font-bold text-yellow-600 mb-2">{{ number_format($averageScore, 1) }}%
                            </div>
                            <div class="text-sm text-yellow-600">Rata-rata Skor</div>
                        </div>

                        <div class="bg-orange-50 p-6 rounded-xl text-center">
                            <div class="text-3xl font-bold text-orange-600 mb-2">{{ number_format($bestScore, 1) }}%</div>
                            <div class="text-sm text-orange-600">Skor Tertinggi</div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Results Table -->
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">
                    Daftar Hasil Game
                </h3>

                @if ($results->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="text-left py-3 px-4 font-semibold text-gray-900">Siswa</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-900">Game</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-900">Guru</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-900">Kelas</th>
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
                                            <div class="flex items-center">
                                                <div
                                                    class="bg-blue-100 w-10 h-10 rounded-full flex items-center justify-center">
                                                    <i class="fas fa-user text-blue-600"></i>
                                                </div>
                                                <div class="ml-3">
                                                    <div class="font-semibold text-gray-900">{{ $result->student->name }}
                                                    </div>
                                                    <div class="text-sm text-gray-500">{{ $result->student->school_name }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="text-gray-900">{{ $result->game->title }}</div>
                                            <div class="text-sm text-gray-500">{{ $result->game->game_type }}</div>
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="flex items-center">
                                                <div
                                                    class="bg-green-100 w-8 h-8 rounded-full flex items-center justify-center">
                                                    <i class="fas fa-chalkboard-teacher text-green-600 text-sm"></i>
                                                </div>
                                                <div class="ml-2">
                                                    <div class="font-semibold text-gray-900">
                                                        {{ $result->game->user->name }}</div>
                                                    <div class="text-sm text-gray-500">{{ $result->game->user->email }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="text-gray-900">{{ $result->game->classroom->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $result->game->classroom->school_name }}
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
                                            <div class="text-gray-600">{{ $result->created_at->format('d/m/Y H:i') }}</div>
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

                    <!-- Pagination -->
                    @if ($results->hasPages())
                        <div class="mt-6">
                            {{ $results->links() }}
                        </div>
                    @endif
                @else
                    <div class="text-center py-12">
                        <div class="bg-blue-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-chart-line text-blue-600 text-3xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">
                            Belum Ada Hasil Game
                        </h3>
                        <p class="text-gray-600 mb-6">
                            Belum ada siswa yang memainkan game pembelajaran. Pastikan guru sudah membuat dan mempublish
                            game.
                        </p>
                        <div class="space-x-4">
                            <a href="{{ route('admin.users.index') }}"
                                class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                                <i class="fas fa-users mr-2"></i>Kelola Guru
                            </a>
                            <a href="{{ route('admin.classrooms.index') }}"
                                class="bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition duration-300">
                                <i class="fas fa-chalkboard-teacher mr-2"></i>Kelola Kelas
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

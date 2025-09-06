@extends('layouts.app')

@section('title', 'Manajemen Game - Guru Dashboard')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">Manajemen Game</h1>
                        <p class="text-gray-600">Kelola game pembelajaran untuk siswa</p>
                    </div>

                    <div class="mt-4 md:mt-0">
                        <div class="flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('guru.games.guide') }}"
                                class="bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition duration-300">
                                <i class="fas fa-book mr-2"></i>Panduan Game
                            </a>
                            <a href="{{ route('guru.games.create') }}"
                                class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                                <i class="fas fa-plus mr-2"></i>Buat Game
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Games Table -->
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Judul Game</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Jenis Game</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Kelas</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Jumlah Soal</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Status</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Tanggal Dibuat</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($games as $game)
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="py-4 px-4">
                                        <div class="flex items-center">
                                            <div
                                                class="bg-purple-100 w-10 h-10 rounded-full flex items-center justify-center">
                                                <i class="fas fa-gamepad text-purple-600"></i>
                                            </div>
                                            <div class="ml-3">
                                                <div class="font-semibold text-gray-900">{{ $game->title }}</div>
                                                <div class="text-sm text-gray-500">{{ Str::limit($game->description, 50) }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="flex items-center">
                                            <div
                                                class="{{ $game->game_type_color }} w-8 h-8 rounded-full flex items-center justify-center mr-2">
                                                <i class="{{ $game->game_type_icon }} text-sm"></i>
                                            </div>
                                            <span
                                                class="text-sm font-medium text-gray-900">{{ $game->game_type_display_name }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="text-gray-900">{{ $game->classroom->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $game->classroom->school_name }}</div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="text-center">
                                            <div class="text-lg font-semibold text-blue-600">{{ $game->questions->count() }}
                                            </div>
                                            <div class="text-sm text-gray-500">Soal</div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span
                                            class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                    @if ($game->status === 'published') bg-green-100 text-green-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                            @if ($game->status === 'published')
                                                <i class="fas fa-check-circle mr-1"></i>Published
                                            @else
                                                <i class="fas fa-clock mr-1"></i>Draft
                                            @endif
                                        </span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="text-gray-600">{{ $game->created_at->format('d/m/Y H:i') }}</div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('guru.games.edit', $game) }}"
                                                class="bg-blue-100 text-blue-600 px-3 py-1 rounded-lg text-sm hover:bg-blue-200 transition duration-300">
                                                <i class="fas fa-edit mr-1"></i>Edit
                                            </a>

                                            @if ($game->status === 'draft')
                                                <form method="POST" action="{{ route('guru.games.publish', $game) }}"
                                                    class="inline">
                                                    @csrf
                                                    <button type="submit"
                                                        class="bg-green-100 text-green-600 px-3 py-1 rounded-lg text-sm hover:bg-green-200 transition duration-300">
                                                        <i class="fas fa-publish mr-1"></i>Publish
                                                    </button>
                                                </form>
                                            @endif

                                            <form method="POST" action="{{ route('guru.games.delete', $game) }}"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="bg-red-100 text-red-600 px-3 py-1 rounded-lg text-sm hover:bg-red-200 transition duration-300"
                                                    onclick="return confirm('Yakin ingin menghapus game ini?')">
                                                    <i class="fas fa-trash mr-1"></i>Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($games->hasPages())
                    <div class="mt-6">
                        {{ $games->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

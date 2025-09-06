@extends('layouts.app')

@section('title', 'Edit Game - Guru Dashboard')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50 py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Game</h1>
                        <p class="text-gray-600">Edit game: {{ $game->title }}</p>
                    </div>

                    <a href="{{ route('guru.games.index') }}"
                        class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-300">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                </div>
            </div>

            <!-- Edit Game Form -->
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <form action="{{ route('guru.games.update', $game) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                                Judul Game <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="title" name="title" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('title') border-red-500 @enderror"
                                placeholder="Masukkan judul game" value="{{ old('title', $game->title) }}">
                            @error('title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="game_type" class="block text-sm font-medium text-gray-700 mb-2">
                                Jenis Game <span class="text-red-500">*</span>
                            </label>
                            <select id="game_type" name="game_type" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('game_type') border-red-500 @enderror">
                                <option value="">Pilih jenis game...</option>
                                <option value="flash_card"
                                    {{ old('game_type', $game->game_type) == 'flash_card' ? 'selected' : '' }}>
                                    <i class="fas fa-bolt"></i> Flash Card - Kartu Kilat
                                </option>
                                <option value="memory_match"
                                    {{ old('game_type', $game->game_type) == 'memory_match' ? 'selected' : '' }}>
                                    <i class="fas fa-puzzle-piece"></i> Memory Match - Cocokkan Kartu
                                </option>
                                <option value="word_scramble"
                                    {{ old('game_type', $game->game_type) == 'word_scramble' ? 'selected' : '' }}>
                                    <i class="fas fa-random"></i> Word Scramble - Susun Huruf
                                </option>
                                <option value="quiz_race"
                                    {{ old('game_type', $game->game_type) == 'quiz_race' ? 'selected' : '' }}>
                                    <i class="fas fa-trophy"></i> Quiz Race - Jawab Cepat
                                </option>
                            </select>
                            @error('game_type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Deskripsi <span class="text-red-500">*</span>
                        </label>
                        <textarea id="description" name="description" rows="4" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('description') border-red-500 @enderror"
                            placeholder="Jelaskan tentang game ini">{{ old('description', $game->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="classroom_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Kelas <span class="text-red-500">*</span>
                            </label>
                            <select id="classroom_id" name="classroom_id" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('classroom_id') border-red-500 @enderror">
                                <option value="">Pilih kelas...</option>
                                @foreach ($classrooms as $classroom)
                                    <option value="{{ $classroom->id }}"
                                        {{ old('classroom_id', $game->classroom_id) == $classroom->id ? 'selected' : '' }}>
                                        {{ $classroom->name }} - {{ $classroom->school_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('classroom_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="time_limit" class="block text-sm font-medium text-gray-700 mb-2">
                                Waktu Permainan (detik) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="time_limit" name="time_limit" min="10" max="300" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('time_limit') border-red-500 @enderror"
                                value="{{ old('time_limit', $game->time_limit ?? 30) }}">
                            <p class="mt-1 text-xs text-gray-500">Minimal 10 detik, maksimal 5 menit (300 detik)</p>
                            @error('time_limit')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="max_participants" class="block text-sm font-medium text-gray-700 mb-2">
                            Maksimal Peserta <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="max_participants" name="max_participants" min="1" max="100"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('max_participants') border-red-500 @enderror"
                            value="{{ old('max_participants', $game->max_participants ?? 50) }}">
                        <p class="mt-1 text-xs text-gray-500">Maksimal 100 peserta</p>
                        @error('max_participants')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="question_ids" class="block text-sm font-medium text-gray-700 mb-2">
                            Pilih Soal <span class="text-red-500">*</span>
                        </label>
                        <div class="border border-gray-300 rounded-lg p-4 max-h-64 overflow-y-auto">
                            @if ($questions->count() > 0)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    @php
                                        $selectedQuestions = $game->questions->pluck('id')->toArray();
                                    @endphp
                                    @foreach ($questions as $question)
                                        <label
                                            class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                                            <input type="checkbox" name="question_ids[]" value="{{ $question->id }}"
                                                class="mr-3 text-blue-600 focus:ring-blue-500"
                                                {{ in_array($question->id, old('question_ids', $selectedQuestions)) ? 'checked' : '' }}>
                                            <div class="flex-1">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ Str::limit($question->question_text, 40) }}
                                                </div>
                                                <div class="text-xs text-gray-500">
                                                    {{ $question->material->subject }} -
                                                    {{ ucfirst($question->difficulty) }}
                                                </div>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <div
                                        class="bg-yellow-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-exclamation-triangle text-yellow-600 text-2xl"></i>
                                    </div>
                                    <p class="text-yellow-800 font-medium mb-2">Belum ada soal tersedia</p>
                                    <p class="text-yellow-600 text-sm">Buat soal terlebih dahulu sebelum membuat game</p>
                                    <a href="{{ route('guru.questions.create') }}"
                                        class="inline-block mt-3 bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-yellow-700 transition duration-300">
                                        <i class="fas fa-plus mr-1"></i>Buat Soal
                                    </a>
                                </div>
                            @endif
                        </div>
                        <p class="mt-1 text-sm text-gray-500">
                            <i class="fas fa-info-circle mr-1"></i>
                            Pilih minimal 3 soal untuk membuat game yang menarik
                        </p>
                        @error('question_ids')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Current Status -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Status Game Saat Ini</p>
                                <p class="text-sm text-gray-600">
                                    @if ($game->status === 'published')
                                        <span class="text-green-600 font-medium">Published</span> - Game sudah dapat
                                        dimainkan siswa
                                    @else
                                        <span class="text-yellow-600 font-medium">Draft</span> - Game belum dipublish
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-4">
                        <a href="{{ route('guru.games.index') }}"
                            class="bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-gray-700 transition duration-300">
                            Batal
                        </a>
                        <button type="submit"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300"
                            {{ $questions->count() === 0 ? 'disabled' : '' }}>
                            <i class="fas fa-save mr-2"></i>Update Game
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Buat Game Baru - Edu-Game')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">Buat Game Baru</h1>
            <p class="text-lg text-gray-600">Pilih jenis game dan ikuti panduan untuk membuat game edukasi yang menarik</p>
        </div>

        <!-- Game Creation Form -->
        <div class="bg-white rounded-lg shadow-lg p-8">

            <!-- Form -->
            <form method="POST" action="{{ route('guru.games.store') }}" class="space-y-6">
                @csrf

                <!-- Basic Game Info -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Judul Game *</label>
                        <input type="text" name="title" id="title" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="game_type" class="block text-sm font-medium text-gray-700 mb-2">Jenis Game *</label>
                        <select name="game_type" id="game_type" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Jenis Game</option>
                            <option value="flash_card">Flash Card</option>
                            <option value="memory_match">Memory Match</option>
                            <option value="word_scramble">Word Scramble</option>
                            <option value="quiz_race">Quiz Race</option>
                        </select>
                    </div>

                    <div>
                        <label for="classroom_id" class="block text-sm font-medium text-gray-700 mb-2">Kelas *</label>
                        <select name="classroom_id" id="classroom_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Kelas</option>
                            @foreach ($classrooms as $classroom)
                                <option value="{{ $classroom->id }}">{{ $classroom->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Game</label>
                    <textarea name="description" id="description" rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Jelaskan tentang game ini..."></textarea>
                </div>

                <!-- Game Settings -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="time_limit" class="block text-sm font-medium text-gray-700 mb-2">Waktu Permainan
                            (detik) *</label>
                        <input type="number" name="time_limit" id="time_limit" min="10" max="300" value="30"
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Minimal 10 detik, maksimal 5 menit (300 detik)</p>
                    </div>

                    <div>
                        <label for="max_participants" class="block text-sm font-medium text-gray-700 mb-2">Maksimal
                            Peserta *</label>
                        <input type="number" name="max_participants" id="max_participants" min="1" max="100"
                            value="50" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Maksimal 100 peserta</p>
                    </div>
                </div>

                <!-- Question Selection -->
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h4 class="font-semibold text-gray-900 mb-4">📝 Pilih Soal untuk Game</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 max-h-64 overflow-y-auto">
                        @forelse($questions as $question)
                            <div
                                class="bg-white p-4 rounded-lg border border-gray-200 hover:border-blue-300 transition-colors">
                                <label class="flex items-start space-x-3 cursor-pointer">
                                    <input type="checkbox" name="question_ids[]" value="{{ $question->id }}"
                                        class="mt-1 h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                    <div class="flex-1">
                                        <div class="text-sm font-medium text-gray-900 line-clamp-2">
                                            {{ Str::limit($question->question_text, 80) }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ $question->material->title ?? 'Tidak ada materi' }}
                                        </div>
                                        <div class="flex items-center mt-2 space-x-2">
                                            <span
                                                class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                    @if ($question->difficulty === 'easy') bg-green-100 text-green-800
                                                    @elseif($question->difficulty === 'medium') bg-yellow-100 text-yellow-800
                                                    @else bg-red-100 text-red-800 @endif">
                                                {{ ucfirst($question->difficulty) }}
                                            </span>
                                            <span
                                                class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                {{ $question->question_type }}
                                            </span>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        @empty
                            <div class="col-span-full text-center py-8">
                                <i class="fas fa-question-circle text-4xl text-gray-300 mb-4"></i>
                                <p class="text-gray-500">Belum ada soal yang tersedia</p>
                                <a href="{{ route('guru.questions.create') }}"
                                    class="text-blue-600 hover:text-blue-800 text-sm">
                                    Buat soal terlebih dahulu
                                </a>
                            </div>
                        @endforelse
                    </div>
                    @if ($questions->count() > 0)
                        <div class="mt-4 flex justify-between items-center">
                            <span class="text-sm text-gray-500">
                                Pilih minimal 1 soal untuk game
                            </span>
                            <div class="space-x-2">
                                <button type="button" onclick="selectAllQuestions()"
                                    class="text-sm text-blue-600 hover:text-blue-800">
                                    Pilih Semua
                                </button>
                                <button type="button" onclick="deselectAllQuestions()"
                                    class="text-sm text-gray-600 hover:text-gray-800">
                                    Batal Pilih
                                </button>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end">
                    <button type="submit"
                        class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        Buat Game
                    </button>
                </div>
            </form>
        </div>
    </div>
    </div>


    <script>
        // Question selection functions
        function selectAllQuestions() {
            document.querySelectorAll('input[name="question_ids[]"]').forEach(checkbox => {
                checkbox.checked = true;
            });
        }

        function deselectAllQuestions() {
            document.querySelectorAll('input[name="question_ids[]"]').forEach(checkbox => {
                checkbox.checked = false;
            });
        }

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const selectedQuestions = document.querySelectorAll('input[name="question_ids[]"]:checked');
            if (selectedQuestions.length === 0) {
                e.preventDefault();
                alert('Pilih minimal 1 soal untuk game!');
                return false;
            }
        });
    </script>
@endsection

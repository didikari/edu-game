@extends('layouts.app')

@section('title', 'Main Game - ' . $game->title)

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50 py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Game Header -->
            <div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $game->title }}</h1>
                        <p class="text-gray-600">{{ $game->description }}</p>
                        <div class="flex items-center mt-2">
                            <div
                                class="{{ $game->game_type_color }} w-6 h-6 rounded-full flex items-center justify-center mr-2">
                                <i class="{{ $game->game_type_icon }} text-sm"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700">{{ $game->game_type_display_name }}</span>
                        </div>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <a href="{{ route('student.games') }}"
                            class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-300">
                            <i class="fas fa-arrow-left mr-2"></i>Kembali
                        </a>
                    </div>
                </div>
            </div>

            <!-- Game Progress -->
            <div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Progress Game</h3>
                    <span class="text-sm text-gray-500">
                        {{ session('student_name') }} - {{ \App\Models\Classroom::find(session('classroom_id'))->name }}
                    </span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-blue-600 h-2 rounded-full transition-all duration-300" style="width: 0%"
                        id="progress-bar"></div>
                </div>
                <div class="flex justify-between text-sm text-gray-500 mt-2">
                    <span>0 dari {{ $questions->count() }} soal</span>
                    <span id="progress-text">0%</span>
                </div>
            </div>

            <!-- Game Content Based on Type -->
            @if ($game->game_type === 'memory_match')
                @include('student.game-types.memory-match')
            @elseif ($game->game_type === 'flash_card')
                @include('student.game-types.flash-card')
            @elseif ($game->game_type === 'word_scramble')
                @include('student.game-types.word-scramble')
            @elseif ($game->game_type === 'quiz_race')
                @include('student.game-types.quiz-race')
            @else
                @include('student.game-types.default')
            @endif
        </div>
    </div>

    @push('scripts')
        <script>
            let currentQuestion = 1;
            const totalQuestions = {{ $questions->count() }};
            let startTime = Date.now();
            let timerInterval;

            function startTimer() {
                timerInterval = setInterval(() => {
                    const elapsed = Math.floor((Date.now() - startTime) / 1000);
                    const minutes = Math.floor(elapsed / 60);
                    const seconds = elapsed % 60;
                    const timerElement = document.getElementById('timer');
                    if (timerElement) {
                        timerElement.textContent =
                            `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                    }
                    const timeSpentElement = document.getElementById('time-spent');
                    if (timeSpentElement) {
                        timeSpentElement.value = elapsed;
                    }
                }, 1000);
            }

            function updateProgress() {
                const progress = (currentQuestion / totalQuestions) * 100;
                document.getElementById('progress-bar').style.width = progress + '%';
                document.getElementById('progress-text').textContent = Math.round(progress) + '%';
            }

            function showQuestion(questionNumber) {
                document.querySelectorAll('.question-container').forEach((container, index) => {
                    container.style.display = index === questionNumber - 1 ? 'block' : 'none';
                });
                currentQuestion = questionNumber;
                updateProgress();
            }

            // Start timer when page loads
            document.addEventListener('DOMContentLoaded', function() {
                startTimer();
                updateProgress();
            });

            // Prevent leaving page without confirmation
            window.addEventListener('beforeunload', function(e) {
                if (currentQuestion < totalQuestions) {
                    e.preventDefault();
                    e.returnValue = '';
                }
            });
        </script>
    @endpush
@endsection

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
                    <div class="flex items-center space-x-4">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-600" id="timer">00:00</div>
                            <div class="text-xs text-gray-500">Waktu Tersisa</div>
                        </div>
                        <span class="text-sm text-gray-500">
                            {{ session('student_name') }} - {{ \App\Models\Classroom::find(session('classroom_id'))->name }}
                        </span>
                    </div>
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
            const gameId = {{ $game->id }};
            let timeLeft = 0;
            let elapsedTime = 0;
            let timerInterval;

            function startTimer() {
                // Get initial timer from server
                updateTimerFromServer();

                // Update timer every second
                timerInterval = setInterval(() => {
                    updateTimerFromServer();
                }, 1000);
            }

            function updateTimerFromServer() {
                fetch(`/student/game/${gameId}/timer`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.error) {
                            console.error('Timer error:', data.error);
                            if (data.error === 'Game already completed') {
                                window.location.href = '/student/results';
                            }
                            return;
                        }

                        timeLeft = data.timeLeft;
                        elapsedTime = data.elapsedTime;

                        const minutes = Math.floor(timeLeft / 60);
                        const seconds = timeLeft % 60;
                        const timerElement = document.getElementById('timer');
                        if (timerElement) {
                            timerElement.textContent =
                                `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

                            // Change color when time is running low
                            if (timeLeft <= 10) {
                                timerElement.className = 'text-2xl font-bold text-red-600';
                            } else if (timeLeft <= 30) {
                                timerElement.className = 'text-2xl font-bold text-yellow-600';
                            } else {
                                timerElement.className = 'text-2xl font-bold text-blue-600';
                            }
                        }

                        // Update time spent for form submission
                        const timeSpentElement = document.getElementById('time-spent');
                        if (timeSpentElement) {
                            timeSpentElement.value = elapsedTime;
                        }

                        // Auto submit when time runs out
                        if (timeLeft <= 0) {
                            clearInterval(timerInterval);

                            // Set time_spent to elapsed time
                            const timeSpentElement = document.getElementById('time-spent');
                            if (timeSpentElement) {
                                timeSpentElement.value = elapsedTime;
                            }

                            // Add flag to indicate auto-submit due to time limit
                            const autoSubmitInput = document.createElement('input');
                            autoSubmitInput.type = 'hidden';
                            autoSubmitInput.name = 'auto_submit';
                            autoSubmitInput.value = '1';

                            const form = document.querySelector('form');
                            if (form) {
                                form.appendChild(autoSubmitInput);
                            }

                            // Show SweetAlert for time up
                            Swal.fire({
                                title: '⏰ Waktu Habis!',
                                text: 'Game akan diselesaikan otomatis karena waktu sudah habis.',
                                icon: 'warning',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#f59e0b',
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                showConfirmButton: true,
                                timer: 3000,
                                timerProgressBar: true,
                                didOpen: () => {
                                    Swal.showLoading();
                                },
                                willClose: () => {
                                    if (form) {
                                        form.submit();
                                    }
                                }
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching timer:', error);
                    });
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

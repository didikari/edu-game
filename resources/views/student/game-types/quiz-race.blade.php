<!-- Quiz Race Game -->
<form id="game-form" action="{{ route('student.submit-game', $game) }}" method="POST">
    @csrf
    <input type="hidden" name="time_spent" id="time-spent" value="0">

    @foreach ($questions as $index => $question)
        <div class="question-container bg-white rounded-2xl shadow-xl p-8 mb-6"
            data-question="{{ $index + 1 }}" style="display: {{ $index === 0 ? 'block' : 'none' }}">

            <div class="mb-6">
                <div class="flex items-center justify-between mb-4">
                    <span class="bg-red-100 text-red-800 text-sm font-medium px-3 py-1 rounded-full">
                        Race {{ $index + 1 }} dari {{ $questions->count() }}
                    </span>
                    <span class="bg-purple-100 text-purple-800 text-sm font-medium px-3 py-1 rounded-full">
                        {{ ucfirst($question->difficulty) }}
                    </span>
                </div>

                <!-- Countdown Timer -->
                <div class="countdown-timer text-center mb-6">
                    <div class="bg-gradient-to-r from-red-500 to-pink-500 rounded-full w-24 h-24 mx-auto flex items-center justify-center shadow-lg">
                        <div class="text-white text-3xl font-bold" id="countdown-{{ $index }}">30</div>
                    </div>
                    <div class="text-sm text-gray-600 mt-2">Detik tersisa</div>
                </div>

                <h3 class="text-xl font-semibold text-gray-900 mb-6 text-center">{{ $question->question_text }}</h3>

                <!-- Quick Answer Options -->
                <div class="quick-answer-options space-y-3">
                    @if ($question->question_type === 'PG')
                        @foreach ($question->options as $optionIndex => $option)
                            <label
                                class="flex items-center p-4 border-2 border-red-200 rounded-lg hover:bg-red-50 cursor-pointer transition duration-200 hover:scale-105">
                                <input type="radio" name="answers[{{ $question->id }}]"
                                    value="{{ $option }}" class="mr-3 text-red-600 focus:ring-red-500">
                                <span class="text-gray-900 font-medium">{{ $option }}</span>
                                <div class="ml-auto">
                                    <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full">
                                        {{ chr(65 + $optionIndex) }}
                                    </span>
                                </div>
                            </label>
                        @endforeach
                    @elseif($question->question_type === 'benar-salah')
                        <div class="grid grid-cols-2 gap-4">
                            <label
                                class="flex items-center justify-center p-6 border-2 border-red-200 rounded-lg hover:bg-red-50 cursor-pointer transition duration-200 hover:scale-105">
                                <input type="radio" name="answers[{{ $question->id }}]" value="Benar"
                                    class="mr-3 text-red-600 focus:ring-red-500">
                                <span class="text-gray-900 font-bold text-lg">✅ Benar</span>
                            </label>
                            <label
                                class="flex items-center justify-center p-6 border-2 border-red-200 rounded-lg hover:bg-red-50 cursor-pointer transition duration-200 hover:scale-105">
                                <input type="radio" name="answers[{{ $question->id }}]" value="Salah"
                                    class="mr-3 text-red-600 focus:ring-red-500">
                                <span class="text-gray-900 font-bold text-lg">❌ Salah</span>
                            </label>
                        </div>
                    @else
                        <div class="text-center">
                            <input type="text" name="answers[{{ $question->id }}]"
                                placeholder="Ketik jawaban dengan cepat..."
                                class="w-full px-6 py-4 border-2 border-red-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent text-center text-lg font-medium"
                                autocomplete="off">
                            <div class="text-sm text-gray-500 mt-2">Jawab dengan cepat sebelum waktu habis!</div>
                        </div>
                    @endif
                </div>

                <!-- Speed Bonus Info -->
                <div class="speed-bonus text-center mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <div class="text-yellow-800">
                        <i class="fas fa-rocket mr-2"></i>
                        <strong>Speed Bonus:</strong> Semakin cepat jawab, semakin tinggi skor!
                    </div>
                </div>
            </div>

            <div class="flex justify-between mt-8">
                @if ($index > 0)
                    <button type="button"
                        class="prev-question bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition duration-300">
                        <i class="fas fa-arrow-left mr-2"></i>Sebelumnya
                    </button>
                @else
                    <div></div>
                @endif

                @if ($index < $questions->count() - 1)
                    <button type="button"
                        class="next-question bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition duration-300">
                        Selanjutnya<i class="fas fa-arrow-right ml-2"></i>
                    </button>
                @else
                    <button type="submit"
                        class="submit-game bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition duration-300">
                        <i class="fas fa-check mr-2"></i>Selesai & Submit
                    </button>
                @endif
            </div>
        </div>
    @endforeach
</form>

<!-- Game Timer -->
<div class="fixed bottom-6 right-6 bg-white rounded-full shadow-lg p-4">
    <div class="text-center">
        <div class="text-2xl font-bold text-red-600" id="timer">00:00</div>
        <div class="text-sm text-gray-500">Total Waktu</div>
    </div>
</div>

<script>
    // Quiz Race specific logic
    document.addEventListener('DOMContentLoaded', function() {
        const countdownTimers = {};
        const questionContainers = document.querySelectorAll('.question-container');
        let currentQuestionIndex = 0;

        // Initialize countdown timers for each question
        questionContainers.forEach((container, index) => {
            const countdownElement = container.querySelector(`#countdown-${index}`);
            if (countdownElement) {
                countdownTimers[index] = 30; // 30 seconds per question
                
                // Start countdown for first question
                if (index === 0) {
                    startCountdown(index);
                }
            }
        });

        function startCountdown(questionIndex) {
            const countdownElement = document.querySelector(`#countdown-${questionIndex}`);
            if (!countdownElement) return;

            const timer = setInterval(() => {
                countdownTimers[questionIndex]--;
                countdownElement.textContent = countdownTimers[questionIndex];

                // Change color based on time remaining
                if (countdownTimers[questionIndex] <= 10) {
                    countdownElement.parentElement.classList.remove('from-red-500', 'to-pink-500');
                    countdownElement.parentElement.classList.add('from-red-600', 'to-red-800');
                    countdownElement.parentElement.classList.add('animate-pulse');
                }

                if (countdownTimers[questionIndex] <= 0) {
                    clearInterval(timer);
                    // Auto-advance to next question or submit
                    if (questionIndex < questionContainers.length - 1) {
                        setTimeout(() => {
                            currentQuestionIndex = questionIndex + 1;
                            showQuestion(currentQuestionIndex);
                            startCountdown(currentQuestionIndex);
                        }, 1000);
                    } else {
                        // Last question, submit automatically
                        document.getElementById('game-form').submit();
                    }
                }
            }, 1000);
        }

        // Navigation logic
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('next-question')) {
                if (currentQuestionIndex < questionContainers.length - 1) {
                    currentQuestionIndex++;
                    showQuestion(currentQuestionIndex);
                    startCountdown(currentQuestionIndex);
                }
            }

            if (e.target.classList.contains('prev-question')) {
                if (currentQuestionIndex > 0) {
                    currentQuestionIndex--;
                    showQuestion(currentQuestionIndex);
                    startCountdown(currentQuestionIndex);
                }
            }
        });

        // Auto-advance when answer is selected
        const radioInputs = document.querySelectorAll('input[type="radio"]');
        radioInputs.forEach(input => {
            input.addEventListener('change', function() {
                const questionContainer = this.closest('.question-container');
                const questionIndex = parseInt(questionContainer.dataset.question) - 1;
                
                // Auto-advance after 1 second
                setTimeout(() => {
                    if (questionIndex < questionContainers.length - 1) {
                        currentQuestionIndex = questionIndex + 1;
                        showQuestion(currentQuestionIndex);
                        startCountdown(currentQuestionIndex);
                    }
                }, 1000);
            });
        });

        // Auto-advance for text input after 3 seconds of typing
        const textInputs = document.querySelectorAll('input[type="text"]');
        textInputs.forEach(input => {
            let typingTimer;
            input.addEventListener('input', function() {
                clearTimeout(typingTimer);
                typingTimer = setTimeout(() => {
                    const questionContainer = this.closest('.question-container');
                    const questionIndex = parseInt(questionContainer.dataset.question) - 1;
                    
                    if (questionIndex < questionContainers.length - 1) {
                        currentQuestionIndex = questionIndex + 1;
                        showQuestion(currentQuestionIndex);
                        startCountdown(currentQuestionIndex);
                    }
                }, 3000);
            });
        });
    });
</script>

<style>
    .quick-answer-options label:hover {
        transform: scale(1.02);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    .countdown-timer .animate-pulse {
        animation: pulse 1s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: .5;
        }
    }
</style>

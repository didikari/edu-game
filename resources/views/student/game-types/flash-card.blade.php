<!-- Flash Card Game -->
<form id="game-form" action="{{ route('student.submit-game', $game) }}" method="POST">
    @csrf
    <input type="hidden" name="time_spent" id="time-spent" value="0">

    @foreach ($questions as $index => $question)
        <div class="question-container bg-white rounded-2xl shadow-xl p-8 mb-6" data-question="{{ $index + 1 }}"
            style="display: {{ $index === 0 ? 'block' : 'none' }}">

            <div class="mb-6">
                <div class="flex items-center justify-between mb-4">
                    <span class="bg-yellow-100 text-yellow-800 text-sm font-medium px-3 py-1 rounded-full">
                        Kartu {{ $index + 1 }} dari {{ $questions->count() }}
                    </span>
                    <span class="bg-purple-100 text-purple-800 text-sm font-medium px-3 py-1 rounded-full">
                        {{ ucfirst($question->difficulty) }}
                    </span>
                </div>

                <!-- Flash Card Instructions -->
                <div class="text-center mb-6">
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-yellow-900 mb-2">🎯 Cara Bermain Flash Card:</h4>
                        <p class="text-yellow-800">
                            1. <strong>Baca pertanyaan</strong> dengan teliti<br>
                            2. <strong>Klik kartu</strong> untuk membalik dan melihat opsi jawaban<br>
                            3. <strong>Pilih jawaban</strong> yang benar dari opsi yang tersedia<br>
                            4. <strong>Submit</strong> setelah memilih jawaban yang tepat!
                        </p>
                    </div>
                </div>

                <!-- Time Limit Warning -->
                <div class="time-limit-warning bg-red-50 border border-red-200 rounded-lg p-3 mb-4">
                    <div class="flex items-center justify-center">
                        <i class="fas fa-clock text-red-600 mr-2"></i>
                        <span class="text-red-800 font-semibold">
                            Waktu tersisa: <span id="time-limit-{{ $index }}" class="text-xl">02:00</span>
                        </span>
                    </div>
                </div>

                <!-- Flash Card -->
                <div class="flash-card-container text-center mb-6">
                    <div
                        class="flash-card bg-gradient-to-br from-yellow-100 to-orange-100 border-2 border-yellow-300 rounded-2xl p-8 shadow-lg transform transition-all duration-500 hover:scale-105">
                        <div class="text-6xl mb-4">⚡</div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ $question->question_text }}</h3>
                        <div class="text-sm text-gray-600">Klik untuk melihat jawaban</div>
                    </div>
                </div>

                <!-- Answer Options (Hidden initially) -->
                <div class="answer-options space-y-4" style="display: none;">
                    @if ($question->question_type === 'PG')
                        @foreach ($question->options as $option)
                            <label
                                class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition duration-200">
                                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option }}"
                                    class="mr-3 text-yellow-600 focus:ring-yellow-500">
                                <span class="text-gray-900">{{ $option }}</span>
                            </label>
                        @endforeach
                    @elseif($question->question_type === 'benar-salah')
                        <label
                            class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition duration-200">
                            <input type="radio" name="answers[{{ $question->id }}]" value="Benar"
                                class="mr-3 text-yellow-600 focus:ring-yellow-500">
                            <span class="text-gray-900">Benar</span>
                        </label>
                        <label
                            class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition duration-200">
                            <input type="radio" name="answers[{{ $question->id }}]" value="Salah"
                                class="mr-3 text-yellow-600 focus:ring-yellow-500">
                            <span class="text-gray-900">Salah</span>
                        </label>
                    @else
                        <input type="text" name="answers[{{ $question->id }}]"
                            placeholder="Masukkan jawaban Anda..."
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                    @endif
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
                        class="next-question bg-yellow-600 text-white px-6 py-3 rounded-lg hover:bg-yellow-700 transition duration-300">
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
        <div class="text-2xl font-bold text-yellow-600" id="timer">00:00</div>
        <div class="text-sm text-gray-500">Waktu</div>
    </div>
</div>

<script>
    // Flash Card specific logic
    document.addEventListener('DOMContentLoaded', function() {
        const flashCards = document.querySelectorAll('.flash-card');

        // Time limit countdown for each question
        flashCards.forEach((card, index) => {
            let timeLeft = 120; // 2 minutes in seconds
            const timeLimitElement = document.getElementById(`time-limit-${index}`);

            // Start countdown
            const countdown = setInterval(() => {
                const minutes = Math.floor(timeLeft / 60);
                const seconds = timeLeft % 60;

                if (timeLimitElement) {
                    timeLimitElement.textContent =
                        `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                }

                // Change color when time is running out
                if (timeLeft <= 30) {
                    if (timeLimitElement) {
                        timeLimitElement.parentElement.parentElement.classList.remove(
                            'bg-red-50', 'border-red-200');
                        timeLimitElement.parentElement.parentElement.classList.add('bg-red-100',
                            'border-red-500');
                        timeLimitElement.classList.add('animate-pulse');
                    }
                }

                if (timeLeft <= 0) {
                    clearInterval(countdown);
                    // Auto-submit when time runs out
                    if (timeLimitElement) {
                        timeLimitElement.textContent = '00:00';
                        timeLimitElement.parentElement.parentElement.classList.add('bg-red-200',
                            'border-red-600');
                    }
                    // Show warning
                    alert('Waktu habis! Game akan di-submit otomatis.');
                    document.getElementById('game-form').submit();
                }

                timeLeft--;
            }, 1000);

            card.addEventListener('click', function() {
                const answerOptions = this.parentElement.nextElementSibling;
                if (answerOptions.style.display === 'none') {
                    answerOptions.style.display = 'block';
                    this.style.transform = 'rotateY(180deg)';
                    this.innerHTML = `
                        <div class="text-6xl mb-4">💡</div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Pilih Jawaban!</h3>
                        <div class="text-sm text-gray-600">Jawab dengan cepat!</div>
                    `;
                }
            });
        });

        // Navigation logic
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('next-question')) {
                if (currentQuestion < totalQuestions) {
                    currentQuestion++;
                    showQuestion(currentQuestion);
                }
            }

            if (e.target.classList.contains('prev-question')) {
                if (currentQuestion > 1) {
                    currentQuestion--;
                    showQuestion(currentQuestion);
                }
            }
        });
    });
</script>

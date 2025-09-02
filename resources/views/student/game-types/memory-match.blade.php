<!-- Memory Match Game -->
<form id="game-form" action="{{ route('student.submit-game', $game) }}" method="POST">
    @csrf
    <input type="hidden" name="time_spent" id="time-spent" value="0">
    <input type="hidden" name="memory_match_score" id="memory-match-score" value="0">

    @foreach ($questions as $index => $question)
        <div class="question-container bg-white rounded-2xl shadow-xl p-8 mb-6" data-question="{{ $index + 1 }}"
            style="display: {{ $index === 0 ? 'block' : 'none' }}">

            <div class="mb-6">
                <div class="flex items-center justify-between mb-4">
                    <span class="bg-blue-100 text-blue-800 text-sm font-medium px-3 py-1 rounded-full">
                        Level {{ $index + 1 }} dari {{ $questions->count() }}
                    </span>
                    <span class="bg-purple-100 text-purple-800 text-sm font-medium px-3 py-1 rounded-full">
                        {{ ucfirst($question->difficulty) }}
                    </span>
                </div>

                <!-- Memory Match Title -->
                <div class="text-center mb-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">🎯 Memory Match Challenge</h3>
                    <p class="text-gray-600">Cocokkan kartu yang sama untuk belajar!</p>
                </div>

                <!-- Memory Match Grid -->
                <div class="memory-grid grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                    @if ($question->question_type === 'PG')
                        @php
                            // Create pairs of cards for memory match
                            $options = $question->options;
                            $cardPairs = [];
                            foreach ($options as $option) {
                                $cardPairs[] = $option;
                                $cardPairs[] = $option;
                            }
                            shuffle($cardPairs);
                        @endphp
                        @foreach ($cardPairs as $cardIndex => $cardValue)
                            <div class="memory-card bg-gradient-to-br from-blue-100 to-indigo-100 border-2 border-blue-300 rounded-xl p-4 text-center cursor-pointer transform transition-all duration-300 hover:scale-105"
                                data-card="{{ $cardIndex }}" data-value="{{ $cardValue }}">
                                <div class="card-front">
                                    <div class="text-4xl mb-2">❓</div>
                                    <div class="text-sm text-gray-600">Klik untuk buka</div>
                                </div>
                                <div class="card-back hidden">
                                    <div class="text-2xl font-bold text-blue-800">{{ $cardValue }}</div>
                                </div>
                            </div>
                        @endforeach
                    @elseif($question->question_type === 'benar-salah')
                        @php
                            $cardPairs = ['Benar', 'Benar', 'Salah', 'Salah'];
                            shuffle($cardPairs);
                        @endphp
                        @foreach ($cardPairs as $cardIndex => $cardValue)
                            <div class="memory-card bg-gradient-to-br from-blue-100 to-indigo-100 border-2 border-blue-300 rounded-xl p-4 text-center cursor-pointer transform transition-all duration-300 hover:scale-105"
                                data-card="{{ $cardIndex }}" data-value="{{ $cardValue }}">
                                <div class="card-front">
                                    <div class="text-4xl mb-2">❓</div>
                                    <div class="text-sm text-gray-600">Klik untuk buka</div>
                                </div>
                                <div class="card-back hidden">
                                    <div class="text-2xl font-bold text-blue-800">{{ $cardValue }}</div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="col-span-2 md:col-span-4 text-center">
                            <div class="bg-gray-100 p-6 rounded-lg">
                                <div class="text-6xl mb-4">📝</div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">Pertanyaan Isian</h4>
                                <input type="text" name="answers[{{ $question->id }}]"
                                    placeholder="Masukkan jawaban Anda..."
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Memory Match Instructions -->
                <div class="text-center mb-6">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-blue-900 mb-2">🎯 Cara Bermain Memory Match:</h4>
                        <p class="text-blue-800">
                            1. <strong>Klik kartu</strong> untuk membalik dan melihat isinya<br>
                            2. <strong>Cari 2 kartu yang sama</strong> untuk mencocokkan<br>
                            3. <strong>Semua kartu harus cocok</strong> sebelum bisa submit<br>
                            4. <strong>Skor otomatis</strong> berdasarkan kartu yang cocok!
                        </p>
                    </div>
                </div>

                <!-- Time Limit Warning -->
                <div class="time-limit-warning bg-red-50 border border-red-200 rounded-lg p-3 mb-4">
                    <div class="flex items-center justify-center">
                        <i class="fas fa-clock text-red-600 mr-2"></i>
                        <span class="text-red-800 font-semibold">
                            Waktu tersisa: <span id="time-limit-{{ $index }}" class="text-xl">03:00</span>
                        </span>
                    </div>
                </div>

                <!-- Progress Indicator -->
                <div class="text-center mb-4">
                    <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                        <span class="text-green-800 font-semibold">
                            🎯 Kartu yang sudah cocok: <span id="matched-pairs-{{ $index }}">0</span> dari <span
                                id="total-pairs-{{ $index }}">{{ $question->question_type === 'PG' ? count($question->options) : 2 }}</span>
                        </span>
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
                        class="next-question bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-300">
                        Selanjutnya<i class="fas fa-arrow-right ml-2"></i>
                    </button>
                @else
                    <button type="submit" id="submit-btn-{{ $index }}"
                        class="submit-game bg-gray-400 text-white px-6 py-3 rounded-lg cursor-not-allowed transition duration-300"
                        disabled>
                        <i class="fas fa-lock mr-2"></i>Lengkapi Memory Match Dulu
                    </button>
                @endif
            </div>
        </div>
    @endforeach
</form>

<!-- Game Timer -->
<div class="fixed bottom-6 right-6 bg-white rounded-full shadow-lg p-4">
    <div class="text-center">
        <div class="text-2xl font-bold text-blue-600" id="timer">00:00</div>
        <div class="text-sm text-gray-500">Waktu</div>
    </div>
</div>

<script>
    // Memory Match specific logic
    document.addEventListener('DOMContentLoaded', function() {
        const questionContainers = document.querySelectorAll('.question-container');

        questionContainers.forEach((container, questionIndex) => {
            const memoryCards = container.querySelectorAll('.memory-card');
            let flippedCards = [];
            let matchedPairs = 0;
            const totalPairs = memoryCards.length / 2;

            // Time limit countdown for memory match
            let timeLeft = 180; // 3 minutes in seconds
            const timeLimitElement = container.querySelector(`#time-limit-${questionIndex}`);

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
                    // Show warning and auto-submit
                    alert('Waktu habis! Game akan di-submit otomatis.');
                    document.getElementById('game-form').submit();
                }

                timeLeft--;
            }, 1000);

            // Update progress display
            const matchedPairsElement = container.querySelector(`#matched-pairs-${questionIndex}`);
            const totalPairsElement = container.querySelector(`#total-pairs-${questionIndex}`);
            const submitBtn = container.querySelector(`#submit-btn-${questionIndex}`);

            if (matchedPairsElement) matchedPairsElement.textContent = matchedPairs;
            if (totalPairsElement) totalPairsElement.textContent = totalPairs;

            memoryCards.forEach((card, index) => {
                card.addEventListener('click', function() {
                    if (flippedCards.length < 2 && !this.classList.contains(
                            'flipped') && !this.classList.contains('matched')) {
                        // Flip card
                        this.classList.add('flipped');
                        this.querySelector('.card-front').classList.add('hidden');
                        this.querySelector('.card-back').classList.remove('hidden');

                        flippedCards.push(this);

                        if (flippedCards.length === 2) {
                            // Check if cards match
                            const card1 = flippedCards[0];
                            const card2 = flippedCards[1];

                            if (card1.dataset.value === card2.dataset.value) {
                                // Match found
                                matchedPairs++;
                                card1.classList.add('matched');
                                card2.classList.add('matched');

                                // Update progress
                                if (matchedPairsElement) matchedPairsElement
                                    .textContent = matchedPairs;

                                // Check if all pairs matched
                                if (matchedPairs === totalPairs) {
                                    // Enable submit button
                                    if (submitBtn) {
                                        submitBtn.disabled = false;
                                        submitBtn.classList.remove('bg-gray-400',
                                            'cursor-not-allowed');
                                        submitBtn.classList.add('bg-green-600',
                                            'hover:bg-green-700');
                                        submitBtn.innerHTML =
                                            '<i class="fas fa-check mr-2"></i>Selesai & Submit';
                                    }

                                    // Update memory match score
                                    const scoreInput = document.getElementById(
                                        'memory-match-score');
                                    if (scoreInput) {
                                        scoreInput.value = matchedPairs;
                                    }
                                }
                            } else {
                                // No match, flip back after delay
                                setTimeout(() => {
                                    card1.classList.remove('flipped');
                                    card2.classList.remove('flipped');
                                    card1.querySelector('.card-front').classList
                                        .remove('hidden');
                                    card2.querySelector('.card-front').classList
                                        .remove('hidden');
                                    card1.querySelector('.card-back').classList
                                        .add('hidden');
                                    card2.querySelector('.card-back').classList
                                        .add('hidden');
                                }, 1500);
                            }

                            flippedCards = [];
                        }
                    }
                });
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

<style>
    .memory-card.matched {
        background: linear-gradient(135deg, #10b981, #059669);
        border-color: #059669;
        transform: scale(1.05);
        cursor: default;
    }

    .memory-card.flipped {
        transform: rotateY(180deg);
    }

    .memory-card:hover:not(.matched) {
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
</style>

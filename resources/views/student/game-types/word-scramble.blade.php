<!-- Word Scramble Game -->
<form id="game-form" action="{{ route('student.submit-game', $game) }}" method="POST">
    @csrf
    <input type="hidden" name="time_spent" id="time-spent" value="0">
    <input type="hidden" name="arranged_word" id="arranged-word" value="">

    @foreach ($questions as $index => $question)
        <div class="question-container bg-white rounded-2xl shadow-xl p-8 mb-6" data-question="{{ $index + 1 }}"
            style="display: {{ $index === 0 ? 'block' : 'none' }}">

            <div class="mb-6">
                <div class="flex items-center justify-between mb-4">
                    <span class="bg-green-100 text-green-800 text-sm font-medium px-3 py-1 rounded-full">
                        Puzzle {{ $index + 1 }} dari {{ $questions->count() }}
                    </span>
                    <span class="bg-purple-100 text-purple-800 text-sm font-medium px-3 py-1 rounded-full">
                        {{ ucfirst($question->difficulty) }}
                    </span>
                </div>

                <h3 class="text-xl font-semibold text-gray-900 mb-6 text-center">{{ $question->question_text }}</h3>

                <!-- Word Scramble Area -->
                <div class="word-scramble-container text-center mb-6">
                    <div
                        class="bg-gradient-to-br from-green-100 to-emerald-100 border-2 border-green-300 rounded-2xl p-8 shadow-lg">
                        <div class="text-6xl mb-4">🔀</div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Susun huruf menjadi kata yang benar!</h4>

                        <!-- Scrambled Letters -->
                        <div class="scrambled-letters mb-6">
                            <div class="flex justify-center space-x-2 mb-4">
                                @if ($question->question_type === 'PG')
                                    @php
                                        $correctAnswer = $question->answer;
                                        $scrambledLetters = str_split($correctAnswer);
                                        shuffle($scrambledLetters);
                                    @endphp
                                    @foreach ($scrambledLetters as $letter)
                                        <div class="letter-tile bg-white border-2 border-green-300 rounded-lg w-12 h-12 flex items-center justify-center text-xl font-bold text-green-700 shadow-md cursor-move"
                                            draggable="true" data-letter="{{ $letter }}">
                                            {{ $letter }}
                                        </div>
                                    @endforeach
                                @elseif($question->question_type === 'benar-salah')
                                    <div class="text-lg text-gray-600">Pertanyaan Benar/Salah tidak memerlukan susun
                                        huruf</div>
                                @else
                                    <div class="text-lg text-gray-600">Pertanyaan Isian tidak memerlukan susun huruf
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Answer Area -->
                        <div class="answer-area mb-6">
                            @if ($question->question_type === 'PG')
                                <div class="flex justify-center space-x-2 mb-4">
                                    @for ($i = 0; $i < strlen($question->answer); $i++)
                                        <div class="answer-slot bg-white border-2 border-dashed border-green-300 rounded-lg w-12 h-12 flex items-center justify-center text-xl font-bold text-gray-400"
                                            data-slot="{{ $i }}">
                                            ?
                                        </div>
                                    @endfor
                                </div>
                                <div class="text-sm text-gray-600">Drag & drop huruf ke slot yang sesuai</div>
                            @endif
                        </div>

                        <!-- Word Scramble Instructions -->
                        <div class="mt-6 text-center">
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                <h5 class="text-md font-semibold text-green-900 mb-2">🎯 Cara Bermain Word Scramble:
                                </h5>
                                <p class="text-green-800 text-sm">
                                    1. <strong>Drag & drop</strong> huruf dari area acak ke slot jawaban<br>
                                    2. <strong>Susun huruf</strong> menjadi kata yang benar<br>
                                    3. <strong>Klik slot</strong> untuk return huruf jika salah<br>
                                    4. <strong>Submit</strong> setelah kata tersusun dengan benar!
                                </p>
                            </div>
                        </div>

                        <!-- Time Limit Warning -->
                        <div class="time-limit-warning bg-red-50 border border-red-200 rounded-lg p-3 mt-4">
                            <div class="flex items-center justify-center">
                                <i class="fas fa-clock text-red-600 mr-2"></i>
                                <span class="text-red-800 font-semibold">
                                    Waktu tersisa: <span id="time-limit-{{ $index }}"
                                        class="text-xl">02:00</span>
                                </span>
                            </div>
                        </div>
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
                        class="next-question bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition duration-300">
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
        <div class="text-2xl font-bold text-green-600" id="timer">00:00</div>
        <div class="text-sm text-gray-500">Waktu</div>
    </div>
</div>

<script>
    // Word Scramble specific logic
    document.addEventListener('DOMContentLoaded', function() {
        const letterTiles = document.querySelectorAll('.letter-tile');
        const answerSlots = document.querySelectorAll('.answer-slot');
        let draggedTile = null;

        // Time limit countdown for word scramble
        const questionContainers = document.querySelectorAll('.question-container');
        questionContainers.forEach((container, questionIndex) => {
            let timeLeft = 120; // 2 minutes in seconds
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
        });

        // Drag and drop functionality
        letterTiles.forEach(tile => {
            tile.addEventListener('dragstart', function(e) {
                draggedTile = this;
                this.style.opacity = '0.5';
            });

            tile.addEventListener('dragend', function(e) {
                this.style.opacity = '1';
            });
        });

        answerSlots.forEach(slot => {
            slot.addEventListener('dragover', function(e) {
                e.preventDefault();
            });

            slot.addEventListener('drop', function(e) {
                e.preventDefault();
                if (draggedTile) {
                    const letter = draggedTile.dataset.letter;
                    this.textContent = letter;
                    this.classList.remove('border-dashed', 'text-gray-400');
                    this.classList.add('border-solid', 'text-green-700', 'bg-green-50');

                    // Remove the dragged tile
                    draggedTile.remove();
                    draggedTile = null;

                    // Update arranged word
                    updateArrangedWord();
                }
            });

            slot.addEventListener('click', function() {
                if (this.textContent !== '?') {
                    // Return letter to scrambled area
                    const letter = this.textContent;
                    this.textContent = '?';
                    this.classList.remove('border-solid', 'text-green-700', 'bg-green-50');
                    this.classList.add('border-dashed', 'text-gray-400');

                    // Create new tile
                    const newTile = document.createElement('div');
                    newTile.className =
                        'letter-tile bg-white border-2 border-green-300 rounded-lg w-12 h-12 flex items-center justify-center text-xl font-bold text-green-700 shadow-md cursor-move';
                    newTile.draggable = true;
                    newTile.dataset.letter = letter;
                    newTile.textContent = letter;

                    // Add drag events to new tile
                    newTile.addEventListener('dragstart', function(e) {
                        draggedTile = this;
                        this.style.opacity = '0.5';
                    });
                    newTile.addEventListener('dragend', function(e) {
                        this.style.opacity = '1';
                    });

                    document.querySelector('.scrambled-letters .flex').appendChild(newTile);
                }
            });
        });

        // Function to update arranged word
        function updateArrangedWord() {
            const slots = document.querySelectorAll('.answer-slot');
            let arrangedWord = '';

            slots.forEach(slot => {
                if (slot.textContent !== '?') {
                    arrangedWord += slot.textContent;
                }
            });

            document.getElementById('arranged-word').value = arrangedWord;
        }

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
    .letter-tile:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .answer-slot:hover {
        background-color: #f0fdf4;
        border-color: #22c55e;
    }
</style>

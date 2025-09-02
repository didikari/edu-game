<!-- Default Game View (Fallback) -->
<form id="game-form" action="{{ route('student.submit-game', $game) }}" method="POST">
    @csrf
    <input type="hidden" name="time_spent" id="time-spent" value="0">

    @foreach ($questions as $index => $question)
        <div class="question-container bg-white rounded-2xl shadow-xl p-8 mb-6" data-question="{{ $index + 1 }}"
            style="display: {{ $index === 0 ? 'block' : 'none' }}">

            <div class="mb-6">
                <div class="flex items-center justify-between mb-4">
                    <span class="bg-gray-100 text-gray-800 text-sm font-medium px-3 py-1 rounded-full">
                        Soal {{ $index + 1 }} dari {{ $questions->count() }}
                    </span>
                    <span class="bg-purple-100 text-purple-800 text-sm font-medium px-3 py-1 rounded-full">
                        {{ ucfirst($question->difficulty) }}
                    </span>
                </div>

                <h3 class="text-xl font-semibold text-gray-900 mb-4">{{ $question->question_text }}</h3>

                <div class="space-y-4">
                    @if ($question->question_type === 'PG')
                        @foreach ($question->options as $option)
                            <label
                                class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition duration-200">
                                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option }}"
                                    class="mr-3 text-gray-600 focus:ring-gray-500">
                                <span class="text-gray-900">{{ $option }}</span>
                            </label>
                        @endforeach
                    @elseif($question->question_type === 'benar-salah')
                        <label
                            class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition duration-200">
                            <input type="radio" name="answers[{{ $question->id }}]" value="Benar"
                                class="mr-3 text-gray-600 focus:ring-gray-500">
                            <span class="text-gray-900">Benar</span>
                        </label>
                        <label
                            class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition duration-200">
                            <input type="radio" name="answers[{{ $question->id }}]" value="Salah"
                                class="mr-3 text-gray-600 focus:ring-gray-500">
                            <span class="text-gray-900">Salah</span>
                        </label>
                    @else
                        <input type="text" name="answers[{{ $question->id }}]"
                            placeholder="Masukkan jawaban Anda..."
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-500 focus:border-transparent">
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
                        class="next-question bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition duration-300">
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
        <div class="text-2xl font-bold text-gray-600" id="timer">00:00</div>
        <div class="text-sm text-gray-500">Waktu</div>
    </div>
</div>

<script>
    // Default game navigation logic
    document.addEventListener('DOMContentLoaded', function() {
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

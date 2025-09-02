@extends('layouts.app')

@section('title', 'Edit Soal - Guru Dashboard')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50 py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Soal</h1>
                        <p class="text-gray-600">Edit soal: {{ Str::limit($question->question_text, 50) }}</p>
                    </div>

                    <a href="{{ route('guru.questions.index') }}"
                        class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-300">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                </div>
            </div>

            <!-- Edit Question Form -->
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <form action="{{ route('guru.questions.update', $question) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="material_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Materi <span class="text-red-500">*</span>
                            </label>
                            <select id="material_id" name="material_id" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('material_id') border-red-500 @enderror">
                                <option value="">Pilih materi...</option>
                                @foreach ($materials as $material)
                                    <option value="{{ $material->id }}"
                                        {{ old('material_id', $question->material_id) == $material->id ? 'selected' : '' }}>
                                        {{ $material->title }} - {{ $material->subject }}
                                    </option>
                                @endforeach
                            </select>
                            @error('material_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="classroom_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Kelas <span class="text-red-500">*</span>
                            </label>
                            <select id="classroom_id" name="classroom_id" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('classroom_id') border-red-500 @enderror">
                                <option value="">Pilih kelas...</option>
                                @foreach ($classrooms as $classroom)
                                    <option value="{{ $classroom->id }}"
                                        {{ old('classroom_id', $question->classroom_id) == $classroom->id ? 'selected' : '' }}>
                                        {{ $classroom->name }} - {{ $classroom->school_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('classroom_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="question_text" class="block text-sm font-medium text-gray-700 mb-2">
                            Pertanyaan <span class="text-red-500">*</span>
                        </label>
                        <textarea id="question_text" name="question_text" rows="4" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('question_text') border-red-500 @enderror"
                            placeholder="Masukkan pertanyaan">{{ old('question_text', $question->question_text) }}</textarea>
                        @error('question_text')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="question_type" class="block text-sm font-medium text-gray-700 mb-2">
                                Jenis Soal <span class="text-red-500">*</span>
                            </label>
                            <select id="question_type" name="question_type" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('question_type') border-red-500 @enderror">
                                <option value="">Pilih jenis soal...</option>
                                <option value="PG"
                                    {{ old('question_type', $question->question_type) == 'PG' ? 'selected' : '' }}>Pilihan
                                    Ganda</option>
                                <option value="benar-salah"
                                    {{ old('question_type', $question->question_type) == 'benar-salah' ? 'selected' : '' }}>
                                    Benar/Salah</option>
                                <option value="isian"
                                    {{ old('question_type', $question->question_type) == 'isian' ? 'selected' : '' }}>Isian
                                </option>
                            </select>
                            @error('question_type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="difficulty" class="block text-sm font-medium text-gray-700 mb-2">
                                Tingkat Kesulitan <span class="text-red-500">*</span>
                            </label>
                            <select id="difficulty" name="difficulty" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('difficulty') border-red-500 @enderror">
                                <option value="">Pilih tingkat kesulitan...</option>
                                <option value="easy"
                                    {{ old('difficulty', $question->difficulty) == 'easy' ? 'selected' : '' }}>Mudah
                                </option>
                                <option value="medium"
                                    {{ old('difficulty', $question->difficulty) == 'medium' ? 'selected' : '' }}>Sedang
                                </option>
                                <option value="hard"
                                    {{ old('difficulty', $question->difficulty) == 'hard' ? 'selected' : '' }}>Sulit
                                </option>
                            </select>
                            @error('difficulty')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Options for Multiple Choice -->
                    <div id="options-container" class="{{ $question->question_type === 'PG' ? '' : 'hidden' }}">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Pilihan Jawaban <span class="text-red-500">*</span>
                        </label>
                        <div class="space-y-3">
                            @php
                                $options = $question->options ?? ['', '', '', ''];
                            @endphp
                            <div class="flex items-center space-x-3">
                                <input type="text" name="options[]"
                                    class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    placeholder="Pilihan A" value="{{ $options[0] ?? '' }}">
                            </div>
                            <div class="flex items-center space-x-3">
                                <input type="text" name="options[]"
                                    class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    placeholder="Pilihan B" value="{{ $options[1] ?? '' }}">
                            </div>
                            <div class="flex items-center space-x-3">
                                <input type="text" name="options[]"
                                    class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    placeholder="Pilihan C" value="{{ $options[2] ?? '' }}">
                            </div>
                            <div class="flex items-center space-x-3">
                                <input type="text" name="options[]"
                                    class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    placeholder="Pilihan D" value="{{ $options[3] ?? '' }}">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="answer" class="block text-sm font-medium text-gray-700 mb-2">
                            Jawaban Benar <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="answer" name="answer" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('answer') border-red-500 @enderror"
                            placeholder="Masukkan jawaban yang benar" value="{{ old('answer', $question->answer) }}">
                        <p class="mt-1 text-sm text-gray-500">
                            <i class="fas fa-info-circle mr-1"></i>
                            Untuk pilihan ganda, masukkan salah satu pilihan. Untuk benar/salah, masukkan "Benar" atau
                            "Salah".
                        </p>
                        @error('answer')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end space-x-4">
                        <a href="{{ route('guru.questions.index') }}"
                            class="bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-gray-700 transition duration-300">
                            Batal
                        </a>
                        <button type="submit"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                            <i class="fas fa-save mr-2"></i>Update Soal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.getElementById('question_type').addEventListener('change', function() {
                const optionsContainer = document.getElementById('options-container');
                if (this.value === 'PG') {
                    optionsContainer.classList.remove('hidden');
                } else {
                    optionsContainer.classList.add('hidden');
                }
            });
        </script>
    @endpush
@endsection

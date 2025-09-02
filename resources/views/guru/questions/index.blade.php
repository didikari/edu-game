@extends('layouts.app')

@section('title', 'Manajemen Soal - Guru Dashboard')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">Manajemen Soal</h1>
                        <p class="text-gray-600">Kelola soal untuk game pembelajaran</p>
                    </div>

                    <div class="mt-4 md:mt-0">
                        <a href="{{ route('guru.questions.create') }}"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                            <i class="fas fa-plus mr-2"></i>Tambah Soal
                        </a>
                    </div>
                </div>
            </div>

            <!-- Questions Table -->
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Soal</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Materi</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Kelas</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Jenis</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Kesulitan</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Tanggal Dibuat</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($questions as $question)
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="py-4 px-4">
                                        <div class="flex items-center">
                                            <div
                                                class="bg-green-100 w-10 h-10 rounded-full flex items-center justify-center">
                                                <i class="fas fa-question-circle text-green-600"></i>
                                            </div>
                                            <div class="ml-3">
                                                <div class="font-semibold text-gray-900">
                                                    {{ Str::limit($question->question_text, 60) }}</div>
                                                <div class="text-sm text-gray-500">Jawaban: {{ $question->answer }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="text-gray-900">{{ $question->material->title }}</div>
                                        <div class="text-sm text-gray-500">{{ $question->material->subject }}</div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="text-gray-900">{{ $question->classroom->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $question->classroom->school_name }}</div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span
                                            class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                    @if ($question->question_type === 'PG') bg-blue-100 text-blue-800
                                    @elseif($question->question_type === 'benar-salah') bg-green-100 text-green-800
                                    @else bg-purple-100 text-purple-800 @endif">
                                            @if ($question->question_type === 'PG')
                                                Pilihan Ganda
                                            @elseif($question->question_type === 'benar-salah')
                                                Benar/Salah
                                            @else
                                                Isian
                                            @endif
                                        </span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span
                                            class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                    @if ($question->difficulty === 'easy') bg-green-100 text-green-800
                                    @elseif($question->difficulty === 'medium') bg-yellow-100 text-yellow-800
                                    @else bg-red-100 text-red-800 @endif">
                                            @if ($question->difficulty === 'easy')
                                                Mudah
                                            @elseif($question->difficulty === 'medium')
                                                Sedang
                                            @else
                                                Sulit
                                            @endif
                                        </span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="text-gray-600">{{ $question->created_at->format('d/m/Y H:i') }}</div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('guru.questions.edit', $question) }}"
                                                class="bg-blue-100 text-blue-600 px-3 py-1 rounded-lg text-sm hover:bg-blue-200 transition duration-300">
                                                <i class="fas fa-edit mr-1"></i>Edit
                                            </a>
                                            <form method="POST" action="{{ route('guru.questions.delete', $question) }}"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="bg-red-100 text-red-600 px-3 py-1 rounded-lg text-sm hover:bg-red-200 transition duration-300"
                                                    onclick="return confirm('Yakin ingin menghapus soal ini?')">
                                                    <i class="fas fa-trash mr-1"></i>Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($questions->hasPages())
                    <div class="mt-6">
                        {{ $questions->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

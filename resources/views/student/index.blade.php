@extends('layouts.app')

@section('title', 'Pilih Kelas - Edu-Game')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                    Selamat Datang di Edu-Game!
                </h1>
                <p class="text-xl text-gray-600 mb-8">
                    Pilih kelas Anda dan mulailah petualangan belajar yang menyenangkan
                </p>
                <div class="bg-blue-100 border border-blue-200 rounded-lg p-4 max-w-2xl mx-auto">
                    <p class="text-blue-800">
                        <i class="fas fa-info-circle mr-2"></i>
                        <strong>Catatan:</strong> Anda tidak perlu membuat akun. Cukup masukkan nama, sekolah, dan pilih
                        kelas untuk mulai bermain.
                    </p>
                </div>
            </div>

            <!-- Classroom Selection Form -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">
                    Pilih Kelas Anda
                </h2>

                <form action="{{ route('student.select-classroom') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="name" name="name" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror"
                                placeholder="Masukkan nama lengkap Anda" value="{{ old('name') }}">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="school_name" class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Sekolah <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="school_name" name="school_name" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('school_name') border-red-500 @enderror"
                                placeholder="Masukkan nama sekolah Anda" value="{{ old('school_name') }}">
                            @error('school_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="classroom_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Pilih Kelas <span class="text-red-500">*</span>
                        </label>
                        <select id="classroom_id" name="classroom_id" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('classroom_id') border-red-500 @enderror">
                            <option value="">Pilih kelas...</option>
                            @foreach ($classrooms as $classroom)
                                <option value="{{ $classroom->id }}"
                                    {{ old('classroom_id') == $classroom->id ? 'selected' : '' }}>
                                    {{ $classroom->name }} - {{ $classroom->school_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('classroom_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="text-center">
                        <button type="submit"
                            class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-4 rounded-lg font-semibold text-lg hover:from-blue-700 hover:to-purple-700 transform hover:scale-105 transition duration-300 shadow-lg">
                            <i class="fas fa-play mr-2"></i>Mulai Bermain
                        </button>
                    </div>
                </form>
            </div>

            <!-- Classroom List -->
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-6 text-center">
                    Daftar Kelas Tersedia
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($classrooms as $classroom)
                        <div
                            class="bg-gradient-to-br from-blue-50 to-purple-50 border border-blue-200 rounded-xl p-6 hover:shadow-lg transition duration-300">
                            <div class="text-center">
                                <div
                                    class="bg-blue-600 text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-graduation-cap text-2xl"></i>
                                </div>
                                <h4 class="text-xl font-semibold text-gray-900 mb-2">{{ $classroom->name }}</h4>
                                <p class="text-gray-600 mb-2">{{ $classroom->school_name }}</p>
                                <span
                                    class="inline-block bg-blue-100 text-blue-800 text-sm font-medium px-3 py-1 rounded-full">
                                    {{ $classroom->level }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Features -->
            <div class="mt-12 text-center">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">
                    Mengapa Memilih Edu-Game?
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-mobile-alt text-2xl text-green-600"></i>
                        </div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">Akses Mobile</h4>
                        <p class="text-gray-600">Bisa diakses dari smartphone dan tablet</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-trophy text-2xl text-purple-600"></i>
                        </div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">Sistem Poin</h4>
                        <p class="text-gray-600">Dapatkan poin dan ranking</p>
                    </div>

                    <div class="text-center">
                        <div class="bg-orange-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-users text-2xl text-orange-600"></i>
                        </div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">Belajar Bersama</h4>
                        <p class="text-gray-600">Bermain bersama teman sekelas</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

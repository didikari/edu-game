@extends('layouts.app')

@section('title', 'Edit Materi - Guru Dashboard')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Materi</h1>
                    <p class="text-gray-600">Edit materi: {{ $material->title }}</p>
                </div>
                
                <a href="{{ route('guru.materials.index') }}" 
                   class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-300">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
            </div>
        </div>

        <!-- Edit Material Form -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <form action="{{ route('guru.materials.update', $material) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                            Judul Materi <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="title" name="title" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('title') border-red-500 @enderror"
                               placeholder="Masukkan judul materi"
                               value="{{ old('title', $material->title) }}">
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">
                            Mata Pelajaran <span class="text-red-500">*</span>
                        </label>
                        <select id="subject" name="subject" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('subject') border-red-500 @enderror">
                            <option value="">Pilih mata pelajaran...</option>
                            <option value="Matematika" {{ old('subject', $material->subject) == 'Matematika' ? 'selected' : '' }}>Matematika</option>
                            <option value="Bahasa Indonesia" {{ old('subject', $material->subject) == 'Bahasa Indonesia' ? 'selected' : '' }}>Bahasa Indonesia</option>
                            <option value="IPA" {{ old('subject', $material->subject) == 'IPA' ? 'selected' : '' }}>IPA</option>
                            <option value="IPS" {{ old('subject', $material->subject) == 'IPS' ? 'selected' : '' }}>IPS</option>
                            <option value="PPKN" {{ old('subject', $material->subject) == 'PPKN' ? 'selected' : '' }}>PPKN</option>
                            <option value="Seni Budaya" {{ old('subject', $material->subject) == 'Seni Budaya' ? 'selected' : '' }}>Seni Budaya</option>
                            <option value="PJOK" {{ old('subject', $material->subject) == 'PJOK' ? 'selected' : '' }}>PJOK</option>
                        </select>
                        @error('subject')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Deskripsi <span class="text-red-500">*</span>
                    </label>
                    <textarea id="description" name="description" rows="4" required
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('description') border-red-500 @enderror"
                              placeholder="Jelaskan isi materi pembelajaran">{{ old('description', $material->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="classroom_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Kelas <span class="text-red-500">*</span>
                        </label>
                        <select id="classroom_id" name="classroom_id" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('classroom_id') border-red-500 @enderror">
                            <option value="">Pilih kelas...</option>
                            @foreach($classrooms as $classroom)
                                <option value="{{ $classroom->id }}" {{ old('classroom_id', $material->classroom_id) == $classroom->id ? 'selected' : '' }}>
                                    {{ $classroom->name }} - {{ $classroom->school_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('classroom_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="content_type" class="block text-sm font-medium text-gray-700 mb-2">
                            Jenis Konten <span class="text-red-500">*</span>
                        </label>
                        <select id="content_type" name="content_type" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('content_type') border-red-500 @enderror">
                            <option value="">Pilih jenis konten...</option>
                            <option value="teks" {{ old('content_type', $material->content_type) == 'teks' ? 'selected' : '' }}>Teks</option>
                            <option value="gambar" {{ old('content_type', $material->content_type) == 'gambar' ? 'selected' : '' }}>Gambar</option>
                            <option value="video" {{ old('content_type', $material->content_type) == 'video' ? 'selected' : '' }}>Video</option>
                            <option value="pdf" {{ old('content_type', $material->content_type) == 'pdf' ? 'selected' : '' }}>PDF</option>
                        </select>
                        @error('content_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div>
                    <label for="content_url" class="block text-sm font-medium text-gray-700 mb-2">
                        URL Konten <span class="text-red-500">*</span>
                    </label>
                    <input type="url" id="content_url" name="content_url" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('content_url') border-red-500 @enderror"
                           placeholder="Masukkan URL konten (Google Drive, YouTube, dll)"
                           value="{{ old('content_url', $material->content_url) }}">
                    <p class="mt-1 text-sm text-gray-500">
                        <i class="fas fa-info-circle mr-1"></i>
                        Untuk teks, masukkan URL dokumen. Untuk gambar/video, masukkan URL media.
                    </p>
                    @error('content_url')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="flex justify-end space-x-4">
                    <a href="{{ route('guru.materials.index') }}" 
                       class="bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-gray-700 transition duration-300">
                        Batal
                    </a>
                    <button type="submit" 
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                        <i class="fas fa-save mr-2"></i>Update Materi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

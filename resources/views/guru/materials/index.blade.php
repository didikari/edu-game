@extends('layouts.app')

@section('title', 'Manajemen Materi - Guru Dashboard')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">Manajemen Materi</h1>
                        <p class="text-gray-600">Kelola materi pembelajaran untuk siswa</p>
                    </div>

                    <div class="mt-4 md:mt-0">
                        <a href="{{ route('guru.materials.create') }}"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                            <i class="fas fa-plus mr-2"></i>Tambah Materi
                        </a>
                    </div>
                </div>
            </div>

            <!-- Materials Table -->
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Judul</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Mata Pelajaran</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Kelas</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Jenis Konten</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Tanggal Dibuat</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($materials as $material)
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="py-4 px-4">
                                        <div class="flex items-center">
                                            <div
                                                class="bg-blue-100 w-10 h-10 rounded-full flex items-center justify-center">
                                                <i class="fas fa-book text-blue-600"></i>
                                            </div>
                                            <div class="ml-3">
                                                <div class="font-semibold text-gray-900">{{ $material->title }}</div>
                                                <div class="text-sm text-gray-500">
                                                    {{ Str::limit($material->description, 50) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span
                                            class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            {{ $material->subject }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="text-gray-900">{{ $material->classroom->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $material->classroom->school_name }}</div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span
                                            class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                    @if ($material->content_type === 'teks') bg-blue-100 text-blue-800
                                    @elseif($material->content_type === 'gambar') bg-green-100 text-green-800
                                    @elseif($material->content_type === 'video') bg-purple-100 text-purple-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                            {{ ucfirst($material->content_type) }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="text-gray-600">{{ $material->created_at->format('d/m/Y H:i') }}</div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('guru.materials.edit', $material) }}"
                                                class="bg-blue-100 text-blue-600 px-3 py-1 rounded-lg text-sm hover:bg-blue-200 transition duration-300">
                                                <i class="fas fa-edit mr-1"></i>Edit
                                            </a>
                                            <form method="POST" action="{{ route('guru.materials.delete', $material) }}"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="bg-red-100 text-red-600 px-3 py-1 rounded-lg text-sm hover:bg-red-200 transition duration-300"
                                                    onclick="return confirm('Yakin ingin menghapus materi ini?')">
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
                @if ($materials->hasPages())
                    <div class="mt-6">
                        {{ $materials->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Manajemen User - Admin Dashboard')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">Manajemen User</h1>
                        <p class="text-gray-600">Kelola akun guru dan admin</p>
                    </div>

                    <div class="mt-4 md:mt-0">
                        <a href="{{ route('admin.users.create') }}"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                            <i class="fas fa-plus mr-2"></i>Tambah User
                        </a>
                    </div>
                </div>
            </div>

            <!-- Users Table -->
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Nama</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Email</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Role</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Tanggal Dibuat</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="py-4 px-4">
                                        <div class="flex items-center">
                                            <div
                                                class="bg-blue-100 w-10 h-10 rounded-full flex items-center justify-center">
                                                <i class="fas fa-user text-blue-600"></i>
                                            </div>
                                            <div class="ml-3">
                                                <div class="font-semibold text-gray-900">{{ $user->name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="text-gray-900">{{ $user->email }}</div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span
                                            class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                    @if ($user->role === 'admin') bg-red-100 text-red-800
                                    @else bg-blue-100 text-blue-800 @endif">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="text-gray-600">{{ $user->created_at->format('d/m/Y H:i') }}</div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('admin.users.edit', $user) }}"
                                                class="bg-blue-100 text-blue-600 px-3 py-1 rounded-lg text-sm hover:bg-blue-200 transition duration-300">
                                                <i class="fas fa-edit mr-1"></i>Edit
                                            </a>
                                            <form method="POST" action="{{ route('admin.users.delete', $user) }}"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="bg-red-100 text-red-600 px-3 py-1 rounded-lg text-sm hover:bg-red-200 transition duration-300"
                                                    onclick="return confirm('Yakin ingin menghapus user ini?')">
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
                @if ($users->hasPages())
                    <div class="mt-6">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

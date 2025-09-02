@extends('layouts.app')

@section('title', 'Dashboard Admin - Edu-Game')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Dashboard Administrator</h1>
                    <p class="text-gray-600">Selamat datang, {{ Auth::user()->name }}!</p>
                </div>
                
                <div class="mt-4 md:mt-0">
                    <a href="{{ route('admin.users.index') }}" 
                       class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                        <i class="fas fa-users mr-2"></i>Kelola User
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <div class="flex items-center">
                    <div class="bg-blue-100 w-12 h-12 rounded-full flex items-center justify-center">
                        <i class="fas fa-users text-blue-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Users</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['total_users'] }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <div class="flex items-center">
                    <div class="bg-green-100 w-12 h-12 rounded-full flex items-center justify-center">
                        <i class="fas fa-chalkboard-teacher text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Guru</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['total_guru'] }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <div class="flex items-center">
                    <div class="bg-purple-100 w-12 h-12 rounded-full flex items-center justify-center">
                        <i class="fas fa-user-shield text-purple-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Admin</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['total_admin'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Aksi Cepat</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <a href="{{ route('admin.users.create') }}" 
                   class="bg-blue-600 text-white p-6 rounded-xl text-center hover:bg-blue-700 transition duration-300">
                    <div class="bg-white bg-opacity-20 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-user-plus text-white text-2xl"></i>
                    </div>
                    <h3 class="font-semibold text-lg">Tambah User</h3>
                    <p class="text-blue-100 text-sm mt-2">Buat akun baru</p>
                </a>
                
                <a href="{{ route('admin.classrooms.create') }}" 
                   class="bg-green-600 text-white p-6 rounded-xl text-center hover:bg-green-700 transition duration-300">
                    <div class="bg-white bg-opacity-20 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-plus text-white text-2xl"></i>
                    </div>
                    <h3 class="font-semibold text-lg">Tambah Kelas</h3>
                    <p class="text-green-100 text-sm mt-2">Buat kelas baru</p>
                </a>
                
                <a href="{{ route('admin.users.index') }}" 
                   class="bg-purple-600 text-white p-6 rounded-xl text-center hover:bg-purple-700 transition duration-300">
                    <div class="bg-white bg-opacity-20 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-user-edit text-white text-2xl"></i>
                    </div>
                    <h3 class="font-semibold text-lg">Kelola User</h3>
                    <p class="text-purple-100 text-sm mt-2">Edit dan hapus user</p>
                </a>
                
                <a href="{{ route('admin.classrooms.index') }}" 
                   class="bg-orange-600 text-white p-6 rounded-xl text-center hover:bg-orange-700 transition duration-300">
                    <div class="bg-white bg-opacity-20 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-school text-white text-2xl"></i>
                    </div>
                    <h3 class="font-semibold text-lg">Kelola Kelas</h3>
                    <p class="text-orange-100 text-sm mt-2">Edit dan hapus kelas</p>
                </a>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Aktivitas Terbaru</h2>
            
            <div class="space-y-4">
                <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                    <div class="bg-blue-100 w-10 h-10 rounded-full flex items-center justify-center">
                        <i class="fas fa-user-plus text-blue-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="font-semibold text-gray-900">User baru ditambahkan</p>
                        <p class="text-sm text-gray-600">2 jam yang lalu</p>
                    </div>
                </div>
                
                <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                    <div class="bg-green-100 w-10 h-10 rounded-full flex items-center justify-center">
                        <i class="fas fa-plus text-green-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="font-semibold text-gray-900">Kelas baru dibuat</p>
                        <p class="text-sm text-gray-600">5 jam yang lalu</p>
                    </div>
                </div>
                
                <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                    <div class="bg-purple-100 w-10 h-10 rounded-full flex items-center justify-center">
                        <i class="fas fa-edit text-purple-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="font-semibold text-gray-900">User diperbarui</p>
                        <p class="text-sm text-gray-600">1 hari yang lalu</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Info -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Informasi Sistem</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">Versi Aplikasi</h3>
                    <p class="text-gray-600">v1.0.0</p>
                </div>
                
                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">Framework</h3>
                    <p class="text-gray-600">Laravel 11.x</p>
                </div>
                
                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">Database</h3>
                    <p class="text-gray-600">MySQL</p>
                </div>
                
                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">Last Updated</h3>
                    <p class="text-gray-600">{{ now()->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

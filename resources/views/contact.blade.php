@extends('layouts.app')

@section('title', 'Kontak - Edu-Game')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Hero Section -->
            <div class="text-center mb-16">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                    Hubungi Kami
                </h1>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Ada pertanyaan atau saran? Kami siap membantu Anda
                </p>
            </div>

            <!-- Contact Information -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
                <!-- Contact Form -->
                <div class="bg-white rounded-2xl shadow-xl p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Kirim Pesan</h2>

                    <form class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Depan <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="first_name" name="first_name" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    placeholder="Masukkan nama depan">
                            </div>

                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Belakang
                                </label>
                                <input type="text" id="last_name" name="last_name"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    placeholder="Masukkan nama belakang">
                            </div>
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                Email <span class="text-red-500">*</span>
                            </label>
                            <input type="email" id="email" name="email" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Masukkan email">
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">
                                Subjek <span class="text-red-500">*</span>
                            </label>
                            <select id="subject" name="subject" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Pilih subjek</option>
                                <option value="general">Pertanyaan Umum</option>
                                <option value="technical">Dukungan Teknis</option>
                                <option value="feature">Saran Fitur</option>
                                <option value="bug">Laporan Bug</option>
                                <option value="partnership">Kerjasama</option>
                            </select>
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                                Pesan <span class="text-red-500">*</span>
                            </label>
                            <textarea id="message" name="message" rows="5" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Tulis pesan Anda di sini..."></textarea>
                        </div>

                        <button type="submit"
                            class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 px-6 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition duration-300">
                            <i class="fas fa-paper-plane mr-2"></i>Kirim Pesan
                        </button>
                    </form>
                </div>

                <!-- Contact Info -->
                <div class="space-y-8">
                    <div class="bg-white rounded-2xl shadow-xl p-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">Informasi Kontak</h3>

                        <div class="space-y-4">
                            <div class="flex items-start space-x-3">
                                <div
                                    class="bg-blue-100 w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-envelope text-blue-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Email</h4>
                                    <p class="text-gray-600">info@didikari.my.id</p>
                                    <p class="text-gray-600">support@didikari.my.id</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <div
                                    class="bg-green-100 w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-phone text-green-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Telepon</h4>
                                    <p class="text-gray-600">+62 852 151 77089</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <div
                                    class="bg-purple-100 w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-map-marker-alt text-purple-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Alamat</h4>
                                    <p class="text-gray-600">
                                        Ds. Bilo RT 024 RW 004<br>
                                        Bojonegoro, Jawa Timur<br>
                                        Indonesia 12345
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <div
                                    class="bg-orange-100 w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-clock text-orange-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Jam Kerja</h4>
                                    <p class="text-gray-600">Senin - Jumat: 08:00 - 17:00</p>
                                    <p class="text-gray-600">Sabtu: 08:00 - 12:00</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="bg-white rounded-2xl shadow-xl p-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">Ikuti Kami</h3>

                        <div class="grid grid-cols-2 gap-4">
                            <a href="#"
                                class="flex items-center p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition duration-200">
                                <i class="fab fa-facebook text-blue-600 text-xl mr-3"></i>
                                <span class="text-gray-700">Facebook</span>
                            </a>

                            <a href="#"
                                class="flex items-center p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition duration-200">
                                <i class="fab fa-twitter text-blue-400 text-xl mr-3"></i>
                                <span class="text-gray-700">Twitter</span>
                            </a>

                            <a href="#"
                                class="flex items-center p-3 bg-pink-50 rounded-lg hover:bg-pink-100 transition duration-200">
                                <i class="fab fa-instagram text-pink-600 text-xl mr-3"></i>
                                <span class="text-gray-700">Instagram</span>
                            </a>

                            <a href="#"
                                class="flex items-center p-3 bg-red-50 rounded-lg hover:bg-red-100 transition duration-200">
                                <i class="fab fa-youtube text-red-600 text-xl mr-3"></i>
                                <span class="text-gray-700">YouTube</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FAQ Section -->
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">
                    Pertanyaan yang Sering Diajukan
                </h2>

                <div class="space-y-6">
                    <div class="border border-gray-200 rounded-lg">
                        <button class="w-full px-6 py-4 text-left hover:bg-gray-50 focus:outline-none">
                            <div class="flex items-center justify-between">
                                <h3 class="font-semibold text-gray-900">Bagaimana cara menggunakan Edu-Game?</h3>
                                <i class="fas fa-chevron-down text-gray-500"></i>
                            </div>
                        </button>
                        <div class="px-6 pb-4">
                            <p class="text-gray-600">
                                Edu-Game sangat mudah digunakan. Siswa cukup memilih kelas, memasukkan nama dan sekolah,
                                kemudian dapat langsung memainkan game yang tersedia.
                            </p>
                        </div>
                    </div>

                    <div class="border border-gray-200 rounded-lg">
                        <button class="w-full px-6 py-4 text-left hover:bg-gray-50 focus:outline-none">
                            <div class="flex items-center justify-between">
                                <h3 class="font-semibold text-gray-900">Apakah ada biaya untuk menggunakan Edu-Game?</h3>
                                <i class="fas fa-chevron-down text-gray-500"></i>
                            </div>
                        </button>
                        <div class="px-6 pb-4">
                            <p class="text-gray-600">
                                Saat ini Edu-Game tersedia secara gratis untuk semua pengguna.
                                Kami berkomitmen untuk memberikan akses pendidikan yang terjangkau.
                            </p>
                        </div>
                    </div>

                    <div class="border border-gray-200 rounded-lg">
                        <button class="w-full px-6 py-4 text-left hover:bg-gray-50 focus:outline-none">
                            <div class="flex items-center justify-between">
                                <h3 class="font-semibold text-gray-900">Bagaimana cara guru membuat game?</h3>
                                <i class="fas fa-chevron-down text-gray-500"></i>
                            </div>
                        </button>
                        <div class="px-6 pb-4">
                            <p class="text-gray-600">
                                Guru dapat login ke sistem, membuat materi dan soal, kemudian mengemasnya menjadi game
                                yang dapat dimainkan oleh siswa.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

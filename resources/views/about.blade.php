@extends('layouts.app')

@section('title', 'Tentang Kami - Edu-Game')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Hero Section -->
            <div class="text-center mb-16">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                    Tentang Edu-Game
                </h1>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Platform pembelajaran interaktif berbasis gamifikasi yang dirancang khusus untuk siswa sekolah dasar
                </p>
            </div>

            <!-- Mission & Vision -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
                <div class="bg-white rounded-2xl shadow-xl p-8">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-bullseye text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4 text-center">Misi Kami</h3>
                    <p class="text-gray-600 text-center">
                        Menyediakan platform pembelajaran yang menyenangkan dan efektif untuk meningkatkan minat belajar
                        siswa sekolah dasar melalui pendekatan gamifikasi.
                    </p>
                </div>

                <div class="bg-white rounded-2xl shadow-xl p-8">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-eye text-2xl text-purple-600"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4 text-center">Visi Kami</h3>
                    <p class="text-gray-600 text-center">
                        Menjadi platform pembelajaran terdepan yang mengubah cara belajar tradisional menjadi pengalaman
                        yang interaktif dan menyenangkan.
                    </p>
                </div>
            </div>

            <!-- Why Choose Us -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">
                    Mengapa Memilih Edu-Game?
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-mobile-alt text-2xl text-green-600"></i>
                        </div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">Responsive Design</h4>
                        <p class="text-gray-600">
                            Dapat diakses dengan mudah dari berbagai perangkat termasuk smartphone dan tablet
                        </p>
                    </div>

                    <div class="text-center">
                        <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-gamepad text-2xl text-blue-600"></i>
                        </div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">Gamifikasi</h4>
                        <p class="text-gray-600">
                            Sistem poin, ranking, dan reward yang membuat belajar menjadi menyenangkan
                        </p>
                    </div>

                    <div class="text-center">
                        <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-chart-line text-2xl text-purple-600"></i>
                        </div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">Analytics</h4>
                        <p class="text-gray-600">
                            Laporan detail untuk memantau perkembangan belajar siswa
                        </p>
                    </div>
                </div>
            </div>

            <!-- Our Team -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">
                    Tim Kami
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="bg-gray-200 w-24 h-24 rounded-full mx-auto mb-4"></div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">Tim Pengembang</h4>
                        <p class="text-gray-600">
                            Mengembangkan platform dengan teknologi terkini
                        </p>
                    </div>

                    <div class="text-center">
                        <div class="bg-gray-200 w-24 h-24 rounded-full mx-auto mb-4"></div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">Tim Pendidikan</h4>
                        <p class="text-gray-600">
                            Memastikan konten sesuai dengan kurikulum
                        </p>
                    </div>

                    <div class="text-center">
                        <div class="bg-gray-200 w-24 h-24 rounded-full mx-auto mb-4"></div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">Tim Support</h4>
                        <p class="text-gray-600">
                            Memberikan dukungan teknis dan bantuan
                        </p>
                    </div>
                </div>
            </div>

            <!-- Technology Stack -->
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">
                    Teknologi yang Digunakan
                </h2>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div class="text-center p-4">
                        <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fab fa-laravel text-2xl text-blue-600"></i>
                        </div>
                        <h4 class="font-semibold text-gray-900">Laravel</h4>
                    </div>

                    <div class="text-center p-4">
                        <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fab fa-js text-2xl text-green-600"></i>
                        </div>
                        <h4 class="font-semibold text-gray-900">JavaScript</h4>
                    </div>

                    <div class="text-center p-4">
                        <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fab fa-css3-alt text-2xl text-blue-600"></i>
                        </div>
                        <h4 class="font-semibold text-gray-900">Tailwind CSS</h4>
                    </div>

                    <div class="text-center p-4">
                        <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-database text-2xl text-purple-600"></i>
                        </div>
                        <h4 class="font-semibold text-gray-900">MySQL</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

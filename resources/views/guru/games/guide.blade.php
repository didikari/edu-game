@extends('layouts.app')

@section('title', 'Panduan Membuat Game - Edu-Game')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">📚 Panduan Membuat Game</h1>
            <p class="text-xl text-gray-600">Pelajari cara membuat game edukasi yang menarik dan efektif untuk pembelajaran
            </p>
        </div>

        <!-- Quick Navigation -->
        <div class="bg-blue-50 rounded-lg p-6 mb-8">
            <h2 class="text-xl font-semibold text-blue-900 mb-4">🚀 Langsung ke Game Type:</h2>
            <div class="flex flex-wrap gap-3">
                <a href="#quiz" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-question-circle mr-2"></i>Quiz Game
                </a>
                <a href="#memory" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                    <i class="fas fa-brain mr-2"></i>Memory Game
                </a>
                <a href="#puzzle"
                    class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition-colors">
                    <i class="fas fa-puzzle-piece mr-2"></i>Puzzle Game
                </a>
                <a href="#dragdrop"
                    class="bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700 transition-colors">
                    <i class="fas fa-mouse-pointer mr-2"></i>Drag & Drop
                </a>
            </div>
        </div>

        <!-- Game Types Section -->
        <div class="space-y-16">
            <!-- Quiz Game -->
            <section id="quiz" class="scroll-mt-20">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-8 text-white">
                        <div class="flex items-center mb-4">
                            <div
                                class="bg-white bg-opacity-20 w-16 h-16 rounded-full flex items-center justify-center mr-6">
                                <i class="fas fa-question-circle text-3xl"></i>
                            </div>
                            <div>
                                <h2 class="text-3xl font-bold">Quiz Game</h2>
                                <p class="text-blue-100 text-lg">Game tanya jawab dengan format pilihan ganda</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-8">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <!-- Left Column -->
                            <div class="space-y-6">
                                <div class="bg-blue-50 p-6 rounded-lg">
                                    <h3 class="text-xl font-semibold text-blue-900 mb-4">🎯 Deskripsi Game</h3>
                                    <p class="text-blue-800 leading-relaxed">
                                        Quiz Game adalah jenis game edukasi yang paling umum dan efektif untuk menguji
                                        pemahaman siswa.
                                        Game ini menampilkan pertanyaan satu per satu dengan pilihan jawaban yang harus
                                        dipilih siswa.
                                    </p>
                                </div>

                                <div class="bg-green-50 p-6 rounded-lg">
                                    <h3 class="text-xl font-semibold text-green-900 mb-4">📋 Langkah Pembuatan</h3>
                                    <ol class="list-decimal list-inside text-green-800 space-y-3">
                                        <li><strong>Persiapan Materi:</strong> Buat materi pembelajaran terlebih dahulu</li>
                                        <li><strong>Buat Soal:</strong> Buat soal-soal berdasarkan materi yang sudah dibuat
                                        </li>
                                        <li><strong>Pilihan Jawaban:</strong> Setiap soal minimal 4 pilihan jawaban (A, B,
                                            C, D)</li>
                                        <li><strong>Jawaban Benar:</strong> Tentukan jawaban yang benar untuk setiap soal
                                        </li>
                                        <li><strong>Konfigurasi Waktu:</strong> Atur waktu pengerjaan per soal (opsional)
                                        </li>
                                        <li><strong>Sistem Skor:</strong> Setel skor untuk setiap jawaban yang benar</li>
                                    </ol>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="space-y-6">
                                <div class="bg-purple-50 p-6 rounded-lg">
                                    <h3 class="text-xl font-semibold text-purple-900 mb-4">⚙️ Konfigurasi</h3>
                                    <div class="space-y-4">
                                        <div>
                                            <h4 class="font-semibold text-purple-800">Jumlah Soal</h4>
                                            <p class="text-purple-700">5-20 soal (sesuai tingkat kesulitan)</p>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-purple-800">Waktu per Soal</h4>
                                            <p class="text-purple-700">30 detik - 2 menit (tergantung kompleksitas)</p>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-purple-800">Skor per Jawaban</h4>
                                            <p class="text-purple-700">10-100 poin (sesuai tingkat kesulitan)</p>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-purple-800">Mode Permainan</h4>
                                            <p class="text-purple-700">Sequential (berurutan) atau Random (acak)</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-yellow-50 p-6 rounded-lg">
                                    <h3 class="text-xl font-semibold text-yellow-900 mb-4">💡 Tips Pembuatan</h3>
                                    <ul class="list-disc list-inside text-yellow-800 space-y-2">
                                        <li>Gunakan bahasa yang mudah dipahami siswa SD</li>
                                        <li>Buat pilihan jawaban yang masuk akal dan tidak terlalu mudah ditebak</li>
                                        <li>Variasi tingkat kesulitan soal (mudah, sedang, sulit)</li>
                                        <li>Tambahkan gambar atau diagram jika diperlukan</li>
                                        <li>Test game sebelum dipublish ke siswa</li>
                                        <li>Berikan feedback yang konstruktif</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 text-center">
                            <a href="{{ route('guru.games.create') }}"
                                class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                                <i class="fas fa-plus mr-2"></i>Buat Quiz Game
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Memory Game -->
            <section id="memory" class="scroll-mt-20">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="bg-gradient-to-r from-green-600 to-green-700 p-8 text-white">
                        <div class="flex items-center mb-4">
                            <div
                                class="bg-white bg-opacity-20 w-16 h-16 rounded-full flex items-center justify-center mr-6">
                                <i class="fas fa-brain text-3xl"></i>
                            </div>
                            <div>
                                <h2 class="text-3xl font-bold">Memory Game</h2>
                                <p class="text-green-100 text-lg">Game mengingat kartu yang cocok</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-8">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <!-- Left Column -->
                            <div class="space-y-6">
                                <div class="bg-green-50 p-6 rounded-lg">
                                    <h3 class="text-xl font-semibold text-green-900 mb-4">🎯 Deskripsi Game</h3>
                                    <p class="text-green-800 leading-relaxed">
                                        Memory Game melatih kemampuan mengingat dan konsentrasi siswa. Siswa harus menemukan
                                        pasangan kartu yang sama dengan mengingat posisi kartu yang sudah dibuka sebelumnya.
                                    </p>
                                </div>

                                <div class="bg-blue-50 p-6 rounded-lg">
                                    <h3 class="text-xl font-semibold text-blue-900 mb-4">📋 Langkah Pembuatan</h3>
                                    <ol class="list-decimal list-inside text-blue-800 space-y-3">
                                        <li><strong>Siapkan Kartu:</strong> Buat pasangan kartu (minimal 6 pasang)</li>
                                        <li><strong>Konten Kartu:</strong> Setiap kartu berisi gambar, teks, atau angka</li>
                                        <li><strong>Ukuran Grid:</strong> Atur layout (3x4, 4x4, 5x5, 6x6)</li>
                                        <li><strong>Tema Kartu:</strong> Tentukan tema (hewan, buah, angka, huruf, bentuk)
                                        </li>
                                        <li><strong>Waktu:</strong> Setel batas waktu permainan</li>
                                        <li><strong>Sistem Skor:</strong> Atur skor berdasarkan kecepatan dan akurasi</li>
                                    </ol>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="space-y-6">
                                <div class="bg-purple-50 p-6 rounded-lg">
                                    <h3 class="text-xl font-semibold text-purple-900 mb-4">⚙️ Konfigurasi</h3>
                                    <div class="space-y-4">
                                        <div>
                                            <h4 class="font-semibold text-purple-800">Jumlah Pasangan</h4>
                                            <p class="text-purple-700">6-25 pasang (sesuai tingkat kesulitan)</p>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-purple-800">Ukuran Grid</h4>
                                            <p class="text-purple-700">3x4, 4x4, 5x5, 6x6 (sesuai jumlah kartu)</p>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-purple-800">Waktu Permainan</h4>
                                            <p class="text-purple-700">2-10 menit (tergantung kompleksitas)</p>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-purple-800">Mode Permainan</h4>
                                            <p class="text-purple-700">Normal atau Time Attack</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-yellow-50 p-6 rounded-lg">
                                    <h3 class="text-xl font-semibold text-yellow-900 mb-4">💡 Tips Pembuatan</h3>
                                    <ul class="list-disc list-inside text-yellow-800 space-y-2">
                                        <li>Gunakan gambar yang jelas dan menarik untuk siswa SD</li>
                                        <li>Pastikan pasangan kartu mudah dibedakan</li>
                                        <li>Mulai dengan level mudah (6 pasang) untuk pemula</li>
                                        <li>Tambahkan suara untuk feedback yang lebih interaktif</li>
                                        <li>Buat tema yang sesuai dengan materi pelajaran</li>
                                        <li>Test game dengan berbagai ukuran layar</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 text-center">
                            <a href="{{ route('guru.games.create') }}"
                                class="bg-green-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-700 transition-colors">
                                <i class="fas fa-plus mr-2"></i>Buat Memory Game
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Puzzle Game -->
            <section id="puzzle" class="scroll-mt-20">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="bg-gradient-to-r from-purple-600 to-purple-700 p-8 text-white">
                        <div class="flex items-center mb-4">
                            <div
                                class="bg-white bg-opacity-20 w-16 h-16 rounded-full flex items-center justify-center mr-6">
                                <i class="fas fa-puzzle-piece text-3xl"></i>
                            </div>
                            <div>
                                <h2 class="text-3xl font-bold">Puzzle Game</h2>
                                <p class="text-purple-100 text-lg">Game menyusun puzzle gambar</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-8">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <!-- Left Column -->
                            <div class="space-y-6">
                                <div class="bg-purple-50 p-6 rounded-lg">
                                    <h3 class="text-xl font-semibold text-purple-900 mb-4">🎯 Deskripsi Game</h3>
                                    <p class="text-purple-800 leading-relaxed">
                                        Puzzle Game melatih kemampuan visual-spatial dan problem solving siswa. Siswa harus
                                        menyusun potongan gambar menjadi gambar utuh yang benar dengan drag and drop.
                                    </p>
                                </div>

                                <div class="bg-green-50 p-6 rounded-lg">
                                    <h3 class="text-xl font-semibold text-green-900 mb-4">📋 Langkah Pembuatan</h3>
                                    <ol class="list-decimal list-inside text-green-800 space-y-3">
                                        <li><strong>Siapkan Gambar:</strong> Pilih gambar yang akan dijadikan puzzle</li>
                                        <li><strong>Ukuran Puzzle:</strong> Pilih ukuran (3x3, 4x4, 5x5, 6x6)</li>
                                        <li><strong>Upload Gambar:</strong> Upload gambar ke sistem</li>
                                        <li><strong>Tingkat Kesulitan:</strong> Atur berdasarkan ukuran puzzle</li>
                                        <li><strong>Waktu:</strong> Setel batas waktu penyelesaian</li>
                                        <li><strong>Hint:</strong> Tambahkan preview atau hint gambar</li>
                                    </ol>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="space-y-6">
                                <div class="bg-blue-50 p-6 rounded-lg">
                                    <h3 class="text-xl font-semibold text-blue-900 mb-4">⚙️ Konfigurasi</h3>
                                    <div class="space-y-4">
                                        <div>
                                            <h4 class="font-semibold text-blue-800">Ukuran Puzzle</h4>
                                            <p class="text-blue-700">3x3 (9 pieces), 4x4 (16 pieces), 5x5 (25 pieces), 6x6
                                                (36 pieces)</p>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-blue-800">Waktu Penyelesaian</h4>
                                            <p class="text-blue-700">3-15 menit (tergantung ukuran dan kompleksitas)</p>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-blue-800">Mode Kontrol</h4>
                                            <p class="text-blue-700">Drag & Drop atau Click untuk memindahkan</p>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-blue-800">Fitur Hint</h4>
                                            <p class="text-blue-700">Preview gambar, highlight border, atau shadow</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-yellow-50 p-6 rounded-lg">
                                    <h3 class="text-xl font-semibold text-yellow-900 mb-4">💡 Tips Pembuatan</h3>
                                    <ul class="list-disc list-inside text-yellow-800 space-y-2">
                                        <li>Pilih gambar yang memiliki detail yang jelas dan menarik</li>
                                        <li>Mulai dengan ukuran 3x3 untuk siswa pemula</li>
                                        <li>Gunakan gambar yang berkaitan dengan materi pelajaran</li>
                                        <li>Tambahkan preview gambar sebagai panduan</li>
                                        <li>Test puzzle sebelum dipublish ke siswa</li>
                                        <li>Pastikan gambar tidak terlalu kompleks untuk usia SD</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 text-center">
                            <a href="{{ route('guru.games.create') }}"
                                class="bg-purple-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-purple-700 transition-colors">
                                <i class="fas fa-plus mr-2"></i>Buat Puzzle Game
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Drag & Drop Game -->
            <section id="dragdrop" class="scroll-mt-20">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="bg-gradient-to-r from-orange-600 to-orange-700 p-8 text-white">
                        <div class="flex items-center mb-4">
                            <div
                                class="bg-white bg-opacity-20 w-16 h-16 rounded-full flex items-center justify-center mr-6">
                                <i class="fas fa-mouse-pointer text-3xl"></i>
                            </div>
                            <div>
                                <h2 class="text-3xl font-bold">Drag & Drop Game</h2>
                                <p class="text-orange-100 text-lg">Game seret dan lepas objek</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-8">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <!-- Left Column -->
                            <div class="space-y-6">
                                <div class="bg-orange-50 p-6 rounded-lg">
                                    <h3 class="text-xl font-semibold text-orange-900 mb-4">🎯 Deskripsi Game</h3>
                                    <p class="text-orange-800 leading-relaxed">
                                        Drag & Drop Game melatih kemampuan motorik halus dan logika siswa. Siswa harus
                                        mengelompokkan atau menyusun objek sesuai dengan kategori atau urutan yang benar.
                                    </p>
                                </div>

                                <div class="bg-green-50 p-6 rounded-lg">
                                    <h3 class="text-xl font-semibold text-green-900 mb-4">📋 Langkah Pembuatan</h3>
                                    <ol class="list-decimal list-inside text-green-800 space-y-3">
                                        <li><strong>Tema Game:</strong> Tentukan tema (kategorisasi, urutan, matching)</li>
                                        <li><strong>Siapkan Objek:</strong> Buat objek yang akan diseret</li>
                                        <li><strong>Drop Zone:</strong> Buat area tujuan untuk objek</li>
                                        <li><strong>Aturan:</strong> Setel aturan pengelompokan atau penyusunan</li>
                                        <li><strong>Feedback:</strong> Atur feedback untuk jawaban benar/salah</li>
                                        <li><strong>Instruksi:</strong> Tambahkan instruksi yang jelas</li>
                                    </ol>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="space-y-6">
                                <div class="bg-blue-50 p-6 rounded-lg">
                                    <h3 class="text-xl font-semibold text-blue-900 mb-4">⚙️ Konfigurasi</h3>
                                    <div class="space-y-4">
                                        <div>
                                            <h4 class="font-semibold text-blue-800">Jumlah Objek</h4>
                                            <p class="text-blue-700">5-20 objek (sesuai kompleksitas)</p>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-blue-800">Jumlah Kategori</h4>
                                            <p class="text-blue-700">2-6 kategori (sesuai tema)</p>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-blue-800">Waktu Permainan</h4>
                                            <p class="text-blue-700">2-10 menit (tergantung jumlah objek)</p>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-blue-800">Mode Game</h4>
                                            <p class="text-blue-700">Kategorisasi, Urutan, atau Matching</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-yellow-50 p-6 rounded-lg">
                                    <h3 class="text-xl font-semibold text-yellow-900 mb-4">💡 Tips Pembuatan</h3>
                                    <ul class="list-disc list-inside text-yellow-800 space-y-2">
                                        <li>Buat instruksi yang jelas dan mudah dipahami siswa SD</li>
                                        <li>Gunakan warna yang berbeda untuk setiap kategori</li>
                                        <li>Pastikan objek mudah dibedakan dan menarik</li>
                                        <li>Tambahkan visual feedback saat drag (shadow, highlight)</li>
                                        <li>Test game dengan berbagai ukuran layar</li>
                                        <li>Berikan feedback yang positif dan konstruktif</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 text-center">
                            <a href="{{ route('guru.games.create') }}"
                                class="bg-orange-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-orange-700 transition-colors">
                                <i class="fas fa-plus mr-2"></i>Buat Drag & Drop Game
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Best Practices Section -->
        <section class="mt-16 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-lg p-8 text-white">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold mb-4">🌟 Best Practices Membuat Game</h2>
                <p class="text-indigo-100 text-lg">Ikuti panduan ini untuk membuat game yang efektif dan menarik</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white bg-opacity-10 p-6 rounded-lg">
                    <div class="text-3xl mb-4">🎯</div>
                    <h3 class="text-xl font-semibold mb-3">Tujuan Pembelajaran Jelas</h3>
                    <p class="text-indigo-100">Setiap game harus memiliki tujuan pembelajaran yang spesifik dan terukur</p>
                </div>

                <div class="bg-white bg-opacity-10 p-6 rounded-lg">
                    <div class="text-3xl mb-4">📱</div>
                    <h3 class="text-xl font-semibold mb-3">Responsif & User-Friendly</h3>
                    <p class="text-indigo-100">Game harus mudah digunakan di berbagai perangkat dan ukuran layar</p>
                </div>

                <div class="bg-white bg-opacity-10 p-6 rounded-lg">
                    <div class="text-3xl mb-4">🎮</div>
                    <h3 class="text-xl font-semibold mb-3">Gameplay yang Menarik</h3>
                    <p class="text-indigo-100">Buat mekanik game yang menyenangkan dan tidak membosankan</p>
                </div>

                <div class="bg-white bg-opacity-10 p-6 rounded-lg">
                    <div class="text-3xl mb-4">📊</div>
                    <h3 class="text-xl font-semibold mb-3">Feedback yang Jelas</h3>
                    <p class="text-indigo-100">Berikan feedback yang jelas untuk jawaban benar dan salah</p>
                </div>

                <div class="bg-white bg-opacity-10 p-6 rounded-lg">
                    <div class="text-3xl mb-4">🎨</div>
                    <h3 class="text-xl font-semibold mb-3">Visual yang Menarik</h3>
                    <p class="text-indigo-100">Gunakan warna, gambar, dan animasi yang menarik untuk siswa SD</p>
                </div>

                <div class="bg-white bg-opacity-10 p-6 rounded-lg">
                    <div class="text-3xl mb-4">🔄</div>
                    <h3 class="text-xl font-semibold mb-3">Test & Iterasi</h3>
                    <p class="text-indigo-100">Selalu test game sebelum dipublish dan perbaiki berdasarkan feedback</p>
                </div>
            </div>
        </section>

        <!-- Call to Action -->
        <div class="mt-12 text-center">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">🚀 Siap Membuat Game Pertama?</h2>
                <p class="text-gray-600 mb-6">Mulai dengan game sederhana dan tingkatkan kompleksitasnya seiring waktu</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('guru.games.create') }}"
                        class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                        <i class="fas fa-plus mr-2"></i>Buat Game Baru
                    </a>
                    <a href="{{ route('guru.games.index') }}"
                        class="bg-gray-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-gray-700 transition-colors">
                        <i class="fas fa-list mr-2"></i>Lihat Game Saya
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Highlight active section in navigation
        window.addEventListener('scroll', () => {
            const sections = document.querySelectorAll('section[id]');
            const navLinks = document.querySelectorAll('a[href^="#"]');

            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (scrollY >= (sectionTop - 200)) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('bg-blue-700', 'bg-green-700', 'bg-purple-700', 'bg-orange-700');
                if (link.getAttribute('href') === `#${current}`) {
                    const colors = {
                        'quiz': 'bg-blue-700',
                        'memory': 'bg-green-700',
                        'puzzle': 'bg-purple-700',
                        'dragdrop': 'bg-orange-700'
                    };
                    link.classList.add(colors[current]);
                }
            });
        });
    </script>
@endsection

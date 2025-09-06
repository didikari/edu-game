@extends('layouts.app')

@section('title', 'Buat Game Baru - Edu-Game')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">Buat Game Baru</h1>
            <p class="text-lg text-gray-600">Pilih jenis game dan ikuti panduan untuk membuat game edukasi yang menarik</p>
        </div>

        <!-- Game Type Selection -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <!-- Quiz Game -->
            <div class="bg-white rounded-lg shadow-lg p-6 border-2 border-transparent hover:border-blue-500 transition-all duration-300 cursor-pointer"
                onclick="selectGameType('quiz')">
                <div class="text-center">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-question-circle text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Quiz Game</h3>
                    <p class="text-gray-600 text-sm">Game tanya jawab dengan pilihan ganda</p>
                </div>
            </div>

            <!-- Memory Game -->
            <div class="bg-white rounded-lg shadow-lg p-6 border-2 border-transparent hover:border-green-500 transition-all duration-300 cursor-pointer"
                onclick="selectGameType('memory')">
                <div class="text-center">
                    <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-brain text-2xl text-green-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Memory Game</h3>
                    <p class="text-gray-600 text-sm">Game mengingat kartu yang cocok</p>
                </div>
            </div>

            <!-- Puzzle Game -->
            <div class="bg-white rounded-lg shadow-lg p-6 border-2 border-transparent hover:border-purple-500 transition-all duration-300 cursor-pointer"
                onclick="selectGameType('puzzle')">
                <div class="text-center">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-puzzle-piece text-2xl text-purple-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Puzzle Game</h3>
                    <p class="text-gray-600 text-sm">Game menyusun puzzle gambar</p>
                </div>
            </div>

            <!-- Drag & Drop Game -->
            <div class="bg-white rounded-lg shadow-lg p-6 border-2 border-transparent hover:border-orange-500 transition-all duration-300 cursor-pointer"
                onclick="selectGameType('dragdrop')">
                <div class="text-center">
                    <div class="bg-orange-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-mouse-pointer text-2xl text-orange-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Drag & Drop</h3>
                    <p class="text-gray-600 text-sm">Game seret dan lepas objek</p>
                </div>
            </div>
        </div>

        <!-- Game Creation Form -->
        <div id="gameForm" class="hidden">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h2 id="gameTypeTitle" class="text-2xl font-bold text-gray-900 mb-6"></h2>

                <!-- Game Type Guide -->
                <div id="gameGuide" class="mb-8 p-6 bg-gray-50 rounded-lg">
                    <!-- Guide content will be loaded here -->
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('guru.games.store') }}" class="space-y-6">
                    @csrf
                    <input type="hidden" name="game_type" id="gameTypeInput">

                    <!-- Basic Game Info -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Judul Game *</label>
                            <input type="text" name="title" id="title" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label for="classroom_id" class="block text-sm font-medium text-gray-700 mb-2">Kelas *</label>
                            <select name="classroom_id" id="classroom_id" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Pilih Kelas</option>
                                @foreach ($classrooms as $classroom)
                                    <option value="{{ $classroom->id }}">{{ $classroom->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Game</label>
                        <textarea name="description" id="description" rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Jelaskan tentang game ini..."></textarea>
                    </div>

                    <!-- Dynamic Form Fields based on Game Type -->
                    <div id="dynamicFields">
                        <!-- Fields will be loaded here based on game type -->
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end space-x-4">
                        <button type="button" onclick="resetForm()"
                            class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                            Reset
                        </button>
                        <button type="submit"
                            class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                            Buat Game
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Game Type Guides Modal -->
    <div id="guideModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg max-w-4xl w-full max-h-screen overflow-y-auto">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 id="modalTitle" class="text-xl font-bold text-gray-900"></h3>
                        <button onclick="closeGuideModal()" class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                    <div id="modalContent">
                        <!-- Modal content will be loaded here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const gameGuides = {
            quiz: {
                title: "Quiz Game - Panduan Lengkap",
                content: `
            <div class="space-y-6">
                <div class="bg-blue-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-blue-900 mb-2">🎯 Deskripsi Game</h4>
                    <p class="text-blue-800">Game tanya jawab dengan format pilihan ganda. Siswa akan menjawab pertanyaan satu per satu dan mendapatkan skor berdasarkan jawaban yang benar.</p>
                </div>

                <div class="bg-green-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-green-900 mb-2">📋 Langkah Pembuatan</h4>
                    <ol class="list-decimal list-inside text-green-800 space-y-2">
                        <li>Buat materi pembelajaran terlebih dahulu</li>
                        <li>Buat soal-soal berdasarkan materi</li>
                        <li>Setiap soal minimal 4 pilihan jawaban</li>
                        <li>Tentukan jawaban yang benar</li>
                        <li>Atur waktu pengerjaan (opsional)</li>
                        <li>Setel skor untuk setiap jawaban benar</li>
                    </ol>
                </div>

                <div class="bg-purple-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-purple-900 mb-2">⚙️ Konfigurasi</h4>
                    <ul class="list-disc list-inside text-purple-800 space-y-2">
                        <li>Jumlah soal: 5-20 soal</li>
                        <li>Waktu per soal: 30 detik - 2 menit</li>
                        <li>Skor per jawaban benar: 10-100 poin</li>
                        <li>Mode: Sequential atau Random</li>
                        <li>Feedback: Tampilkan jawaban benar setelah selesai</li>
                    </ul>
                </div>

                <div class="bg-yellow-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-yellow-900 mb-2">💡 Tips Pembuatan</h4>
                    <ul class="list-disc list-inside text-yellow-800 space-y-2">
                        <li>Gunakan bahasa yang mudah dipahami siswa</li>
                        <li>Buat pilihan jawaban yang masuk akal</li>
                        <li>Variasi tingkat kesulitan soal</li>
                        <li>Tambahkan gambar atau diagram jika diperlukan</li>
                        <li>Test game sebelum dipublish</li>
                    </ul>
                </div>
            </div>
        `
            },

            memory: {
                title: "Memory Game - Panduan Lengkap",
                content: `
            <div class="space-y-6">
                <div class="bg-blue-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-blue-900 mb-2">🎯 Deskripsi Game</h4>
                    <p class="text-blue-800">Game mengingat kartu yang cocok. Siswa harus menemukan pasangan kartu yang sama dengan mengingat posisi kartu yang sudah dibuka.</p>
                </div>

                <div class="bg-green-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-green-900 mb-2">📋 Langkah Pembuatan</h4>
                    <ol class="list-decimal list-inside text-green-800 space-y-2">
                        <li>Siapkan pasangan kartu (minimal 6 pasang)</li>
                        <li>Setiap kartu berisi gambar, teks, atau angka</li>
                        <li>Atur ukuran grid (3x4, 4x4, 5x5)</li>
                        <li>Tentukan tema kartu (hewan, buah, angka, dll)</li>
                        <li>Setel waktu permainan</li>
                        <li>Atur skor berdasarkan kecepatan dan akurasi</li>
                    </ol>
                </div>

                <div class="bg-purple-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-purple-900 mb-2">⚙️ Konfigurasi</h4>
                    <ul class="list-disc list-inside text-purple-800 space-y-2">
                        <li>Jumlah pasangan: 6-25 pasang</li>
                        <li>Ukuran grid: 3x4, 4x4, 5x5, 6x6</li>
                        <li>Waktu permainan: 2-10 menit</li>
                        <li>Skor: Berdasarkan waktu dan jumlah langkah</li>
                        <li>Mode: Normal atau Time Attack</li>
                        <li>Animasi: Efek flip kartu</li>
                    </ul>
                </div>

                <div class="bg-yellow-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-yellow-900 mb-2">💡 Tips Pembuatan</h4>
                    <ul class="list-disc list-inside text-yellow-800 space-y-2">
                        <li>Gunakan gambar yang jelas dan menarik</li>
                        <li>Pastikan pasangan kartu mudah dibedakan</li>
                        <li>Mulai dengan level mudah (6 pasang)</li>
                        <li>Tambahkan suara untuk feedback</li>
                        <li>Buat tema yang sesuai dengan materi pelajaran</li>
                    </ul>
                </div>
            </div>
        `
            },

            puzzle: {
                title: "Puzzle Game - Panduan Lengkap",
                content: `
            <div class="space-y-6">
                <div class="bg-blue-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-blue-900 mb-2">🎯 Deskripsi Game</h4>
                    <p class="text-blue-800">Game menyusun puzzle gambar. Siswa harus menyusun potongan gambar menjadi gambar utuh yang benar.</p>
                </div>

                <div class="bg-green-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-green-900 mb-2">📋 Langkah Pembuatan</h4>
                    <ol class="list-decimal list-inside text-green-800 space-y-2">
                        <li>Siapkan gambar yang akan dijadikan puzzle</li>
                        <li>Pilih ukuran puzzle (3x3, 4x4, 5x5)</li>
                        <li>Upload gambar ke sistem</li>
                        <li>Atur tingkat kesulitan</li>
                        <li>Setel waktu penyelesaian</li>
                        <li>Tambahkan hint atau preview gambar</li>
                    </ol>
                </div>

                <div class="bg-purple-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-purple-900 mb-2">⚙️ Konfigurasi</h4>
                    <ul class="list-disc list-inside text-purple-800 space-y-2">
                        <li>Ukuran puzzle: 3x3, 4x4, 5x5, 6x6</li>
                        <li>Waktu: 3-15 menit</li>
                        <li>Skor: Berdasarkan waktu dan jumlah langkah</li>
                        <li>Mode: Drag & Drop atau Click</li>
                        <li>Hint: Preview gambar, highlight border</li>
                        <li>Animasi: Efek snap dan completion</li>
                    </ul>
                </div>

                <div class="bg-yellow-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-yellow-900 mb-2">💡 Tips Pembuatan</h4>
                    <ul class="list-disc list-inside text-yellow-800 space-y-2">
                        <li>Pilih gambar yang memiliki detail yang jelas</li>
                        <li>Mulai dengan ukuran 3x3 untuk pemula</li>
                        <li>Gunakan gambar yang berkaitan dengan materi</li>
                        <li>Tambahkan preview gambar sebagai panduan</li>
                        <li>Test puzzle sebelum dipublish</li>
                    </ul>
                </div>
            </div>
        `
            },

            dragdrop: {
                title: "Drag & Drop Game - Panduan Lengkap",
                content: `
            <div class="space-y-6">
                <div class="bg-blue-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-blue-900 mb-2">🎯 Deskripsi Game</h4>
                    <p class="text-blue-800">Game seret dan lepas objek ke tempat yang tepat. Siswa harus mengelompokkan atau menyusun objek sesuai dengan kategori atau urutan yang benar.</p>
                </div>

                <div class="bg-green-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-green-900 mb-2">📋 Langkah Pembuatan</h4>
                    <ol class="list-decimal list-inside text-green-800 space-y-2">
                        <li>Tentukan tema game (kategorisasi, urutan, dll)</li>
                        <li>Siapkan objek yang akan diseret</li>
                        <li>Buat area drop zone (tempat tujuan)</li>
                        <li>Setel aturan pengelompokan</li>
                        <li>Atur feedback untuk jawaban benar/salah</li>
                        <li>Tambahkan instruksi yang jelas</li>
                    </ol>
                </div>

                <div class="bg-purple-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-purple-900 mb-2">⚙️ Konfigurasi</h4>
                    <ul class="list-disc list-inside text-purple-800 space-y-2">
                        <li>Jumlah objek: 5-20 objek</li>
                        <li>Jumlah kategori: 2-6 kategori</li>
                        <li>Waktu: 2-10 menit</li>
                        <li>Mode: Kategorisasi, Urutan, Matching</li>
                        <li>Feedback: Visual dan audio</li>
                        <li>Animasi: Drag effect, drop animation</li>
                    </ul>
                </div>

                <div class="bg-yellow-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-yellow-900 mb-2">💡 Tips Pembuatan</h4>
                    <ul class="list-disc list-inside text-yellow-800 space-y-2">
                        <li>Buat instruksi yang jelas dan mudah dipahami</li>
                        <li>Gunakan warna yang berbeda untuk setiap kategori</li>
                        <li>Pastikan objek mudah dibedakan</li>
                        <li>Tambahkan visual feedback saat drag</li>
                        <li>Test game dengan berbagai ukuran layar</li>
                    </ul>
                </div>
            </div>
        `
            }
        };

        function selectGameType(type) {
            // Reset all cards
            document.querySelectorAll('.grid > div').forEach(card => {
                card.classList.remove('border-blue-500', 'border-green-500', 'border-purple-500',
                    'border-orange-500');
            });

            // Highlight selected card
            const selectedCard = event.currentTarget;
            const colors = {
                'quiz': 'border-blue-500',
                'memory': 'border-green-500',
                'puzzle': 'border-purple-500',
                'dragdrop': 'border-orange-500'
            };
            selectedCard.classList.add(colors[type]);

            // Show form
            document.getElementById('gameForm').classList.remove('hidden');

            // Update form
            document.getElementById('gameTypeInput').value = type;
            document.getElementById('gameTypeTitle').textContent = gameGuides[type].title;

            // Load guide
            document.getElementById('gameGuide').innerHTML = gameGuides[type].content;

            // Load dynamic fields
            loadDynamicFields(type);

            // Scroll to form
            document.getElementById('gameForm').scrollIntoView({
                behavior: 'smooth'
            });
        }

        function loadDynamicFields(type) {
            const fieldsContainer = document.getElementById('dynamicFields');

            switch (type) {
                case 'quiz':
                    fieldsContainer.innerHTML = `
                <div class="bg-blue-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-blue-900 mb-4">⚙️ Konfigurasi Quiz</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Soal</label>
                            <input type="number" name="question_count" min="5" max="20" value="10" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Waktu per Soal (detik)</label>
                            <input type="number" name="time_per_question" min="30" max="120" value="60" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Skor per Jawaban</label>
                            <input type="number" name="score_per_answer" min="10" max="100" value="10" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        </div>
                    </div>
                    <div class="mt-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="show_feedback" class="mr-2">
                            <span class="text-sm text-gray-700">Tampilkan feedback setelah selesai</span>
                        </label>
                    </div>
                </div>
            `;
                    break;

                case 'memory':
                    fieldsContainer.innerHTML = `
                <div class="bg-green-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-green-900 mb-4">⚙️ Konfigurasi Memory</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Pasangan</label>
                            <input type="number" name="pair_count" min="6" max="25" value="12" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Waktu Permainan (menit)</label>
                            <input type="number" name="game_time" min="2" max="10" value="5" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tema Kartu</label>
                            <select name="card_theme" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                                <option value="animals">Hewan</option>
                                <option value="fruits">Buah-buahan</option>
                                <option value="numbers">Angka</option>
                                <option value="letters">Huruf</option>
                                <option value="shapes">Bentuk</option>
                            </select>
                        </div>
                    </div>
                </div>
            `;
                    break;

                case 'puzzle':
                    fieldsContainer.innerHTML = `
                <div class="bg-purple-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-purple-900 mb-4">⚙️ Konfigurasi Puzzle</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Ukuran Puzzle</label>
                            <select name="puzzle_size" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                                <option value="3x3">3 x 3 (9 pieces)</option>
                                <option value="4x4">4 x 4 (16 pieces)</option>
                                <option value="5x5">5 x 5 (25 pieces)</option>
                                <option value="6x6">6 x 6 (36 pieces)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Waktu (menit)</label>
                            <input type="number" name="puzzle_time" min="3" max="15" value="8" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Upload Gambar</label>
                            <input type="file" name="puzzle_image" accept="image/*" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        </div>
                    </div>
                    <div class="mt-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="show_preview" class="mr-2">
                            <span class="text-sm text-gray-700">Tampilkan preview gambar</span>
                        </label>
                    </div>
                </div>
            `;
                    break;

                case 'dragdrop':
                    fieldsContainer.innerHTML = `
                <div class="bg-orange-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-orange-900 mb-4">⚙️ Konfigurasi Drag & Drop</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Objek</label>
                            <input type="number" name="object_count" min="5" max="20" value="10" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Kategori</label>
                            <input type="number" name="category_count" min="2" max="6" value="3" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Mode Game</label>
                            <select name="game_mode" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                                <option value="categorization">Kategorisasi</option>
                                <option value="ordering">Urutan</option>
                                <option value="matching">Matching</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="show_hint" class="mr-2">
                            <span class="text-sm text-gray-700">Tampilkan hint</span>
                        </label>
                    </div>
                </div>
            `;
                    break;
            }
        }

        function resetForm() {
            document.getElementById('gameForm').classList.add('hidden');
            document.getElementById('gameTypeInput').value = '';
            document.querySelectorAll('.grid > div').forEach(card => {
                card.classList.remove('border-blue-500', 'border-green-500', 'border-purple-500',
                    'border-orange-500');
            });
            document.getElementById('dynamicFields').innerHTML = '';
        }

        function showGuideModal(type) {
            const guide = gameGuides[type];
            document.getElementById('modalTitle').textContent = guide.title;
            document.getElementById('modalContent').innerHTML = guide.content;
            document.getElementById('guideModal').classList.remove('hidden');
        }

        function closeGuideModal() {
            document.getElementById('guideModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('guideModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeGuideModal();
            }
        });
    </script>
@endsection

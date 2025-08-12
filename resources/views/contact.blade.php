@extends('layouts.main')

@section('title', 'Kontak - Baherindo Motor')

@section('content')
    <!-- Animated Background -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-white to-green-50"></div>
        
        <!-- Contact-themed floating text animation -->
        <div class="absolute inset-0">
            <div class="floating-text text-1 absolute text-blue-200/20 font-bold text-6xl md:text-8xl lg:text-9xl select-none">
                HUBUNGI
            </div>
            <div class="floating-text text-2 absolute text-green-300/15 font-bold text-4xl md:text-6xl lg:text-7xl select-none">
                KAMI
            </div>
            <div class="floating-text text-3 absolute text-blue-200/25 font-bold text-5xl md:text-7xl lg:text-8xl select-none">
                WHATSAPP
            </div>
            <div class="floating-text text-4 absolute text-green-100/30 font-bold text-3xl md:text-5xl lg:text-6xl select-none">
                CHAT
            </div>
            <div class="floating-text text-5 absolute text-blue-300/20 font-bold text-4xl md:text-6xl lg:text-7xl select-none">
                KONSULTASI
            </div>
            <div class="floating-text text-6 absolute text-green-200/25 font-bold text-3xl md:text-5xl lg:text-6xl select-none">
                BEKASI
            </div>
        </div>

        <!-- Geometric Shapes -->
        <div class="absolute top-10 left-10 w-20 h-20 bg-green-200/20 rounded-full animate-bounce"></div>
        <div class="absolute top-32 right-20 w-16 h-16 bg-blue-300/15 rounded-lg animate-pulse"></div>
        <div class="absolute bottom-20 left-20 w-24 h-24 bg-green-100/25 rounded-full animate-ping"></div>
        <div class="absolute bottom-40 right-10 w-12 h-12 bg-blue-400/20 rounded-lg animate-spin"></div>
        <div class="absolute top-1/2 left-1/4 w-8 h-8 bg-green-300/20 rounded-full animate-pulse"></div>
    </div>

    <!-- Main Content -->
    <div class="relative z-10 pt-20 sm:pt-24 pb-12">
        <!-- Hero Section -->
        <div class="text-center mb-12 px-4">
            <h1 class="font-bold text-3xl sm:text-4xl md:text-5xl lg:text-6xl text-blue-900 mb-4 animate-fade-in">
                Hubungi Kami
            </h1>
            <p class="text-sm sm:text-base md:text-lg text-neutral-600 max-w-2xl mx-auto animate-slide-up">
                Siap membantu Anda menemukan motor impian dengan pelayanan terbaik
            </p>
        </div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
                <!-- Contact Information -->
                <div class="space-y-6 animate-slide-left">
                    <!-- Contact Cards -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center space-x-4 mb-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="bi bi-whatsapp text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">WhatsApp</h3>
                                <p class="text-sm text-gray-600">Chat langsung dengan kami</p>
                            </div>
                        </div>
                        <p class="text-gray-700 mb-4">Hubungi kami melalui WhatsApp untuk konsultasi motor, tanya harga, atau jadwal test drive.</p>
                        <a href="https://wa.me/6287749299542" class="inline-flex items-center space-x-2 bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-3 rounded-full font-medium hover:from-green-600 hover:to-green-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            <i class="bi bi-whatsapp text-lg"></i>
                            <span>Chat Sekarang</span>
                        </a>
                    </div>

                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center space-x-4 mb-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="bi bi-telephone text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">Telepon</h3>
                                <p class="text-sm text-gray-600">Hubungi langsung via telepon</p>
                            </div>
                        </div>
                        <p class="text-gray-700 mb-4">Untuk informasi lebih detail atau konsultasi mendalam tentang motor yang Anda inginkan.</p>
                        <a href="tel:+6287749299542" class="inline-flex items-center space-x-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-3 rounded-full font-medium hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            <i class="bi bi-telephone text-lg"></i>
                            <span>+62 877-4929-9542</span>
                        </a>
                    </div>

                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center space-x-4 mb-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="bi bi-geo-alt text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">Lokasi Showroom</h3>
                                <p class="text-sm text-gray-600">Kunjungi showroom kami</p>
                            </div>
                        </div>
                        <p class="text-gray-700 mb-4">Jl. Raya Bekasi No. 123, Bekasi Timur, Kota Bekasi, Jawa Barat 17113</p>
                        <a href="https://maps.google.com" class="inline-flex items-center space-x-2 bg-gradient-to-r from-red-500 to-red-600 text-white px-6 py-3 rounded-full font-medium hover:from-red-600 hover:to-red-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            <i class="bi bi-geo-alt text-lg"></i>
                            <span>Lihat di Maps</span>
                        </a>
                    </div>

                    <!-- Business Hours -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <i class="bi bi-clock text-blue-600 mr-3"></i>
                            Jam Operasional
                        </h3>
                        <div class="space-y-2 text-gray-700">
                            <div class="flex justify-between">
                                <span>Senin - Jumat</span>
                                <span class="font-medium">08:00 - 17:00</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Sabtu</span>
                                <span class="font-medium">08:00 - 15:00</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Minggu</span>
                                <span class="font-medium text-red-600">Tutup</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="animate-slide-right">
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 lg:p-8 shadow-lg">
                        <h3 class="text-2xl font-bold text-gray-800 mb-6">Kirim Pesan</h3>
                        <form class="space-y-6">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                                    <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" placeholder="Masukkan nama Anda">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">No. WhatsApp</label>
                                    <input type="tel" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" placeholder="08xxxxxxxxxx">
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                <input type="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" placeholder="email@example.com">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Motor yang Diminati</label>
                                <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                    <option>Pilih jenis motor</option>
                                    <option>Motor Matic</option>
                                    <option>Motor Bebek</option>
                                    <option>Motor Sport</option>
                                    <option>Motor Lainnya</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Pesan</label>
                                <textarea rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" placeholder="Tulis pesan atau pertanyaan Anda..."></textarea>
                            </div>

                            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-3 px-6 rounded-lg font-medium hover:from-blue-700 hover:to-blue-800 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                                <i class="bi bi-send mr-2"></i>
                                Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Contact Section -->
        <div class="max-w-4xl mx-auto mt-12 px-4">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-2xl p-6 lg:p-8 text-white text-center animate-fade-in-up">
                <h3 class="text-2xl font-bold mb-4">Butuh Bantuan Segera?</h3>
                <p class="text-blue-100 mb-6">Tim kami siap membantu Anda menemukan motor impian dengan harga terbaik</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="https://wa.me/6287749299542" class="inline-flex items-center justify-center space-x-2 bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-full font-medium transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <i class="bi bi-whatsapp text-lg"></i>
                        <span>Chat WhatsApp</span>
                    </a>
                    <a href="tel:+6287749299542" class="inline-flex items-center justify-center space-x-2 bg-white/20 hover:bg-white/30 text-white px-6 py-3 rounded-full font-medium transition-all duration-200 backdrop-blur-sm">
                        <i class="bi bi-telephone text-lg"></i>
                        <span>Telepon Langsung</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Styles -->
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-20px) rotate(1deg); }
            50% { transform: translateY(-10px) rotate(-1deg); }
            75% { transform: translateY(-15px) rotate(0.5deg); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideLeft {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes slideRight {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .floating-text {
            animation: float 6s ease-in-out infinite;
        }

        .text-1 {
            top: 5%;
            left: 5%;
            animation-delay: 0s;
        }

        .text-2 {
            top: 20%;
            right: 10%;
            animation-delay: 1s;
        }

        .text-3 {
            top: 35%;
            left: 15%;
            animation-delay: 2s;
        }

        .text-4 {
            top: 50%;
            right: 20%;
            animation-delay: 3s;
        }

        .text-5 {
            top: 70%;
            left: 10%;
            animation-delay: 4s;
        }

        .text-6 {
            top: 85%;
            right: 15%;
            animation-delay: 5s;
        }

        .animate-fade-in {
            animation: fadeIn 1s ease-out;
        }

        .animate-slide-up {
            animation: slideUp 1s ease-out 0.3s both;
        }

        .animate-slide-left {
            animation: slideLeft 1s ease-out 0.5s both;
        }

        .animate-slide-right {
            animation: slideRight 1s ease-out 0.7s both;
        }

        .animate-fade-in-up {
            animation: fadeInUp 1s ease-out 1s both;
        }

        /* Responsive adjustments */
        @media (max-width: 640px) {
            .floating-text {
                font-size: 2rem !important;
            }
            
            .text-1 { font-size: 3rem !important; }
            .text-2 { font-size: 2rem !important; }
            .text-3 { font-size: 2.5rem !important; }
            .text-4 { font-size: 1.5rem !important; }
            .text-5 { font-size: 2rem !important; }
            .text-6 { font-size: 1.5rem !important; }
        }

        @media (max-width: 768px) {
            .floating-text {
                animation-duration: 8s;
            }
        }
    </style>

    <!-- JavaScript for mobile menu toggle -->
    <script>
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobileMenu');
            mobileMenu.classList.toggle('hidden');
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById('mobileMenu');
            const menuButton = event.target.closest('button');
            
            if (!menuButton && !mobileMenu.contains(event.target)) {
                mobileMenu.classList.add('hidden');
            }
        });

        // Form submission handler
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Terima kasih! Pesan Anda akan segera kami respon.');
        });
    </script>
@endsection

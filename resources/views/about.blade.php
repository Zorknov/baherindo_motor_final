@extends('layouts.main')

@section('title', 'Tentang Kami - Baherindo Motor')

@section('content')

    <!-- Animated Background -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100"></div>
        
        <!-- Floating Text Animation -->
        <div class="absolute inset-0">
            <div class="floating-text text-1 absolute text-blue-200/15 font-bold text-6xl md:text-8xl lg:text-9xl select-none">
                TERPERCAYA
            </div>
            <div class="floating-text text-2 absolute text-indigo-300/20 font-bold text-4xl md:text-6xl lg:text-7xl select-none">
                BERKUALITAS
            </div>
            <div class="floating-text text-3 absolute text-blue-300/15 font-bold text-5xl md:text-7xl lg:text-8xl select-none">
                PROFESIONAL
            </div>
            <div class="floating-text text-4 absolute text-slate-200/25 font-bold text-3xl md:text-5xl lg:text-6xl select-none">
                PENGALAMAN
            </div>
            <div class="floating-text text-5 absolute text-indigo-200/20 font-bold text-4xl md:text-6xl lg:text-7xl select-none">
                BAHERINDO
            </div>
            <div class="floating-text text-6 absolute text-blue-100/30 font-bold text-3xl md:text-5xl lg:text-6xl select-none">
                MOTOR
            </div>
        </div>

        <!-- Geometric Shapes -->
        <div class="absolute top-20 left-10 w-16 h-16 bg-blue-300/20 rounded-full animate-pulse"></div>
        <div class="absolute top-40 right-20 w-20 h-20 bg-indigo-200/15 rounded-lg animate-bounce"></div>
        <div class="absolute bottom-32 left-16 w-24 h-24 bg-slate-200/25 rounded-full animate-ping"></div>
        <div class="absolute bottom-20 right-10 w-12 h-12 bg-blue-400/20 rounded-lg animate-spin"></div>
        <div class="absolute top-1/2 left-1/4 w-8 h-8 bg-indigo-300/30 rounded-full animate-bounce" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/3 right-1/3 w-14 h-14 bg-blue-200/20 rounded-lg animate-pulse" style="animation-delay: 1s;"></div>
    </div>

    <!-- Main Content -->
    <div class="relative z-10 pt-20 sm:pt-24">
        <!-- Hero Section -->
        <div class="text-center py-16 px-4 sm:px-6 md:px-8">
            <h1 class="font-bold text-4xl sm:text-5xl md:text-6xl lg:text-7xl text-blue-900 mb-6 animate-fade-in">
                Tentang Kami
            </h1>
            <p class="text-lg sm:text-xl md:text-2xl text-gray-600 max-w-3xl mx-auto animate-slide-up">
                Baherindo Motor - Partner Terpercaya untuk Motor Second Berkualitas di Bekasi
            </p>
        </div>

        <!-- Content Sections -->
        <div class="max-w-6xl mx-auto px-4 sm:px-6 md:px-8 pb-16">
            <!-- Company Story -->
            <div class="mb-16 animate-card-appear" style="animation-delay: 0.2s;">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl p-8 md:p-12 border border-gray-200/50">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-blue-800 rounded-xl flex items-center justify-center mr-4">
                            <i class="bi bi-building text-white text-2xl"></i>
                        </div>
                        <h2 class="text-2xl md:text-3xl font-bold text-blue-900">Cerita Kami</h2>
                    </div>
                    <p class="text-gray-700 text-lg leading-relaxed mb-6">
                        Baherindo Motor didirikan dengan visi menjadi dealer motor second terpercaya di Bekasi. 
                        Kami memahami bahwa membeli motor bekas memerlukan kepercayaan dan jaminan kualitas yang tinggi.
                    </p>
                    <p class="text-gray-700 text-lg leading-relaxed">
                        Dengan pengalaman bertahun-tahun di industri otomotif, kami berkomitmen memberikan pelayanan 
                        terbaik dan motor berkualitas dengan harga yang kompetitif untuk setiap pelanggan.
                    </p>
                </div>
            </div>

            <!-- Values Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                <!-- Quality -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl p-8 border border-gray-200/50 animate-card-appear hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2" style="animation-delay: 0.4s;">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center mb-6 mx-auto">
                        <i class="bi bi-award text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-blue-900 text-center mb-4">Kualitas Terjamin</h3>
                    <p class="text-gray-600 text-center leading-relaxed">
                        Setiap motor melalui inspeksi ketat untuk memastikan kondisi mesin, body, dan komponen lainnya dalam keadaan optimal.
                    </p>
                </div>

                <!-- Trust -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl p-8 border border-gray-200/50 animate-card-appear hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2" style="animation-delay: 0.6s;">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mb-6 mx-auto">
                        <i class="bi bi-shield-check text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-blue-900 text-center mb-4">Terpercaya</h3>
                    <p class="text-gray-600 text-center leading-relaxed">
                        Transparansi harga, legalitas dokumen lengkap, dan pelayanan jujur adalah komitmen utama kami kepada setiap pelanggan.
                    </p>
                </div>

                <!-- Service -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl p-8 border border-gray-200/50 animate-card-appear hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 md:col-span-2 lg:col-span-1" style="animation-delay: 0.8s;">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center mb-6 mx-auto">
                        <i class="bi bi-headset text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-blue-900 text-center mb-4">Pelayanan Prima</h3>
                    <p class="text-gray-600 text-center leading-relaxed">
                        Tim profesional kami siap membantu Anda menemukan motor impian dengan pelayanan ramah dan konsultasi terbaik.
                    </p>
                </div>
            </div>

            <!-- Statistics -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl shadow-2xl p-8 md:p-12 text-white mb-16 animate-card-appear" style="animation-delay: 1s;">
                <h2 class="text-2xl md:text-3xl font-bold text-center mb-12">Pencapaian Kami</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="text-3xl md:text-4xl font-bold mb-2 animate-counter">500+</div>
                        <div class="text-blue-100">Motor Terjual</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl md:text-4xl font-bold mb-2 animate-counter">5+</div>
                        <div class="text-blue-100">Tahun Pengalaman</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl md:text-4xl font-bold mb-2 animate-counter">98%</div>
                        <div class="text-blue-100">Kepuasan Pelanggan</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl md:text-4xl font-bold mb-2 animate-counter">24/7</div>
                        <div class="text-blue-100">Layanan Konsultasi</div>
                    </div>
                </div>
            </div>

            <!-- Contact CTA -->
            <div class="text-center animate-card-appear" style="animation-delay: 1.2s;">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl p-8 md:p-12 border border-gray-200/50">
                    <h2 class="text-2xl md:text-3xl font-bold text-blue-900 mb-6">Siap Menemukan Motor Impian Anda?</h2>
                    <p class="text-gray-600 text-lg mb-8 max-w-2xl mx-auto">
                        Hubungi kami sekarang untuk konsultasi gratis dan temukan motor second berkualitas dengan harga terbaik.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                        <a href="https://wa.me/6287749299542" class="flex items-center space-x-3 bg-gradient-to-r from-green-500 to-green-600 text-white px-8 py-4 rounded-full font-bold text-lg hover:from-green-600 hover:to-green-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            <i class="bi bi-whatsapp text-2xl"></i>
                            <span>Chat WhatsApp</span>
                        </a>
                        <a href="#" class="flex items-center space-x-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white px-8 py-4 rounded-full font-bold text-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            <i class="bi bi-telephone text-xl"></i>
                            <span>Telepon Kami</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Styles -->
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-25px) rotate(1deg); }
            50% { transform: translateY(-15px) rotate(-1deg); }
            75% { transform: translateY(-20px) rotate(0.5deg); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes cardAppear {
            from { 
                opacity: 0; 
                transform: translateY(60px) scale(0.95); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0) scale(1); 
            }
        }

        @keyframes counter {
            from { opacity: 0; transform: scale(0.5); }
            to { opacity: 1; transform: scale(1); }
        }

        .floating-text {
            animation: float 8s ease-in-out infinite;
        }

        .text-1 {
            top: 15%;
            left: 8%;
            animation-delay: 0s;
        }

        .text-2 {
            top: 30%;
            right: 12%;
            animation-delay: 1.5s;
        }

        .text-3 {
            top: 50%;
            left: 20%;
            animation-delay: 3s;
        }

        .text-4 {
            top: 70%;
            right: 25%;
            animation-delay: 4.5s;
        }

        .text-5 {
            top: 85%;
            left: 15%;
            animation-delay: 6s;
        }

        .text-6 {
            top: 5%;
            right: 5%;
            animation-delay: 7.5s;
        }

        .animate-fade-in {
            animation: fadeIn 1.2s ease-out;
        }

        .animate-slide-up {
            animation: slideUp 1s ease-out 0.5s both;
        }

        .animate-card-appear {
            animation: cardAppear 0.8s ease-out both;
        }

        .animate-counter {
            animation: counter 1s ease-out both;
        }

        /* Responsive adjustments */
        @media (max-width: 640px) {
            .floating-text {
                font-size: 1.5rem !important;
            }
            
            .text-1 { font-size: 2.5rem !important; }
            .text-2 { font-size: 1.8rem !important; }
            .text-3 { font-size: 2rem !important; }
            .text-4 { font-size: 1.3rem !important; }
            .text-5 { font-size: 1.8rem !important; }
            .text-6 { font-size: 1.5rem !important; }
        }

        @media (max-width: 768px) {
            .floating-text {
                animation-duration: 10s;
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
    </script>
@endsection

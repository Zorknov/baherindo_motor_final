@extends('layouts.main')
@section('title', 'Motor Details')

@section('content')
    <!-- Animated Background -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-white to-blue-100"></div>
        
        <!-- Floating Text Animation -->
        <div class="absolute inset-0">
            <div class="floating-text text-1 absolute text-blue-200/15 font-bold text-6xl md:text-8xl lg:text-9xl select-none">
                DETAIL
            </div>
            <div class="floating-text text-2 absolute text-blue-300/10 font-bold text-4xl md:text-6xl lg:text-7xl select-none">
                MOTOR
            </div>
            <div class="floating-text text-3 absolute text-blue-200/20 font-bold text-5xl md:text-7xl lg:text-8xl select-none">
                SPESIFIKASI
            </div>
            <div class="floating-text text-4 absolute text-blue-100/25 font-bold text-3xl md:text-5xl lg:text-6xl select-none">
                HARGA
            </div>
            <div class="floating-text text-5 absolute text-blue-300/15 font-bold text-4xl md:text-6xl lg:text-7xl select-none">
                BERKUALITAS
            </div>
            <div class="floating-text text-6 absolute text-blue-200/10 font-bold text-3xl md:text-5xl lg:text-6xl select-none">
                TERPERCAYA
            </div>
        </div>

        <!-- Geometric Shapes -->
        <div class="absolute top-20 left-10 w-16 h-16 bg-blue-200/20 rounded-full animate-bounce"></div>
        <div class="absolute top-40 right-20 w-12 h-12 bg-blue-300/15 rounded-lg animate-pulse"></div>
        <div class="absolute bottom-32 left-20 w-20 h-20 bg-blue-100/25 rounded-full animate-ping"></div>
        <div class="absolute bottom-20 right-10 w-14 h-14 bg-blue-400/20 rounded-lg animate-spin"></div>
        <div class="absolute top-1/2 left-1/4 w-8 h-8 bg-blue-500/10 rounded-full animate-pulse"></div>
    </div>

    <!-- Main Content -->
    <div class="relative z-10 pt-20 sm:pt-24 min-h-screen">
        <div class="max-w-6xl mx-auto p-4 sm:p-6 md:p-8 lg:p-12">
            <!-- Back Button -->
            <div class="mb-6">
                <a href="javascript:history.back()" class="inline-flex items-center space-x-2 text-blue-600 hover:text-blue-800 font-medium transition-colors duration-200 group">
                    <i class="bi bi-arrow-left text-lg group-hover:-translate-x-1 transition-transform duration-200"></i>
                    <span>Kembali</span>
                </a>
            </div>

            <!-- Motor Details Card -->
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl overflow-hidden animate-fade-in">
                <!-- Motor Image -->
                <div class="relative overflow-hidden">
                    <img src="{{ asset('storage/' . $motor->gambar_motor) }}" 
                         alt="{{ $motor->nama_motor }}" 
                         class="w-full h-64 sm:h-80 md:h-96 object-cover transition-transform duration-500 hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent"></div>
                    
                    <!-- Price Badge -->
                    <div class="absolute top-4 right-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white px-4 py-2 rounded-full shadow-lg">
                        <span class="font-bold text-lg">Rp {{ number_format($motor->harga_motor, 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Motor Info -->
                <div class="p-6 sm:p-8">
                    <!-- Motor Name -->
                    <h1 class="font-bold text-2xl sm:text-3xl md:text-4xl text-blue-900 mb-6 animate-slide-up">
                        {{ $motor->nama_motor }}
                    </h1>

                    <!-- Specifications Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
                        <!-- Price Card -->
                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-4 rounded-xl border border-blue-200/50 animate-card-appear" style="animation-delay: 0.1s">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                                    <i class="bi bi-currency-dollar text-white text-lg"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-blue-600 font-medium">Harga</p>
                                    <p class="text-xl font-bold text-blue-900">Rp {{ number_format($motor->harga_motor, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Year Card -->
                        <div class="bg-gradient-to-br from-green-50 to-green-100 p-4 rounded-xl border border-green-200/50 animate-card-appear" style="animation-delay: 0.2s">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-green-600 rounded-lg flex items-center justify-center">
                                    <i class="bi bi-calendar text-white text-lg"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-green-600 font-medium">Tahun</p>
                                    <p class="text-xl font-bold text-green-900">{{ $motor->tahun_motor }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Kilometer Card -->
                        <div class="bg-gradient-to-br from-orange-50 to-orange-100 p-4 rounded-xl border border-orange-200/50 animate-card-appear" style="animation-delay: 0.3s">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-orange-600 rounded-lg flex items-center justify-center">
                                    <i class="bi bi-speedometer2 text-white text-lg"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-orange-600 font-medium">Kilometer</p>
                                    <p class="text-xl font-bold text-orange-900">{{ number_format($motor->km_motor, 0, ',', '.') }} Km</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- WhatsApp Order Button -->
                    <div class="mb-8 animate-slide-up" style="animation-delay: 0.4s">
                        <a href="http://wa.me/6287749299542" target="_blank" class="block">
                            <button class="w-full p-4 bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white rounded-xl font-semibold text-lg shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-3 group">
                                <i class="bi bi-whatsapp text-2xl group-hover:animate-bounce"></i>
                                <span>Order via WhatsApp</span>
                                <i class="bi bi-arrow-right text-xl group-hover:translate-x-1 transition-transform duration-300"></i>
                            </button>
                        </a>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 animate-slide-up" style="animation-delay: 0.5s">
                        <!-- Delete Button -->
                        <form action="{{ route('motor.destroy', $motor->id) }}" method="POST" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="w-full px-6 py-3 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-3 group"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                <svg class="w-5 h-5 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                <span>Hapus Data</span>
                            </button>
                        </form>

                        <!-- Edit Button -->
                        <div class="flex-1">
                            <a href="{{ route('motor.edit', $motor->id) }}" 
                               class="w-full px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-3 group">
                                <svg class="w-5 h-5 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                <span>Edit Data</span>
                            </a>
                        </div>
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
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes cardAppear {
            from { 
                opacity: 0; 
                transform: translateY(30px) scale(0.95); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0) scale(1); 
            }
        }

        .floating-text {
            animation: float 8s ease-in-out infinite;
        }

        .text-1 {
            top: 15%;
            left: 5%;
            animation-delay: 0s;
        }

        .text-2 {
            top: 30%;
            right: 10%;
            animation-delay: 1.5s;
        }

        .text-3 {
            top: 50%;
            left: 15%;
            animation-delay: 3s;
        }

        .text-4 {
            top: 70%;
            right: 20%;
            animation-delay: 4.5s;
        }

        .text-5 {
            top: 85%;
            left: 10%;
            animation-delay: 6s;
        }

        .text-6 {
            top: 25%;
            left: 50%;
            animation-delay: 7.5s;
        }

        .animate-fade-in {
            animation: fadeIn 1s ease-out;
        }

        .animate-slide-up {
            animation: slideUp 0.8s ease-out both;
        }

        .animate-card-appear {
            animation: cardAppear 0.6s ease-out both;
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

@extends('layouts.main')

@section('title', 'Tambah Motor - Baherindo Motor')

@section('content')
    <!-- Animated Background -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-white to-blue-100"></div>
        
        <!-- Floating Text Animation -->
        <div class="absolute inset-0">
            <div class="floating-text text-1 absolute text-blue-200/20 font-bold text-6xl md:text-8xl lg:text-9xl select-none">
                TAMBAH
            </div>
            <div class="floating-text text-2 absolute text-blue-300/15 font-bold text-4xl md:text-6xl lg:text-7xl select-none">
                MOTOR
            </div>
            <div class="floating-text text-3 absolute text-blue-200/25 font-bold text-5xl md:text-7xl lg:text-8xl select-none">
                BAHERINDO
            </div>
            <div class="floating-text text-4 absolute text-blue-100/30 font-bold text-3xl md:text-5xl lg:text-6xl select-none">
                FORM
            </div>
            <div class="floating-text text-5 absolute text-blue-300/20 font-bold text-4xl md:text-6xl lg:text-7xl select-none">
                CREATE
            </div>
        </div>

        <!-- Geometric Shapes -->
        <div class="absolute top-10 left-10 w-20 h-20 bg-blue-200/20 rounded-full animate-bounce"></div>
        <div class="absolute top-32 right-20 w-16 h-16 bg-blue-300/15 rounded-lg animate-pulse"></div>
        <div class="absolute bottom-20 left-20 w-24 h-24 bg-blue-100/25 rounded-full animate-ping"></div>
        <div class="absolute bottom-40 right-10 w-12 h-12 bg-blue-400/20 rounded-lg animate-spin"></div>
    </div>

    <!-- Main Content -->
    <div class="relative z-10 min-h-screen pt-20 sm:pt-24 pb-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="text-center mb-8 animate-fade-in">
                <h1 class="font-bold text-3xl sm:text-4xl md:text-5xl text-blue-900 mb-4">
                    Tambah Motor Baru
                </h1>
                <p class="text-sm sm:text-base md:text-lg text-neutral-600 max-w-2xl mx-auto">
                    Lengkapi form di bawah untuk menambahkan motor baru ke koleksi Baherindo Motor
                </p>
            </div>

            <!-- Form Container -->
            <div class="bg-white/80 backdrop-blur-md rounded-2xl shadow-xl border border-white/20 p-6 sm:p-8 md:p-10 animate-slide-up">
                <form action="{{ route('motor.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    
                    <!-- Motor Name -->
                    <div class="form-group animate-form-item" style="animation-delay: 0.1s">
                        <label for="nama_motor" class="flex items-center space-x-2 text-sm font-semibold text-gray-700 mb-3">
                            <i class="bi bi-motorcycle text-blue-600"></i>
                            <span>Nama Motor</span>
                        </label>
                        <input type="text" 
                               name="nama_motor" 
                               id="nama_motor" 
                               required 
                               placeholder="Contoh: Honda Beat 2020"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all duration-200 bg-white/70 backdrop-blur-sm hover:bg-white/90">
                    </div>

                    <!-- Price -->
                    <div class="form-group animate-form-item" style="animation-delay: 0.2s">
                        <label for="harga_motor" class="flex items-center space-x-2 text-sm font-semibold text-gray-700 mb-3">
                            <i class="bi bi-currency-dollar text-green-600"></i>
                            <span>Harga Motor (Rp)</span>
                        </label>
                        <input type="number" 
                               name="harga_motor" 
                               id="harga_motor" 
                               required 
                               placeholder="15000000"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all duration-200 bg-white/70 backdrop-blur-sm hover:bg-white/90">
                    </div>

                    <!-- Year and Mileage Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Year -->
                        <div class="form-group animate-form-item" style="animation-delay: 0.3s">
                            <label for="tahun_motor" class="flex items-center space-x-2 text-sm font-semibold text-gray-700 mb-3">
                                <i class="bi bi-calendar text-purple-600"></i>
                                <span>Tahun</span>
                            </label>
                            <input type="number" 
                                   name="tahun_motor" 
                                   id="tahun_motor" 
                                   required 
                                   placeholder="2020"
                                   min="1990"
                                   max="2025"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all duration-200 bg-white/70 backdrop-blur-sm hover:bg-white/90">
                        </div>

                        <!-- Mileage -->
                        <div class="form-group animate-form-item" style="animation-delay: 0.4s">
                            <label for="km_motor" class="flex items-center space-x-2 text-sm font-semibold text-gray-700 mb-3">
                                <i class="bi bi-speedometer2 text-orange-600"></i>
                                <span>Kilometer (Km)</span>
                            </label>
                            <input type="number" 
                                   name="km_motor" 
                                   id="km_motor" 
                                   required 
                                   placeholder="25000"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all duration-200 bg-white/70 backdrop-blur-sm hover:bg-white/90">
                        </div>
                    </div>

                    <!-- Image Upload -->
                    <div class="form-group animate-form-item" style="animation-delay: 0.5s">
                        <label for="gambar_motor" class="flex items-center space-x-2 text-sm font-semibold text-gray-700 mb-3">
                            <i class="bi bi-camera text-red-600"></i>
                            <span>Foto Motor</span>
                        </label>
                        <div class="relative">
                            <input type="file" 
                                   name="gambar_motor" 
                                   id="gambar_motor" 
                                   accept=".jpg,.jpeg,.png" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all duration-200 bg-white/70 backdrop-blur-sm hover:bg-white/90 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            <p class="text-xs text-gray-500 mt-2">Format yang didukung: JPG, JPEG, PNG (Max: 2MB)</p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 pt-6 animate-form-item" style="animation-delay: 0.6s">
                        <button type="submit" 
                                class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-3 rounded-xl font-semibold hover:from-blue-700 hover:to-blue-800 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 flex items-center justify-center space-x-2">
                            <i class="bi bi-plus-circle"></i>
                            <span>Tambah Motor</span>
                        </button>
                        
                        <a href="{{ route('motor.index') }}" 
                           class="flex-1 sm:flex-none bg-gray-100 text-gray-700 px-6 py-3 rounded-xl font-semibold hover:bg-gray-200 transition-all duration-200 flex items-center justify-center space-x-2 border border-gray-300">
                            <i class="bi bi-arrow-left"></i>
                            <span>Kembali</span>
                        </a>
                    </div>
                </form>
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
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes formItemAppear {
            from { 
                opacity: 0; 
                transform: translateX(-30px); 
            }
            to { 
                opacity: 1; 
                transform: translateX(0); 
            }
        }

        .floating-text {
            animation: float 6s ease-in-out infinite;
        }

        .text-1 {
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }

        .text-2 {
            top: 25%;
            right: 10%;
            animation-delay: 1s;
        }

        .text-3 {
            top: 45%;
            left: 15%;
            animation-delay: 2s;
        }

        .text-4 {
            top: 65%;
            right: 20%;
            animation-delay: 3s;
        }

        .text-5 {
            top: 80%;
            left: 10%;
            animation-delay: 4s;
        }

        .animate-fade-in {
            animation: fadeIn 1s ease-out;
        }

        .animate-slide-up {
            animation: slideUp 1s ease-out 0.3s both;
        }

        .animate-form-item {
            animation: formItemAppear 0.6s ease-out both;
        }

        /* Input focus effects */
        .form-group input:focus {
            transform: translateY(-2px);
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

        // Form validation and enhancement
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const inputs = form.querySelectorAll('input[required]');
            
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    if (this.value.trim() === '') {
                        this.classList.add('border-red-300');
                        this.classList.remove('border-gray-300');
                    } else {
                        this.classList.remove('border-red-300');
                        this.classList.add('border-green-300');
                    }
                });
            });
        });
    </script>
@endsection

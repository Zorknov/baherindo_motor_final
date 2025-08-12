@extends('layouts.main')
@section('title', 'Edit Motor - Baherindo Motor')

@section('content')
    <!-- Modern Navbar -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-md border-b border-gray-200/50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-800 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="bi bi-speedometer2 text-white text-xl"></i>
                    </div>
                    <div class="hidden sm:block">
                        <h1 class="text-xl font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">
                            Baherindo Motor
                        </h1>
                        <p class="text-xs text-gray-500">Motor Berkualitas</p>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#" class="text-gray-700 hover:text-blue-600 font-medium transition-colors duration-200 relative group">
                        Beranda
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-200 group-hover:w-full"></span>
                    </a>
                    <a href="#" class="text-blue-600 font-medium transition-colors duration-200 relative group">
                        Motor
                        <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-blue-600"></span>
                    </a>
                    <a href="#" class="text-gray-700 hover:text-blue-600 font-medium transition-colors duration-200 relative group">
                        Tentang
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-200 group-hover:w-full"></span>
                    </a>
                    <a href="#" class="text-gray-700 hover:text-blue-600 font-medium transition-colors duration-200 relative group">
                        Kontak
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-200 group-hover:w-full"></span>
                    </a>
                </div>

                <!-- CTA Button & Mobile Menu -->
                <div class="flex items-center space-x-4">
                    <!-- WhatsApp Button -->
                    <a href="#" class="hidden sm:flex items-center space-x-2 bg-gradient-to-r from-green-500 to-green-600 text-white px-4 py-2 rounded-full font-medium hover:from-green-600 hover:to-green-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <i class="bi bi-whatsapp text-lg"></i>
                        <span class="text-sm">Chat WA</span>
                    </a>

                    <!-- Mobile Menu Button -->
                    <button class="md:hidden p-2 rounded-lg hover:bg-gray-100 transition-colors duration-200" onclick="toggleMobileMenu()">
                        <i class="bi bi-list text-xl text-gray-700"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="md:hidden bg-white/95 backdrop-blur-md border-t border-gray-200/50 hidden">
            <div class="px-4 py-3 space-y-3">
                <a href="#" class="block text-gray-700 hover:text-blue-600 font-medium py-2 transition-colors duration-200">Beranda</a>
                <a href="#" class="block text-blue-600 font-medium py-2 transition-colors duration-200">Motor</a>
                <a href="#" class="block text-gray-700 hover:text-blue-600 font-medium py-2 transition-colors duration-200">Tentang</a>
                <a href="#" class="block text-gray-700 hover:text-blue-600 font-medium py-2 transition-colors duration-200">Kontak</a>
                <a href="#" class="flex items-center space-x-2 bg-gradient-to-r from-green-500 to-green-600 text-white px-4 py-2 rounded-full font-medium w-fit mt-3">
                    <i class="bi bi-whatsapp"></i>
                    <span>Chat WhatsApp</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Animated Background -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-white to-blue-100"></div>
        
        <!-- Floating Text Animation -->
        <div class="absolute inset-0">
            <div class="floating-text text-1 absolute text-blue-200/20 font-bold text-6xl md:text-8xl lg:text-9xl select-none">
                EDIT
            </div>
            <div class="floating-text text-2 absolute text-blue-300/15 font-bold text-4xl md:text-6xl lg:text-7xl select-none">
                MOTOR
            </div>
            <div class="floating-text text-3 absolute text-blue-200/25 font-bold text-5xl md:text-7xl lg:text-8xl select-none">
                UPDATE
            </div>
            <div class="floating-text text-4 absolute text-blue-100/30 font-bold text-3xl md:text-5xl lg:text-6xl select-none">
                BAHERINDO
            </div>
            <div class="floating-text text-5 absolute text-blue-300/20 font-bold text-4xl md:text-6xl lg:text-7xl select-none">
                FORM
            </div>
        </div>

        <!-- Geometric Shapes -->
        <div class="absolute top-10 left-10 w-20 h-20 bg-blue-200/20 rounded-full animate-bounce"></div>
        <div class="absolute top-32 right-20 w-16 h-16 bg-blue-300/15 rounded-lg animate-pulse"></div>
        <div class="absolute bottom-20 left-20 w-24 h-24 bg-blue-100/25 rounded-full animate-ping"></div>
        <div class="absolute bottom-40 right-10 w-12 h-12 bg-blue-400/20 rounded-lg animate-spin"></div>
    </div>

    <!-- Main Content -->
    <div class="relative z-10 pt-20 sm:pt-24 min-h-screen">
        <div class="max-w-4xl mx-auto p-4 sm:p-6 md:p-8 lg:p-12">
            <!-- Header Section -->
            <div class="text-center mb-8 animate-fade-in">
                <div class="inline-flex items-center space-x-3 bg-white/80 backdrop-blur-sm rounded-full px-6 py-3 shadow-lg mb-4">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-blue-800 rounded-full flex items-center justify-center">
                        <i class="bi bi-pencil-square text-white text-sm"></i>
                    </div>
                    <span class="text-blue-800 font-semibold">Edit Motor</span>
                </div>
                <h1 class="font-bold text-3xl sm:text-4xl md:text-5xl text-blue-900 mb-2">
                    Update Data Motor
                </h1>
                <p class="text-gray-600 text-sm sm:text-base">
                    Perbarui informasi motor dengan data terbaru
                </p>
            </div>

            <!-- Form Container -->
            <div class="bg-white/90 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 overflow-hidden animate-slide-up">
                <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-6">
                    <h2 class="text-white text-xl font-semibold flex items-center space-x-2">
                        <i class="bi bi-gear-fill"></i>
                        <span>Form Edit Motor</span>
                    </h2>
                </div>

                <form action="{{ route('motor.update', $motor->id) }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <!-- Motor Name -->
                    <div class="form-group animate-card-appear" style="animation-delay: 0.1s">
                        <label for="nama_motor" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center space-x-2">
                            <i class="bi bi-tag-fill text-blue-600"></i>
                            <span>Nama Motor</span>
                        </label>
                        <input type="text" 
                               name="nama_motor" 
                               id="nama_motor" 
                               value="{{ old('nama_motor', $motor->nama_motor) }}"
                               required 
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-200 bg-white/80 backdrop-blur-sm hover:border-blue-300"
                               placeholder="Masukkan nama motor...">
                    </div>

                    <!-- Price -->
                    <div class="form-group animate-card-appear" style="animation-delay: 0.2s">
                        <label for="harga_motor" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center space-x-2">
                            <i class="bi bi-currency-dollar text-green-600"></i>
                            <span>Harga Motor</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500 font-medium">Rp</span>
                            <input type="number" 
                                   name="harga_motor" 
                                   id="harga_motor" 
                                   value="{{ old('harga_motor', $motor->harga_motor) }}"
                                   required 
                                   class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-200 bg-white/80 backdrop-blur-sm hover:border-blue-300"
                                   placeholder="0">
                        </div>
                    </div>

                    <!-- Year and Mileage Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Year -->
                        <div class="form-group animate-card-appear" style="animation-delay: 0.3s">
                            <label for="tahun_motor" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center space-x-2">
                                <i class="bi bi-calendar-event text-purple-600"></i>
                                <span>Tahun Motor</span>
                            </label>
                            <input type="number" 
                                   name="tahun_motor" 
                                   id="tahun_motor" 
                                   value="{{ old('tahun_motor', $motor->tahun_motor) }}"
                                   required 
                                   min="1990" 
                                   max="{{ date('Y') + 1 }}"
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-200 bg-white/80 backdrop-blur-sm hover:border-blue-300"
                                   placeholder="2020">
                        </div>

                        <!-- Mileage -->
                        <div class="form-group animate-card-appear" style="animation-delay: 0.4s">
                            <label for="km_motor" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center space-x-2">
                                <i class="bi bi-speedometer2 text-orange-600"></i>
                                <span>Kilometer Motor</span>
                            </label>
                            <div class="relative">
                                <input type="number" 
                                       name="km_motor" 
                                       id="km_motor" 
                                       value="{{ old('km_motor', $motor->km_motor) }}"
                                       required 
                                       class="w-full px-4 pr-12 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-200 bg-white/80 backdrop-blur-sm hover:border-blue-300"
                                       placeholder="50000">
                                <span class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500 font-medium">Km</span>
                            </div>
                        </div>
                    </div>

                    <!-- Current Image Display -->
                    @if($motor->gambar_motor)
                    <div class="form-group animate-card-appear" style="animation-delay: 0.5s">
                        <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center space-x-2">
                            <i class="bi bi-image text-indigo-600"></i>
                            <span>Gambar Saat Ini</span>
                        </label>
                        <div class="bg-gray-50 rounded-xl p-4 border-2 border-dashed border-gray-200">
                            <img src="{{ asset('storage/'. $motor->gambar_motor) }}" 
                                 alt="Current motor image" 
                                 class="w-32 h-32 object-cover rounded-lg shadow-md mx-auto">
                        </div>
                    </div>
                    @endif

                    <!-- Image Upload -->
                    <div class="form-group animate-card-appear" style="animation-delay: 0.6s">
                        <label for="gambar_motor" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center space-x-2">
                            <i class="bi bi-camera-fill text-pink-600"></i>
                            <span>Gambar Motor Baru (Opsional)</span>
                        </label>
                        <div class="relative">
                            <input type="file" 
                                   name="gambar_motor" 
                                   id="gambar_motor" 
                                   accept=".jpg,.jpeg,.png,.webp" 
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-200 bg-white/80 backdrop-blur-sm hover:border-blue-300 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            <p class="text-xs text-gray-500 mt-2">Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB</p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 pt-6 animate-card-appear" style="animation-delay: 0.7s">
                        <button type="submit" 
                                class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-3 rounded-xl font-semibold hover:from-blue-700 hover:to-blue-800 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 flex items-center justify-center space-x-2">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Update Motor</span>
                        </button>
                        
                        <a href="{{ route('motor.show', $motor->id) }}" 
                           class="flex-1 bg-gray-100 text-gray-700 px-6 py-3 rounded-xl font-semibold hover:bg-gray-200 transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 flex items-center justify-center space-x-2 border border-gray-200">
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

        .animate-card-appear {
            animation: cardAppear 0.6s ease-out both;
        }

        /* Form Focus Effects */
        .form-group input:focus {
            transform: translateY(-1px);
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
    </style>

    <!-- JavaScript -->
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

        // Form validation and preview
        document.getElementById('gambar_motor').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const fileSize = file.size / 1024 / 1024; // Convert to MB
                if (fileSize > 2) {
                    alert('Ukuran file terlalu besar! Maksimal 2MB');
                    e.target.value = '';
                }
            }
        });
    </script>
@endsection

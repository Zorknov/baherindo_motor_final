@extends('layouts.main')

@section('title', 'Welcome to Baherindo Motor')

@section('content')
   
    <!-- Animated Background -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0 mt-">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-white to-blue-100"></div>
        
        <!-- Floating Text Animation -->
        <div class="absolute inset-0">
            <div class="floating-text text-1 absolute text-blue-200/20 font-bold text-6xl md:text-8xl lg:text-9xl select-none">
                BAHERINDO
            </div>
            <div class="floating-text text-2 absolute text-blue-300/15 font-bold text-4xl md:text-6xl lg:text-7xl select-none">
                MOTOR
            </div>
            <div class="floating-text text-3 absolute text-blue-200/25 font-bold text-5xl md:text-7xl lg:text-8xl select-none">
                BEKASI
            </div>
            <div class="floating-text text-4 absolute text-blue-100/30 font-bold text-3xl md:text-5xl lg:text-6xl select-none">
                SECOND
            </div>
            <div class="floating-text text-5 absolute text-blue-300/20 font-bold text-4xl md:text-6xl lg:text-7xl select-none">
                QUALITY
            </div>
        </div>

        <!-- Geometric Shapes -->
        <div class="absolute top-10 left-10 w-20 h-20 bg-blue-200/20 rounded-full animate-bounce"></div>
        <div class="absolute top-32 right-20 w-16 h-16 bg-blue-300/15 rounded-lg animate-pulse"></div>
        <div class="absolute bottom-20 left-20 w-24 h-24 bg-blue-100/25 rounded-full animate-ping"></div>
        <div class="absolute bottom-40 right-10 w-12 h-12 bg-blue-400/20 rounded-lg animate-spin"></div>
    </div>

    <!-- Main Content -->
    <!-- Added top padding to account for fixed navbar -->
    <div class="relative z-10 p-4 sm:p-6 md:p-8 lg:p-12 pt-20 sm:pt-24 mt-20">
        <div class="text-center mb-8">
            <h1 class="font-bold text-3xl sm:text-4xl md:text-5xl lg:text-6xl text-blue-900 mb-4 animate-fade-in">
                Baherindo Motor
            </h1>
            <p class="text-sm sm:text-base md:text-lg text-neutral-600 max-w-2xl mx-auto animate-slide-up">
                Jual beli motor second berkualitas di Bekasi
            </p>
        </div>

        <!-- Motor Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 md:gap-6">
            @foreach ($motor as $index => $m)
            <div class="max-w-sm mx-auto bg-white shadow-lg rounded-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 animate-card-appear" 
                 style="animation-delay: {{ $index * 0.1 }}s">
                <a href="{{ route('motor.show', $m->id) }}" class="cursor-pointer block">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('storage/'. $m->gambar_motor) }}" 
                             alt="gambar motor" 
                             class="w-full h-40 sm:h-48 object-cover transition-transform duration-300 hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    
                    <div class="p-3 sm:p-4">
                        <h1 class="font-bold text-lg sm:text-xl text-blue-900 mb-2">
                            Rp {{ number_format($m['harga_motor'], 0, ',', '.') }}
                        </h1>
                        <h2 class="text-base sm:text-lg font-medium text-gray-800 mb-3 line-clamp-2">
                            {{ $m['nama_motor'] }}
                        </h2>
                        <div class="flex gap-3 text-neutral-500 text-xs sm:text-sm">
                            <span class="flex items-center gap-1">
                                <i class="bi bi-calendar"></i>
                                {{ $m['tahun_motor'] }}
                            </span>
                            <span class="flex items-center gap-1">
                                <i class="bi bi-speedometer2"></i>
                                {{ $m['km_motor'] }} Km
                            </span>
                        </div>
                    </div>
                </a>
                
                <div class="bg-blue-900 px-4 flex items-center justify-between py-3 hover:bg-blue-800 transition-all duration-300 cursor-pointer group">
                    <i class="bi bi-whatsapp text-lg sm:text-xl text-white group-hover:animate-bounce"></i>
                    <a href="https://wa.me/6287749299542" class="text-white text-xs sm:text-sm font-medium">
                        Gass Chat WA
                    </a>
                    <i class="bi bi-arrow-right text-lg sm:text-xl text-white group-hover:translate-x-1 transition-transform duration-300"></i>
                </div>
            </div>
            @endforeach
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
                transform: translateY(50px) scale(0.9); 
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

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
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
@endsection

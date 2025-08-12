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
                    <a href="{{ url('/') }}" class="text-gray-700 hover:text-blue-600 font-medium transition-colors duration-200 relative group">
                        Beranda
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-200 group-hover:w-full"></span>
                    </a>
                    <a href="{{ url('/') }}" class="text-gray-700 hover:text-blue-600 font-medium transition-colors duration-200 relative group">
                        Motor
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-200 group-hover:w-full"></span>
                    </a>
                    <a href="{{ url('/about') }}" class="text-gray-700 hover:text-blue-600 font-medium transition-colors duration-200 relative group">
                        Tentang
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-200 group-hover:w-full"></span>
                    </a>
                    <a href="{{ url('/contact') }}" class="text-gray-700 hover:text-blue-600 font-medium transition-colors duration-200 relative group">
                        Kontak
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-200 group-hover:w-full"></span>
                    </a>
                </div>

                <!-- CTA Button & Mobile Menu -->
                <div class="flex items-center space-x-4">
                    <!-- WhatsApp Button -->
                    <a href="https://wa.me/6287749299542" class="hidden sm:flex items-center space-x-2 bg-gradient-to-r from-green-500 to-green-600 text-white px-4 py-2 rounded-full font-medium hover:from-green-600 hover:to-green-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <i class="bi bi-whatsapp text-lg"></i>
                        <span class="text-sm">Ki Baher</span>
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
                <a href="{{ url('/') }}" class="block text-gray-700 hover:text-blue-600 font-medium py-2 transition-colors duration-200">Beranda</a>
                <a href="{{ url('/') }}" class="block text-gray-700 hover:text-blue-600 font-medium py-2 transition-colors duration-200">Motor</a>
                <a href="{{ url('/about') }}" class="block text-gray-700 hover:text-blue-600 font-medium py-2 transition-colors duration-200">Tentang</a>
                <a href="{{ url('/contact') }}" class="block text-gray-700 hover:text-blue-600 font-medium py-2 transition-colors duration-200">Kontak</a>
                <a href="{{ url('/') }}" class="flex items-center space-x-2 bg-gradient-to-r from-green-500 to-green-600 text-white px-4 py-2 rounded-full font-medium w-fit mt-3">
                    <i class="bi bi-whatsapp"></i>
                    <span>Chat WhatsApp</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Added JavaScript for mobile menu toggle -->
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
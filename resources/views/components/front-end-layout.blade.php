<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Supasteel - Strong Foundations' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Yantramanav:wght@100;300;400;500;700;900&display=swap"
        rel="stylesheet">

</head>

<body class="font-yantramanav bg-white text-wilmer-body">
    <!-- Top Bar -->
    <div class="bg-white border-b border-gray-100 hidden lg:block">
        <div class="container mx-auto px-6 py-2 flex justify-between items-center text-sm font-light">
            <div class="flex items-center space-x-6">
                <div class="flex items-center">
                    <i class="fas fa-phone-alt text-wilmer-orange mr-2"></i>
                    <span>+234(0)206-229-3563, +234 (0)803-491-4058</span>
                </div>
                <div class="flex items-center border-l border-gray-200 pl-6 h-4">
                    <i class="fas fa-envelope text-wilmer-orange mr-2"></i>
                    <span>info@supasteel.com.ng</span>
                </div>
                <div class="flex items-center border-l border-gray-200 pl-6 h-4">
                    <i class="fas fa-clock text-wilmer-orange mr-2"></i>
                    <span>Mon - Sat 8:00 - 5:00, Sunday - CLOSED</span>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <a href="#" class="hover:text-wilmer-orange transition-colors"><i
                        class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
    </div>

    <!-- Header/Navigation -->
    <header class="sticky-header sticky top-0 left-0 right-0 z-50 bg-white border-b border-gray-50">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <!-- Logo area with orange background -->
            <div class="flex items-center">
                <div class="bg-wilmer-white px-4 py-3 lg:px-8 lg:py-6">
                    <a href="/" class="text-white text-3xl font-black uppercase tracking-tighter">
                        <img src="{{ asset('assets/images/logo-transparent.png') }}" alt="Supasteel" class="h-12 lg:h-auto w-auto">
                    </a>
                </div>
            </div>

            <!-- Desktop Navigation -->
            <nav
                class="hidden lg:flex items-center space-x-8 uppercase font-bold text-sm tracking-widest text-wilmer-heading h-full">
                <a href="{{ route('home') }}"
                    class="nav-link-hover py-8 {{ request()->routeIs('home') ? 'text-wilmer-orange border-b-2 border-wilmer-orange' : 'hover:text-wilmer-orange transition-colors' }}">Home</a>
                <a href="{{ route('about') }}"
                    class="nav-link-hover py-8 {{ request()->routeIs('about') ? 'text-wilmer-orange border-b-2 border-wilmer-orange' : 'hover:text-wilmer-orange transition-colors' }}">About
                    Us</a>
                <a href="{{ route('projects') }}"
                    class="nav-link-hover py-8 {{ request()->routeIs('projects') ? 'text-wilmer-orange border-b-2 border-wilmer-orange' : 'hover:text-wilmer-orange transition-colors' }}">Our
                    Portfolio</a>
                <a href="{{ route('services') }}"
                    class="nav-link-hover py-8 {{ request()->routeIs('services') ? 'text-wilmer-orange border-b-2 border-wilmer-orange' : 'hover:text-wilmer-orange transition-colors' }}">Our
                    Specialization</a>
                <a href="{{ route('contact') }}"
                    class="nav-link-hover py-8 {{ request()->routeIs('contact') ? 'text-wilmer-orange border-b-2 border-wilmer-orange' : 'hover:text-wilmer-orange transition-colors' }}">Contact
                    Us</a>

            </nav>

            <!-- Utility Icons -->
            <div class="flex items-center space-x-4 text-wilmer-heading">
                <button class="hover:text-wilmer-orange transition-colors hidden lg:block">
                    <i class="fas fa-search text-lg"></i>
                </button>
                <!-- Mobile hamburger -->
                <button id="mobile-menu-button" class="lg:hidden flex flex-col justify-center items-center w-10 h-10 space-y-1.5" aria-label="Open menu">
                    <span class="block w-6 h-0.5 bg-wilmer-heading transition-all duration-300"></span>
                    <span class="block w-6 h-0.5 bg-wilmer-heading transition-all duration-300"></span>
                    <span class="block w-4 h-0.5 bg-wilmer-heading transition-all duration-300"></span>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div id="mobile-menu"
            class="hidden lg:hidden bg-white border-t border-gray-100 py-6 px-6 absolute w-full shadow-xl z-50">
            <div class="flex flex-col space-y-5 uppercase font-bold text-sm tracking-widest">
                <a href="{{ route('home') }}"
                    class="{{ request()->routeIs('home') ? 'text-wilmer-orange' : 'hover:text-wilmer-orange transition-colors' }}">Home</a>
                <a href="{{ route('about') }}"
                    class="{{ request()->routeIs('about') ? 'text-wilmer-orange' : 'hover:text-wilmer-orange transition-colors' }}">About
                    us</a>
                <a href="{{ route('contact') }}"
                    class="{{ request()->routeIs('contact') ? 'text-wilmer-orange' : 'hover:text-wilmer-orange transition-colors' }}">Contact
                    us</a>
                <a href="{{ route('projects') }}"
                    class="{{ request()->routeIs('projects') ? 'text-wilmer-orange' : 'hover:text-wilmer-orange transition-colors' }}">Our Portfolio</a>
                <a href="{{ route('services') }}"
                    class="{{ request()->routeIs('services') ? 'text-wilmer-orange' : 'hover:text-wilmer-orange transition-colors' }}">Our Specialization</a>

            </div>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <!-- Main Footer -->
    <footer class="bg-wilmer-navy text-white pt-20 pb-10 mt-20">
        <div
            class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 border-b border-white/5 pb-16">

            <!-- Our Specialization Column -->
            <div>
                <h3 class="text-xl font-bold mb-8">Our Specialization</h3>
                <ul class="space-y-4 text-white text-sm">
                    <li><a href="#" class="hover:text-wilmer-orange transition-colors">Steel Fabrication</a></li>
                    <li><a href="#" class="hover:text-wilmer-orange transition-colors">Static Equipment Repair</a></li>
                    <li><a href="#" class="hover:text-wilmer-orange transition-colors">Rotating Equipment Repair</a></li>
                    <li><a href="#" class="hover:text-wilmer-orange transition-colors">Pipelines</a></li>
                </ul>
            </div>

            <!-- Quick Links Column -->
            <div>
                <h3 class="text-xl font-bold mb-8">Quick Links</h3>
                <ul class="space-y-4 text-white text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-wilmer-orange transition-colors">Home</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-wilmer-orange transition-colors">About Us</a></li>
                    <li><a href="{{ route('projects') }}" class="hover:text-wilmer-orange transition-colors">Our Portfolio</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-wilmer-orange transition-colors">Our Specialization</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-wilmer-orange transition-colors">Contact</a></li>
                </ul>
            </div>

            <!-- Contact Us Column -->
            <div>
                <h3 class="text-xl font-bold mb-8">Contact Us</h3>
                <div class="space-y-4 text-white text-sm">
                    <div class="flex items-center">
                        <i class="fas fa-phone text-wilmer-orange mr-4"></i>
                        <span>+234(0)206-229-3563</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-mobile-alt text-wilmer-orange mr-4"></i>
                        <span>+234(0)803-491-4058</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-envelope text-wilmer-orange mr-4"></i>
                        <span>info@supasteel.com.ng</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fab fa-linkedin text-wilmer-orange mr-4"></i>
                        <span>Supasteel Limited</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-clock text-wilmer-orange mr-4"></i>
                        <span>Mon - Sat 8:00 - 17:30</span>
                    </div>
                </div>
            </div>

            <!-- Our Headquarters Column -->
            <div>
                <h3 class="text-xl font-bold mb-8">Our Headquarters</h3>
                <div class="space-y-4 text-white text-sm">
                    <div class="flex items-start">
                        <i class="fas fa-map-marker-alt text-wilmer-orange mt-1 mr-4"></i>
                        <span>
                            Supasteel Limited<br>
                            19a Inuwa Abdulkadir Road, Off PAN Drive,<br>
                            Kakuri Industrial Layout, Kaduna South,<br>
                            Kaduna State,<br>
                            Nigeria
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div
            class="container mx-auto px-6 py-8 flex flex-col md:flex-row justify-between items-center text-sm font-light">
            <div class="flex items-center mb-6 md:mb-0">
                <div class="bg-wilmer-orange px-6 py-3 mr-8">
                    <span class="text-white font-black uppercase text-xl">SUPASTEEL</span>
                </div>
                <p class="text-gray-500">&copy; {{ date('Y') }} SUPASTEEL LIMITED, All Rights Reserved</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="#" aria-label="LinkedIn"
                    class="social-icon w-11 h-11 flex items-center justify-center rounded-full text-white text-lg shadow-lg hover:scale-110 active:scale-95 hover:shadow-xl transition-all duration-200"
                    style="background:#0A66C2;">
                    <i class="fab fa-linkedin-in"></i>
                </a>
                <a href="#" aria-label="Facebook"
                    class="social-icon w-11 h-11 flex items-center justify-center rounded-full text-white text-lg shadow-lg hover:scale-110 active:scale-95 hover:shadow-xl transition-all duration-200"
                    style="background:#1877F2;">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="#" aria-label="X (Twitter)"
                    class="social-icon w-11 h-11 flex items-center justify-center rounded-full text-white text-lg shadow-lg hover:scale-110 active:scale-95 hover:shadow-xl transition-all duration-200"
                    style="background:#1a1a1a;">
                    <i class="fab fa-x-twitter"></i>
                </a>
                <a href="#" aria-label="Instagram"
                    class="social-icon w-11 h-11 flex items-center justify-center rounded-full text-white text-lg shadow-lg hover:scale-110 active:scale-95 hover:shadow-xl transition-all duration-200"
                    style="background:linear-gradient(45deg,#F58529,#DD2A7B,#8134AF,#515BD4);">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="#" aria-label="YouTube"
                    class="social-icon w-11 h-11 flex items-center justify-center rounded-full text-white text-lg shadow-lg hover:scale-110 active:scale-95 hover:shadow-xl transition-all duration-200"
                    style="background:#FF0000;">
                    <i class="fab fa-youtube"></i>
                </a>
            </div>
        </div>
    </footer>

    <!-- Back to top button -->
    <button id="back-to-top"
        class="fixed bottom-6 right-6 bg-wilmer-orange text-white w-12 h-12 flex items-center justify-center hover:bg-black transition-colors opacity-0 invisible duration-300">
        <i class="fas fa-chevron-up"></i>
    </button>

    <script>
        // Sticky Header scroll effect
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.sticky-header');
            const backToTop = document.getElementById('back-to-top');

            if (window.scrollY > 50) {
                header.classList.add('scrolled');
                backToTop.classList.remove('opacity-0', 'invisible');
            } else {
                header.classList.remove('scrolled');
                backToTop.classList.add('opacity-0', 'invisible');
            }
        });

        // Mobile menu toggle
        const mobileBtn = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        if (mobileBtn && mobileMenu) {
            mobileBtn.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');
                const spans = mobileBtn.querySelectorAll('span');
                mobileMenu.classList.contains('hidden')
                    ? spans[2].classList.remove('w-6') || spans[2].classList.add('w-4')
                    : spans[2].classList.remove('w-4') || spans[2].classList.add('w-6');
            });
        }

        // Back to top click
        document.getElementById('back-to-top')?.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>
</body>

</html>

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
                    <span>+(234) 62-293563, +(234)803-310-9741</span>
                </div>
                <div class="flex items-center border-l border-gray-200 pl-6 h-4">
                    <i class="fas fa-envelope text-wilmer-orange mr-2"></i>
                    <span>info@supasteel.com.ng</span>
                </div>
                <div class="flex items-center border-l border-gray-200 pl-6 h-4">
                    <i class="fas fa-clock text-wilmer-orange mr-2"></i>
                    <span>Mon - Sat 8:00 - 17:30, Sunday - CLOSED</span>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <a href="#" class="hover:text-wilmer-orange transition-colors"><i
                        class="fab fa-facebook-f"></i></a>
                <a href="#" class="hover:text-wilmer-orange transition-colors"><i class="fab fa-vimeo-v"></i></a>
                <a href="#" class="hover:text-wilmer-orange transition-colors"><i class="fab fa-twitter"></i></a>
                <a href="#" class="hover:text-wilmer-orange transition-colors"><i
                        class="fab fa-pinterest-p"></i></a>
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
                <div class="bg-wilmer-white px-8 py-6">
                    <a href="/" class="text-white text-3xl font-black uppercase tracking-tighter">
                        <img src="{{ asset('assets/images/logo-transparent.png') }}" alt="Supasteel">

                    </a>
                </div>
            </div>

            <!-- Desktop Navigation -->
            <nav
                class="hidden lg:flex items-center space-x-8 uppercase font-bold text-sm tracking-widest text-wilmer-heading h-full">
                <a href="{{ route('home') }}"
                    class="nav-link-hover py-8 text-wilmer-orange border-b-2 border-wilmer-orange">Home</a>
                <a href="{{ route('about') }}"
                    class="nav-link-hover py-8 hover:text-wilmer-orange transition-colors">About</a>
                <a href="{{ route('contact') }}"
                    class="nav-link-hover py-8 hover:text-wilmer-orange transition-colors">Contact</a>
                <a href="{{ route('projects') }}"
                    class="nav-link-hover py-8 hover:text-wilmer-orange transition-colors">Projects</a>
                <a href="{{ route('services') }}"
                    class="nav-link-hover py-8 hover:text-wilmer-orange transition-colors">Services</a>

            </nav>

            <!-- Utility Icons -->
            <div class="flex items-center space-x-6 text-wilmer-heading">
                <button class="hover:text-wilmer-orange transition-colors">
                    <i class="fas fa-search text-lg"></i>
                </button>

                <button id="mobile-menu-button" class="lg:hidden text-wilmer-heading">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
                <button class="hidden lg:block bg-wilmer-orange p-3 -mr-6 hover:bg-black transition-colors">
                    <div class="flex flex-col space-y-1 w-6 items-end">
                        <div class="w-full h-0.5 bg-white"></div>
                        <div class="w-2/3 h-0.5 bg-white"></div>
                        <div class="w-full h-0.5 bg-white"></div>
                    </div>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div id="mobile-menu"
            class="hidden lg:hidden bg-white border-t border-gray-100 py-4 px-6 absolute w-full shadow-lg">
            <div class="flex flex-col space-y-4 uppercase font-bold text-sm tracking-widest">
                <a href="{{ route('home') }}" class="text-wilmer-orange">Home</a>
                <a href="{{ route('about') }}" class="hover:text-wilmer-orange transition-colors">About us</a>
                <a href="{{ route('contact') }}" class="hover:text-wilmer-orange transition-colors">Contact us</a>
                <a href="{{ route('projects') }}" class="hover:text-wilmer-orange transition-colors">Projects</a>
                <a href="{{ route('services') }}" class="hover:text-wilmer-orange transition-colors">Services</a>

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
            <!-- About Column -->
            <div>
                <h3 class="text-xl font-bold mb-8"> SUPASTEEL NIG. LTD</h3>
                <p class="text-gray-400 text-sm leading-relaxed mb-6">
                    Supasteel Nigeria Limited is a wholly indigenous engineering, procurement, and construction company
                    providing
                    fabrication, installation, maintenance, and shutdown services to the oil and gas industry since
                    1984.
                </p>
                <div class="flex items-center text-gray-400 text-sm">
                    <i class="fas fa-clock text-wilmer-orange mr-3"></i>
                    <div>
                        <p>Mon - Sat 8:00 - 17:30</p>
                        <p>Sunday - CLOSED</p>
                    </div>
                </div>
            </div>

            <!-- Services Column -->
            <div>
                <h3 class="text-xl font-bold mb-8">Our Specialization</h3>
                <ul class="space-y-4 text-gray-400 text-sm">
                    <li><a href="#" class="hover:text-wilmer-orange transition-colors">Engineering & Design
                            Services</a></li>
                    <li><a href="#" class="hover:text-wilmer-orange transition-colors">Fabrication &
                            Manufacturing</a></li>
                    <li><a href="#" class="hover:text-wilmer-orange transition-colors">Plant Maintenance &
                            Shutdown Works</a></li>
                    <li><a href="#" class="hover:text-wilmer-orange transition-colors">Static & Rotating Equipment
                            Repairs</a></li>
                    <li><a href="#" class="hover:text-wilmer-orange transition-colors">EPC Services for Oil &
                            Gas</a></li>
                </ul>
            </div>

            <!-- Location Column -->
            <div>
                <h3 class="text-xl font-bold mb-8">Office in New York</h3>
                <div class="space-y-4 text-gray-400 text-sm">
                    <div class="flex items-start">
                        <i class="fas fa-map-marker-alt text-wilmer-orange mt-1 mr-4"></i>
                        <span>
                            Supasteel Nigeria Limited<br>
                            Industrial Layout, Port Harcourt,<br>
                            Rivers State, Nigeria
                        </span>
                    </div>
                    <div class="flex flex-col space-y-1">
                        <div class="flex items-center">
                            <i class="fas fa-phone-alt text-wilmer-orange mr-4"></i>
                            <span>+234 (0) 803 000 0000</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-phone-alt text-wilmer-orange mr-4"></i>
                            <span>+234 (0) 803 000 0000</span>
                        </div>
                    </div>
                    <div class="flex flex-col space-y-1">

                        <div class="flex items-center">
                            <i class="fas fa-envelope text-wilmer-orange mr-4"></i>
                            <span>info@supasteel.com.ng</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Locations Map/Dots -->
            <div>
                <h3 class="text-xl font-bold mb-8">Our Locations</h3>
                <div class="relative opacity-30 invert">
                    <!-- Placeholder for the map dots graphic from the image -->
                    <div class="h-32 bg-contain bg-no-repeat bg-center"
                        style="background-image: url('https://wilmer.qodeinteractive.com/wp-content/uploads/2019/01/footer-map.png')">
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
                <p class="text-gray-500">&copy; {{ date('Y') }} SUPASTEEL NIG. LTD., All Rights Reserved</p>
            </div>
            <div class="flex items-center space-x-8">
                <a href="#" class="text-gray-400 hover:text-white transition-colors"><i
                        class="fab fa-facebook-f text-lg"></i></a>
                <a href="#" class="text-gray-400 hover:text-white transition-colors"><i
                        class="fab fa-pinterest-p text-lg"></i></a>
                <a href="#" class="text-gray-400 hover:text-white transition-colors"><i
                        class="fab fa-twitter text-lg"></i></a>
                <a href="#" class="text-gray-400 hover:text-white transition-colors"><i
                        class="fab fa-linkedin-in text-lg"></i></a>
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
        document.getElementById('mobile-menu-button')?.addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        });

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

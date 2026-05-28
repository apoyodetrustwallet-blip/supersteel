<x-front-end-layout title="Our Projects - Wilmēr">
    <!-- Hero Section -->
    <section class="relative h-[50vh] flex items-center justify-center bg-gray-900 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=2070"
                alt="Our Projects" class="w-full h-full object-cover opacity-40">
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 to-wilmer-dark/80"></div>
        </div>

        <div class="container mx-auto px-6 relative z-10 text-center">
            <h1 class="font-playfair text-5xl md:text-7xl font-bold text-white mb-6">Our Projects</h1>
            <div
                class="flex justify-center items-center space-x-3 text-sm md:text-base font-yantramanav tracking-widest uppercase text-gray-300">
                <a href="{{ route('home') }}" class="hover:text-wilmer-orange transition-colors">Home</a>
                <span class="text-wilmer-orange">•</span>
                <span class="text-white">Projects</span>
            </div>
        </div>
    </section>

    <!-- Projects Grid -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <span class="text-wilmer-orange font-bold uppercase tracking-widest text-sm">Our Work</span>
                <h2 class="font-playfair text-4xl md:text-5xl font-bold text-wilmer-heading mt-3 mb-6">Featured
                    Portfolio</h2>
                <div class="w-24 h-1 bg-wilmer-orange mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Project 1 -->
                <div class="group relative overflow-hidden rounded-lg shadow-lg">
                    <img src="https://images.unsplash.com/photo-1541888946425-d81bb19480c5?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=1000"
                        alt="Modern Office Complex"
                        class="w-full h-80 object-cover transition-transform duration-700 group-hover:scale-110">
                    <div
                        class="absolute inset-0 bg-wilmer-dark/90 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col justify-center items-center text-center p-6">
                        <span
                            class="text-wilmer-orange font-bold uppercase tracking-widest text-sm mb-2 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">Commercial</span>
                        <h3
                            class="font-playfair text-3xl font-bold text-white mb-4 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500 delay-100">
                            Modern Office Complex</h3>
                        <a href="#"
                            class="inline-block border border-white text-white px-6 py-2 uppercase tracking-widest text-xs hover:bg-white hover:text-black transition-all duration-300 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500 delay-200">View
                            Project</a>
                    </div>
                </div>

                <!-- Project 2 -->
                <div class="group relative overflow-hidden rounded-lg shadow-lg">
                    <img src="https://images.unsplash.com/photo-1503387762-592e5a912b74?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=1000"
                        alt="Luxury Residence"
                        class="w-full h-80 object-cover transition-transform duration-700 group-hover:scale-110">
                    <div
                        class="absolute inset-0 bg-wilmer-dark/90 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col justify-center items-center text-center p-6">
                        <span
                            class="text-wilmer-orange font-bold uppercase tracking-widest text-sm mb-2 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">Residential</span>
                        <h3
                            class="font-playfair text-3xl font-bold text-white mb-4 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500 delay-100">
                            Luxury Residence</h3>
                        <a href="#"
                            class="inline-block border border-white text-white px-6 py-2 uppercase tracking-widest text-xs hover:bg-white hover:text-black transition-all duration-300 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500 delay-200">View
                            Project</a>
                    </div>
                </div>

                <!-- Project 3 -->
                <div class="group relative overflow-hidden rounded-lg shadow-lg">
                    <img src="https://images.unsplash.com/photo-1517581177682-a085bb7ffb15?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=1000"
                        alt="Urban Development"
                        class="w-full h-80 object-cover transition-transform duration-700 group-hover:scale-110">
                    <div
                        class="absolute inset-0 bg-wilmer-dark/90 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col justify-center items-center text-center p-6">
                        <span
                            class="text-wilmer-orange font-bold uppercase tracking-widest text-sm mb-2 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">Urban</span>
                        <h3
                            class="font-playfair text-3xl font-bold text-white mb-4 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500 delay-100">
                            Urban Development</h3>
                        <a href="#"
                            class="inline-block border border-white text-white px-6 py-2 uppercase tracking-widest text-xs hover:bg-white hover:text-black transition-all duration-300 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500 delay-200">View
                            Project</a>
                    </div>
                </div>

                <!-- Project 4 -->
                <div class="group relative overflow-hidden rounded-lg shadow-lg">
                    <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=1000"
                        alt="Shopping Mall"
                        class="w-full h-80 object-cover transition-transform duration-700 group-hover:scale-110">
                    <div
                        class="absolute inset-0 bg-wilmer-dark/90 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col justify-center items-center text-center p-6">
                        <span
                            class="text-wilmer-orange font-bold uppercase tracking-widest text-sm mb-2 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">Commercial</span>
                        <h3
                            class="font-playfair text-3xl font-bold text-white mb-4 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500 delay-100">
                            Metro Shopping Mall</h3>
                        <a href="#"
                            class="inline-block border border-white text-white px-6 py-2 uppercase tracking-widest text-xs hover:bg-white hover:text-black transition-all duration-300 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500 delay-200">View
                            Project</a>
                    </div>
                </div>

                <!-- Project 5 -->
                <div class="group relative overflow-hidden rounded-lg shadow-lg">
                    <img src="https://images.unsplash.com/photo-1541975097447-bc6497f1cc6d?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=1000"
                        alt="Interior Renovation"
                        class="w-full h-80 object-cover transition-transform duration-700 group-hover:scale-110">
                    <div
                        class="absolute inset-0 bg-wilmer-dark/90 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col justify-center items-center text-center p-6">
                        <span
                            class="text-wilmer-orange font-bold uppercase tracking-widest text-sm mb-2 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">Interior</span>
                        <h3
                            class="font-playfair text-3xl font-bold text-white mb-4 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500 delay-100">
                            Loft Renovation</h3>
                        <a href="#"
                            class="inline-block border border-white text-white px-6 py-2 uppercase tracking-widest text-xs hover:bg-white hover:text-black transition-all duration-300 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500 delay-200">View
                            Project</a>
                    </div>
                </div>

                <!-- Project 6 -->
                <div class="group relative overflow-hidden rounded-lg shadow-lg">
                    <img src="https://images.unsplash.com/photo-1518005020251-e40561578e90?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=1000"
                        alt="Eco Housing"
                        class="w-full h-80 object-cover transition-transform duration-700 group-hover:scale-110">
                    <div
                        class="absolute inset-0 bg-wilmer-dark/90 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col justify-center items-center text-center p-6">
                        <span
                            class="text-wilmer-orange font-bold uppercase tracking-widest text-sm mb-2 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">Residential</span>
                        <h3
                            class="font-playfair text-3xl font-bold text-white mb-4 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500 delay-100">
                            Eco-Friendly Housing</h3>
                        <a href="#"
                            class="inline-block border border-white text-white px-6 py-2 uppercase tracking-widest text-xs hover:bg-white hover:text-black transition-all duration-300 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500 delay-200">View
                            Project</a>
                    </div>
                </div>
            </div>

            <div class="text-center mt-16">
                <button
                    class="inline-block border-2 border-wilmer-heading text-wilmer-heading font-bold uppercase tracking-widest px-10 py-4 hover:bg-wilmer-heading hover:text-white transition-all duration-300">
                    Load More Projects
                </button>
            </div>
        </div>
    </section>

</x-front-end-layout>

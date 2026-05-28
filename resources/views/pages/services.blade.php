<x-front-end-layout title="Services - Supasteel">
    <!-- Hero Section -->
    <section class="relative h-[50vh] flex items-center justify-center bg-gray-900 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1541888946425-d81bb19480c5?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=2070"
                alt="Our Services" class="w-full h-full object-cover opacity-40">
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 to-wilmer-dark/80"></div>
        </div>

        <div class="container mx-auto px-6 relative z-10 text-center">
            <h1 class="font-playfair text-4xl md:text-6xl lg:text-7xl font-bold text-white mb-6">Our Services</h1>
            <div
                class="flex justify-center items-center space-x-3 text-sm md:text-base font-yantramanav tracking-widest uppercase text-gray-300">
                <a href="{{ route('home') }}" class="hover:text-wilmer-orange transition-colors">Home</a>
                <span class="text-wilmer-orange">•</span>
                <span class="text-white">Services</span>
            </div>
        </div>
    </section>

    <!-- Introduction -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-6 text-center max-w-4xl">
            <span class="text-wilmer-orange font-bold uppercase tracking-widest text-sm">What We Do</span>
            <h2 class="font-playfair text-4xl md:text-5xl font-bold text-wilmer-heading mt-3 mb-6">Under Construction</h2>
            <div class="w-24 h-1 bg-wilmer-orange mx-auto mb-10"></div>
            <p class="text-wilmer-body text-lg leading-relaxed">
                We offer a diverse array of construction and architectural services tailored to meet the unique needs of
                every client. From initial concept to final handover, our team of experts ensures precision, quality,
                and excellence in every project we undertake.
            </p>
        </div>
    </section>

    <!-- Services Grid -->
    <section class="pb-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                <!-- Service 1 -->
                <div
                    class="group relative bg-white border border-gray-100 rounded-lg overflow-hidden hover:shadow-2xl transition-all duration-500">
                    <div class="aspect-w-16 aspect-h-10 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1541888946425-d81bb19480c5?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=1000"
                            alt="General Contracting"
                            class="w-full h-64 object-cover transform group-hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="p-8">
                        <div class="mb-6">
                            <i class="fas fa-hard-hat text-4xl text-wilmer-orange"></i>
                        </div>
                        <h3
                            class="font-playfair text-2xl font-bold text-wilmer-heading mb-4 group-hover:text-wilmer-orange transition-colors">
                            General Contracting</h3>
                        <p class="text-wilmer-body mb-6">We oversee the entire construction process, coordinating
                            subcontractors and ensuring projects stay on time and within budget.</p>
                        <a href="#" class="inline-flex items-center text-wilmer-orange font-bold hover:underline">
                            Read More <i
                                class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <!-- Service 2 -->
                <div
                    class="group relative bg-white border border-gray-100 rounded-lg overflow-hidden hover:shadow-2xl transition-all duration-500">
                    <div class="aspect-w-16 aspect-h-10 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1503387762-592e5a912b74?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=1000"
                            alt="Project Planning"
                            class="w-full h-64 object-cover transform group-hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="p-8">
                        <div class="mb-6">
                            <i class="fas fa-pencil-ruler text-4xl text-wilmer-orange"></i>
                        </div>
                        <h3
                            class="font-playfair text-2xl font-bold text-wilmer-heading mb-4 group-hover:text-wilmer-orange transition-colors">
                            Project Planning</h3>
                        <p class="text-wilmer-body mb-6">Detailed planning and scheduling services that lay the
                            groundwork for successful project execution and risk mitigation.</p>
                        <a href="#" class="inline-flex items-center text-wilmer-orange font-bold hover:underline">
                            Read More <i
                                class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <!-- Service 3 -->
                <div
                    class="group relative bg-white border border-gray-100 rounded-lg overflow-hidden hover:shadow-2xl transition-all duration-500">
                    <div class="aspect-w-16 aspect-h-10 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1581094794329-c8112a89af12?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=1000"
                            alt="Refurbishment"
                            class="w-full h-64 object-cover transform group-hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="p-8">
                        <div class="mb-6">
                            <i class="fas fa-tools text-4xl text-wilmer-orange"></i>
                        </div>
                        <h3
                            class="font-playfair text-2xl font-bold text-wilmer-heading mb-4 group-hover:text-wilmer-orange transition-colors">
                            Refurbishment</h3>
                        <p class="text-wilmer-body mb-6">Breathing new life into existing structures with modern
                            upgrades while preserving architectural integrity.</p>
                        <a href="#" class="inline-flex items-center text-wilmer-orange font-bold hover:underline">
                            Read More <i
                                class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <!-- Service 4 -->
                <div
                    class="group relative bg-white border border-gray-100 rounded-lg overflow-hidden hover:shadow-2xl transition-all duration-500">
                    <div class="aspect-w-16 aspect-h-10 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=1000"
                            alt="Interior Design"
                            class="w-full h-64 object-cover transform group-hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="p-8">
                        <div class="mb-6">
                            <i class="fas fa-couch text-4xl text-wilmer-orange"></i>
                        </div>
                        <h3
                            class="font-playfair text-2xl font-bold text-wilmer-heading mb-4 group-hover:text-wilmer-orange transition-colors">
                            Interior Design</h3>
                        <p class="text-wilmer-body mb-6">Creating functional, aesthetically pleasing interior spaces
                            that reflect your brand or personal style.</p>
                        <a href="#" class="inline-flex items-center text-wilmer-orange font-bold hover:underline">
                            Read More <i
                                class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <!-- Service 5 -->
                <div
                    class="group relative bg-white border border-gray-100 rounded-lg overflow-hidden hover:shadow-2xl transition-all duration-500">
                    <div class="aspect-w-16 aspect-h-10 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=1000"
                            alt="Architectural Design"
                            class="w-full h-64 object-cover transform group-hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="p-8">
                        <div class="mb-6">
                            <i class="fas fa-drafting-compass text-4xl text-wilmer-orange"></i>
                        </div>
                        <h3
                            class="font-playfair text-2xl font-bold text-wilmer-heading mb-4 group-hover:text-wilmer-orange transition-colors">
                            Architectural Design</h3>
                        <p class="text-wilmer-body mb-6">Innovative architectural solutions that balance form and
                            function, tailored to your site's specific requirements.</p>
                        <a href="#" class="inline-flex items-center text-wilmer-orange font-bold hover:underline">
                            Read More <i
                                class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <!-- Service 6 -->
                <div
                    class="group relative bg-white border border-gray-100 rounded-lg overflow-hidden hover:shadow-2xl transition-all duration-500">
                    <div class="aspect-w-16 aspect-h-10 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1517581177682-a085bb7ffb15?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=1000"
                            alt="Consulting"
                            class="w-full h-64 object-cover transform group-hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="p-8">
                        <div class="mb-6">
                            <i class="fas fa-handshake text-4xl text-wilmer-orange"></i>
                        </div>
                        <h3
                            class="font-playfair text-2xl font-bold text-wilmer-heading mb-4 group-hover:text-wilmer-orange transition-colors">
                            Construction Consulting</h3>
                        <p class="text-wilmer-body mb-6">Expert advice on feasibility, cost estimation, and project
                            management to help you make informed decisions.</p>
                        <a href="#" class="inline-flex items-center text-wilmer-orange font-bold hover:underline">
                            Read More <i
                                class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Background Section -->
    <section class="relative py-12 md:py-24 flex items-center justify-center bg-wilmer-heading overflow-hidden">
        <div class="absolute inset-0 bg-wilmer-orange/90 z-0"></div>
        <div class="absolute inset-0 z-0 opacity-10"
            style="background-image: url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=2070'); background-size: cover; background-position: center;">
        </div>

        <div class="container mx-auto px-6 relative z-10 text-center">
        </div>
    </section>

</x-front-end-layout>

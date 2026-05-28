<x-front-end-layout title="About Us - Wilmēr">
    <!-- Hero Section -->
    <section class="relative h-[60vh] flex items-center justify-center bg-gray-900 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=2070"
                alt="About Supasteel" class="w-full h-full object-cover opacity-40">
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 to-wilmer-dark/80"></div>
        </div>

        <div class="container mx-auto px-6 relative z-10 text-center">
            <h1 class="font-playfair text-5xl md:text-7xl font-bold text-white mb-6">About Us</h1>
            <div
                class="flex justify-center items-center space-x-3 text-sm md:text-base font-yantramanav tracking-widest uppercase text-gray-300">
                <a href="{{ route('home') }}" class="hover:text-wilmer-orange transition-colors">Home</a>
                <span class="text-wilmer-orange">•</span>
                <span class="text-white">About Us</span>
            </div>
        </div>
    </section>

    <!-- Our Story Section -->
    <section class="py-20 md:py-32 bg-white">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="relative group">
                    <div
                        class="absolute -inset-4 bg-wilmer-orange/10 transform translate-x-4 translate-y-4 rounded-lg transition-transform duration-500 group-hover:translate-x-6 group-hover:translate-y-6">
                    </div>
                    <div class="relative rounded-lg overflow-hidden shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1503387762-592e5a912b74?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=1000"
                            alt="Construction Site"
                            class="w-full h-[600px] object-cover transform transition-transform duration-700 group-hover:scale-105">
                    </div>
                    <!-- Experience Badge -->
                    <div class="absolute bottom-10 left-10 bg-wilmer-orange text-white p-6 rounded shadow-xl">
                        <span class="block text-5xl font-playfair font-bold leading-none">15+</span>
                        <span class="block text-sm uppercase tracking-widest mt-1">Years Experience</span>
                    </div>
                </div>

                <div class="space-y-8">
                    <div>
                        <p class="text-wilmer-orange font-bold uppercase tracking-widest text-sm mb-4">Who We Are</p>
                        <h2 class="font-playfair text-4xl md:text-5xl font-bold text-wilmer-heading mb-6 leading-tight">
                            Building Your Visions <br>Creating Reality
                        </h2>
                        <div class="w-20 h-1 bg-wilmer-orange mb-8"></div>
                    </div>

                    <div class="text-wilmer-body space-y-6 text-lg leading-relaxed">
                        <p>
                            Supasteel Limited is a wholly indigenous Engineering, Procurement, and Construction (EPC)
                            company with a strong reputation for delivering world-class solutions to the oil and gas
                            industry.
                        </p>
                        <p>
                            Our mission is simple: complete satisfaction. We understand that every project is unique,
                            and we dedicate ourselves to providing fantastic results at very competitive prices. Whether
                            it's a commercial development or a residential renovation, we are your one-stop solution.
                        </p>
                    </div>

                    <div class="pt-6 flex items-center space-x-4">
                        <div class="border-l-4 border-wilmer-orange pl-6">
                            <p class="font-playfair italic text-xl text-gray-800 mb-2">"Quality is never an accident; it
                                is always the result of intelligent effort."</p>
                            <p class="font-bold text-wilmer-heading">— John Wilmer, CEO</p>
                        </div>
                    </div>

                    <div class="pt-8">
                        <a href="#"
                            class="inline-flex items-center justify-center px-10 py-5 bg-wilmer-heading text-white font-bold uppercase tracking-widest hover:bg-wilmer-orange transition-all duration-300">
                            Our Specialization
                            <i class="fas fa-arrow-right ml-3"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section (Dark) -->
    <section class="py-24 bg-wilmer-dark text-white relative overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-5"
            style="background-image: repeating-linear-gradient(45deg, #FF5E14 0, #FF5E14 1px, transparent 0, transparent 50%); background-size: 30px 30px;">
        </div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-12 text-center divide-x divide-white/10">
                <div class="p-6 group">
                    <i
                        class="fas fa-building text-5xl text-wilmer-orange mb-6 group-hover:scale-110 transition-transform duration-300"></i>
                    <h3 class="font-playfair text-5xl font-bold mb-2">450+</h3>
                    <p class="text-gray-400 uppercase tracking-widest text-xs">Projects Completed</p>
                </div>
                <div class="p-6 group">
                    <i
                        class="fas fa-users text-5xl text-wilmer-orange mb-6 group-hover:scale-110 transition-transform duration-300"></i>
                    <h3 class="font-playfair text-5xl font-bold mb-2">98%</h3>
                    <p class="text-gray-400 uppercase tracking-widest text-xs">Happy Clients</p>
                </div>
                <div class="p-6 group">
                    <i
                        class="fas fa-hammer text-5xl text-wilmer-orange mb-6 group-hover:scale-110 transition-transform duration-300"></i>
                    <h3 class="font-playfair text-5xl font-bold mb-2">25+</h3>
                    <p class="text-gray-400 uppercase tracking-widest text-xs">Awards Won</p>
                </div>
                <div class="p-6 group">
                    <i
                        class="fas fa-hard-hat text-5xl text-wilmer-orange mb-6 group-hover:scale-110 transition-transform duration-300"></i>
                    <h3 class="font-playfair text-5xl font-bold mb-2">50+</h3>
                    <p class="text-gray-400 uppercase tracking-widest text-xs">Expert Engineers</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our History Section -->
    <section class="py-24 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <span class="text-wilmer-orange font-bold uppercase tracking-widest text-sm">Where It Started</span>
                <h2 class="font-playfair text-4xl md:text-5xl font-bold text-wilmer-heading mt-3 mb-6">Our History</h2>
                <div class="w-24 h-1 bg-wilmer-orange mx-auto"></div>
            </div>

            <div class="max-w-4xl mx-auto relative px-4">
                <!-- Center Line -->
                <div class="absolute left-1/2 transform -translate-x-1/2 w-0.5 bg-gray-200 h-full hidden md:block">
                </div>

                <!-- Timeline Item 1 -->
                <div class="relative flex flex-col md:flex-row items-center justify-between mb-16 group">
                    <div class="w-full md:w-5/12 text-center md:text-right order-2 md:order-1 pr-0 md:pr-10">
                        <span
                            class="inline-block px-4 py-2 bg-wilmer-orange text-white font-bold rounded mb-4">2008</span>
                        <h3 class="font-playfair text-2xl font-bold text-wilmer-heading mb-3">Company Founded</h3>
                        <p class="text-gray-600 leading-relaxed">Wilmer Construction was established with a small team
                            but a big vision to revolutionize the local construction industry.</p>
                    </div>
                    <div
                        class="absolute left-1/2 transform -translate-x-1/2 w-8 h-8 rounded-full border-4 border-white bg-wilmer-orange shadow-lg z-10 hidden md:block group-hover:scale-125 transition-transform duration-300">
                    </div>
                    <div class="w-full md:w-5/12 order-1 md:order-2 pl-0 md:pl-10 mb-8 md:mb-0">
                        <div class="overflow-hidden rounded-lg shadow-xl">
                            <img src="https://images.unsplash.com/photo-1503387762-592e5a912b74?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=600"
                                alt="Founding"
                                class="w-full h-48 object-cover transform group-hover:scale-110 transition-transform duration-500">
                        </div>
                    </div>
                </div>

                <!-- Timeline Item 2 -->
                <div class="relative flex flex-col md:flex-row items-center justify-between mb-16 group">
                    <div class="w-full md:w-5/12 order-1 md:order-1 pr-0 md:pr-10 mb-8 md:mb-0">
                        <div class="overflow-hidden rounded-lg shadow-xl">
                            <img src="https://images.unsplash.com/photo-1541888946425-d81bb19480c5?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=600"
                                alt="Expansion"
                                class="w-full h-48 object-cover transform group-hover:scale-110 transition-transform duration-500">
                        </div>
                    </div>
                    <div
                        class="absolute left-1/2 transform -translate-x-1/2 w-8 h-8 rounded-full border-4 border-white bg-wilmer-heading shadow-lg z-10 hidden md:block group-hover:scale-125 transition-transform duration-300">
                    </div>
                    <div class="w-full md:w-5/12 text-center md:text-left order-2 md:order-2 pl-0 md:pl-10">
                        <span
                            class="inline-block px-4 py-2 bg-wilmer-heading text-white font-bold rounded mb-4">2015</span>
                        <h3 class="font-playfair text-2xl font-bold text-wilmer-heading mb-3">Major Expansion</h3>
                        <p class="text-gray-600 leading-relaxed">Expanded operations to cover the entire Tri-state area,
                            taking on large-scale commercial projects.</p>
                    </div>
                </div>

                <!-- Timeline Item 3 -->
                <div class="relative flex flex-col md:flex-row items-center justify-between group">
                    <div class="w-full md:w-5/12 text-center md:text-right order-2 md:order-1 pr-0 md:pr-10">
                        <span
                            class="inline-block px-4 py-2 bg-wilmer-orange text-white font-bold rounded mb-4">2023</span>
                        <h3 class="font-playfair text-2xl font-bold text-wilmer-heading mb-3">Industry Leader</h3>
                        <p class="text-gray-600 leading-relaxed">Recognized as one of the top construction firms in the
                            region with multiple awards for excellence.</p>
                    </div>
                    <div
                        class="absolute left-1/2 transform -translate-x-1/2 w-8 h-8 rounded-full border-4 border-white bg-wilmer-orange shadow-lg z-10 hidden md:block group-hover:scale-125 transition-transform duration-300">
                    </div>
                    <div class="w-full md:w-5/12 order-1 md:order-2 pl-0 md:pl-10 mb-8 md:mb-0">
                        <div class="overflow-hidden rounded-lg shadow-xl">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=600"
                                alt="Award"
                                class="w-full h-48 object-cover transform group-hover:scale-110 transition-transform duration-500">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <span class="text-wilmer-orange font-bold uppercase tracking-widest text-sm">Professional Team</span>
                <h2 class="font-playfair text-4xl md:text-5xl font-bold text-wilmer-heading mt-3 mb-6">Our Experts</h2>
                <div class="w-24 h-1 bg-wilmer-orange mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
                <!-- Team Member 1 -->
                <div class="text-center group">
                    <div
                        class="w-48 h-48 rounded-full mx-auto mb-8 overflow-hidden shadow-2xl border-4 border-white group-hover:border-wilmer-orange transition-all duration-500">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=1974"
                            alt="Philip Larson"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    </div>
                    <h3 class="font-yantramanav text-2xl font-bold text-wilmer-heading mb-2">Philip Larson</h3>
                    <p class="text-wilmer-orange uppercase text-xs tracking-widest font-black mb-4">ARCHITECT</p>
                    <div class="flex justify-center space-x-6 text-gray-400">
                        <a href="#" class="hover:text-wilmer-orange transition-colors"><i
                                class="fab fa-facebook-f"></i></a>
                        <a href="#" class="hover:text-wilmer-orange transition-colors"><i
                                class="fab fa-twitter"></i></a>
                        <a href="#" class="hover:text-wilmer-orange transition-colors"><i
                                class="fab fa-dribbble"></i></a>
                    </div>
                </div>

                <!-- Team Member 2 -->
                <div class="text-center group">
                    <div
                        class="w-48 h-48 rounded-full mx-auto mb-8 overflow-hidden shadow-2xl border-4 border-white group-hover:border-wilmer-orange transition-all duration-500">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=1974"
                            alt="Jean Scott"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    </div>
                    <h3 class="font-yantramanav text-2xl font-bold text-wilmer-heading mb-2">Jean Scott</h3>
                    <p class="text-wilmer-orange uppercase text-xs tracking-widest font-black mb-4">INTERIOR DESIGNER
                    </p>
                    <div class="flex justify-center space-x-6 text-gray-400">
                        <a href="#" class="hover:text-wilmer-orange transition-colors"><i
                                class="fab fa-facebook-f"></i></a>
                        <a href="#" class="hover:text-wilmer-orange transition-colors"><i
                                class="fab fa-twitter"></i></a>
                        <a href="#" class="hover:text-wilmer-orange transition-colors"><i
                                class="fab fa-dribbble"></i></a>
                    </div>
                </div>

                <!-- Team Member 3 -->
                <div class="text-center group">
                    <div
                        class="w-48 h-48 rounded-full mx-auto mb-8 overflow-hidden shadow-2xl border-4 border-white group-hover:border-wilmer-orange transition-all duration-500">
                        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=1974"
                            alt="Miguel Anders"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    </div>
                    <h3 class="font-yantramanav text-2xl font-bold text-wilmer-heading mb-2">Miguel Anders</h3>
                    <p class="text-wilmer-orange uppercase text-xs tracking-widest font-black mb-4">ACCOUNT MANAGER</p>
                    <div class="flex justify-center space-x-6 text-gray-400">
                        <a href="#" class="hover:text-wilmer-orange transition-colors"><i
                                class="fab fa-facebook-f"></i></a>
                        <a href="#" class="hover:text-wilmer-orange transition-colors"><i
                                class="fab fa-twitter"></i></a>
                        <a href="#" class="hover:text-wilmer-orange transition-colors"><i
                                class="fab fa-dribbble"></i></a>
                    </div>
                </div>

                <!-- Team Member 4 -->
                <div class="text-center group">
                    <div
                        class="w-48 h-48 rounded-full mx-auto mb-8 overflow-hidden shadow-2xl border-4 border-white group-hover:border-wilmer-orange transition-all duration-500">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=1976"
                            alt="Evelyn Grant"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    </div>
                    <h3 class="font-yantramanav text-2xl font-bold text-wilmer-heading mb-2">Evelyn Grant</h3>
                    <p class="text-wilmer-orange uppercase text-xs tracking-widest font-black mb-4">COMMUNICATIONS</p>
                    <div class="flex justify-center space-x-6 text-gray-400">
                        <a href="#" class="hover:text-wilmer-orange transition-colors"><i
                                class="fab fa-facebook-f"></i></a>
                        <a href="#" class="hover:text-wilmer-orange transition-colors"><i
                                class="fab fa-twitter"></i></a>
                        <a href="#" class="hover:text-wilmer-orange transition-colors"><i
                                class="fab fa-dribbble"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-front-end-layout>

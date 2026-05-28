<x-front-end-layout title="About Us - Supasteel">
    <!-- Hero Section -->
    <section class="relative h-[60vh] flex items-center justify-center bg-gray-900 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('assets/images/about.jpg') }}" alt="About Supasteel"
                class="w-full h-full object-cover opacity-40">
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 to-wilmer-dark/80"></div>
        </div>

        <div class="container mx-auto px-6 relative z-10 text-center">
            <h1 class="font-playfair text-4xl md:text-6xl lg:text-7xl font-bold text-white mb-6">About Us</h1>
        </div>
    </section>

    <!-- Our Story Section -->
    <section class="py-12 md:py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="font-playfair text-4xl md:text-5xl font-bold text-wilmer-heading mb-6">The Company</h2>
                <div class="w-24 h-1 bg-wilmer-orange mx-auto"></div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="relative group">
                    <div
                        class="absolute -inset-4 bg-wilmer-orange/10 transform translate-x-4 translate-y-4 rounded-lg transition-transform duration-500 group-hover:translate-x-6 group-hover:translate-y-6">
                    </div>
                    <div class="relative rounded-lg overflow-hidden shadow-2xl">
                        <img src="{{ asset('assets/images/about.jpg') }}" alt="Construction Site"
                            class="w-full h-72 md:h-[450px] lg:h-[600px] object-cover transform transition-transform duration-700 group-hover:scale-105">
                    </div>
                    <!-- Experience Badge -->
                    <div class="absolute bottom-4 left-4 md:bottom-10 md:left-10 bg-wilmer-orange text-white p-3 md:p-6 rounded shadow-xl">
                        <span class="block text-3xl md:text-5xl font-playfair font-bold leading-none">32+</span>
                        <span class="block text-xs md:text-sm uppercase tracking-widest mt-1">Years Experience</span>
                    </div>
                </div>

                <div class="space-y-8">
                    <div>
                        <h3 class="font-playfair text-3xl font-bold text-wilmer-heading mb-4">Who We Are</h3>
                        <div class="w-16 h-1 bg-wilmer-orange mb-8"></div>
                    </div>

                    <div class="text-wilmer-body space-y-6 text-lg leading-relaxed">
                        <p>
                            Supasteel Limited is a wholly indigenously owned Engineering Procurement and Construction
                            Company carrying out Fabrication, Installation, Repair of Static and Rotating Equipment,
                            Maintenance and Plant Shut Down works and services.
                        </p>
                        <p>
                            Established in 1984, today we are a known service provider in the down and mid stream sector
                            of the oil and gas industry, particularly in the refineries in Nigeria with in-plant yards
                            in the three refineries, providing shut down maintenance and round the clock emergency
                            repair.
                        </p>
                        <p>
                            Keen to position ourselves for the exacting demands of the oil and gas sector, we have
                            constantly taken steps to enhance our capability and organizational depth ensuring the
                            conformity of our processes and service delivery to international standards.
                        </p>
                    </div>




                </div>
            </div>
        </div>
    </section>


    <x-the-group-section />


</x-front-end-layout>

<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-6">
        <div class="flex flex-col lg:flex-row items-center gap-16">
            <!-- Left Side Content -->
            <div class="lg:w-1/2">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-px gold-bg mr-4"></div>
                    <h3 class="font-playfair text-xl uppercase tracking-widest gold-text">About Company</h3>
                </div>
                <h2 class="font-playfair text-4xl md:text-5xl font-bold text-gray-800 mb-8 leading-tight">
                    Who We Are
                </h2>
                <p class="text-wilmer-body text-lg mb-8 leading-relaxed">
                    Supasteel Limited is a wholly indigenous Engineering, Procurement, and Construction (EPC) company
                    with a strong reputation for delivering world-class solutions to the oil and gas industry.
                </p>
                <p class="text-wilmer-body text-lg mb-10 leading-relaxed">
                    Established in 1984, Supasteel has grown into a trusted service provider in the downstream and
                    midstream sectors, particularly within Nigeria’s refining industry. We operate in-plant yards across
                    Nigeria’s three major refineries, providing shutdown maintenance, continuous emergency repairs, and
                    specialized engineering services around the clock.
                </p>

                <a href="{{ route('about') }}"
                    class="bg-wilmer-orange text-white font-black uppercase tracking-widest px-10 py-5 hover:bg-black hover:shadow-2xl transition-all duration-300 inline-flex items-center">
                    <span>Read More</span>
                    <i class="fas fa-arrow-right ml-3"></i>
                </a>
            </div>

            <!-- Right Side Image -->
            <div class="lg:w-1/2 relative">
                <div class="relative z-10 rounded-lg overflow-hidden shadow-2xl">
                    <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?q=80&w=2070&auto=format&fit=crop"
                        alt="Supasteel Team"
                        class="w-full h-auto object-cover transform hover:scale-105 transition-transform duration-700">
                </div>
                <!-- Decorative element -->
                <div
                    class="absolute -bottom-6 -right-6 w-full h-full border-4 border-wilmer-orange rounded-lg -z-0 hidden md:block">
                </div>
            </div>
        </div>
    </div>
</section>

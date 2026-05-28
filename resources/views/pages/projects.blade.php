<x-front-end-layout title="Our Portfolio - Supasteel">
    <section class="relative h-[50vh] flex items-center justify-center bg-gray-900 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=2070" alt="Our Portfolio" class="w-full h-full object-cover opacity-40">
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 to-wilmer-dark/80"></div>
        </div>
        <div class="container mx-auto px-6 relative z-10 text-center">
            <h1 class="font-playfair text-5xl md:text-7xl font-bold text-white mb-6">Our Portfolio</h1>
        </div>
    </section>

    @php
        $portfolioItems = [
            ['image' => 'Picture1.jpg',  'label' => 'Engineering, Procurement and Construction of burnt (32.55m Ø x 19.47m H) Floating Roof Gasoline Tank for KRPC: Completion of 6th Shell Course'],
            ['image' => 'Picture2.jpg',  'label' => 'Engineering, Procurement and Construction of (51m Ø x 20.70m H) Cone Roof Raw Water for PHRC: Gritblasting & Painting'],
            ['image' => 'Picture3.jpg',  'label' => 'Engineering, Procurement and Construction of (23.22m Ø x 14.20m H) Cone Roof Heavy Slop Tank for PHRC: Erection of Center column and Roof Rafter'],
            ['image' => 'Picture4.jpg',  'label' => 'Fabrication of stainless steel air grid for FCC for KRPC'],
            ['image' => 'Picture5.jpg',  'label' => 'Repair of overhead receiver drum for KRPC'],
            ['image' => 'Picture6.jpg',  'label' => 'Jetblasting of heat exchanger bundle @PHRC'],
            ['image' => 'Picture7.jpg',  'label' => 'Insitu mechanical pulling of pipes from fixed heat exchanger tube bundle @KRPC'],
            ['image' => 'Picture8.jpg',  'label' => 'Reconstruction of Orifice chamber of the FCC @ PHRC'],
            ['image' => 'Picture9.jpg',  'label' => 'Reconstruction of 42" overhead line of FCC unit to fractionator Condensers @ KRPC'],
            ['image' => 'Picture10.jpg', 'label' => 'Reconstruction of the flue gas reboiler for PHRC'],
            ['image' => 'Picture11.jpg', 'label' => 'Cleaning, reconstruction and repair of column internals for PHRC'],
        ];
    @endphp

    <section class="py-24 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="font-playfair text-4xl md:text-5xl font-bold text-wilmer-heading mb-6">Featured Portfolio</h2>
                <div class="w-24 h-1 bg-wilmer-orange mx-auto"></div>
                <p class="text-wilmer-body mt-6 max-w-2xl mx-auto">A selection of our completed and ongoing projects across engineering, fabrication, construction, and plant maintenance.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($portfolioItems as $item)
                    <figure class="group bg-white rounded-xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-500 hover:-translate-y-1">
                        <div class="relative overflow-hidden h-72">
                            <img src="{{ asset('assets/images/portfolio/' . $item['image']) }}"
                                 alt="{{ $item['label'] }}"
                                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            <div class="absolute inset-0 bg-wilmer-heading/0 group-hover:bg-wilmer-heading/30 transition-colors duration-500"></div>
                        </div>
                        <figcaption class="px-6 py-5 border-t-4 border-wilmer-orange">
                            <h3 class="font-playfair text-lg font-bold text-wilmer-heading">{{ $item['label'] }}</h3>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>
</x-front-end-layout>

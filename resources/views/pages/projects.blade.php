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
            ['image' => 'Picture1.jpg',   'label' => 'Project Label 1'],
            ['image' => 'Picture2.jpg',   'label' => 'Project Label 2'],
            ['image' => 'Picture3.jpg',   'label' => 'Project Label 3'],
            ['image' => 'Picture4.jpg',   'label' => 'Project Label 4'],
            ['image' => 'Picture5.jpg',   'label' => 'Project Label 5'],
            ['image' => 'Picture6.jpg',   'label' => 'Project Label 6'],
            ['image' => 'Picture7.jpg',   'label' => 'Project Label 7'],
            ['image' => 'Picture8.jpg',   'label' => 'Project Label 8'],
            ['image' => 'Picture9.jpg',   'label' => 'Project Label 9'],
            ['image' => 'Picture10.jpg',  'label' => 'Project Label 10'],
            ['image' => 'Picture11.jpg',  'label' => 'Project Label 11'],
            ['image' => 'portfolio-1.jpg','label' => 'Project Label 12'],
            ['image' => 'portfolio-2.jpg','label' => 'Project Label 13'],
            ['image' => 'portfolio-3.jpg','label' => 'Project Label 14'],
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

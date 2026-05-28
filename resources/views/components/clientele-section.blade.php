<section class="py-24 bg-white">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12">
            <h2 class="font-playfair text-4xl md:text-5xl font-bold text-gray-800 mb-4">Clientele</h2>
            <div class="w-24 h-1 gold-bg mx-auto"></div>
        </div>
        <div class="flex flex-wrap items-center justify-center gap-10">
            @foreach ([1, 2, 3, 4, 5, 6, 7, 8, 9] as $i)
            <div class="flex items-center justify-center w-36 h-24 lg:grayscale lg:opacity-70 hover:grayscale-0 hover:opacity-100 transition-all duration-300">
                <img src="{{ asset('assets/images/clientele/client-' . $i . '.jpg') }}"
                     alt="Client {{ $i }}"
                     class="max-h-full max-w-full object-contain">
            </div>
            @endforeach
        </div>
    </div>
</section>

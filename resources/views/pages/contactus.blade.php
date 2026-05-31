<x-front-end-layout title="Contact Us - Supasteel">
    <!-- Hero Section -->
    <section class="relative h-[50vh] flex items-center justify-center bg-gray-900 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=2070"
                alt="Contact Us" class="w-full h-full object-cover opacity-40">
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 to-wilmer-dark/80"></div>
        </div>

        <div class="container mx-auto px-6 relative z-10 text-center">
            <h1 class="font-playfair text-4xl md:text-6xl lg:text-7xl font-bold text-white mb-6">Contact Us</h1>
            <div
                class="flex justify-center items-center space-x-3 text-sm md:text-base font-yantramanav tracking-widest uppercase text-gray-300">
                <a href="{{ route('home') }}" class="hover:text-wilmer-orange transition-colors">Home</a>
                <span class="text-wilmer-orange">•</span>
                <span class="text-white">Contact</span>
            </div>
        </div>
    </section>

    <!-- Contact Information Grid -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <!-- Box 1: Address -->
                <div
                    class="text-center group p-8 border border-gray-100 rounded-lg hover:shadow-xl transition-shadow duration-300">
                    <div
                        class="w-20 h-20 mx-auto bg-wilmer-heading text-white rounded-full flex items-center justify-center mb-6 group-hover:bg-wilmer-orange transition-colors duration-300">
                        <i class="fas fa-map-marker-alt text-3xl"></i>
                    </div>
                    <h3 class="font-playfair text-2xl font-bold text-wilmer-heading mb-4">Head Office</h3>
                    <p class="text-gray-600 leading-relaxed">
                        19a Inuwa Abdulkadir Road, Off PAN Drive,<br>
                        Kakuri Industrial Layout, Kaduna South, <br>
                        Kaduna State, Nigeria
                    </p>
                </div>

                <!-- Box 2: Contact -->
                <div
                    class="text-center group p-8 border border-gray-100 rounded-lg hover:shadow-xl transition-shadow duration-300">
                    <div
                        class="w-20 h-20 mx-auto bg-wilmer-heading text-white rounded-full flex items-center justify-center mb-6 group-hover:bg-wilmer-orange transition-colors duration-300">
                        <i class="fas fa-phone-alt text-3xl"></i>
                    </div>
                    <h3 class="font-playfair text-2xl font-bold text-wilmer-heading mb-4">Call Us</h3>
                    <p class="text-gray-600 leading-relaxed">
                        <a href="tel:+2342062293563" class="block hover:text-wilmer-orange transition-colors">+234 (0)206-2293563</a>
                        <a href="tel:+2348034914058" class="block hover:text-wilmer-orange transition-colors">+234 (0)803-491-4058</a>
                        <a href="mailto:info@supasteel.com.ng" class="block hover:text-wilmer-orange transition-colors mt-1">info@supasteel.com.ng</a>
                    </p>
                </div>

                <!-- Box 3: Working Hours -->
                <div
                    class="text-center group p-8 border border-gray-100 rounded-lg hover:shadow-xl transition-shadow duration-300">
                    <div
                        class="w-20 h-20 mx-auto bg-wilmer-heading text-white rounded-full flex items-center justify-center mb-6 group-hover:bg-wilmer-orange transition-colors duration-300">
                        <i class="fas fa-clock text-3xl"></i>
                    </div>
                    <h3 class="font-playfair text-2xl font-bold text-wilmer-heading mb-4">Working Hours</h3>
                    <p class="text-gray-600 leading-relaxed mb-3">
                        Monday - Saturday: 8:00am - 5:30pm<br>
                        Sunday: Closed
                    </p>
                    <div id="business-status" class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-sm font-bold"></div>
                    <script>
                        (function(){
                            var now = new Date(new Date().toLocaleString('en-US',{timeZone:'Africa/Lagos'}));
                            var day = now.getDay(); var t = now.getHours()*60+now.getMinutes();
                            var isOpen = day>=1 && day<=6 && t>=480 && t<1050;
                            var el = document.getElementById('business-status');
                            el.innerHTML = (isOpen ? '<span style="width:8px;height:8px;border-radius:50%;background:#16a34a;display:inline-block"></span> Open Now' : '<span style="width:8px;height:8px;border-radius:50%;background:#dc2626;display:inline-block"></span> Closed Now');
                            el.style.cssText = isOpen ? 'background:#dcfce7;color:#15803d;display:inline-flex;align-items:center;gap:6px;padding:4px 12px;border-radius:9999px;font-size:.85rem;font-weight:700' : 'background:#fee2e2;color:#b91c1c;display:inline-flex;align-items:center;gap:6px;padding:4px 12px;border-radius:9999px;font-size:.85rem;font-weight:700';
                        })();
                    </script>
                </div>
            </div>
        </div>
    </section>

    <!-- Map & Form Section -->
    <section class="pb-24 bg-white relative">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row gap-0 shadow-2xl rounded-lg overflow-hidden">

                <!-- Map (Left Side) -->
                <div class="w-full lg:w-1/2 min-h-[280px] md:min-h-[400px] lg:min-h-[500px] relative flex flex-col">
                    <iframe id="supasteelMap"
                        src="https://maps.google.com/maps?q=10.4485074,7.4147004&hl=en&z=15&output=embed"
                        class="w-full flex-1 min-h-[260px] md:min-h-[400px] lg:min-h-[500px]"
                        style="border:0; pointer-events:none;" loading="lazy" allowfullscreen=""
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                    <a href="https://www.google.com/maps/search/?api=1&query=10.4485074,7.4147004"
                        target="_blank" rel="noopener"
                        class="flex items-center justify-center gap-2 bg-wilmer-heading text-white text-sm font-bold uppercase tracking-widest py-3 hover:bg-wilmer-orange transition-colors duration-300">
                        <i class="fas fa-map-marker-alt"></i> View on Google Maps
                    </a>
                </div>
                <script>
                    // Enable map interaction on click to prevent scroll hijacking
                    const mapFrame = document.getElementById('supasteelMap');
                    if (mapFrame) {
                        mapFrame.addEventListener('click', () => {
                            mapFrame.style.pointerEvents = 'auto';
                        });
                        mapFrame.addEventListener('mouseleave', () => {
                            mapFrame.style.pointerEvents = 'none';
                        });
                    }
                </script>

                <!-- Form (Right Side) -->
                <div class="w-full lg:w-1/2 p-6 md:p-10 lg:p-16 bg-white">
                    <h2 class="font-playfair text-4xl font-bold text-wilmer-heading mb-8">Send Us A Message</h2>

                    <form action="#" method="POST" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <input type="text" placeholder="Your Name"
                                    class="w-full px-4 py-3 border-b-2 border-gray-200 outline-none focus:border-wilmer-orange transition-colors placeholder-gray-400 bg-transparent">
                            </div>
                            <div>
                                <input type="email" placeholder="Your Email"
                                    class="w-full px-4 py-3 border-b-2 border-gray-200 outline-none focus:border-wilmer-orange transition-colors placeholder-gray-400 bg-transparent">
                            </div>
                        </div>
                        <div>
                            <input type="text" placeholder="Subject"
                                class="w-full px-4 py-3 border-b-2 border-gray-200 outline-none focus:border-wilmer-orange transition-colors placeholder-gray-400 bg-transparent">
                        </div>
                        <div>
                            <textarea rows="4" placeholder="Your Message"
                                class="w-full px-4 py-3 border-b-2 border-gray-200 outline-none focus:border-wilmer-orange transition-colors placeholder-gray-400 bg-transparent resize-none"></textarea>
                        </div>
                        <div class="pt-4">
                            <button type="submit"
                                class="inline-block bg-wilmer-heading text-white font-bold uppercase tracking-widest px-10 py-4 hover:bg-wilmer-orange transition-all duration-300">
                                Send Message
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </section>

</x-front-end-layout>

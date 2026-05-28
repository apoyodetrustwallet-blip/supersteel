<x-front-end-layout title="Contact Us - Wilmēr">
    <!-- Hero Section -->
    <section class="relative h-[50vh] flex items-center justify-center bg-gray-900 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&q=80&w=2070"
                alt="Contact Us" class="w-full h-full object-cover opacity-40">
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 to-wilmer-dark/80"></div>
        </div>

        <div class="container mx-auto px-6 relative z-10 text-center">
            <h1 class="font-playfair text-5xl md:text-7xl font-bold text-white mb-6">Contact Us</h1>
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
                    <h3 class="font-playfair text-2xl font-bold text-wilmer-heading mb-4">Our Head Office</h3>
                    <p class="text-gray-600 leading-relaxed">
                        198 West 21th Street,<br>
                        Suite 721 New York NY 10016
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
                        <a href="tel:+8801723801729" class="block hover:text-wilmer-orange transition-colors">+880 172
                            3801 729</a>
                        <a href="mailto:wilmer@qodeinteractive.com"
                            class="block hover:text-wilmer-orange transition-colors">wilmer@qodeinteractive.com</a>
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
                    <p class="text-gray-600 leading-relaxed">
                        Monday - Friday: 9am - 8pm<br>
                        Saturday - Sunday: Closed
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Map & Form Section -->
    <section class="pb-24 bg-white relative">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row gap-0 shadow-2xl rounded-lg overflow-hidden">

                <!-- Map (Left Side) -->
                <div class="w-full lg:w-1/2 min-h-[500px] bg-gray-200 relative">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d193595.15830869428!2d-74.119763973046!3d40.69766374874431!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2sbd!4v1647563728612!5m2!1sen!2sbd"
                        class="absolute inset-0 w-full h-full" style="border:0;" allowfullscreen="" loading="lazy">
                    </iframe>
                </div>

                <!-- Form (Right Side) -->
                <div class="w-full lg:w-1/2 p-12 md:p-16 bg-white">
                    <span class="text-wilmer-orange font-bold uppercase tracking-widest text-sm">Get In Touch</span>
                    <h2 class="font-playfair text-4xl font-bold text-wilmer-heading mt-2 mb-8">Send Us A Message</h2>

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

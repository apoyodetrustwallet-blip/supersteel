   <section class="py-20 bg-gray-50">
       <div class="container mx-auto px-6">
           <div class="text-center mb-16">
               <a href="{{ route('projects') }}" class="font-playfair text-4xl md:text-5xl font-bold text-gray-800 mb-6 hover:text-wilmer-orange transition-colors inline-block">Our Portfolio</a>
               <div class="w-24 h-1 gold-bg mx-auto"></div>
           </div>

           <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
               <!-- Project 1 -->
               <div class="bg-white rounded-lg overflow-hidden hover:shadow-2xl transition-all duration-300 group">
                   <div class="h-64 overflow-hidden">
                       <img src="{{ asset('assets/images/portfolio/portfolio-1.jpg') }}" alt="Portfolio Project 1"
                           class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                   </div>
                   <div class="p-8">
                       <h3 class="font-yantramanav text-xl font-bold text-wilmer-heading mb-4">Engineering, Procurement and Construction of burnt (32.55m Ø x 19.47m H) Floating Roof Gasoline Tank for KRPC: Completion of 6th Shell Course</h3>
                       <a href="{{ route('projects') }}" class="text-wilmer-orange font-bold hover:underline flex items-center">
                           Find Out More <i class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                       </a>
                   </div>
               </div>

               <!-- Project 2 -->
               <div class="bg-white rounded-lg overflow-hidden hover:shadow-2xl transition-all duration-300 group">
                   <div class="h-64 overflow-hidden">
                       <img src="{{ asset('assets/images/portfolio/portfolio-2.jpg') }}" alt="Portfolio Project 2"
                           class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                   </div>
                   <div class="p-8">
                       <h3 class="font-yantramanav text-xl font-bold text-wilmer-heading mb-4">Engineering, Procurement and Construction of (51m Ø x 20.70m H) Cone Roof Raw Water for PHRC: Gritblasting & Painting</h3>
                       <a href="{{ route('projects') }}" class="text-wilmer-orange font-bold hover:underline flex items-center">
                           Find Out More <i class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                       </a>
                   </div>
               </div>

               <!-- Project 3 -->
               <div class="bg-white rounded-lg overflow-hidden hover:shadow-2xl transition-all duration-300 group">
                   <div class="h-64 overflow-hidden">
                       <img src="{{ asset('assets/images/portfolio/portfolio-3.jpg') }}" alt="Portfolio Project 3"
                           class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                   </div>
                   <div class="p-8">
                       <h3 class="font-yantramanav text-xl font-bold text-wilmer-heading mb-4">Engineering, Procurement and Construction of (23.22m Ø x 14.20m H) Cone Roof Heavy Slop Tank for PHRC: Erection of Center column and Roof Rafter</h3>
                       <a href="{{ route('projects') }}" class="text-wilmer-orange font-bold hover:underline flex items-center">
                           Find Out More <i class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                       </a>
                   </div>
               </div>
           </div>

           <div class="text-center mt-14">
               <a href="{{ route('projects') }}" class="inline-block bg-wilmer-heading text-white font-bold uppercase tracking-widest px-10 py-4 hover:bg-wilmer-orange transition-all duration-300">
                   View All Projects <i class="fas fa-arrow-right ml-2"></i>
               </a>
           </div>
       </div>
   </section>

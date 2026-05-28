 <section id="stat-section" class="py-20 bg-gray-900 text-white">
     <div class="container mx-auto px-6">
         <div class="grid grid-cols-1 md:grid-cols-4 gap-10 text-center">
             <div class="p-6 stat-item opacity-0 translate-y-6 transition-all duration-700">
                 <h3 class="font-playfair text-5xl font-bold gold-text mb-2">
                     <span class="counter" data-target="32" data-suffix="+">0</span>
                 </h3>
                 <p class="text-gray-300 uppercase tracking-widest text-sm">Years Experience</p>
             </div>
             <div class="p-6 stat-item opacity-0 translate-y-6 transition-all duration-700 delay-150">
                 <h3 class="font-playfair text-5xl font-bold gold-text mb-2">
                     <span class="counter" data-target="165" data-suffix="+">0</span>
                 </h3>
                 <p class="text-gray-300 uppercase tracking-widest text-sm">Projects Completed</p>
             </div>
             <div class="p-6 stat-item opacity-0 translate-y-6 transition-all duration-700 delay-300">
                 <h3 class="font-playfair text-5xl font-bold gold-text mb-2">
                     <span class="counter" data-target="98" data-suffix="%">0</span>
                 </h3>
                 <p class="text-gray-300 uppercase tracking-widest text-sm">Client Satisfaction</p>
             </div>
             <div class="p-6 stat-item opacity-0 translate-y-6 transition-all duration-700 delay-500">
                 <h3 class="font-playfair text-5xl font-bold gold-text mb-2">
                     <span class="counter" data-target="8" data-suffix="+">0</span>
                 </h3>
                 <p class="text-gray-300 uppercase tracking-widest text-sm">Awards Received</p>
             </div>
         </div>
     </div>
 </section>

 <script>
     (function () {
         const section = document.getElementById('stat-section');
         let animated = false;

         function countUp(el) {
             const target = +el.dataset.target;
             const suffix = el.dataset.suffix || '';
             const duration = 1800;
             const step = Math.ceil(duration / target);
             let current = 0;
             const timer = setInterval(() => {
                 current += Math.ceil(target / (duration / 16));
                 if (current >= target) {
                     current = target;
                     clearInterval(timer);
                 }
                 el.textContent = current + suffix;
             }, 16);
         }

         function animateStats() {
             if (animated) return;
             const rect = section.getBoundingClientRect();
             if (rect.top < window.innerHeight - 100) {
                 animated = true;
                 document.querySelectorAll('.stat-item').forEach(item => {
                     item.classList.remove('opacity-0', 'translate-y-6');
                     item.classList.add('opacity-100', 'translate-y-0');
                 });
                 document.querySelectorAll('.counter').forEach(el => countUp(el));
             }
         }

         window.addEventListener('scroll', animateStats, { passive: true });
         animateStats();
     })();
 </script>

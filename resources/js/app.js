// Scroll-triggered animations
document.addEventListener('DOMContentLoaded', function () {
    // Add animate-on-scroll class to sections
    const sections = document.querySelectorAll('section');
    sections.forEach(section => {
        if (!section.id || section.id !== 'stat-section') {
            section.querySelectorAll('.container > *').forEach((el, i) => {
                el.classList.add('scroll-animate');
                el.style.transitionDelay = (i * 100) + 'ms';
            });
        }
    });

    // Observe elements
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    document.querySelectorAll('.scroll-animate').forEach(el => observer.observe(el));
});

// Simple script to handle smooth scrolling and basic interactions

document.addEventListener('DOMContentLoaded', () => {
    // Add subtle reveal animations on scroll
    const sections = document.querySelectorAll('.section');
    
    const revealSection = (entries, observer) => {
        const [entry] = entries;
        
        if (!entry.isIntersecting) return;
        
        entry.target.style.opacity = 1;
        entry.target.style.transform = 'translateY(0)';
        
        observer.unobserve(entry.target);
    };
    
    const sectionObserver = new IntersectionObserver(revealSection, {
        root: null,
        threshold: 0.15,
    });
    
    sections.forEach(section => {
        section.style.opacity = 0;
        section.style.transform = 'translateY(30px)';
        section.style.transition = 'all 0.8s ease';
        sectionObserver.observe(section);
    });

    // Handle WhatsApp CTA clicks (optional analytics tracking hook)
    const waButtons = document.querySelectorAll('a[href^="https://wa.me"]');
    waButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            // Here you could add Facebook Pixel or Google Analytics tracking events
            console.log('WhatsApp Lead CTA clicked!');
        });
    });
});

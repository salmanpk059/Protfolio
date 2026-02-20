// Hamburger Menu Toggle
const hamburger = document.getElementById('hamburger');
const navLinks = document.getElementById('navLinks');

if (hamburger) {
    hamburger.addEventListener('click', function (e) {
        e.stopPropagation();
        hamburger.classList.toggle('active');
        navLinks.classList.toggle('active');
    });

    // Close menu when clicking on a link
    const links = navLinks.querySelectorAll('.nav-link');
    links.forEach(link => {
        link.addEventListener('click', function () {
            hamburger.classList.remove('active');
            navLinks.classList.remove('active');
        });
    });

    // Close menu when clicking outside
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.navbar')) {
            hamburger.classList.remove('active');
            navLinks.classList.remove('active');
        }
    });
}

// Smooth scrolling and navigation
document.addEventListener('DOMContentLoaded', function () {
    // Add smooth scroll behavior for all links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // Navbar scroll effect
    const navbar = document.querySelector('.navbar');
    window.addEventListener('scroll', function () {
        if (window.scrollY > 50) {
            navbar.style.background = 'rgba(5, 10, 20, 0.95)';
            navbar.style.boxShadow = '0 10px 30px rgba(0,0,0,0.5)';
            navbar.style.padding = '0.8rem 0';
        } else {
            navbar.style.background = 'rgba(5, 10, 20, 0.85)';
            navbar.style.boxShadow = 'none';
            navbar.style.padding = '1rem 0';
        }
    });

    // PARALLAX EFFECT FOR BACKGROUND SHAPES
    const shapes = document.querySelectorAll('.shape');
    window.addEventListener('scroll', function () {
        const scrolled = window.pageYOffset;
        shapes.forEach((shape, index) => {
            const speed = (index + 1) * 0.2;
            shape.style.transform = `translateY(${scrolled * speed}px)`;
        });
    });

    // Intersection Observer for Scroll Animations
    const observerOptions = {
        threshold: 0.15,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Apply Animations to Elements

    // 1. Text Reveals for Titles
    document.querySelectorAll('.section-title, .hero-title, .cta-title').forEach(el => {
        el.classList.add('reveal-text');
        observer.observe(el);
    });

    // 2. Zoom Reveals for Cards (Projects, Skills, CTA)
    document.querySelectorAll('.project-card, .cta-box, .skill-box').forEach((el, index) => {
        el.classList.add('scroll-zoom');
        // Add staggered delay via class
        const delay = (index % 3) * 100; // 0, 100, 200
        if (delay > 0) el.style.transitionDelay = `${delay}ms`;
        observer.observe(el);
    });

    // 3. Standard FadeUp (Stats, Hero text, Buttons)
    const fadeElements = document.querySelectorAll('.stat-item, .hero-text > p, .hero-buttons, .footer-col');
    fadeElements.forEach((el, index) => {
        el.classList.add('scroll-hidden');
        if (el.classList.contains('stat-item')) {
            el.style.transitionDelay = `${index * 100}ms`;
        }
        observer.observe(el);
    });


    // 3D Tilt Effect for Hero Cards
    const glassCards = document.querySelectorAll('.glass-card');

    document.addEventListener('mousemove', function (e) {
        if (window.innerWidth > 768) {
            const x = (window.innerWidth / 2 - e.pageX) / 50;
            const y = (window.innerHeight / 2 - e.pageY) / 50;

            glassCards.forEach((card, index) => {
                const speed = (index + 1) * 0.5;
                card.style.transform = `translate(${x * speed}px, ${y * speed}px) rotate(${x / 2}deg)`;
            });
        }
    });
});

// Stats Counter Animation
const statsSection = document.querySelector('.stats-section');
let statsAnimated = false;

if (statsSection) {
    const startStatsAnimation = () => {
        const stats = document.querySelectorAll('.stat-number');
        stats.forEach(stat => {
            const target = parseInt(stat.innerText);
            let current = 0;
            const increment = target / 50; // Adjust speed
            const updateCount = () => {
                if (current < target) {
                    current += increment;
                    stat.innerText = Math.ceil(current) + '+';
                    requestAnimationFrame(updateCount);
                } else {
                    stat.innerText = target + '+';
                }
            };
            updateCount();
        });
    };

    const statsObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !statsAnimated) {
                startStatsAnimation();
                statsAnimated = true;
            }
        });
    });

    statsObserver.observe(statsSection);
}

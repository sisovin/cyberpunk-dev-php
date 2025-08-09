document.addEventListener('DOMContentLoaded', () => {
    // Navigation
    const navLinks = document.querySelectorAll('.nav-link');
    const sections = ['home', 'about', 'projects', 'skills', 'contact'];
    
    const updateActiveSection = () => {
        const scrollPosition = window.scrollY + 100;
        sections.forEach(section => {
            const element = document.getElementById(section);
            if (element) {
                const { offsetTop, offsetHeight } = element;
                if (scrollPosition >= offsetTop && scrollPosition < offsetTop + offsetHeight) {
                    navLinks.forEach(link => {
                        link.classList.toggle('text-cyan-400', link.dataset.section === section);
                        link.classList.toggle('border-cyan-400', link.dataset.section === section);
                        link.classList.toggle('text-gray-400', link.dataset.section !== section);
                        link.classList.toggle('border-transparent', link.dataset.section !== section);
                    });
                }
            }
        });
    };

    window.addEventListener('scroll', updateActiveSection);

    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const sectionId = link.dataset.section;
            document.getElementById(sectionId).scrollIntoView({ behavior: 'smooth' });
            if (window.innerWidth < 768) {
                document.getElementById('mobile-menu').classList.add('hidden');
            }
        });
    });

    // Mobile menu toggle
    document.getElementById('menu-toggle').addEventListener('click', () => {
        const mobileMenu = document.getElementById('mobile-menu');
        mobileMenu.classList.toggle('hidden');
    });

    // Loading screen
    setTimeout(() => {
        document.getElementById('loading-screen').classList.add('hidden');
        document.getElementById('main-content').classList.remove('hidden');
    }, 2000);

    // Typing effect
    const typedTexts = [
        "Initializing cyberpunk portfolio...",
        "Loading neural interface...",
        "Connecting to quantum network...",
        "Welcome to the future of development"
    ];
    let currentTextIndex = 0;
    const typingElement = document.getElementById('typing-text');
    
    const typeText = () => {
        const text = typedTexts[currentTextIndex];
        typingElement.textContent = '';
        let i = 0;
        const type = () => {
            if (i < text.length) {
                typingElement.textContent += text[i];
                i++;
                setTimeout(type, 50);
            } else {
                setTimeout(() => {
                    currentTextIndex = (currentTextIndex + 1) % typedTexts.length;
                    typeText();
                }, 2000);
            }
        };
        type();
    };
    typeText();

    // Floating particles
    const particleContainer = document.getElementById('floating-particles');
    for (let i = 0; i < 20; i++) {
        const particle = document.createElement('div');
        particle.className = 'floating-particle';
        particle.style.left = `${Math.random() * 100}%`;
        particle.style.top = `${Math.random() * 100}%`;
        particle.style.animationDuration = `${Math.random() * 2 + 1}s`;
        particle.style.animationDelay = `${Math.random() * 5}s`;
        particleContainer.appendChild(particle);
    }

    // Contact form submission
    document.getElementById('contact-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const message = document.getElementById('message').value;

        try {
            const response = await fetch('submit_contact.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ name, email, message })
            });
            const result = await response.json();
            alert(result.message);
            if (result.success) {
                document.getElementById('contact-form').reset();
            }
        } catch (error) {
            alert('Error submitting form: ' + error.message);
        }
    });

    // Scroll animations
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add(entry.target.dataset.animation);
            }
        });
    }, { threshold: 0.2 });

    document.querySelectorAll('.animate-on-scroll').forEach(element => {
        observer.observe(element);
    });
});
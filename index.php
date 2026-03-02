<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Portfolio - Darvin</title>
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </head>
    <body>

<!-- HTML -->
<nav>
    <div class="container">
        <h1 class="logo">Darvin</h1>
        <button class="menu-toggle" id="burger" onclick="toggleMenu()">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <ul class="nav-links" id="navMenu">
            <li><a href="#home">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#skills">Skills</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </div>
</nav>
<div class="menu-overlay" id="overlay" onclick="toggleMenu()"></div>

        <!-- Home Section -->
        <section id="home" class="hero">
            <div class="hero-content">
                <h2>HI,</h2>
                <h2>I'am <p>Darvin</p></h2>
                <h2>Web Developer</h2>
                <button><a href="#contact">Contact</a></button>
            </div>
            <div class="hero-image">
                <img src="mypicture.jpg" alt="Darvin's Photo">
            </div>
        </section>

<!-- About Section -->
<section id="about" class="about">
    <h2 class="section-title">About Me</h2>
    <div class="about-content">
        <!-- Left: Image with animated border -->
        <div class="about-image">
            <div class="image-frame">
                <img src="mypicture.jpg" alt="Darvin's Photo">
            </div>
        </div>
        
        <!-- Right: Text + Stats -->
        <div class="about-info">
            <div class="about-text">
                <h3>Hello! I'm Darvin</h3>
                <p>I'm a passionate web developer with a love for creating beautiful and functional websites. I specialize in front-end development and enjoy turning complex problems into simple, elegant solutions.</p>
                <p>With expertise in modern web technologies including HTML, CSS, JavaScript, and PHP, I strive to deliver high-quality work that exceeds expectations.</p>
            </div>
            
            <div class="about-stats">
                <div class="stat" data-target="2">
                    <h3 class="counter">2</h3>
                    <span class="plus">+</span>
                    <p>Years Experience</p>
                </div>
                <div class="stat" data-target="5">
                    <h3 class="counter">10</h3>
                    <span class="plus">+</span>
                    <p>Projects Completed</p>
            </div>
        </div>
    </div>
</section>

        <!-- Skills Section -->
        <section id="skills" class="skills">
            <h2 class="section-title">My Skills</h2>
            <div class="skills-grid">
                <div class="skill-card"><i class="fab fa-html5"></i><h3>HTML5</h3><p>Semantic markup</p></div>
                <div class="skill-card"><i class="fab fa-css3-alt"></i><h3>CSS3</h3><p>Responsive design</p></div>
                <div class="skill-card"><i class="fab fa-js"></i><h3>JavaScript</h3><p>Interactive functionality</p></div>
                <div class="skill-card"><i class="fab fa-php"></i><h3>PHP</h3><p>Backend development</p></div>
                <div class="skill-card"><i class="fas fa-database"></i><h3>MySQL</h3><p>Database management</p></div>
                <div class="skill-card"><i class="fab fa-react"></i><h3>React</h3><p>Modern frontend</p></div>
            </div>
        </section>

<!-- Contact Section -->
<section id="contact" class="contact">
    <h2 class="section-title">Get In Touch</h2>
    <div class="contact-content">
        <div class="contact-info">
            <!-- Email - Opens default mail client -->
            <a href="mailto:djohnbanan@email.com" class="contact-item">
                <i class="fas fa-envelope"></i>
                <div>
                    <h4>Email</h4>
                    <p>djohnbanan@email.com</p>
                </div>
            </a>
            
            <!-- Phone - Opens dialer on mobile -->
            <a href="tel:+639850345730" class="contact-item">
                <i class="fas fa-phone"></i>
                <div>
                    <h4>Phone</h4>
                    <p>+63 985 0345 730</p>
                </div>
            </a>
            
            <!-- Location - Opens Google Maps -->
            <a href="https://www.google.com/maps/search/?api=1&query=Santa+Barbara+San+Antonio+Nueva+Ecija+Philippines" 
               target="_blank" 
               class="contact-item">
                <i class="fas fa-location-dot"></i>
                <div>
                    <h4>Location</h4>
                    <p>Santa Barbara, San Antonio, Nueva Ecija, Philippines</p>
                </div>
            </a>
        </div>
        
        <!-- Contact Form -->
        <form class="contact-form" action="submit_message.php" method="POST">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <textarea name="message" placeholder="Your Message" required></textarea>
            <button type="submit" name="submit">Send Message</button>
        </form>
    </div>
</section>

        <script>
            // Scroll Animation Observer
            const observerOptions = { threshold: 0.1, rootMargin: "0px 0px -50px 0px" };
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => { if (entry.isIntersecting) entry.target.classList.add('visible'); });
            }, observerOptions);
            document.querySelectorAll('section:not(.hero)').forEach(section => observer.observe(section));
        </script>

        <script>
// Simple animated counter
document.addEventListener('DOMContentLoaded', function() {
    const counters = document.querySelectorAll('.counter');
    
    counters.forEach(counter => {
        const target = parseInt(counter.parentElement.getAttribute('data-target'));
        let count = 0;
        const duration = 900; // 2 seconds
        const increment = target / (duration / 10);
        
        const updateCount = () => {
            count += increment;
            if (count < target) {
                counter.innerText = Math.ceil(count);
                setTimeout(updateCount, 10);
            } else {
                counter.innerText = target;
            }
        };
        
        // Start animation after 500ms delay
        setTimeout(updateCount, 500);
    });
});
</script>

<script>
// Wait for DOM to load
document.addEventListener('DOMContentLoaded', function() {
    
    // Get elements
    const burger = document.getElementById('burger');
    const navMenu = document.getElementById('navMenu');
    const overlay = document.getElementById('overlay');
    
    // Check if elements exist
    if (!burger || !navMenu) {
        console.error('Menu elements not found!');
        return;
    }
    
    // Toggle function
    function toggleMenu() {
        burger.classList.toggle('active');
        navMenu.classList.toggle('active');
        if (overlay) overlay.classList.toggle('active');
        
        // Lock/unlock body scroll
        document.body.style.overflow = navMenu.classList.contains('active') ? 'hidden' : '';
    }
    
    // Close function
    function closeMenu() {
        burger.classList.remove('active');
        navMenu.classList.remove('active');
        if (overlay) overlay.classList.remove('active');
        document.body.style.overflow = '';
    }
    
    // Burger click event
    burger.addEventListener('click', function(e) {
        e.stopPropagation();
        toggleMenu();
    });
    
    // Close when clicking links
    const navLinks = navMenu.querySelectorAll('a');
    navLinks.forEach(function(link) {
        link.addEventListener('click', function() {
            closeMenu();
        });
    });
    
    // Close when clicking outside
    document.addEventListener('click', function(e) {
        if (navMenu.classList.contains('active') && 
            !navMenu.contains(e.target) && 
            !burger.contains(e.target)) {
            closeMenu();
        }
    });
    
    // Close on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && navMenu.classList.contains('active')) {
            closeMenu();
        }
    });
    
});
</script>
    </body>
</html>
<?php
$page_title = 'Comprehensive Hardware Services for Your Business';
$page_description = 'From diagnostics and repair to upgrades and installations, ARK Canton provides expert hardware services to keep your business technology running smoothly.';
$page_keywords = 'hardware service, it hardware support, computer repair chennai, server repair';
require_once('header.php');
?>

<style>
    /* Hero section for the blog page */
    .blog-hero-section {
        position: relative;
        padding: 120px 0 80px;
        background-image: url('images/hardware-services.png'); /* Using the blog image for the hero background */
        background-size: cover;
        background-position: center center;
        color: #fff;
        text-align: center;
    }

    .blog-hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.6); /* Dark overlay for readability */
        z-index: 1;
    }

    .blog-hero-section .container {
        position: relative;
        z-index: 2;
    }

    .blog-hero-section h1 {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 15px;
        text-shadow: 0 2px 4px rgba(0,0,0,0.5);
    }

    .blog-hero-section p {
        font-size: 1.2rem;
        max-width: 700px;
        margin: 0 auto 10px;
        line-height: 1.6;
        text-shadow: 0 1px 3px rgba(0,0,0,0.5);
    }
    
    .blog-meta {
        font-size: 0.9rem;
        color: #ddd;
        margin-top: 15px;
    }

    /* Main blog content styling */
    .blog-content-section {
        padding: 80px 0;
        background-color: var(--background-color);
    }

    .blog-post-wrapper {
        background-color: var(--card-bg-color);
        padding: 40px;
        border-radius: 8px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.07);
        max-width: 850px; /* Optimal reading width */
        margin: 0 auto;
    }

    .blog-post-wrapper h2,
    .blog-post-wrapper h3 {
        margin-top: 30px;
        margin-bottom: 15px;
        font-weight: 700;
        line-height: 1.3;
    }

    .blog-post-wrapper p {
        margin-bottom: 20px;
        line-height: 1.7;
        font-size: 1.1rem;
        color: var(--text-muted);
    }
    
    .blog-post-wrapper p a {
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
    }
    
    .blog-post-wrapper p a:hover {
        color: var(--secondary-color);
    }

    .social-share {
        list-style: none;
        padding: 0;
        margin: 25px 0;
        display: flex;
        gap: 15px;
    }
    .social-share li a {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        color: #fff;
        text-decoration: none;
        transition: transform 0.3s ease;
    }
    .social-share li a:hover {
        transform: translateY(-3px);
    }
    .social-share .facebook a { background-color: #3b5998; }
    .social-share .twitter a { background-color: #1da1f2; }
    .social-share .linkedin a { background-color: #0077b5; }

    /* Animation: Fade in on scroll */
    .fade-in-up {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.6s ease-out, transform 0.6s ease-out;
    }

    .fade-in-up.visible {
        opacity: 1;
        transform: translateY(0);
    }

</style>

<main>
    <section class="blog-hero-section">
        <div class="container">
            <h1>Expert Hardware Service</h1>
            <p>Reliable support for the physical components of your IT infrastructure.</p>
            <div class="blog-meta">
                <span>By Ark Canton Enterprises Pvt Ltd.</span> | <span>December 05, 2023</span>
            </div>
        </div>
    </section>

    <section class="blog-content-section">
        <div class="container">
            <div class="blog-post-wrapper">
                
                <div class="fade-in-up">
                    <h2 class="gradient-text">Keeping Your Business Running: The Importance of Professional Hardware Service</h2>
                    <p>Your IT hardware is the backbone of your daily operations. When a server, laptop, or printer fails, it can bring productivity to a halt. Our professional hardware services provide the expert support you need to diagnose, repair, and maintain your critical business technology, ensuring minimal disruption and maximum performance.</p>
                </div>

                <div class="fade-in-up">
                    <h2 class="gradient-text">Our Hardware Service Offerings</h2>

                    <h3>Diagnostic Services</h3>
                    <p>Our skilled technicians use advanced tools to accurately diagnose hardware problems, from failing hard drives to complex network card issues, ensuring we fix the right problem the first time.</p>

                    <h3>Component Repair and Replacement</h3>
                    <p>We provide expert repair and replacement services for a wide range of components, including motherboards, power supplies, RAM, and storage devices, using high-quality parts.</p>

                    <h3>On-site and Remote Support</h3>
                    <p>We offer both on-site support for critical issues and remote assistance for quicker resolutions, providing a flexible service model that fits your business needs.</p>

                    <h3>System Upgrades</h3>
                    <p>Boost performance and extend the life of your existing hardware with professional upgrades. We can advise on and install more RAM, faster storage (SSDs), or upgraded processors.</p>

                    <h3>Preventive Maintenance</h3>
                    <p>We offer proactive maintenance services, including internal cleaning and system health checks, to prevent hardware failure and ensure long-term reliability.</p>
                </div>
                
                <div class="fade-in-up">
                    <h2 class="gradient-text">Conclusion</h2>
                    <p><strong>Trust ARK Canton for all your hardware service needs.</strong> Our commitment is to provide fast, reliable, and effective solutions that keep your technology working for you.</p>
                </div>
                
            </div>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- START: Fade-In on Scroll Animation ---
    const animatedElements = document.querySelectorAll('.fade-in-up');

    if (animatedElements.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                // When the element is in view, add the 'visible' class
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { 
            threshold: 0.1 // Trigger when 10% of the element is visible
        });

        // Observe each element with the .fade-in-up class
        animatedElements.forEach(el => {
            observer.observe(el);
        });
    }
    // --- END: Fade-In on Scroll Animation ---
});
</script>

<?php
require_once('footer.php');
?>
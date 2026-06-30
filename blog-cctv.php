<?php
$page_title = 'Securing Your Premises with Professional CCTV Surveillance | ARK Canton';
$page_description = 'Learn about the importance of a modern CCTV system for deterring crime, monitoring activity, and protecting your business assets 24/7.';
$page_keywords = 'cctv chennai, security camera installation, surveillance system, business security';
require_once('header.php');
?>

<style>
    /* Hero section for the blog page */
    .blog-hero-section {
        position: relative;
        padding: 120px 0 80px;
        background-image: url('images/blog_cctv.jpg'); /* Using the blog image for the hero background */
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
            <h1>CCTV Surveillance</h1>
            <p>Your vigilant eye, providing peace of mind through constant watchfulness.</p>
            <div class="blog-meta">
                <span>By ARK Canton</span> | <span>March 11, 2024</span>
            </div>
        </div>
    </section>

    <section class="blog-content-section">
        <div class="container">
            <div class="blog-post-wrapper">
                <div class="fade-in-up">
                    <h2 class="gradient-text">The Essential Guide to Modern CCTV Security Systems</h2>
                    <p>A Closed-Circuit Television (CCTV) system is a fundamental component of any modern security strategy. More than just a crime deterrent, it provides invaluable real-time monitoring and recorded evidence that can protect your employees, assets, and property. Investing in a professionally installed system ensures comprehensive coverage and reliable operation when you need it most.</p>
                </div>
            
                <div class="fade-in-up">
                    <h2 class="gradient-text">Key Aspects of a Professional CCTV System:</h2>

                    <h3>High-Resolution Cameras:</h3>
                    <p>Modern IP cameras offer high-definition (HD) and even 4K resolution, providing crystal-clear images that allow for facial recognition and license plate identification. This level of detail is crucial for investigative purposes.</p>

                    <h3>Camera Types for Every Need:</h3>
                    <p>Different areas require different cameras. Dome cameras are discreet and ideal for indoor spaces like offices and retail stores. Bullet cameras are more visible and act as a strong deterrent for outdoor perimeter security. PTZ (Pan-Tilt-Zoom) cameras allow operators to actively monitor large areas.</p>

                    <h3>Night Vision and Low-Light Performance:</h3>
                    <p>Security threats don't stop when the sun goes down. Cameras with infrared (IR) night vision technology can capture clear black-and-white images in complete darkness, ensuring your property is monitored 24/7.</p>

                    <h3>Remote Access and Monitoring:</h3>
                    <p>A key benefit of modern systems is the ability to view live and recorded footage from anywhere in the world via a smartphone, tablet, or computer. This allows you to keep an eye on your business at any time, providing ultimate peace of mind.</p>

                    <h3>Network Video Recorder (NVR):</h3>
                    <p>The NVR is the heart of the system, storing all the video footage on hard drives. The storage capacity can be tailored to your needs, allowing you to retain footage for days, weeks, or even months, depending on legal or operational requirements.</p>
                </div>
                
                <div class="fade-in-up">
                    <p><strong>From site assessment to professional installation and maintenance, ARK Canton delivers end-to-end CCTV solutions that keep your business safe and secure.</strong></p>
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
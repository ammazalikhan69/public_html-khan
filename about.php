<?php
$pageTitle = 'About Us';
require_once __DIR__ . '/includes/header.php';
?>

<main>
    <section class="about-hero">
        <div class="about-hero-image">
            <img src="https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?q=80&w=2000&auto=format&fit=crop" alt="Comfort247 Craftmanship">
            <div class="about-hero-overlay"></div>
        </div>
        <div class="about-hero-content">
            <h1 data-testid="text-page-title">Our Story</h1>
            <p>Crafting comfort since 1985</p>
        </div>
    </section>

    <section class="about-intro">
        <div class="container">
            <div class="about-intro-grid">
                <div class="about-intro-content">
                    <h2>A Legacy of Quality</h2>
                    <p>For over 35 years, Comfort247 has been at the forefront of British furniture design. What started as a small family workshop in Yorkshire has grown into one of the UK's most trusted names in premium furniture.</p>
                    <p>Every piece we create tells a story of dedication, skill, and an unwavering commitment to quality. Our craftsmen bring together traditional techniques with modern innovation to create furniture that stands the test of time.</p>
                </div>
                <div class="about-intro-image">
                    <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?q=80&w=1000&auto=format&fit=crop" alt="Comfort247 Sofa">
                </div>
            </div>
        </div>
    </section>

    <section class="about-values">
        <div class="container">
            <h2>Our Values</h2>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                    </div>
                    <h3>Quality First</h3>
                    <p>Every sofa we make is built to last. We use only the finest materials and time-tested construction methods.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                    </div>
                    <h3>Made in Britain</h3>
                    <p>All our furniture is handcrafted in our UK workshops by skilled artisans who take pride in their work.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
                        </svg>
                    </div>
                    <h3>Sustainable</h3>
                    <p>We're committed to responsible manufacturing using sustainably sourced materials and eco-friendly practices.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="about-team">
        <div class="container">
            <div class="about-team-grid">
                <div class="about-team-image">
                    <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=1000&auto=format&fit=crop" alt="Our Workshop">
                </div>
                <div class="about-team-content">
                    <h2>Our Workshop</h2>
                    <p>Our state-of-the-art facility in Yorkshire combines traditional craftsmanship with modern technology. Here, our team of over 200 skilled artisans work together to create furniture that we're truly proud of.</p>
                    <p>From frame building to upholstery, every step of the manufacturing process happens under one roof, ensuring complete quality control and attention to detail.</p>
                    <a href="/contact.php" class="btn btn-primary" data-testid="button-contact">Get in Touch</a>
                </div>
            </div>
        </div>
    </section>

    <section class="about-stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">35+</div>
                    <div class="stat-label">Years of Excellence</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">200+</div>
                    <div class="stat-label">Skilled Craftsmen</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">50K+</div>
                    <div class="stat-label">Happy Customers</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">20</div>
                    <div class="stat-label">Year Guarantee</div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

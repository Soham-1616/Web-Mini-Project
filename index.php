<?php $pageTitle = 'Home'; include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="hero" id="hero">
        <div class="hero-bg"></div>
        <div class="container">
            <div class="hero-content">
                <div class="hero-badge"><i class="fas fa-award"></i> Award Winning Architecture Firm</div>
                <h1>Crafting Spaces That <span>Inspire</span> & Endure</h1>
                <p>We transform visions into architectural masterpieces, blending innovation with functionality to create spaces that stand the test of time.</p>
                <div class="hero-buttons">
                    <a href="appointment.php" class="btn btn-primary"><i class="fas fa-calendar-check"></i> Book Consultation</a>
                    <a href="projects.php" class="btn btn-outline"><i class="fas fa-images"></i> View Projects</a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Preview -->
    <section class="section" id="about-preview">
        <div class="container">
            <div class="about-grid">
                <div class="about-image reveal">
                    <div class="project-placeholder about-placeholder" style="background:linear-gradient(135deg,#0a6e6e,#1a8a8a)"><i class="fas fa-drafting-compass"></i></div>
                    <div class="experience-badge">
                        <span class="number">30+</span>
                        <span class="label">Years Experience</span>
                    </div>
                </div>
                <div class="about-text reveal">
                    <div class="section-badge">About Us</div>
                    <h2>Building Excellence Since 1994</h2>
                    <p>PJ & Associates is a premier architecture and design consultancy firm that has been shaping skylines and transforming spaces for over three decades. Our passion for design excellence drives us to push the boundaries of architectural innovation.</p>
                    <p>We believe that great architecture isn't just about buildings — it's about creating environments that enhance the human experience.</p>
                    <div class="about-features">
                        <div class="about-feature"><i class="fas fa-check-circle"></i> Innovative Design</div>
                        <div class="about-feature"><i class="fas fa-check-circle"></i> Sustainable Solutions</div>
                        <div class="about-feature"><i class="fas fa-check-circle"></i> Expert Team</div>
                        <div class="about-feature"><i class="fas fa-check-circle"></i> Timely Delivery</div>
                    </div>
                    <a href="about.php" class="btn btn-primary" style="margin-top:10px"><i class="fas fa-arrow-right"></i> Learn More</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Preview -->
    <section class="section section-alt" id="services-preview">
        <div class="container">
            <div class="section-header reveal">
                <div class="section-badge">Our Services</div>
                <h2>What We Offer</h2>
                <p>Comprehensive architectural solutions tailored to bring your vision to life</p>
            </div>
            <div class="services-grid">
                <div class="service-card reveal">
                    <div class="service-icon"><i class="fas fa-drafting-compass"></i></div>
                    <h3>Architectural Planning</h3>
                    <p>Complete architectural design and planning services for residential, commercial, and institutional projects with innovative solutions.</p>
                </div>
                <div class="service-card reveal">
                    <div class="service-icon"><i class="fas fa-couch"></i></div>
                    <h3>Interior Design</h3>
                    <p>Transform your interiors into stunning living and working spaces with our creative interior design and space planning expertise.</p>
                </div>
                <div class="service-card reveal">
                    <div class="service-icon"><i class="fas fa-hard-hat"></i></div>
                    <h3>Project Consulting</h3>
                    <p>End-to-end project management and consulting services ensuring quality, timely delivery, and optimal budget management.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item reveal">
                    <div class="stat-number" data-target="30" data-suffix="+">0</div>
                    <div class="stat-label">Years Experience</div>
                </div>
                <div class="stat-item reveal">
                    <div class="stat-number" data-target="500" data-suffix="+">0</div>
                    <div class="stat-label">Projects Completed</div>
                </div>
                <div class="stat-item reveal">
                    <div class="stat-number" data-target="350" data-suffix="+">0</div>
                    <div class="stat-label">Happy Clients</div>
                </div>
                <div class="stat-item reveal">
                    <div class="stat-number" data-target="25" data-suffix="+">0</div>
                    <div class="stat-label">Team Members</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Preview -->
    <section class="section" id="projects-preview">
        <div class="container">
            <div class="section-header reveal">
                <div class="section-badge">Our Portfolio</div>
                <h2>Featured Projects</h2>
                <p>A showcase of our finest architectural achievements</p>
            </div>
            <div class="projects-grid">
                <div class="project-card reveal" data-category="residential">
                    <div class="project-placeholder" style="background:linear-gradient(135deg,#0a6e6e,#1a8a8a)"><i class="fas fa-home"></i></div>
                    <div class="project-overlay">
                        <h3>Modern Villa Residence</h3>
                        <span>Residential</span>
                    </div>
                </div>
                <div class="project-card reveal" data-category="commercial">
                    <div class="project-placeholder" style="background:linear-gradient(135deg,#2c5282,#4a90d9)"><i class="fas fa-building"></i></div>
                    <div class="project-overlay">
                        <h3>Skyline Commercial Tower</h3>
                        <span>Commercial</span>
                    </div>
                </div>
                <div class="project-card reveal" data-category="interior">
                    <div class="project-placeholder" style="background:linear-gradient(135deg,#8a6d3b,#c4a265)"><i class="fas fa-couch"></i></div>
                    <div class="project-overlay">
                        <h3>Luxury Penthouse Interior</h3>
                        <span>Interior</span>
                    </div>
                </div>
            </div>
            <div style="text-align:center;margin-top:40px" class="reveal">
                <a href="projects.php" class="btn btn-primary"><i class="fas fa-th"></i> View All Projects</a>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="container reveal">
            <h2>Ready to Build Your Dream Space?</h2>
            <p>Schedule a free consultation with our expert architects and let's bring your vision to life.</p>
            <a href="appointment.php" class="btn btn-accent"><i class="fas fa-calendar-check"></i> Book Appointment Now</a>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>

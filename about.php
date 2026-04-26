<?php $pageTitle = 'About Us'; include 'includes/header.php'; ?>

    <section class="page-hero">
        <div class="container">
            <h1>About Us</h1>
            <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <span>About</span></div>
        </div>
    </section>

    <section class="section">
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
                    <div class="section-badge">Our Story</div>
                    <h2>Pioneering Architecture Since 1994</h2>
                    <p>Founded by Ar. Prakaash Jadhav, PJ & Associates has grown from a small design studio into one of the region's most respected architecture firms. Our journey of three decades has been marked by innovation, excellence, and an unwavering commitment to our clients' visions.</p>
                    <p>We specialize in creating spaces that seamlessly blend aesthetics with functionality. From residential homes to commercial complexes, each project receives our full creative attention and technical expertise.</p>
                    <div class="about-features">
                        <div class="about-feature"><i class="fas fa-check-circle"></i> Licensed Architects</div>
                        <div class="about-feature"><i class="fas fa-check-circle"></i> Green Building Experts</div>
                        <div class="about-feature"><i class="fas fa-check-circle"></i> Award-Winning Designs</div>
                        <div class="about-feature"><i class="fas fa-check-circle"></i> Client-First Approach</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision & Mission -->
    <section class="section section-alt">
        <div class="container">
            <div class="section-header reveal">
                <div class="section-badge">Our Philosophy</div>
                <h2>Vision & Mission</h2>
            </div>
            <div class="services-grid">
                <div class="service-card reveal">
                    <div class="service-icon"><i class="fas fa-eye"></i></div>
                    <h3>Our Vision</h3>
                    <p>To be the most trusted architecture firm, known for creating landmark projects that redefine urban landscapes and enhance quality of life through thoughtful design.</p>
                </div>
                <div class="service-card reveal">
                    <div class="service-icon"><i class="fas fa-bullseye"></i></div>
                    <h3>Our Mission</h3>
                    <p>To deliver innovative, sustainable, and client-centric architectural solutions that exceed expectations while maintaining the highest standards of professional integrity.</p>
                </div>
                <div class="service-card reveal">
                    <div class="service-icon"><i class="fas fa-gem"></i></div>
                    <h3>Our Values</h3>
                    <p>Excellence, integrity, innovation, and sustainability form the cornerstones of everything we do. We believe in building relationships as strong as the structures we design.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Sectors -->
    <section class="section">
        <div class="container">
            <div class="section-header reveal">
                <div class="section-badge">Sectors</div>
                <h2>Industries We Serve</h2>
                <p>Our expertise spans across diverse sectors of architecture and design</p>
            </div>
            <div class="services-grid" style="grid-template-columns:repeat(4,1fr)">
                <div class="service-card reveal">
                    <div class="service-icon"><i class="fas fa-home"></i></div>
                    <h3>Residential</h3>
                    <p>Villas, apartments, townships and housing projects</p>
                </div>
                <div class="service-card reveal">
                    <div class="service-icon"><i class="fas fa-building"></i></div>
                    <h3>Commercial</h3>
                    <p>Offices, retail spaces, malls and corporate parks</p>
                </div>
                <div class="service-card reveal">
                    <div class="service-icon"><i class="fas fa-graduation-cap"></i></div>
                    <h3>Education</h3>
                    <p>Schools, colleges, universities and research centers</p>
                </div>
                <div class="service-card reveal">
                    <div class="service-icon"><i class="fas fa-hospital"></i></div>
                    <h3>Healthcare</h3>
                    <p>Hospitals, clinics, wellness centers and laboratories</p>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container reveal">
            <h2>Want to Work With Us?</h2>
            <p>Let's create something extraordinary together.</p>
            <a href="appointment.php" class="btn btn-accent"><i class="fas fa-calendar-check"></i> Book a Consultation</a>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>

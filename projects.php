<?php $pageTitle = 'Projects'; include 'includes/header.php'; ?>

    <section class="page-hero">
        <div class="container">
            <h1>Our Projects</h1>
            <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <span>Projects</span></div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-header reveal">
                <div class="section-badge">Portfolio</div>
                <h2>Our Finest Works</h2>
                <p>Explore our diverse portfolio spanning residential, commercial, interior, and hospitality projects</p>
            </div>
            <div class="project-filters reveal">
                <button class="filter-btn active" data-filter="all">All</button>
                <button class="filter-btn" data-filter="residential">Residential</button>
                <button class="filter-btn" data-filter="commercial">Commercial</button>
                <button class="filter-btn" data-filter="interior">Interior</button>
                <button class="filter-btn" data-filter="hospitality">Hospitality</button>
            </div>
            <div class="projects-grid">
                <div class="project-card reveal" data-category="residential">
                    <div class="project-placeholder" style="background:linear-gradient(135deg,#0a6e6e,#1a8a8a)"><i class="fas fa-home"></i></div>
                    <div class="project-overlay"><h3>Modern Villa Residence</h3><span>Residential</span></div>
                </div>
                <div class="project-card reveal" data-category="commercial">
                    <div class="project-placeholder" style="background:linear-gradient(135deg,#2c5282,#4a90d9)"><i class="fas fa-building"></i></div>
                    <div class="project-overlay"><h3>Skyline Commercial Tower</h3><span>Commercial</span></div>
                </div>
                <div class="project-card reveal" data-category="interior">
                    <div class="project-placeholder" style="background:linear-gradient(135deg,#8a6d3b,#c4a265)"><i class="fas fa-couch"></i></div>
                    <div class="project-overlay"><h3>Luxury Penthouse Interior</h3><span>Interior</span></div>
                </div>
                <div class="project-card reveal" data-category="hospitality">
                    <div class="project-placeholder" style="background:linear-gradient(135deg,#5b4a8a,#8b7abf)"><i class="fas fa-hotel"></i></div>
                    <div class="project-overlay"><h3>Grand Heritage Hotel</h3><span>Hospitality</span></div>
                </div>
                <div class="project-card reveal" data-category="residential">
                    <div class="project-placeholder" style="background:linear-gradient(135deg,#2d6b4f,#4aad7a)"><i class="fas fa-city"></i></div>
                    <div class="project-overlay"><h3>Sunrise Apartment Complex</h3><span>Residential</span></div>
                </div>
                <div class="project-card reveal" data-category="commercial">
                    <div class="project-placeholder" style="background:linear-gradient(135deg,#4a5568,#718096)"><i class="fas fa-laptop-house"></i></div>
                    <div class="project-overlay"><h3>Tech Park Office Campus</h3><span>Commercial</span></div>
                </div>
                <div class="project-card reveal" data-category="interior">
                    <div class="project-placeholder" style="background:linear-gradient(135deg,#6b4a5e,#a87d95)"><i class="fas fa-chair"></i></div>
                    <div class="project-overlay"><h3>Contemporary Living Room</h3><span>Interior</span></div>
                </div>
                <div class="project-card reveal" data-category="hospitality">
                    <div class="project-placeholder" style="background:linear-gradient(135deg,#1a365d,#2a6496)"><i class="fas fa-spa"></i></div>
                    <div class="project-overlay"><h3>Boutique Resort &amp; Spa</h3><span>Hospitality</span></div>
                </div>
                <div class="project-card reveal" data-category="residential">
                    <div class="project-placeholder" style="background:linear-gradient(135deg,#744210,#b8860b)"><i class="fas fa-mountain"></i></div>
                    <div class="project-overlay"><h3>Hillside Luxury Bungalow</h3><span>Residential</span></div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container reveal">
            <h2>Have a Project in Mind?</h2>
            <p>Let's discuss your requirements and create something exceptional.</p>
            <a href="appointment.php" class="btn btn-accent"><i class="fas fa-calendar-check"></i> Book Consultation</a>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>

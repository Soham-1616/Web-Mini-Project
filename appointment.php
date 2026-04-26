<?php $pageTitle = 'Book Appointment'; include 'includes/header.php'; ?>

    <section class="page-hero">
        <div class="container">
            <h1>Book an Appointment</h1>
            <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <span>Appointment</span></div>
        </div>
    </section>

    <section class="section appointment-form-section">
        <div class="container">
            <div class="appointment-wrapper reveal">
                <div style="text-align:center;margin-bottom:30px">
                    <div class="section-badge">Schedule a Visit</div>
                    <h3 style="margin-top:10px">Request a Consultation</h3>
                    <p style="color:var(--text-light);font-size:14px">Fill in the details below and we'll confirm your appointment via email.</p>
                </div>

                <div id="form-message"></div>

                <form id="appointment-form" method="POST" action="appointment_submit.php">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="full_name"><i class="fas fa-user" style="color:var(--primary);margin-right:5px"></i> Full Name *</label>
                            <input type="text" id="full_name" name="full_name" class="form-control" placeholder="Enter your full name" required>
                            <div class="form-error"></div>
                        </div>
                        <div class="form-group">
                            <label for="email"><i class="fas fa-envelope" style="color:var(--primary);margin-right:5px"></i> Email Address *</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
                            <div class="form-error"></div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone"><i class="fas fa-phone" style="color:var(--primary);margin-right:5px"></i> Phone Number *</label>
                            <input type="tel" id="phone" name="phone" class="form-control" placeholder="Enter your phone number" required>
                            <div class="form-error"></div>
                        </div>
                        <div class="form-group">
                            <label for="service_type"><i class="fas fa-cogs" style="color:var(--primary);margin-right:5px"></i> Service Type *</label>
                            <select id="service_type" name="service_type" class="form-control" required>
                                <option value="">Select a service</option>
                                <option value="Architectural Planning">Architectural Planning</option>
                                <option value="Interior Design">Interior Design</option>
                                <option value="Project Consulting">Project Consulting</option>
                                <option value="Urban Planning">Urban Planning</option>
                                <option value="Landscape Design">Landscape Design</option>
                                <option value="Renovation">Renovation & Retrofit</option>
                                <option value="General Consultation">General Consultation</option>
                            </select>
                            <div class="form-error"></div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="preferred_date"><i class="fas fa-calendar" style="color:var(--primary);margin-right:5px"></i> Preferred Date *</label>
                            <input type="date" id="preferred_date" name="preferred_date" class="form-control" required>
                            <div class="form-error"></div>
                        </div>
                        <div class="form-group">
                            <label for="preferred_time"><i class="fas fa-clock" style="color:var(--primary);margin-right:5px"></i> Preferred Time *</label>
                            <input type="time" id="preferred_time" name="preferred_time" class="form-control" required>
                            <div class="form-error"></div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="message"><i class="fas fa-comment" style="color:var(--primary);margin-right:5px"></i> Additional Message</label>
                        <textarea id="message" name="message" class="form-control" placeholder="Tell us about your project or any specific requirements..." rows="4"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:16px">
                        <i class="fas fa-calendar-check"></i> Submit Appointment Request
                    </button>
                </form>

                <div style="text-align:center;margin-top:20px">
                    <a href="appointment_status.php" style="color:var(--primary);font-size:14px"><i class="fas fa-search"></i> Check Appointment Status</a>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>

<?php include 'includes/header.php'; ?>

<main class="site-main">
    <section class="page-hero">
        <div class="container">
            <p class="section-eyebrow">GET IN TOUCH</p>
            <h1 class="section-title">Book Your <span>Consultation</span></h1>
            <p class="page-hero-lead">
                Start your personalized nutrition journey from anywhere in the world.
            </p>
        </div>
    </section>

    <section class="inner-section">
        <div class="container contact-page-grid">
            <div class="contact-info-box">
                <h2>Consultation Details</h2>
                <p>Available for 1-on-1 online video &amp; phone consultations across India and internationally.</p>
                <div class="contact-detail-list">
                    <p><i class="fa-regular fa-envelope" aria-hidden="true"></i> hello@nourishwithsimar.com</p>
                    <p><i class="fa-solid fa-phone" aria-hidden="true"></i> +91 98765 43210</p>
                    <p><i class="fa-regular fa-clock" aria-hidden="true"></i> Mon – Sat: 10:00 AM – 7:00 PM IST</p>
                    <p><i class="fa-solid fa-globe" aria-hidden="true"></i> Online Consultations (Worldwide)</p>
                </div>
            </div>

            <form class="contact-form-card" action="contact.php" method="post">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" placeholder="Enter your name" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone / WhatsApp</label>
                        <input type="tel" id="phone" name="phone" placeholder="+91 98765 43210" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="you@example.com" required>
                </div>
                <div class="form-group">
                    <label for="goal">Primary Health Goal</label>
                    <select id="goal" name="goal" required>
                        <option value="">Select a focus area</option>
                        <option value="weight">Weight Management</option>
                        <option value="pcos">PCOS &amp; Hormonal Health</option>
                        <option value="diabetes">Diabetes Nutrition</option>
                        <option value="thyroid">Thyroid Support</option>
                        <option value="gut">Gut Health</option>
                        <option value="womens">Women's Wellness</option>
                        <option value="general">General Wellness</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="message">Message (Optional)</label>
                    <textarea id="message" name="message" rows="3" placeholder="Share your health goals or preferred time slot..."></textarea>
                </div>
                <button type="submit" class="btn-primary-pill form-submit-btn">
                    <i class="fa-regular fa-paper-plane" aria-hidden="true"></i>
                    <span>Request Consultation</span>
                </button>
            </form>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

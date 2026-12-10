<?php include 'includes/header.php'; ?>

<main class="site-main">
    <section class="page-hero">
        <div class="container">
            <p class="section-eyebrow">NOURISH WITH SIMAR</p>
            <h1 class="section-title">A Taste of <span>Healthy Living</span></h1>
            <p class="page-hero-lead">
                Simple, nourishing meals made to fit real life and support your health journey.
            </p>
        </div>
    </section>

    <section class="inner-section gallery-section">
        <div class="container">
            <div class="gallery-grid">
                <figure class="gallery-card">
                    <img src="images/Gallery/almond-milk-nut-smoothie.jpeg" alt="Nourish with Simar gallery photo" loading="lazy">
                </figure>
                <figure class="gallery-card">
                    <img src="images/Gallery/blueberry-banana-yogurt-smoothie.jpeg" alt="Nourish with Simar gallery photo" loading="lazy">
                </figure>
                <figure class="gallery-card">
                    <img src="images/Gallery/chicken-egg-salad-bowl.jpeg" alt="Nourish with Simar gallery photo" loading="lazy">
                </figure>
                <figure class="gallery-card">
                    <img src="images/Gallery/dal-idli-cucumber-platter.jpeg" alt="Nourish with Simar gallery photo" loading="lazy">
                </figure>
                <figure class="gallery-card">
                    <img src="images/Gallery/dal-rice-vegetable-platter.jpeg" alt="Nourish with Simar gallery photo" loading="lazy">
                </figure>
                <figure class="gallery-card">
                    <img src="images/Gallery/egg-avocado-toast.jpeg" alt="Nourish with Simar gallery photo" loading="lazy">
                </figure>
                <figure class="gallery-card">
                    <img src="images/Gallery/egg-drop-soup-fresh-salad.jpeg" alt="Nourish with Simar gallery photo" loading="lazy">
                </figure>
                <figure class="gallery-card">
                    <img src="images/Gallery/egg-potato-herb-bowl.jpeg" alt="Nourish with Simar gallery photo" loading="lazy">
                </figure>
                <figure class="gallery-card">
                    <img src="images/Gallery/moong-dal-almond-bowl.jpeg" alt="Nourish with Simar gallery photo" loading="lazy">
                </figure>
                <figure class="gallery-card">
                    <img src="images/Gallery/paneer-vegetable-stir-fry.jpeg" alt="Nourish with Simar gallery photo" loading="lazy">
                </figure>
                <figure class="gallery-card">
                    <img src="images/Gallery/spinach-besan-chilla-salad.jpeg" alt="Nourish with Simar gallery photo" loading="lazy">
                </figure>
                <figure class="gallery-card">
                    <img src="images/Gallery/stuffed-dosa-salad.jpeg" alt="Nourish with Simar gallery photo" loading="lazy">
                </figure>
                <figure class="gallery-card">
                    <img src="images/Gallery/tofu-vegetable-soup.jpeg" alt="Nourish with Simar gallery photo" loading="lazy">
                </figure>
                <figure class="gallery-card">
                    <img src="images/Gallery/quinoa-paneer-vegetable-bowl.jpeg" alt="Nourish with Simar gallery photo" loading="lazy">
                </figure>
                <figure class="gallery-card">
                    <img src="images/Gallery/client-transformation-update.jpeg" alt="Nourish with Simar gallery photo" loading="lazy">
                </figure>
            </div>
        </div>
    </section>

    <section class="inner-section reports-section" id="client-reports">
        <div class="container">
            <div class="section-header-center">
                <p class="section-eyebrow">CLINICAL PROGRESS</p>
                <h2 class="section-title">Client <span>Reports</span></h2>
            </div>

            <div class="reports-grid">
                <div class="report-pair-card">
                    <div class="report-pair-images">
                        <div class="report-img-box">
                            <span class="report-label report-label-before">Before Report</span>
                            <img src="images/Gallery/Reports/report1.png" alt="Before Report 1" loading="lazy">
                        </div>
                        <div class="report-img-box">
                            <span class="report-label report-label-after">After Report</span>
                            <img src="images/Gallery/Reports/report1.1.png" alt="After Report 1" loading="lazy">
                        </div>
                    </div>
                </div>

                <div class="report-pair-card">
                    <div class="report-pair-images">
                        <div class="report-img-box">
                            <span class="report-label report-label-before">Before Report</span>
                            <img src="images/Gallery/Reports/report2.jpeg" alt="Before Report 2" loading="lazy">
                        </div>
                        <div class="report-img-box">
                            <span class="report-label report-label-after">After Report</span>
                            <img src="images/Gallery/Reports/report2.2.jpeg" alt="After Report 2" loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<div class="gallery-lightbox" id="galleryLightbox" role="dialog" aria-modal="true" aria-label="Expanded gallery image" hidden>
    <button type="button" class="gallery-lightbox-arrow gallery-lightbox-prev" id="galleryLightboxPrev" aria-label="Previous image">&#10094;</button>
    <button type="button" class="gallery-lightbox-close" id="galleryLightboxClose" aria-label="Close image">&times;</button>
    <img class="gallery-lightbox-image" id="galleryLightboxImage" src="" alt="">
    <button type="button" class="gallery-lightbox-arrow gallery-lightbox-next" id="galleryLightboxNext" aria-label="Next image">&#10095;</button>
    <span class="gallery-lightbox-counter" id="galleryLightboxCounter" aria-live="polite"></span>
</div>

<?php include 'includes/footer.php'; ?>

<?php
http_response_code(404);
include 'includes/header.php';
?>

<main class="site-main">
    <section class="page-hero page-hero-full">
        <div class="container">
            <p class="section-eyebrow">ERROR 404</p>
            <h1 class="section-title">Page Not <span>Found</span></h1>
            <p class="page-hero-lead">
                Sorry, the page you're looking for doesn't exist or is coming soon.
            </p>
            <div style="margin-top: 28px;">
                <a href="./" class="btn-primary-pill">
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                    <span>Back to Homepage</span>
                </a>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

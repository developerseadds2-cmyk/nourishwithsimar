<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nourish with Simar | Dietitian &amp; Wellness Consultant</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo filemtime(__DIR__ . '/../assets/css/style.css'); ?>">
</head>
<body>
    <!-- Page Preloader -->
    <div class="page-loader" id="pageLoader" aria-hidden="true">
        <div class="loader-inner">
            <div class="loader-ring"></div>
            <img src="images/logoo.jpeg" alt="" class="loader-logo">
        </div>
    </div>

    <header class="site-header" id="siteHeader">
        <div class="container header-inner">
            <a href="./" class="brand-logo" aria-label="Nourish with Simar Home">
                <img src="images/nourish-logo.png" alt="Nourish with Simar Logo" class="logo-img">
            </a>

            <nav class="main-nav" id="mainNav" aria-label="Primary Navigation">
                <div class="mobile-drawer-header">
                    <img src="images/nourish-logo.png" alt="Nourish with Simar Logo" class="drawer-logo-img">
                </div>
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="./" class="nav-link <?php echo ($currentPage === 'index.php') ? 'active' : ''; ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="about" class="nav-link <?php echo ($currentPage === 'about.php') ? 'active' : ''; ?>">About</a>
                    </li>
                    <li class="nav-item has-dropdown">
                        <button type="button" class="nav-link dropdown-toggle <?php echo (in_array($currentPage, ['services.php', 'weight-management.php', 'pcos-hormonal.php', 'diabetes-nutrition.php', 'thyroid-support.php', 'gut-health.php', 'womens-wellness.php'], true)) ? 'active' : ''; ?>" aria-expanded="false" aria-controls="servicesMenu">
                            Services
                            <i class="fa-solid fa-chevron-down chevron-icon" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu" id="servicesMenu">
                            <li><a href="weight-management" class="dropdown-link">Weight Management</a></li>
                            <li><a href="pcos-hormonal" class="dropdown-link">PCOS &amp; Hormonal Health</a></li>
                            <li><a href="diabetes-nutrition" class="dropdown-link">Diabetes Nutrition</a></li>
                            <li><a href="thyroid-support" class="dropdown-link">Thyroid Support</a></li>
                            <li><a href="gut-health" class="dropdown-link">Gut Health</a></li>
                            <li><a href="womens-wellness" class="dropdown-link">Women's Wellness</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="plans" class="nav-link <?php echo ($currentPage === 'plans.php') ? 'active' : ''; ?>">Plans &amp; Packages</a>
                    </li>
                    <li class="nav-item has-dropdown">
                        <button type="button" class="nav-link dropdown-toggle <?php echo ($currentPage === 'resources.php') ? 'active' : ''; ?>" aria-expanded="false" aria-controls="resourcesMenu">
                            Resources
                            <i class="fa-solid fa-chevron-down chevron-icon" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu" id="resourcesMenu">
                            <li><a href="resources#blog" class="dropdown-link">Nutrition Blog</a></li>
                            <li><a href="resources#recipes" class="dropdown-link">Healthy Recipes</a></li>
                            <li><a href="resources#faqs" class="dropdown-link">FAQs</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="contact" class="nav-link <?php echo ($currentPage === 'contact.php') ? 'active' : ''; ?>">Contact</a>
                    </li>
                </ul>
            </nav>

            <div class="header-actions">
                <a href="contact" class="btn-consultation">
                    <i class="fa-regular fa-calendar-check btn-icon" aria-hidden="true"></i>
                    <span>Book Consultation</span>
                </a>

                <button type="button" class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mainNav">
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                </button>
            </div>
        </div>
    </header>

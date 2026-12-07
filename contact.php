<?php
require_once __DIR__ . '/includes/mailer.php';

$errors = [];
$successMessage = '';
$formData = [
    'name' => '',
    'phone' => '',
    'email' => '',
    'goal' => '',
    'message' => '',
];

$serviceGoals = [
    'weight' => 'Weight Management',
    'pcos' => 'PCOS & Hormonal Health',
    'diabetes' => 'Diabetes Nutrition',
    'thyroid' => 'Thyroid Support',
    'gut' => 'Gut Health',
    'womens' => "Women's Wellness",
    'general' => 'General Wellness',
];

$programmeGoals = [
    'prog-weight' => 'Weight & Wellness Programme',
    'prog-diabetes' => 'Diabetes & Metabolic Care',
    'prog-heart' => 'Heart & Cardiovascular Care',
    'prog-renal' => 'Renal Nutrition Programme',
    'prog-therapeutic' => 'Therapeutic Nutrition Programme',
    'prog-hormonal' => "Women's Hormonal Wellness Programme",
    'prog-fertility' => 'Fertility & Preconception Nutrition',
    'prog-motherhood' => 'Motherhood Nutrition Programme',
    'prog-gut' => 'Gut & Digestive Wellness Programme',
    'prog-skin-hair' => 'Skin, Hair & Nutritional Wellness',
    'prog-bridal' => 'Bridal Glow & Wellness Plan',
    'prog-immunity' => 'Immunity & Nutritional Wellness Programme',
];

$allowedGoals = array_merge($serviceGoals, $programmeGoals);

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && isset($_GET['goal'])) {
    $preselected = trim($_GET['goal']);
    if (array_key_exists($preselected, $allowedGoals)) {
        $formData['goal'] = $preselected;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData['name'] = trim($_POST['name'] ?? '');
    $formData['phone'] = trim($_POST['phone'] ?? '');
    $formData['email'] = trim($_POST['email'] ?? '');
    $formData['goal'] = trim($_POST['goal'] ?? '');
    $formData['message'] = trim($_POST['message'] ?? '');

    if ($formData['name'] === '' || strlen($formData['name']) < 2) {
        $errors[] = 'Please enter your full name (at least 2 characters).';
    }

    $digitsOnly = preg_replace('/\D+/', '', $formData['phone']);
    if ($formData['phone'] === '' || strlen($digitsOnly) < 7 || strlen($digitsOnly) > 15) {
        $errors[] = 'Please enter a valid phone or WhatsApp number.';
    }

    if (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (!array_key_exists($formData['goal'], $allowedGoals)) {
        $errors[] = 'Please select a primary health goal.';
    }

    if (empty($errors)) {
        $goalLabel = $allowedGoals[$formData['goal']];
        $safeName = htmlspecialchars($formData['name'], ENT_QUOTES, 'UTF-8');
        $safePhone = htmlspecialchars($formData['phone'], ENT_QUOTES, 'UTF-8');
        $safeEmail = htmlspecialchars($formData['email'], ENT_QUOTES, 'UTF-8');
        $safeMsg = nl2br(htmlspecialchars($formData['message'] !== '' ? $formData['message'] : 'No additional message provided.', ENT_QUOTES, 'UTF-8'));

        $emailBody = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; color: #253028;'>
                <h2 style='color: #24422F;'>New Consultation Request - Nourish with Simar</h2>
                <p><strong>Name:</strong> {$safeName}</p>
                <p><strong>Phone / WhatsApp:</strong> {$safePhone}</p>
                <p><strong>Email:</strong> {$safeEmail}</p>
                <p><strong>Primary Health Goal:</strong> {$goalLabel}</p>
                <p><strong>Message:</strong><br>{$safeMsg}</p>
            </div>
        ";

        $result = sendSmtpMail(
            'dt.simarpreetkaur@gmail.com',
            "New Consultation Request from {$formData['name']}",
            $emailBody,
            $formData['email'],
            $formData['name'],
            'komal@punjabit.co.in'
        );

        if ($result['success']) {
            $successMessage = 'Thank you! Your consultation request has been sent successfully. We will contact you shortly.';
            $formData = ['name' => '', 'phone' => '', 'email' => '', 'goal' => '', 'message' => ''];
        } else {
            $errors[] = 'Unable to send your request right now. Please try again or reach out via email/phone.';
        }
    }

    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => empty($errors),
            'message' => $successMessage,
            'errors' => $errors,
        ]);
        exit;
    }
}

include 'includes/header.php';
?>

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
                    <p><i class="fa-regular fa-envelope" aria-hidden="true"></i> <a href="mailto:dt.simarpreetkaur@gmail.com">dt.simarpreetkaur@gmail.com</a></p>
                    <p><i class="fa-solid fa-phone" aria-hidden="true"></i> +91 88375 39872</p>
                    <p><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Ludhiana, Punjab</p>
                    <p><i class="fa-solid fa-globe" aria-hidden="true"></i> Online Consultations (Worldwide)</p>
                </div>
            </div>

            <form class="contact-form-card" action="contact" method="post" novalidate>
                <div id="formAlertContainer">
                <?php if ($successMessage !== ''): ?>
                    <div class="form-alert form-alert-success" role="status">
                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                        <span><?php echo htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div class="form-alert form-alert-error" role="alert">
                        <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" placeholder="Enter your name" minlength="2" value="<?php echo htmlspecialchars($formData['name'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone / WhatsApp</label>
                        <input type="tel" id="phone" name="phone" placeholder="+91 88375 39872" pattern="[\d\s\+\-\(\)]{7,20}" value="<?php echo htmlspecialchars($formData['phone'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="you@example.com" value="<?php echo htmlspecialchars($formData['email'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="form-group">
                    <label for="goal">Service / Programme</label>
                    <select id="goal" name="goal" required>
                        <option value="">Select a service or programme</option>
                        <optgroup label="Services">
                            <?php foreach ($serviceGoals as $key => $label): ?>
                                <option value="<?php echo $key; ?>" <?php echo ($formData['goal'] === $key) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </optgroup>
                        <optgroup label="Programmes">
                            <?php foreach ($programmeGoals as $key => $label): ?>
                                <option value="<?php echo $key; ?>" <?php echo ($formData['goal'] === $key) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </optgroup>
                    </select>
                </div>
                <div class="form-group">
                    <label for="message">Message (Optional)</label>
                    <textarea id="message" name="message" rows="3" placeholder="Share your health goals or preferred time slot..."><?php echo htmlspecialchars($formData['message'], ENT_QUOTES, 'UTF-8'); ?></textarea>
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

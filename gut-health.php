<?php include 'includes/header.php'; ?>

<main class="site-main">
    <!-- Hero Section -->
    <section class="wm-hero">
        <img src="images/Botanical%20Clipboard%20with%20Curved%20Arrow.png" alt="" class="wm-leaf wm-leaf-hero-left" aria-hidden="true">
        <img src="images/Elegant%20Olive%20Silhouette%20with%20Measuring%20Tape.png" alt="" class="wm-leaf wm-leaf-hero-right" aria-hidden="true">
        <div class="container">
            <div class="wm-breadcrumb">
                <a href="./">Home</a> <span>/</span> <a href="services">Services</a> <span>/</span> <strong>Gut Health</strong>
            </div>

            <div class="wm-hero-header">
                <p class="section-eyebrow">PERSONALIZED GUT &amp; DIGESTIVE CARE</p>
                <h1 class="wm-hero-title">
                    It's not just about<br>
                    <span>what you eat.</span>
                </h1>
            </div>

            <div class="wm-collage">
                <div class="wm-collage-card wm-card-left">
                    <img src="images/Nourishing%20Gut%20Wellness%20Companions.png" alt="Nourishing Gut Wellness Companions">
                    <span class="wm-collage-tag">01 / NOURISH</span>
                </div>

                <div class="wm-collage-card wm-card-center">
                    <img src="images/Nourishing%20Gut%20Wellness%20Meditation.png" alt="Nourishing Gut Wellness Meditation">
                </div>

                <div class="wm-collage-card wm-card-right">
                    <img src="images/Nourishing%20Indian%20Wellness%20Meal%20Flat%20Lay.png" alt="Easy-to-digest Indian meal">
                    <span class="wm-collage-tag">02 / THRIVE</span>
                </div>
            </div>

            <div class="wm-hero-footer">
                <h2 class="wm-hero-subtitle">It's about how you digest.</h2>
                <p class="wm-hero-desc">Gentle, root-cause nutrition for bloating, acidity, IBS, constipation, and stronger digestive immunity.</p>
                <a href="contact?goal=gut" class="btn-primary-pill">
                    <span>Begin Your Journey</span>
                    <i class="fa-solid fa-arrow-right cta-arrow" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Different Approach Strip -->
    <section class="wm-approach-strip">
        <div class="container wm-approach-grid">
            <div class="wm-approach-left">
                <p class="section-eyebrow">A DIFFERENT APPROACH<br>TO GUT HEALTH</p>
                <div class="wm-leaf-divider" aria-hidden="true">
                    <span class="heading-line"></span>
                    <i class="fa-solid fa-seedling wm-approach-leaf"></i>
                    <span class="heading-line"></span>
                </div>
            </div>
            <div class="wm-approach-mid">
                <p class="wm-strike">Not another antacid.</p>
                <p class="wm-strike">Not another endless food ban.</p>
            </div>
            <div class="wm-approach-right">
                <h3>Heal Your Gut.<br><span>Feel Light Every Day.</span></h3>
            </div>
        </div>
    </section>

    <!-- Interactive: What Brings You Here? -->
    <section class="wm-interactive-section">
        <img src="images/Realistic%20Green%20Leaf%20Branch%20Illustration.png" alt="" class="wm-leaf wm-leaf-interactive" aria-hidden="true">
        <div class="container">
            <div class="wm-interactive-box">
                <div class="wm-tabs-col">
                    <p class="section-eyebrow">LET'S START WITH YOU</p>
                    <h2 class="wm-box-heading">What brings you here?</h2>
                    <div class="wm-tab-list" role="tablist">
                        <button type="button" class="wm-tab-btn active" data-step="01" data-title="Say goodbye to daily bloating." data-desc="Identify trigger foods and soothe your digestive tract with gentle, balanced meals." data-img="images/Wellness%20Gut%20Healing%20Infographic.png">
                            <span><strong>01</strong> I struggle with bloating &amp; gas</span>
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="wm-tab-btn" data-step="02" data-title="Calm acidity &amp; acid reflux." data-desc="Restore comfortable digestion with smart meal timing and gut-soothing ingredients." data-img="images/Holistic%20Digestive%20Wellness%20Ritual.png">
                            <span><strong>02</strong> I deal with acidity or heartburn</span>
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="wm-tab-btn" data-step="03" data-title="Manage IBS &amp; irregular bowels." data-desc="Personalized fibre, hydration, and probiotic strategies for predictable digestion." data-img="images/Glow%20of%20Digestive%20Wellness.png">
                            <span><strong>03</strong> I have IBS or constipation</span>
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="wm-tab-btn" data-step="04" data-title="Rebuild your gut microbiome." data-desc="Nourish beneficial gut bacteria with prebiotic and fermented home foods." data-img="images/Gut%20Health%20Foods%20and%20Microbiome%20Glow.png">
                            <span><strong>04</strong> I want to improve gut immunity</span>
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="wm-tab-btn" data-step="05" data-title="Identify food sensitivities." data-desc="Structured, stress-free guidance to understand what works best for your body." data-img="images/Gut%20Health%20and%20Food%20Sensitivities.png">
                            <span><strong>05</strong> I feel heavy after meals</span>
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <div class="wm-tab-photo-col">
                    <img id="wmTabImg" src="images/Wellness%20Gut%20Healing%20Infographic.png" alt="Gut health meal">
                </div>

                <div class="wm-tab-detail-col">
                    <div class="wm-detail-num-row">
                        <span class="wm-detail-num" id="wmTabNum">01</span>
                        <span class="wm-sparkle" aria-hidden="true"></span>
                    </div>
                    <h3 id="wmTabTitle">Say goodbye to daily bloating.</h3>
                    <p id="wmTabDesc">Identify trigger foods and soothe your digestive tract with gentle, balanced meals.</p>
                    <a href="contact?goal=gut" class="btn-primary-pill">
                        <span>This Is for Me</span>
                        <i class="fa-solid fa-arrow-right cta-arrow" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- The Nourish Philosophy -->
    <section class="wm-philosophy-section">
        <img src="images/Realistic%20Green%20Leaf%20Branch%20Illustration.png" alt="" class="wm-leaf wm-leaf-philosophy-right" aria-hidden="true">
        <img src="images/Realistic%20Green%20Leaf%20Branch%20Illustration.png" alt="" class="wm-leaf wm-leaf-philosophy-left" aria-hidden="true">
        <div class="container wm-philosophy-grid">
            <div class="wm-philosophy-intro">
                <p class="section-eyebrow">THE NOURISH PHILOSOPHY</p>
                <h2 class="section-title">Balance is a<br><span>beautiful thing.</span></h2>
                <p class="section-text">A healthy gut is the foundation of immunity, mood, skin clarity, and effortless energy.</p>
            </div>

            <div class="wm-plate-diagram">
                <div class="wm-callout wm-callout-tl">
                    <strong>Prebiotic fibre</strong>
                    <span>Feeds good bacteria</span>
                </div>
                <div class="wm-callout wm-callout-tr">
                    <strong>Light proteins</strong>
                    <span>Easy-to-digest fuel</span>
                </div>
                <div class="wm-plate-center">
                    <img src="images/Vivid%20Grilled%20Chicken%20Quinoa%20Bowl.png" alt="Gut Friendly Plate">
                </div>
                <div class="wm-callout wm-callout-bl">
                    <strong>Soothing fats</strong>
                    <span>Calms gut lining</span>
                </div>
                <div class="wm-callout wm-callout-br">
                    <strong>Probiotic foods</strong>
                    <span>Microbiome diversity</span>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="wm-faq-section">
        <img src="images/Realistic%20Green%20Leaf%20Branch%20Illustration.png" alt="" class="wm-leaf wm-leaf-faq-left" aria-hidden="true">
        <div class="container wm-faq-grid">
            <div class="wm-faq-intro">
                <p class="section-eyebrow">FREQUENTLY ASKED QUESTIONS</p>
                <h2 class="section-title">Have questions?<br><span>We've got you.</span></h2>
                <p class="section-text">Clear answers to common questions about healing bloating, acidity, and gut health.</p>
            </div>

            <div class="wm-faq-list">
                <div class="wm-faq-item">
                    <button type="button" class="wm-faq-question" aria-expanded="false">
                        <span>Will I need to take expensive probiotic supplements?</span>
                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    </button>
                    <div class="wm-faq-answer">
                        <p>Not usually. We focus first on natural, home-based prebiotic and probiotic foods like curd, buttermilk, and cooked veggies.</p>
                    </div>
                </div>
                <div class="wm-faq-item">
                    <button type="button" class="wm-faq-question" aria-expanded="false">
                        <span>How quickly does bloating improve?</span>
                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    </button>
                    <div class="wm-faq-answer">
                        <p>Most clients feel noticeably lighter and less bloated within the first 10–14 days.</p>
                    </div>
                </div>
                <div class="wm-faq-item">
                    <button type="button" class="wm-faq-question" aria-expanded="false">
                        <span>Can I still eat regular home-cooked Indian food?</span>
                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    </button>
                    <div class="wm-faq-answer">
                        <p>Yes! We adjust spice levels, cooking methods, and food combinations so your home meals feel light and soothing.</p>
                    </div>
                </div>
                <div class="wm-faq-item">
                    <button type="button" class="wm-faq-question" aria-expanded="false">
                        <span>Do you offer online consultations?</span>
                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    </button>
                    <div class="wm-faq-answer">
                        <p>Yes, all consultations are available online via video or phone for clients across India and worldwide.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bottom CTA Banner -->
    <section class="cta-banner-section">
        <div class="container">
            <div class="wm-cta-banner">
                <div class="wm-cta-content">
                    <p class="section-eyebrow">YOUR NEXT CHAPTER</p>
                    <h2>Heal your digestion naturally.<br><span>Feel light and energized.</span></h2>
                </div>
                <a href="contact" class="btn-white-pill">
                    <i class="fa-regular fa-calendar-check" aria-hidden="true"></i>
                    <span>Book Your Consultation</span>
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

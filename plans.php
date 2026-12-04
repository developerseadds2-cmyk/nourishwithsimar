<?php include 'includes/header.php'; ?>

<main class="site-main">
    <section class="page-hero">
        <div class="container">
            <p class="section-eyebrow">BY DIETITIAN SIMARPREET</p>
            <h1 class="section-title">Personalised Nutrition <span>Programmes</span></h1>
            <p class="page-hero-lead">
                From clinical nutrition to lifestyle transformation — personalised care for every stage of your health journey.
            </p>
        </div>
    </section>

    <section class="inner-section">
        <div class="container">
            <div class="plans-spotlight-layout">
                <!-- Left: Interactive Programme Selector -->
                <div class="plans-index-list" role="tablist" aria-label="Nutrition Programmes">
                    <button type="button" class="plan-index-btn active" data-num="01" data-title="Weight &amp; Wellness Programme" data-desc="Personalised nutrition for sustainable weight loss, healthy weight gain, fat loss and overall body transformation." data-icon="fa-weight-scale">
                        <span class="plan-idx-num">01</span>
                        <span class="plan-idx-name">Weight &amp; Wellness Programme</span>
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="plan-index-btn" data-num="02" data-title="Diabetes &amp; Metabolic Care" data-desc="Specialised dietary guidance for diabetes management, blood sugar regulation, insulin resistance and metabolic health." data-icon="fa-droplet">
                        <span class="plan-idx-num">02</span>
                        <span class="plan-idx-name">Diabetes &amp; Metabolic Care</span>
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="plan-index-btn" data-num="03" data-title="Heart &amp; Cardiovascular Care" data-desc="Heart-friendly nutrition plans to support cholesterol management, blood pressure control and cardiovascular wellness." data-icon="fa-heart-pulse">
                        <span class="plan-idx-num">03</span>
                        <span class="plan-idx-name">Heart &amp; Cardiovascular Care</span>
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="plan-index-btn" data-num="04" data-title="Renal Nutrition Programme" data-desc="Individualised dietary care for kidney health, renal disorders and specific nutritional requirements associated with kidney conditions." data-icon="fa-notes-medical">
                        <span class="plan-idx-num">04</span>
                        <span class="plan-idx-name">Renal Nutrition Programme</span>
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="plan-index-btn" data-num="05" data-title="Therapeutic Nutrition Programme" data-desc="Condition-specific nutritional support for thyroid disorders, autoimmune diseases, oncology cases and other medical conditions requiring specialised dietary care." data-icon="fa-stethoscope">
                        <span class="plan-idx-num">05</span>
                        <span class="plan-idx-name">Therapeutic Nutrition Programme</span>
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="plan-index-btn" data-num="06" data-title="Women’s Hormonal Wellness Programme" data-desc="Personalised nutrition for PCOS/PCOD, hormonal imbalances, menstrual irregularities, menopause and overall women’s health." data-icon="fa-venus">
                        <span class="plan-idx-num">06</span>
                        <span class="plan-idx-name">Women’s Hormonal Wellness Programme</span>
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="plan-index-btn" data-num="07" data-title="Fertility &amp; Preconception Nutrition" data-desc="Nutritional support for reproductive health, infertility-related concerns, hormonal balance and individuals or couples preparing for conception." data-icon="fa-seedling">
                        <span class="plan-idx-num">07</span>
                        <span class="plan-idx-name">Fertility &amp; Preconception Nutrition</span>
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="plan-index-btn" data-num="08" data-title="Motherhood Nutrition Programme" data-desc="Comprehensive nutritional guidance through pregnancy and post-pregnancy, supporting maternal health, postpartum recovery and breastfeeding nutrition." data-icon="fa-baby">
                        <span class="plan-idx-num">08</span>
                        <span class="plan-idx-name">Motherhood Nutrition Programme</span>
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="plan-index-btn" data-num="09" data-title="Gut &amp; Digestive Wellness Programme" data-desc="Personalised dietary solutions for gut health, bloating, acidity, constipation, IBS and other digestive concerns." data-icon="fa-bacterium">
                        <span class="plan-idx-num">09</span>
                        <span class="plan-idx-name">Gut &amp; Digestive Wellness Programme</span>
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="plan-index-btn" data-num="10" data-title="Skin, Hair &amp; Nutritional Wellness" data-desc="Nutrition-focused support for skin and hair concerns, hair fall, skin health and underlying nutritional deficiencies." data-icon="fa-spa">
                        <span class="plan-idx-num">10</span>
                        <span class="plan-idx-name">Skin, Hair &amp; Nutritional Wellness</span>
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="plan-index-btn" data-num="11" data-title="Bridal Glow &amp; Wellness Plan" data-desc="Personalised pre-wedding nutrition and lifestyle guidance to support healthy weight management, glowing skin and overall wellness before your special day." data-icon="fa-gem">
                        <span class="plan-idx-num">11</span>
                        <span class="plan-idx-name">Bridal Glow &amp; Wellness Plan</span>
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="plan-index-btn" data-num="12" data-title="Immunity &amp; Nutritional Wellness Programme" data-desc="Nutritionally balanced plans focused on supporting immune function, correcting nutritional deficiencies and improving overall health and wellbeing." data-icon="fa-shield-halved">
                        <span class="plan-idx-num">12</span>
                        <span class="plan-idx-name">Immunity &amp; Nutritional Wellness Programme</span>
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>

                <!-- Right: Sticky Programme Spotlight -->
                <div class="plan-spotlight-card">
                    <div class="spotlight-top">
                        <span class="spotlight-num" id="spotlightNum">01</span>
                        <div class="spotlight-icon"><i id="spotlightIcon" class="fa-solid fa-weight-scale" aria-hidden="true"></i></div>
                    </div>
                    <h2 id="spotlightTitle">Weight &amp; Wellness Programme</h2>
                    <p id="spotlightDesc" class="spotlight-desc">Personalised nutrition for sustainable weight loss, healthy weight gain, fat loss and overall body transformation.</p>

                    <div class="spotlight-includes">
                        <h4>Every Programme Includes</h4>
                        <ul>
                            <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> 1-on-1 Clinical &amp; Lifestyle Assessment</li>
                            <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Custom Home-Cooked Meal Plans</li>
                            <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Weekly Progress Check-ins &amp; Adjustments</li>
                            <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Direct WhatsApp Support</li>
                        </ul>
                    </div>

                    <a href="contact?goal=prog-weight" id="spotlightCta" class="btn-white-pill spotlight-cta">
                        <i class="fa-regular fa-calendar-check" aria-hidden="true"></i>
                        <span>Book This Programme</span>
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

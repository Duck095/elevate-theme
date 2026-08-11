<?php
/**
 * Template Name: Home Page
 *
 * @package Elevate_PT
 */

get_header();

$hero_eyebrow     = get_theme_mod('hero_eyebrow', 'PERSONAL TRAINING IN SYDNEY & ONLINE');
$hero_heading      = get_theme_mod('hero_heading', 'Build Strength. Move Better. Feel Confident.');
$hero_description  = get_theme_mod('hero_description', 'Personal training designed around your goals, fitness level and lifestyle. Get a clear plan, professional guidance and the accountability you need to make lasting progress.');
$challenge_intake  = get_theme_mod('challenge_intake', 'To be announced');
?>

<!-- ============================================================
     1. HERO SECTION
     ============================================================ -->
<section class="hero section" id="hero">
    <div class="container">
        <div class="hero__inner">
            <div class="hero__content fade-in">
                <span class="eyebrow"><?php echo esc_html($hero_eyebrow); ?></span>
                <h1 class="hero__title"><?php echo esc_html($hero_heading); ?></h1>
                <p class="hero__description"><?php echo esc_html($hero_description); ?></p>
                <div class="hero__ctas">
                    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--primary">
                        Book a Free Consultation
                        <span class="btn__icon"><?php echo elevate_icon('arrow-right'); ?></span>
                    </a>
                    <a href="<?php echo esc_url(home_url('/programs-pricing/')); ?>" class="btn btn--ghost">
                        View Programs
                    </a>
                </div>
            </div>
            <div class="hero__image-wrapper fade-in fade-in-delay-1">
                <img
                    src="<?php echo esc_url(ELEVATE_URI . '/assets/images/hero-training.jpg'); ?>"
                    alt="Personal trainer coaching a client during a training session"
                    class="hero__image"
                    width="640"
                    height="800"
                    fetchpriority="high"
                >
                <div class="hero__badges">
                    <div class="hero__badge">
                        <span class="hero__badge-icon"></span>
                        1-on-1 Coaching
                    </div>
                    <div class="hero__badge">
                        <span class="hero__badge-icon"></span>
                        Online Programs
                    </div>
                    <div class="hero__badge">
                        <span class="hero__badge-icon"></span>
                        Flexible Scheduling
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     2. TRUST STRIP
     ============================================================ -->
<section class="trust-strip" aria-label="Key benefits">
    <div class="container">
        <div class="trust-strip__grid">
            <div class="trust-strip__item fade-in">
                <div class="trust-strip__icon">
                    <?php echo elevate_icon('clipboard'); ?>
                </div>
                <span class="trust-strip__text">Personalised Training Plans</span>
            </div>
            <div class="trust-strip__item fade-in fade-in-delay-1">
                <div class="trust-strip__icon">
                    <?php echo elevate_icon('users'); ?>
                </div>
                <span class="trust-strip__text">Beginner-Friendly Coaching</span>
            </div>
            <div class="trust-strip__item fade-in fade-in-delay-2">
                <div class="trust-strip__icon">
                    <?php echo elevate_icon('monitor'); ?>
                </div>
                <span class="trust-strip__text">In-Person &amp; Online Options</span>
            </div>
            <div class="trust-strip__item fade-in fade-in-delay-3">
                <div class="trust-strip__icon">
                    <?php echo elevate_icon('bar-chart'); ?>
                </div>
                <span class="trust-strip__text">Clear Progress Tracking</span>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     3. PROBLEM & SOLUTION
     ============================================================ -->
<section class="section" id="problem-solution">
    <div class="container">
        <div class="problem-solution__inner">
            <div class="fade-in">
                <h2>Training Shouldn&rsquo;t Feel Confusing.</h2>
                <ul class="problem-list" style="margin-top: var(--space-2xl);">
                    <li class="problem-list__item">
                        <span class="problem-list__icon"><?php echo elevate_icon('x-circle', 'problem-list__icon'); ?></span>
                        Not sure where to start or which exercises to do.
                    </li>
                    <li class="problem-list__item">
                        <span class="problem-list__icon"><?php echo elevate_icon('x-circle', 'problem-list__icon'); ?></span>
                        Training without a clear plan or structure.
                    </li>
                    <li class="problem-list__item">
                        <span class="problem-list__icon"><?php echo elevate_icon('x-circle', 'problem-list__icon'); ?></span>
                        Lacking motivation and consistency.
                    </li>
                    <li class="problem-list__item">
                        <span class="problem-list__icon"><?php echo elevate_icon('x-circle', 'problem-list__icon'); ?></span>
                        Unsure if movements are being performed correctly.
                    </li>
                    <li class="problem-list__item">
                        <span class="problem-list__icon"><?php echo elevate_icon('x-circle', 'problem-list__icon'); ?></span>
                        Struggling to maintain a routine around a busy schedule.
                    </li>
                </ul>
            </div>
            <div class="fade-in fade-in-delay-1">
                <div class="solution-block">
                    <p class="solution-block__text">
                        Elevate gives you a practical training plan, professional guidance and regular accountability, so every session has a clear purpose.
                    </p>
                    <a href="<?php echo esc_url(home_url('/programs-pricing/')); ?>" class="btn btn--primary">
                        Find the Right Program
                        <span class="btn__icon"><?php echo elevate_icon('arrow-right'); ?></span>
                    </a>
                </div>
                <img
                    src="<?php echo esc_url(ELEVATE_URI . '/assets/images/training-form.jpg'); ?>"
                    alt="Person exercising with proper form and guidance"
                    style="border-radius: var(--radius-lg); margin-top: var(--space-2xl); width: 100%; aspect-ratio: 16/10; object-fit: cover;"
                    loading="lazy"
                    width="600"
                    height="375"
                >
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     4. PROGRAMS OVERVIEW
     ============================================================ -->
<section class="section section--ivory" id="programs">
    <div class="container">
        <div style="text-align: center; margin-bottom: var(--space-3xl);" class="fade-in">
            <h2>Choose Your Training Style.</h2>
            <p class="section__description" style="margin-inline: auto; margin-top: var(--space-lg);">
                Flexible coaching options designed for different fitness levels, schedules and preferred training environments.
            </p>
        </div>

        <div class="programs__grid">
            <!-- Card 1: 1-on-1 -->
            <div class="program-card fade-in">
                <div class="program-card__label">
                    <span class="program-card__label-dot"></span>
                    One-on-One Personal Training
                </div>
                <h3 class="program-card__title">Individual Coaching</h3>
                <p class="program-card__description">
                    Individual coaching, technique guidance and a personalised program built around your goals.
                </p>
                <ul class="program-card__features">
                    <li class="program-card__feature">
                        <?php echo elevate_icon('check', 'program-card__feature-icon'); ?>
                        45&ndash;60 minute sessions
                    </li>
                    <li class="program-card__feature">
                        <?php echo elevate_icon('check', 'program-card__feature-icon'); ?>
                        Personalised training plan
                    </li>
                    <li class="program-card__feature">
                        <?php echo elevate_icon('check', 'program-card__feature-icon'); ?>
                        Technique and progress reviews
                    </li>
                    <li class="program-card__feature">
                        <?php echo elevate_icon('check', 'program-card__feature-icon'); ?>
                        Flexible weekly schedule
                    </li>
                </ul>
                <p class="program-card__price">From A$85 per session</p>
                <a href="<?php echo esc_url(home_url('/programs-pricing/#1on1')); ?>" class="btn btn--secondary">
                    View 1-on-1 Training
                </a>
            </div>

            <!-- Card 2: Online -->
            <div class="program-card fade-in fade-in-delay-1">
                <div class="program-card__label">
                    <span class="program-card__label-dot"></span>
                    Online Coaching
                </div>
                <h3 class="program-card__title">Train Anywhere</h3>
                <p class="program-card__description">
                    Structured training and accountability for clients who prefer to train at home or in their own gym.
                </p>
                <ul class="program-card__features">
                    <li class="program-card__feature">
                        <?php echo elevate_icon('check', 'program-card__feature-icon'); ?>
                        Personalised weekly program
                    </li>
                    <li class="program-card__feature">
                        <?php echo elevate_icon('check', 'program-card__feature-icon'); ?>
                        Exercise demonstration library
                    </li>
                    <li class="program-card__feature">
                        <?php echo elevate_icon('check', 'program-card__feature-icon'); ?>
                        Weekly progress check-in
                    </li>
                    <li class="program-card__feature">
                        <?php echo elevate_icon('check', 'program-card__feature-icon'); ?>
                        Messaging support
                    </li>
                </ul>
                <p class="program-card__price">From A$49 per week</p>
                <a href="<?php echo esc_url(home_url('/programs-pricing/#online')); ?>" class="btn btn--secondary">
                    Explore Online Coaching
                </a>
            </div>

            <!-- Card 3: Group -->
            <div class="program-card fade-in fade-in-delay-2">
                <div class="program-card__label">
                    <span class="program-card__label-dot"></span>
                    Small Group Training
                </div>
                <h3 class="program-card__title">Community Sessions</h3>
                <p class="program-card__description">
                    Coach-led training in a supportive small-group environment.
                </p>
                <ul class="program-card__features">
                    <li class="program-card__feature">
                        <?php echo elevate_icon('check', 'program-card__feature-icon'); ?>
                        Maximum six participants
                    </li>
                    <li class="program-card__feature">
                        <?php echo elevate_icon('check', 'program-card__feature-icon'); ?>
                        Progressive strength sessions
                    </li>
                    <li class="program-card__feature">
                        <?php echo elevate_icon('check', 'program-card__feature-icon'); ?>
                        Friendly community environment
                    </li>
                    <li class="program-card__feature">
                        <?php echo elevate_icon('check', 'program-card__feature-icon'); ?>
                        Suitable for different fitness levels
                    </li>
                </ul>
                <p class="program-card__price">From A$35 per session</p>
                <a href="<?php echo esc_url(home_url('/programs-pricing/#group')); ?>" class="btn btn--secondary">
                    View Group Training
                </a>
            </div>
        </div>

        <p class="programs__disclaimer">Prices shown are sample content for this concept website.</p>
    </div>
</section>

<!-- ============================================================
     5. ABOUT THE TRAINER
     ============================================================ -->
<section class="section" id="about">
    <div class="container">
        <div class="about__inner">
            <div class="about__image-wrapper fade-in">
                <img
                    src="<?php echo esc_url(ELEVATE_URI . '/assets/images/trainer-portrait.jpg'); ?>"
                    alt="Alex, personal trainer - sample image for concept demonstration"
                    class="about__image"
                    loading="lazy"
                    width="500"
                    height="667"
                >
                <span class="about__sample-label">Sample image</span>
            </div>
            <div class="fade-in fade-in-delay-1">
                <span class="eyebrow">Meet Your Coach</span>
                <h2 class="about__title">Coaching Built Around Real Life.</h2>
                <p class="about__text">
                    Hi, I&rsquo;m Alex, the coach behind Elevate Personal Training. My approach focuses on sustainable progress, good movement and realistic routines that fit around work, family and everyday life. Whether you are completely new to training or ready to move beyond a plateau, each program starts with your current ability and builds from there.
                </p>
                <p style="font-size: var(--text-sm); color: var(--color-gray-light); font-style: italic; margin-bottom: var(--space-xl);">
                    Trainer name, image and biography are sample content for this concept project.
                </p>
                <ul class="about__highlights">
                    <li class="about__highlight">
                        <?php echo elevate_icon('check', 'about__highlight-icon'); ?>
                        Supportive and non-intimidating coaching
                    </li>
                    <li class="about__highlight">
                        <?php echo elevate_icon('check', 'about__highlight-icon'); ?>
                        Technique-focused training
                    </li>
                    <li class="about__highlight">
                        <?php echo elevate_icon('check', 'about__highlight-icon'); ?>
                        Plans adapted to individual needs
                    </li>
                    <li class="about__highlight">
                        <?php echo elevate_icon('check', 'about__highlight-icon'); ?>
                        Progress measured beyond the scale
                    </li>
                </ul>
                <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--ghost">
                    Learn About the Coaching Approach
                    <span class="btn__icon"><?php echo elevate_icon('arrow-right'); ?></span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     6. HOW IT WORKS
     ============================================================ -->
<section class="section section--ivory" id="how-it-works">
    <div class="container">
        <div style="text-align: center;" class="fade-in">
            <h2>Your First Step Is Simple.</h2>
        </div>
        <div class="steps__grid">
            <div class="step-card fade-in">
                <span class="step-card__number">01</span>
                <h3 class="step-card__title">Book a Free Consultation</h3>
                <p class="step-card__text">
                    Tell us about your goals, current fitness level, schedule and any challenges you are facing.
                </p>
            </div>
            <div class="step-card fade-in fade-in-delay-1">
                <span class="step-card__number">02</span>
                <h3 class="step-card__title">Get Your Personal Plan</h3>
                <p class="step-card__text">
                    Receive a clear recommendation based on your needs, preferred training style and availability.
                </p>
            </div>
            <div class="step-card fade-in fade-in-delay-2">
                <span class="step-card__number">03</span>
                <h3 class="step-card__title">Start Training</h3>
                <p class="step-card__text">
                    Begin your sessions, track your progress and adjust the program as you become stronger.
                </p>
            </div>
        </div>
        <div style="text-align: center; margin-top: var(--space-3xl);" class="fade-in">
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--primary">
                Book Your Consultation
                <span class="btn__icon"><?php echo elevate_icon('arrow-right'); ?></span>
            </a>
        </div>
    </div>
</section>

<!-- ============================================================
     7. CHALLENGE PREVIEW
     ============================================================ -->
<section class="section section--dark" id="challenge">
    <div class="container">
        <div class="fade-in">
            <span class="challenge__intake">
                <?php echo elevate_icon('calendar', ''); ?>
                Next intake: <?php echo esc_html($challenge_intake); ?>
            </span>
            <h2 style="max-width: 600px;">The 6-Week Stronger You Challenge</h2>
            <p class="section__description" style="margin-top: var(--space-lg);">
                A structured six-week program combining progressive training, weekly accountability and practical lifestyle guidance.
            </p>
        </div>
        <div class="challenge__benefits-grid">
            <div class="challenge__benefit fade-in">
                <?php echo elevate_icon('check', 'challenge__benefit-icon'); ?>
                Three guided workouts per week
            </div>
            <div class="challenge__benefit fade-in fade-in-delay-1">
                <?php echo elevate_icon('check', 'challenge__benefit-icon'); ?>
                Weekly progress check-in
            </div>
            <div class="challenge__benefit fade-in">
                <?php echo elevate_icon('check', 'challenge__benefit-icon'); ?>
                Beginner-friendly exercise options
            </div>
            <div class="challenge__benefit fade-in fade-in-delay-1">
                <?php echo elevate_icon('check', 'challenge__benefit-icon'); ?>
                Nutrition habit guide
            </div>
            <div class="challenge__benefit fade-in">
                <?php echo elevate_icon('check', 'challenge__benefit-icon'); ?>
                Private support group
            </div>
            <div class="challenge__benefit fade-in fade-in-delay-1">
                <?php echo elevate_icon('check', 'challenge__benefit-icon'); ?>
                Start and finish assessments
            </div>
        </div>
        <div class="challenge__ctas fade-in">
            <a href="<?php echo esc_url(home_url('/challenges/')); ?>" class="btn btn--primary">
                View Challenge Details
                <span class="btn__icon"><?php echo elevate_icon('arrow-right'); ?></span>
            </a>
            <a href="<?php echo esc_url(home_url('/challenges/#register')); ?>" class="btn btn--ghost">
                Register Your Interest
            </a>
        </div>
    </div>
</section>

<!-- ============================================================
     8. SOCIAL PROOF / TESTIMONIALS
     ============================================================ -->
<section class="section" id="testimonials">
    <div class="container">
        <div style="text-align: center; margin-bottom: var(--space-3xl);" class="fade-in">
            <h2>What Clients Are Saying.</h2>
        </div>
        <div class="testimonials__grid">
            <div class="testimonial-card fade-in">
                <span class="testimonial-card__sample-label">Sample content</span>
                <p class="testimonial-card__quote">
                    &ldquo;The structured approach made all the difference. I finally feel like I know what I&rsquo;m doing in the gym and every session has a purpose.&rdquo;
                </p>
                <div class="testimonial-card__author">
                    <div class="testimonial-card__avatar" style="background: linear-gradient(135deg, #E4E4E0, #D7FF3F);" aria-hidden="true"></div>
                    <div>
                        <p class="testimonial-card__name">Sarah M.</p>
                        <p class="testimonial-card__program">1-on-1 Training</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card fade-in fade-in-delay-1">
                <span class="testimonial-card__sample-label">Sample content</span>
                <p class="testimonial-card__quote">
                    &ldquo;As someone who had never set foot in a gym, the coaching made starting feel approachable instead of overwhelming.&rdquo;
                </p>
                <div class="testimonial-card__author">
                    <div class="testimonial-card__avatar" style="background: linear-gradient(135deg, #D7FF3F, #E4E4E0);" aria-hidden="true"></div>
                    <div>
                        <p class="testimonial-card__name">James T.</p>
                        <p class="testimonial-card__program">Online Coaching</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card fade-in fade-in-delay-2">
                <span class="testimonial-card__sample-label">Sample content</span>
                <p class="testimonial-card__quote">
                    &ldquo;The online program fits perfectly around my work schedule. Having clear accountability each week keeps me consistent.&rdquo;
                </p>
                <div class="testimonial-card__author">
                    <div class="testimonial-card__avatar" style="background: linear-gradient(135deg, #E4E4E0, #F7F7F2);" aria-hidden="true"></div>
                    <div>
                        <p class="testimonial-card__name">Michelle R.</p>
                        <p class="testimonial-card__program">6-Week Challenge</p>
                    </div>
                </div>
            </div>
        </div>
        <p class="testimonials__disclaimer">
            All testimonial names, images and content shown above are sample content created for this concept project and do not represent real client experiences.
        </p>
    </div>
</section>

<!-- ============================================================
     9. FAQ
     ============================================================ -->
<section class="section section--ivory" id="faq">
    <div class="container">
        <div style="text-align: center; margin-bottom: var(--space-3xl);" class="fade-in">
            <h2>Frequently Asked Questions.</h2>
        </div>
        <div class="faq__list fade-in">
            <div class="faq__item">
                <button class="faq__question" aria-expanded="false">
                    Do I need previous gym experience?
                    <span class="faq__icon"><?php echo elevate_icon('plus', 'faq__icon'); ?></span>
                </button>
                <div class="faq__answer" role="region">
                    <div class="faq__answer-content">
                        No prior gym experience is needed. All programs are designed to start at your current fitness level. Whether you are a complete beginner or returning after a break, the sessions are structured to build confidence and ability progressively.
                    </div>
                </div>
            </div>
            <div class="faq__item">
                <button class="faq__question" aria-expanded="false">
                    How many sessions should I attend each week?
                    <span class="faq__icon"><?php echo elevate_icon('plus', 'faq__icon'); ?></span>
                </button>
                <div class="faq__answer" role="region">
                    <div class="faq__answer-content">
                        This depends on your goals and schedule. Most clients train two to four times per week. During your free consultation, we will discuss what frequency is realistic and effective for you.
                    </div>
                </div>
            </div>
            <div class="faq__item">
                <button class="faq__question" aria-expanded="false">
                    Can I train online?
                    <span class="faq__icon"><?php echo elevate_icon('plus', 'faq__icon'); ?></span>
                </button>
                <div class="faq__answer" role="region">
                    <div class="faq__answer-content">
                        Yes. The online coaching program provides a personalised weekly training plan, exercise demonstrations and regular check-ins. It is suitable for clients who prefer to train at home, at their local gym, or who are located outside Sydney.
                    </div>
                </div>
            </div>
            <div class="faq__item">
                <button class="faq__question" aria-expanded="false">
                    What happens during the free consultation?
                    <span class="faq__icon"><?php echo elevate_icon('plus', 'faq__icon'); ?></span>
                </button>
                <div class="faq__answer" role="region">
                    <div class="faq__answer-content">
                        The consultation is a casual conversation where we discuss your fitness goals, any previous training experience, your schedule and any injuries or health considerations. Based on this, we recommend the most appropriate program. There is no obligation to sign up.
                    </div>
                </div>
            </div>
            <div class="faq__item">
                <button class="faq__question" aria-expanded="false">
                    Can the program be adapted around an injury?
                    <span class="faq__icon"><?php echo elevate_icon('plus', 'faq__icon'); ?></span>
                </button>
                <div class="faq__answer" role="region">
                    <div class="faq__answer-content">
                        Programs can be modified to work around most injuries and physical limitations. Please share relevant medical information during the consultation so the training plan can be adjusted accordingly. We recommend obtaining clearance from your healthcare provider before starting.
                    </div>
                </div>
            </div>
            <div class="faq__item">
                <button class="faq__question" aria-expanded="false">
                    How do challenge registrations work?
                    <span class="faq__icon"><?php echo elevate_icon('plus', 'faq__icon'); ?></span>
                </button>
                <div class="faq__answer" role="region">
                    <div class="faq__answer-content">
                        You can register your interest through the challenge page. When the next intake is confirmed, registered participants will be contacted with full details including dates, pricing and how to secure a place.
                    </div>
                </div>
            </div>
            <div class="faq__item">
                <button class="faq__question" aria-expanded="false">
                    Are the prices shown final?
                    <span class="faq__icon"><?php echo elevate_icon('plus', 'faq__icon'); ?></span>
                </button>
                <div class="faq__answer" role="region">
                    <div class="faq__answer-content">
                        The prices displayed on this website are sample content created for this concept project. Actual pricing would be confirmed during a consultation and may vary based on the selected program, session frequency and any current promotions.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     10. FINAL CTA
     ============================================================ -->
<section class="section section--dark" id="final-cta">
    <div class="container">
        <div class="final-cta fade-in">
            <h2 class="final-cta__title">Ready to Start Training with a Clear Plan?</h2>
            <p class="final-cta__description section__description">
                Book a free, no-obligation consultation and find the program that best fits your goals and lifestyle.
            </p>
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--primary">
                Book a Free Consultation
                <span class="btn__icon"><?php echo elevate_icon('arrow-right'); ?></span>
            </a>
        </div>
    </div>
</section>

<?php get_footer(); ?>

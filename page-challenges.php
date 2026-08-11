<?php
/**
 * Template Name: Challenges
 *
 * @package Elevate_PT
 */

get_header();
$challenge_intake = get_theme_mod('challenge_intake', 'To be announced');
?>

<!-- Page Hero -->
<section class="page-hero section--dark" id="challenges-hero">
    <div class="container">
        <div class="fade-in">
            <span class="eyebrow">Elevate Fitness Challenge</span>
            <h1 class="page-hero__title">Six Weeks to Build Strength, Consistency and Confidence.</h1>
            <p class="page-hero__description section__description" style="color: rgba(255,255,255,0.7);">
                The Stronger You Challenge gives you a structured plan, professional guidance and a supportive environment to help you build sustainable training habits.
            </p>
        </div>
    </div>
</section>

<!-- Quick Stats -->
<section class="section" id="challenge-stats">
    <div class="container">
        <div class="quick-stats fade-in">
            <div class="quick-stat">
                <p class="quick-stat__label">Duration</p>
                <p class="quick-stat__value">6 Weeks</p>
            </div>
            <div class="quick-stat">
                <p class="quick-stat__label">Training</p>
                <p class="quick-stat__value">3x Per Week</p>
            </div>
            <div class="quick-stat">
                <p class="quick-stat__label">Format</p>
                <p class="quick-stat__value">In-Person &amp; Online</p>
            </div>
            <div class="quick-stat">
                <p class="quick-stat__label">Level</p>
                <p class="quick-stat__value">Beginner&ndash;Intermediate</p>
            </div>
            <div class="quick-stat">
                <p class="quick-stat__label">Next Intake</p>
                <p class="quick-stat__value"><?php echo esc_html($challenge_intake); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- What's Included -->
<section class="section section--ivory" id="challenge-included">
    <div class="container">
        <div class="about__inner">
            <div class="fade-in">
                <h2>What&rsquo;s Included.</h2>
                <p style="margin-top: var(--space-lg); margin-bottom: var(--space-2xl);">
                    Everything you need to build a consistent training habit over six structured weeks.
                </p>
                <ul>
                    <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Initial goal-setting consultation</li>
                    <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Six-week progressive workout plan</li>
                    <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Exercise demonstrations</li>
                    <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Weekly progress check-ins</li>
                    <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Nutrition habit guide</li>
                    <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Private participant community</li>
                    <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Final progress review</li>
                </ul>
            </div>
            <div class="fade-in fade-in-delay-1">
                <img
                    src="<?php echo esc_url(ELEVATE_URI . '/assets/images/group-training.jpg'); ?>"
                    alt="Group training session during the 6-week challenge"
                    style="border-radius: var(--radius-xl); width: 100%; aspect-ratio: 4/3; object-fit: cover;"
                    loading="lazy"
                    width="600"
                    height="450"
                >
            </div>
        </div>
    </div>
</section>

<!-- Who It's For -->
<section class="section" id="challenge-who">
    <div class="container">
        <div style="max-width: 700px;" class="fade-in">
            <h2>Who It&rsquo;s For.</h2>
            <p style="margin-top: var(--space-lg); margin-bottom: var(--space-xl);">
                The Stronger You Challenge is designed for people who want to start or restart their fitness journey with guidance and structure. It suits:
            </p>
            <ul style="margin-bottom: var(--space-xl);">
                <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Beginners looking for a structured starting point</li>
                <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> People returning to training after time away</li>
                <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Those who need a clear plan to follow</li>
                <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Anyone who finds it hard to maintain consistency</li>
            </ul>
        </div>
    </div>
</section>

<!-- 6-Week Timeline -->
<section class="section section--ivory" id="challenge-timeline">
    <div class="container">
        <h2 class="fade-in" style="margin-bottom: var(--space-3xl);">How the Six Weeks Work.</h2>
        <div class="timeline fade-in">
            <div class="timeline__item">
                <div class="timeline__dot"></div>
                <p class="timeline__week">Week 1</p>
                <p class="timeline__title">Assessment and Movement Foundations</p>
            </div>
            <div class="timeline__item">
                <div class="timeline__dot"></div>
                <p class="timeline__week">Week 2</p>
                <p class="timeline__title">Building Consistency</p>
            </div>
            <div class="timeline__item">
                <div class="timeline__dot"></div>
                <p class="timeline__week">Week 3</p>
                <p class="timeline__title">Strength Progression</p>
            </div>
            <div class="timeline__item">
                <div class="timeline__dot"></div>
                <p class="timeline__week">Week 4</p>
                <p class="timeline__title">Training Confidence</p>
            </div>
            <div class="timeline__item">
                <div class="timeline__dot"></div>
                <p class="timeline__week">Week 5</p>
                <p class="timeline__title">Increasing Capacity</p>
            </div>
            <div class="timeline__item">
                <div class="timeline__dot"></div>
                <p class="timeline__week">Week 6</p>
                <p class="timeline__title">Progress Review and Next-Step Plan</p>
            </div>
        </div>
    </div>
</section>

<!-- Registration Form -->
<section class="section" id="register">
    <div class="container">
        <div style="max-width: 640px; margin-inline: auto;">
            <div style="text-align: center; margin-bottom: var(--space-3xl);" class="fade-in">
                <h2>Register Your Interest.</h2>
                <p class="section__description" style="margin-inline: auto; margin-top: var(--space-lg);">
                    Complete the form below and we&rsquo;ll contact you when the next intake is confirmed.
                </p>
            </div>

            <form id="challenge-form" class="contact-form fade-in" novalidate>
                <input type="hidden" name="action" value="elevate_contact_form">
                <input type="hidden" name="nonce" value="<?php echo wp_create_nonce('elevate_form_nonce'); ?>">
                <input type="hidden" name="form_type" value="challenge">
                <input type="hidden" name="interested_service" value="6-Week Challenge">

                <!-- Honeypot -->
                <div class="form__honeypot" aria-hidden="true">
                    <label for="ch_website_url">Website</label>
                    <input type="text" id="ch_website_url" name="website_url" tabindex="-1" autocomplete="off">
                </div>

                <div class="form__group">
                    <label for="ch_full_name" class="form__label form__label--required">Full Name</label>
                    <input type="text" id="ch_full_name" name="full_name" class="form__input" required autocomplete="name">
                    <p class="form__error">Please enter your full name.</p>
                </div>

                <div class="form__group">
                    <label for="ch_email" class="form__label form__label--required">Email Address</label>
                    <input type="email" id="ch_email" name="email" class="form__input" required autocomplete="email">
                    <p class="form__error">Please enter a valid email address.</p>
                </div>

                <div class="form__group">
                    <label for="ch_phone" class="form__label">Phone Number</label>
                    <input type="tel" id="ch_phone" name="phone" class="form__input" autocomplete="tel">
                </div>

                <div class="form__group">
                    <label for="ch_fitness_level" class="form__label">Current Fitness Level</label>
                    <select id="ch_fitness_level" name="fitness_goal" class="form__select">
                        <option value="">Select your level</option>
                        <option value="Beginner - new to training">Beginner &mdash; new to training</option>
                        <option value="Some experience - returning after a break">Some experience &mdash; returning after a break</option>
                        <option value="Regular training - looking for structure">Regular training &mdash; looking for structure</option>
                    </select>
                </div>

                <div class="form__group">
                    <label for="ch_goal" class="form__label">Main Fitness Goal</label>
                    <select id="ch_goal" name="fitness_goal" class="form__select">
                        <option value="">Select your goal</option>
                        <option value="Build strength">Build strength</option>
                        <option value="Lose weight">Lose weight</option>
                        <option value="Build healthy habits">Build healthy habits</option>
                        <option value="Improve fitness">Improve general fitness</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="form__group">
                    <label for="ch_format" class="form__label">Preferred Training Format</label>
                    <select id="ch_format" name="contact_method" class="form__select">
                        <option value="">Select format</option>
                        <option value="In-person">In-person</option>
                        <option value="Online">Online</option>
                        <option value="Either">No preference</option>
                    </select>
                </div>

                <div class="form__group">
                    <label for="ch_contact_time" class="form__label">Preferred Contact Time</label>
                    <select id="ch_contact_time" name="contact_time" class="form__select">
                        <option value="">No preference</option>
                        <option value="Morning">Morning (before 12pm)</option>
                        <option value="Afternoon">Afternoon (12pm&ndash;5pm)</option>
                        <option value="Evening">Evening (after 5pm)</option>
                    </select>
                </div>

                <div class="form__group">
                    <label for="ch_message" class="form__label">Message</label>
                    <textarea id="ch_message" name="message" class="form__textarea" rows="3" placeholder="Any questions or additional information?"></textarea>
                </div>

                <div class="form__group">
                    <div class="form__checkbox-group">
                        <input type="checkbox" id="ch_privacy" name="privacy_consent" class="form__checkbox" required>
                        <label for="ch_privacy" class="form__checkbox-label">
                            I agree to the <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>" target="_blank">Privacy Policy</a> and consent to being contacted about the challenge.
                        </label>
                    </div>
                    <p class="form__error">Please accept the privacy policy to continue.</p>
                </div>

                <button type="submit" class="btn btn--primary" style="width: 100%; margin-top: var(--space-md);">
                    Register Interest
                    <span class="btn__icon"><?php echo elevate_icon('arrow-right'); ?></span>
                </button>
            </form>

            <!-- Success State -->
            <div class="form__success" id="challenge-form-success">
                <div class="form__success-icon">
                    <?php echo elevate_icon('check'); ?>
                </div>
                <h3 class="form__success-title">Registration Received</h3>
                <p class="form__success-text">
                    Thanks for your interest in the Stronger You Challenge. We&rsquo;ll be in touch when the next intake is confirmed.
                </p>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn--ghost" style="margin-top: var(--space-xl);">
                    Return to Home
                </a>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>

<?php
/**
 * Template Name: Contact
 *
 * @package Elevate_PT
 */

get_header();

// Map service query param to dropdown value
$service_map = [
    '1on1'           => '1-on-1 Personal Training',
    'online'         => 'Online Coaching',
    'group'          => 'Small Group Training',
    'challenge'      => '6-Week Challenge',
    'recommendation' => 'Not sure — need guidance',
];
$preselected_service = '';
if (isset($_GET['service']) && array_key_exists($_GET['service'], $service_map)) {
    $preselected_service = $service_map[$_GET['service']];
}
?>

<!-- Page Hero -->
<section class="page-hero" id="contact-hero">
    <div class="container">
        <div class="fade-in">
            <h1 class="page-hero__title">Let&rsquo;s Talk About Your Goals.</h1>
            <p class="page-hero__description section__description">
                Complete the form below and we&rsquo;ll get back to you to discuss the most suitable training option.
            </p>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="section" style="padding-top: 0;" id="contact-form-section">
    <div class="container">
        <div class="contact__inner">
            <!-- Form -->
            <div class="fade-in">
                <form id="contact-form" class="contact-form" novalidate>
                    <input type="hidden" name="action" value="elevate_contact_form">
                    <input type="hidden" name="nonce" value="<?php echo wp_create_nonce('elevate_form_nonce'); ?>">
                    <input type="hidden" name="form_type" value="contact">

                    <!-- Honeypot -->
                    <div class="form__honeypot" aria-hidden="true">
                        <label for="website_url">Website</label>
                        <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="form__group">
                        <label for="full_name" class="form__label form__label--required">Full Name</label>
                        <input type="text" id="full_name" name="full_name" class="form__input" required autocomplete="name">
                        <p class="form__error" id="full_name-error">Please enter your full name.</p>
                    </div>

                    <div class="form__group">
                        <label for="email" class="form__label form__label--required">Email Address</label>
                        <input type="email" id="email" name="email" class="form__input" required autocomplete="email">
                        <p class="form__error" id="email-error">Please enter a valid email address.</p>
                    </div>

                    <div class="form__group">
                        <label for="phone" class="form__label">Phone Number</label>
                        <input type="tel" id="phone" name="phone" class="form__input" autocomplete="tel">
                        <p class="form__error" id="phone-error"></p>
                    </div>

                    <div class="form__group">
                        <label for="fitness_goal" class="form__label form__label--required">Fitness Goal</label>
                        <select id="fitness_goal" name="fitness_goal" class="form__select" required>
                            <option value="">Select your main goal</option>
                            <option value="Build strength">Build strength</option>
                            <option value="Lose weight">Lose weight</option>
                            <option value="Improve fitness">Improve general fitness</option>
                            <option value="Build muscle">Build muscle</option>
                            <option value="Improve movement">Improve movement and flexibility</option>
                            <option value="Build healthy habits">Build healthy habits</option>
                            <option value="Other">Other</option>
                        </select>
                        <p class="form__error" id="fitness_goal-error">Please select your fitness goal.</p>
                    </div>

                    <div class="form__group">
                        <label for="interested_service" class="form__label">Interested Service</label>
                        <select id="interested_service" name="interested_service" class="form__select">
                            <option value="">Select a service (optional)</option>
                            <option value="1-on-1 Personal Training" <?php selected($preselected_service, '1-on-1 Personal Training'); ?>>1-on-1 Personal Training</option>
                            <option value="Online Coaching" <?php selected($preselected_service, 'Online Coaching'); ?>>Online Coaching</option>
                            <option value="Small Group Training" <?php selected($preselected_service, 'Small Group Training'); ?>>Small Group Training</option>
                            <option value="6-Week Challenge" <?php selected($preselected_service, '6-Week Challenge'); ?>>6-Week Challenge</option>
                            <option value="Not sure — need guidance" <?php selected($preselected_service, 'Not sure — need guidance'); ?>>Not sure &mdash; need guidance</option>
                        </select>
                    </div>

                    <div class="form__group">
                        <label for="contact_method" class="form__label">Preferred Contact Method</label>
                        <select id="contact_method" name="contact_method" class="form__select">
                            <option value="">No preference</option>
                            <option value="Email">Email</option>
                            <option value="Phone">Phone</option>
                            <option value="SMS">SMS</option>
                        </select>
                    </div>

                    <div class="form__group">
                        <label for="contact_time" class="form__label">Preferred Contact Time</label>
                        <select id="contact_time" name="contact_time" class="form__select">
                            <option value="">No preference</option>
                            <option value="Morning (before 12pm)">Morning (before 12pm)</option>
                            <option value="Afternoon (12pm–5pm)">Afternoon (12pm&ndash;5pm)</option>
                            <option value="Evening (after 5pm)">Evening (after 5pm)</option>
                        </select>
                    </div>

                    <div class="form__group">
                        <label for="message" class="form__label">Message</label>
                        <textarea id="message" name="message" class="form__textarea" rows="4" placeholder="Anything else you'd like us to know?"></textarea>
                    </div>

                    <div class="form__group">
                        <div class="form__checkbox-group">
                            <input type="checkbox" id="privacy_consent" name="privacy_consent" class="form__checkbox" required>
                            <label for="privacy_consent" class="form__checkbox-label">
                                I agree to the <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>" target="_blank">Privacy Policy</a> and consent to being contacted about my enquiry.
                            </label>
                        </div>
                        <p class="form__error" id="privacy_consent-error">Please accept the privacy policy to continue.</p>
                    </div>

                    <button type="submit" class="btn btn--primary" id="submit-btn" style="width: 100%; margin-top: var(--space-md);">
                        Send Enquiry
                        <span class="btn__icon"><?php echo elevate_icon('arrow-right'); ?></span>
                    </button>
                </form>

                <!-- Success State -->
                <div class="form__success" id="form-success">
                    <div class="form__success-icon">
                        <?php echo elevate_icon('check'); ?>
                    </div>
                    <h3 class="form__success-title">Enquiry Received</h3>
                    <p class="form__success-text">
                        Thanks for reaching out. Your enquiry has been received, and we&rsquo;ll be in touch shortly.
                    </p>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn--ghost" style="margin-top: var(--space-xl);">
                        Return to Home
                    </a>
                </div>
            </div>

            <!-- Contact Info Sidebar -->
            <div class="fade-in fade-in-delay-1">
                <div style="position: sticky; top: 120px;">
                    <h3 style="margin-bottom: var(--space-xl);">Contact Information</h3>

                    <div class="contact-info__item">
                        <div class="contact-info__icon"><?php echo elevate_icon('mail'); ?></div>
                        <div>
                            <p class="contact-info__label">Email</p>
                            <p class="contact-info__value"><?php echo esc_html(get_theme_mod('contact_email', 'hello@elevate-pt.com.au')); ?></p>
                            <span class="contact-info__sample">Sample data</span>
                        </div>
                    </div>

                    <div class="contact-info__item">
                        <div class="contact-info__icon"><?php echo elevate_icon('phone'); ?></div>
                        <div>
                            <p class="contact-info__label">Phone</p>
                            <p class="contact-info__value"><?php echo esc_html(get_theme_mod('contact_phone', '+61 4XX XXX XXX')); ?></p>
                            <span class="contact-info__sample">Sample data</span>
                        </div>
                    </div>

                    <div class="contact-info__item">
                        <div class="contact-info__icon"><?php echo elevate_icon('map-pin'); ?></div>
                        <div>
                            <p class="contact-info__label">Service Area</p>
                            <p class="contact-info__value"><?php echo esc_html(get_theme_mod('contact_area', 'Sydney CBD, Inner West & Online')); ?></p>
                            <span class="contact-info__sample">Sample data</span>
                        </div>
                    </div>

                    <div class="contact-info__item">
                        <div class="contact-info__icon"><?php echo elevate_icon('clock'); ?></div>
                        <div>
                            <p class="contact-info__label">Hours</p>
                            <p class="contact-info__value"><?php echo esc_html(get_theme_mod('contact_hours', 'Mon–Fri 6am–7pm, Sat 7am–12pm')); ?></p>
                            <span class="contact-info__sample">Sample data</span>
                        </div>
                    </div>

                    <div class="social-links">
                        <a href="<?php echo esc_url(get_theme_mod('social_instagram', '#')); ?>" class="social-link" aria-label="Instagram" target="_blank" rel="noopener">
                            <?php echo elevate_icon('instagram'); ?>
                        </a>
                        <a href="<?php echo esc_url(get_theme_mod('social_facebook', '#')); ?>" class="social-link" aria-label="Facebook" target="_blank" rel="noopener">
                            <?php echo elevate_icon('facebook'); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>

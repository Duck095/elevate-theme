<?php
/**
 * Template Name: Programs & Pricing
 *
 * @package Elevate_PT
 */

get_header();
?>

<!-- Page Hero -->
<section class="page-hero section--ivory" id="programs-hero">
    <div class="container">
        <div class="fade-in">
            <span class="eyebrow">Training Options</span>
            <h1 class="page-hero__title">Choose the Support That Fits Your Goals.</h1>
            <p class="page-hero__description section__description">
                Explore flexible coaching options designed for different fitness levels, schedules and preferred training environments.
            </p>
        </div>
    </div>
</section>

<!-- 1-on-1 Personal Training -->
<section class="section" id="1on1">
    <div class="container">
        <div class="about__inner">
            <div class="fade-in">
                <img
                    src="<?php echo esc_url(ELEVATE_URI . '/assets/images/1on1-training.jpg'); ?>"
                    alt="One-on-one personal training session"
                    style="border-radius: var(--radius-xl); width: 100%; aspect-ratio: 4/3; object-fit: cover;"
                    loading="lazy"
                    width="600"
                    height="450"
                >
            </div>
            <div class="fade-in fade-in-delay-1">
                <div class="program-card__label">
                    <span class="program-card__label-dot"></span>
                    One-on-One Personal Training
                </div>
                <h2>Individual Coaching Tailored to You.</h2>
                <p style="margin-top: var(--space-lg); margin-bottom: var(--space-xl);">
                    Individual coaching, technique guidance and a personalised program built around your goals. Every session is structured, progressive and focused on helping you improve.
                </p>

                <h4 style="margin-bottom: var(--space-md);">Ideal For</h4>
                <p style="margin-bottom: var(--space-xl);">
                    Clients who want dedicated attention, personalised programming and hands-on coaching to build strength, improve movement quality or work toward specific goals.
                </p>

                <h4 style="margin-bottom: var(--space-md);">What&rsquo;s Included</h4>
                <ul style="margin-bottom: var(--space-xl);">
                    <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> 45&ndash;60 minute sessions</li>
                    <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Personalised training plan</li>
                    <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Technique coaching and corrections</li>
                    <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Regular progress reviews</li>
                    <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Flexible weekly schedule</li>
                    <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Program adjustments as you progress</li>
                </ul>

                <p class="program-card__price" style="border-top: none; padding-top: 0;">From A$85 per session</p>
                <a href="<?php echo esc_url(home_url('/contact/?service=1on1')); ?>" class="btn btn--primary">
                    Book a Consultation
                    <span class="btn__icon"><?php echo elevate_icon('arrow-right'); ?></span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Online Coaching -->
<section class="section section--ivory" id="online">
    <div class="container">
        <div class="about__inner" style="direction: rtl;">
            <div style="direction: ltr;" class="fade-in">
                <img
                    src="<?php echo esc_url(ELEVATE_URI . '/assets/images/online-coaching.jpg'); ?>"
                    alt="Online coaching program displayed on a device"
                    style="border-radius: var(--radius-xl); width: 100%; aspect-ratio: 4/3; object-fit: cover;"
                    loading="lazy"
                    width="600"
                    height="450"
                >
            </div>
            <div style="direction: ltr;" class="fade-in fade-in-delay-1">
                <div class="program-card__label">
                    <span class="program-card__label-dot"></span>
                    Online Coaching
                </div>
                <h2>Structured Training, Anywhere.</h2>
                <p style="margin-top: var(--space-lg); margin-bottom: var(--space-xl);">
                    Structured training and accountability for clients who prefer to train at home or in their own gym. Receive a personalised program and regular support without needing to attend in-person sessions.
                </p>

                <h4 style="margin-bottom: var(--space-md);">Ideal For</h4>
                <p style="margin-bottom: var(--space-xl);">
                    Clients outside Sydney, busy professionals who need scheduling flexibility, or anyone comfortable training independently with professional guidance and accountability.
                </p>

                <h4 style="margin-bottom: var(--space-md);">What&rsquo;s Included</h4>
                <ul style="margin-bottom: var(--space-xl);">
                    <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Personalised weekly program</li>
                    <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Exercise demonstration library</li>
                    <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Weekly progress check-in</li>
                    <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Messaging support</li>
                    <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Program adjustments based on feedback</li>
                </ul>

                <p class="program-card__price" style="border-top: none; padding-top: 0;">From A$49 per week</p>
                <a href="<?php echo esc_url(home_url('/contact/?service=online')); ?>" class="btn btn--primary">
                    Book a Consultation
                    <span class="btn__icon"><?php echo elevate_icon('arrow-right'); ?></span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Small Group Training -->
<section class="section" id="group">
    <div class="container">
        <div class="about__inner">
            <div class="fade-in">
                <img
                    src="<?php echo esc_url(ELEVATE_URI . '/assets/images/group-training.jpg'); ?>"
                    alt="Small group training session"
                    style="border-radius: var(--radius-xl); width: 100%; aspect-ratio: 4/3; object-fit: cover;"
                    loading="lazy"
                    width="600"
                    height="450"
                >
            </div>
            <div class="fade-in fade-in-delay-1">
                <div class="program-card__label">
                    <span class="program-card__label-dot"></span>
                    Small Group Training
                </div>
                <h2>Train Together, Grow Stronger.</h2>
                <p style="margin-top: var(--space-lg); margin-bottom: var(--space-xl);">
                    Coach-led training in a supportive small-group environment. Sessions are structured, progressive and designed to accommodate different fitness levels within the same group.
                </p>

                <h4 style="margin-bottom: var(--space-md);">Ideal For</h4>
                <p style="margin-bottom: var(--space-xl);">
                    Clients who enjoy a social training environment, want the guidance of a coach at an accessible price point, or find motivation through group accountability.
                </p>

                <h4 style="margin-bottom: var(--space-md);">What&rsquo;s Included</h4>
                <ul style="margin-bottom: var(--space-xl);">
                    <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Maximum six participants</li>
                    <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Progressive strength sessions</li>
                    <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Friendly community environment</li>
                    <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Suitable for different fitness levels</li>
                    <li class="program-card__feature"><?php echo elevate_icon('check', 'program-card__feature-icon'); ?> Coach guidance throughout each session</li>
                </ul>

                <p class="program-card__price" style="border-top: none; padding-top: 0;">From A$35 per session</p>
                <a href="<?php echo esc_url(home_url('/contact/?service=group')); ?>" class="btn btn--primary">
                    Book a Consultation
                    <span class="btn__icon"><?php echo elevate_icon('arrow-right'); ?></span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Comparison Table -->
<section class="section section--ivory" id="compare">
    <div class="container">
        <div style="text-align: center; margin-bottom: var(--space-2xl);" class="fade-in">
            <h2>Compare Training Options.</h2>
        </div>
        <div class="comparison-table-wrapper fade-in">
            <table class="comparison-table">
                <thead>
                    <tr>
                        <th>Feature</th>
                        <th>1-on-1 Training</th>
                        <th>Online Coaching</th>
                        <th>Small Group</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Coaching format</strong></td>
                        <td>In-person, individual</td>
                        <td>Remote, individual</td>
                        <td>In-person, group (max 6)</td>
                    </tr>
                    <tr>
                        <td><strong>Personalised training plan</strong></td>
                        <td><span class="check-icon"><?php echo elevate_icon('check'); ?></span></td>
                        <td><span class="check-icon"><?php echo elevate_icon('check'); ?></span></td>
                        <td>Group programming</td>
                    </tr>
                    <tr>
                        <td><strong>Weekly check-in</strong></td>
                        <td>During sessions</td>
                        <td><span class="check-icon"><?php echo elevate_icon('check'); ?></span></td>
                        <td>During sessions</td>
                    </tr>
                    <tr>
                        <td><strong>Nutrition habit guidance</strong></td>
                        <td>Available</td>
                        <td><span class="check-icon"><?php echo elevate_icon('check'); ?></span></td>
                        <td>Challenge only</td>
                    </tr>
                    <tr>
                        <td><strong>Messaging support</strong></td>
                        <td>Available</td>
                        <td><span class="check-icon"><?php echo elevate_icon('check'); ?></span></td>
                        <td>&mdash;</td>
                    </tr>
                    <tr>
                        <td><strong>Training location</strong></td>
                        <td>Sydney CBD / Inner West</td>
                        <td>Anywhere</td>
                        <td>Sydney CBD / Inner West</td>
                    </tr>
                    <tr>
                        <td><strong>Starting price</strong></td>
                        <td>From A$85/session</td>
                        <td>From A$49/week</td>
                        <td>From A$35/session</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p class="programs__disclaimer" style="margin-top: var(--space-xl);">
            All pricing is sample content for this concept project and should be replaced before commercial use.
        </p>
    </div>
</section>

<!-- Not Sure CTA -->
<section class="section" id="recommendation">
    <div class="container">
        <div class="final-cta fade-in">
            <h2 class="final-cta__title">Not Sure Which Program Is Right for You?</h2>
            <p class="final-cta__description section__description">
                Book a free consultation and receive a personal recommendation based on your goals, schedule and preferred training style.
            </p>
            <a href="<?php echo esc_url(home_url('/contact/?service=recommendation')); ?>" class="btn btn--primary">
                Get a Personal Recommendation
                <span class="btn__icon"><?php echo elevate_icon('arrow-right'); ?></span>
            </a>
        </div>
    </div>
</section>

<?php get_footer(); ?>

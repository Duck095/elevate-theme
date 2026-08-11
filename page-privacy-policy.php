<?php
/**
 * Template Name: Privacy Policy
 *
 * @package Elevate_PT
 */

get_header();
?>

<section class="page-hero" id="privacy-hero">
    <div class="container">
        <div class="fade-in">
            <h1 class="page-hero__title">Privacy Policy</h1>
            <p class="page-hero__description section__description">
                How we handle your personal information.
            </p>
        </div>
    </div>
</section>

<section class="section" style="padding-top: 0;" id="privacy-content">
    <div class="container">
        <div class="privacy-content fade-in">
            <p><em>This is a concept website created for portfolio demonstration. The following privacy policy is sample content and should be reviewed and customised before use on a live website.</em></p>

            <h2>1. Information We Collect</h2>
            <p>When you submit an enquiry through our contact form or challenge registration, we collect:</p>
            <ul>
                <li>Your name, email address and phone number</li>
                <li>Your fitness goals and training preferences</li>
                <li>Any additional information you provide in the message field</li>
            </ul>
            <p>We do not collect sensitive health information through these forms. If health or medical information is shared during consultation, it is handled confidentially.</p>

            <h2>2. How We Use Your Information</h2>
            <p>The information you provide is used to:</p>
            <ul>
                <li>Respond to your enquiry or registration of interest</li>
                <li>Recommend suitable training programs</li>
                <li>Schedule consultations and sessions</li>
                <li>Send relevant program updates (only if you have opted in)</li>
            </ul>

            <h2>3. Data Storage and Security</h2>
            <p>Enquiry data is stored securely within our website administration system. We implement reasonable technical and organisational measures to protect your personal information from unauthorised access, loss or misuse.</p>

            <h2>4. Third-Party Sharing</h2>
            <p>We do not sell, rent or share your personal information with third parties for marketing purposes. Your data may be processed by third-party services we use to operate this website (such as hosting providers and email services), and these providers are required to handle your data securely.</p>

            <h2>5. Cookies</h2>
            <p>This website may use essential cookies to ensure proper functionality. We do not use tracking cookies or third-party advertising cookies unless explicitly stated.</p>

            <h2>6. Your Rights</h2>
            <p>You have the right to:</p>
            <ul>
                <li>Request access to the personal data we hold about you</li>
                <li>Request correction of inaccurate data</li>
                <li>Request deletion of your data</li>
                <li>Withdraw consent for contact at any time</li>
            </ul>
            <p>To exercise these rights, contact us at <strong><?php echo esc_html(get_theme_mod('contact_email', 'hello@elevate-pt.com.au')); ?></strong> (sample email).</p>

            <h2>7. Changes to This Policy</h2>
            <p>This policy may be updated from time to time. The latest version will always be available on this page.</p>

            <h2>8. Contact</h2>
            <p>For questions about this privacy policy or how we handle your data, please use the <a href="<?php echo esc_url(home_url('/contact/')); ?>">contact form</a> or email us at the address above.</p>

            <p style="margin-top: var(--space-3xl); padding-top: var(--space-xl); border-top: 1px solid var(--color-border); font-style: italic; color: var(--color-gray-light);">
                Last updated: <?php echo date('F Y'); ?><br>
                This is sample content for a concept project and does not constitute legal advice.
            </p>
        </div>
    </div>
</section>

<?php get_footer(); ?>

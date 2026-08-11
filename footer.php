</main>

<!-- Footer -->
<footer class="site-footer" role="contentinfo">
    <div class="container">
        <div class="footer__inner">
            <!-- Brand -->
            <div>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="footer__logo">ELEVATE <span>PT</span></a>
                <p class="footer__brand-description">
                    Personal training designed around your goals, fitness level and lifestyle. Based in Sydney with online coaching available Australia-wide.
                </p>
                <div class="footer__social" style="margin-top: 1.5rem;">
                    <a href="<?php echo esc_url(get_theme_mod('social_instagram', '#')); ?>" class="footer__social-link" aria-label="Instagram" target="_blank" rel="noopener">
                        <?php echo elevate_icon('instagram'); ?>
                    </a>
                    <a href="<?php echo esc_url(get_theme_mod('social_facebook', '#')); ?>" class="footer__social-link" aria-label="Facebook" target="_blank" rel="noopener">
                        <?php echo elevate_icon('facebook'); ?>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="footer__heading">Programs</h4>
                <a href="<?php echo esc_url(home_url('/programs-pricing/#1on1')); ?>" class="footer__link">1-on-1 Training</a>
                <a href="<?php echo esc_url(home_url('/programs-pricing/#online')); ?>" class="footer__link">Online Coaching</a>
                <a href="<?php echo esc_url(home_url('/programs-pricing/#group')); ?>" class="footer__link">Small Group Training</a>
                <a href="<?php echo esc_url(home_url('/challenges/')); ?>" class="footer__link">6-Week Challenge</a>
            </div>

            <!-- Company -->
            <div>
                <h4 class="footer__heading">Company</h4>
                <a href="<?php echo esc_url(home_url('/#about')); ?>" class="footer__link">About</a>
                <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="footer__link">Contact</a>
                <a href="<?php echo esc_url(home_url('/challenges/')); ?>" class="footer__link">Challenges</a>
            </div>

            <!-- Legal -->
            <div>
                <h4 class="footer__heading">Legal</h4>
                <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>" class="footer__link">Privacy Policy</a>
            </div>
        </div>

        <div class="footer__bottom">
            <div>
                <p class="footer__copyright">&copy; <?php echo date('Y'); ?> Elevate Personal Training. All rights reserved.</p>
                <p class="footer__disclaimer">
                    Concept website created for portfolio demonstration. All names, testimonials, pricing, images and business details are fictional or sample content.
                </p>
            </div>
            <div class="footer__social">
                <a href="<?php echo esc_url(get_theme_mod('social_instagram', '#')); ?>" class="footer__social-link" aria-label="Instagram" target="_blank" rel="noopener">
                    <?php echo elevate_icon('instagram'); ?>
                </a>
                <a href="<?php echo esc_url(get_theme_mod('social_facebook', '#')); ?>" class="footer__social-link" aria-label="Facebook" target="_blank" rel="noopener">
                    <?php echo elevate_icon('facebook'); ?>
                </a>
            </div>
        </div>
    </div>
</footer>

<!-- Mobile CTA Bar -->
<div class="mobile-cta-bar">
    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--primary">Book a Free Consultation</a>
</div>

<?php wp_footer(); ?>
</body>
</html>

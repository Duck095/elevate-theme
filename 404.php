<?php
/**
 * 404 Page Template
 *
 * @package Elevate_PT
 */

get_header();
?>

<section class="page-hero" style="min-height: 60vh; display: flex; align-items: center;">
    <div class="container" style="text-align: center;">
        <div class="fade-in">
            <p class="eyebrow">404</p>
            <h1 class="page-hero__title" style="font-size: var(--text-5xl);">Page Not Found</h1>
            <p class="page-hero__description section__description" style="margin-bottom: var(--space-2xl);">
                The page you&rsquo;re looking for doesn&rsquo;t exist or has been moved.
            </p>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn--primary">
                Return to Home
                <span class="btn__icon"><?php echo elevate_icon('arrow-right'); ?></span>
            </a>
        </div>
    </div>
</section>

<?php get_footer(); ?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#111111">
    <link rel="icon" type="image/svg+xml" href="<?php echo esc_url(ELEVATE_URI . '/assets/images/favicon.svg'); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-to-content" href="#main-content">Skip to content</a>

<!-- Header -->
<header class="site-header" id="site-header" role="banner">
    <div class="container">
        <div class="header__inner">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="header__logo" aria-label="Elevate PT Home">
                ELEVATE <span>PT</span>
            </a>

            <nav class="header__nav" role="navigation" aria-label="Primary Navigation">
                <ul class="header__nav-list">
                    <li><a href="<?php echo esc_url(home_url('/')); ?>" class="header__nav-link<?php if (is_front_page()) echo ' active'; ?>">Home</a></li>
                    <li><a href="<?php echo esc_url(home_url('/programs-pricing/')); ?>" class="header__nav-link<?php if (is_page('programs-pricing')) echo ' active'; ?>">Programs</a></li>
                    <li><a href="<?php echo esc_url(home_url('/challenges/')); ?>" class="header__nav-link<?php if (is_page('challenges')) echo ' active'; ?>">Challenge</a></li>
                    <li><a href="<?php echo esc_url(home_url('/#about')); ?>" class="header__nav-link">About</a></li>
                    <li><a href="<?php echo esc_url(home_url('/contact/')); ?>" class="header__nav-link<?php if (is_page('contact')) echo ' active'; ?>">Contact</a></li>
                </ul>
            </nav>

            <div class="header__actions">
                <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--primary header__cta">
                    Book a Free Consultation
                </a>
                <button class="header__hamburger" id="menu-toggle" aria-label="Toggle menu" aria-expanded="false" aria-controls="mobile-menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </div>
</header>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobile-menu" role="dialog" aria-label="Mobile Navigation">
    <nav>
        <ul class="mobile-menu__list">
            <li><a href="<?php echo esc_url(home_url('/')); ?>" class="mobile-menu__link">Home</a></li>
            <li><a href="<?php echo esc_url(home_url('/programs-pricing/')); ?>" class="mobile-menu__link">Programs</a></li>
            <li><a href="<?php echo esc_url(home_url('/challenges/')); ?>" class="mobile-menu__link">Challenge</a></li>
            <li><a href="<?php echo esc_url(home_url('/#about')); ?>" class="mobile-menu__link">About</a></li>
            <li><a href="<?php echo esc_url(home_url('/contact/')); ?>" class="mobile-menu__link">Contact</a></li>
        </ul>
        <div class="mobile-menu__cta">
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--primary">Book a Free Consultation</a>
        </div>
    </nav>
</div>

<main id="main-content">

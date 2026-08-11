<?php
/**
 * Elevate PT - SEO Functions
 *
 * @package Elevate_PT
 */

if (!defined('ABSPATH')) exit;

/**
 * Add SEO meta tags to head
 */
function elevate_seo_meta() {
    $site_name = get_bloginfo('name');

    // Page-specific meta
    if (is_front_page()) {
        $title = 'Personal Trainer in Sydney | Elevate Personal Training';
        $description = 'Personal training in Sydney and online, with personalised programs, flexible coaching and clear support. Book a free consultation today.';
    } elseif (is_page('programs-pricing')) {
        $title = 'Programs & Pricing | Elevate Personal Training';
        $description = 'Explore 1-on-1 personal training, online coaching and small group training options. Flexible programs designed around your goals and schedule.';
    } elseif (is_page('challenges')) {
        $title = 'The 6-Week Stronger You Challenge | Elevate Personal Training';
        $description = 'Build strength, consistency and confidence with a structured 6-week training program. Beginner-friendly with professional guidance.';
    } elseif (is_page('contact')) {
        $title = 'Contact | Elevate Personal Training';
        $description = 'Book a free consultation to discuss your fitness goals. Get a personal recommendation for the right training program.';
    } elseif (is_page('privacy-policy')) {
        $title = 'Privacy Policy | Elevate Personal Training';
        $description = 'Learn how Elevate Personal Training handles your personal information and data.';
    } else {
        $title = wp_title('|', false, 'right') . $site_name;
        $description = get_bloginfo('description');
    }

    // Meta description
    echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";

    // Open Graph
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
    echo '<meta property="og:url" content="' . esc_url(get_permalink()) . '">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr($site_name) . '">' . "\n";
    echo '<meta property="og:image" content="' . esc_url(ELEVATE_URI . '/assets/images/hero-training.jpg') . '">' . "\n";
    echo '<meta property="og:image:width" content="1200">' . "\n";
    echo '<meta property="og:image:height" content="630">' . "\n";

    // Twitter Card
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($description) . '">' . "\n";
}
add_action('wp_head', 'elevate_seo_meta', 1);

/**
 * Custom title tag
 */
function elevate_document_title_parts($title) {
    if (is_front_page()) {
        $title['title'] = 'Personal Trainer in Sydney | Elevate Personal Training';
    }
    return $title;
}
add_filter('document_title_parts', 'elevate_document_title_parts');

/**
 * Add LocalBusiness Schema (JSON-LD)
 */
function elevate_schema_markup() {
    if (!is_front_page()) return;

    $schema = [
        '@context'    => 'https://schema.org',
        '@type'       => 'LocalBusiness',
        'name'        => 'Elevate Personal Training',
        'description' => 'Personal training in Sydney and online, with personalised programs, flexible coaching and clear support.',
        'url'         => home_url('/'),
        'telephone'   => get_theme_mod('contact_phone', '+61 4XX XXX XXX'),
        'email'       => get_theme_mod('contact_email', 'hello@elevate-pt.com.au'),
        'address'     => [
            '@type'           => 'PostalAddress',
            'addressLocality' => 'Sydney',
            'addressRegion'   => 'NSW',
            'addressCountry'  => 'AU',
        ],
        'areaServed'  => [
            '@type' => 'City',
            'name'  => 'Sydney',
        ],
        'openingHours' => 'Mo-Fr 06:00-19:00, Sa 07:00-12:00',
        'priceRange'   => 'A$35-A$85',
        'image'        => ELEVATE_URI . '/assets/images/hero-training.jpg',
        'sameAs'       => [
            get_theme_mod('social_instagram', '#'),
            get_theme_mod('social_facebook', '#'),
        ],
    ];

    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>' . "\n";
}
add_action('wp_head', 'elevate_schema_markup');

/**
 * Add concept project disclaimer in meta
 */
function elevate_concept_meta() {
    echo '<meta name="robots" content="noindex, nofollow">' . "\n";
    echo '<!-- Concept website for portfolio demonstration. All content is sample data. -->' . "\n";
}
add_action('wp_head', 'elevate_concept_meta', 0);

<?php
/**
 * Elevate Personal Training Theme Functions
 *
 * @package Elevate_PT
 * @version 1.0.0
 */

if (!defined('ABSPATH')) exit;

define('ELEVATE_VERSION', '1.0.0');
define('ELEVATE_DIR', get_template_directory());
define('ELEVATE_URI', get_template_directory_uri());

// Auto-setup: creates pages, nav menu, and configures site on theme activation
require_once ELEVATE_DIR . '/inc/setup.php';

// SEO: meta tags, Open Graph, JSON-LD schema
require_once ELEVATE_DIR . '/inc/seo.php';

/**
 * Theme Setup
 */
function elevate_setup() {
    // Add title tag support
    add_theme_support('title-tag');

    // Post thumbnails
    add_theme_support('post-thumbnails');

    // Custom logo
    add_theme_support('custom-logo', [
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ]);

    // HTML5 support
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);

    // Register navigation menus
    register_nav_menus([
        'primary'   => __('Primary Navigation', 'elevate-pt'),
        'footer'    => __('Footer Navigation', 'elevate-pt'),
    ]);

    // Image sizes
    add_image_size('hero-image', 800, 1000, true);
    add_image_size('trainer-portrait', 600, 800, true);
    add_image_size('card-image', 400, 300, true);
}
add_action('after_setup_theme', 'elevate_setup');

/**
 * Enqueue Styles & Scripts
 */
function elevate_enqueue_assets() {
    // Google Fonts - Manrope + Inter
    wp_enqueue_style(
        'elevate-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Manrope:wght@500;600;700;800&display=swap',
        [],
        null
    );

    // Main stylesheet
    wp_enqueue_style(
        'elevate-style',
        get_stylesheet_uri(),
        ['elevate-fonts'],
        ELEVATE_VERSION
    );

    // Main script
    wp_enqueue_script(
        'elevate-main',
        ELEVATE_URI . '/assets/js/main.js',
        [],
        ELEVATE_VERSION,
        true
    );

    // Form script (only on contact and challenge pages)
    if (is_page_template('page-contact.php') || is_page_template('page-challenges.php')) {
        wp_enqueue_script(
            'elevate-form',
            ELEVATE_URI . '/assets/js/form.js',
            [],
            ELEVATE_VERSION,
            true
        );

        wp_localize_script('elevate-form', 'elevateAjax', [
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('elevate_form_nonce'),
        ]);
    }
}
add_action('wp_enqueue_scripts', 'elevate_enqueue_assets');

/**
 * Register Custom Post Type: Enquiries
 */
function elevate_register_enquiry_cpt() {
    register_post_type('enquiry', [
        'labels' => [
            'name'               => __('Enquiries', 'elevate-pt'),
            'singular_name'      => __('Enquiry', 'elevate-pt'),
            'menu_name'          => __('Enquiries', 'elevate-pt'),
            'all_items'          => __('All Enquiries', 'elevate-pt'),
            'view_item'          => __('View Enquiry', 'elevate-pt'),
            'search_items'       => __('Search Enquiries', 'elevate-pt'),
            'not_found'          => __('No enquiries found', 'elevate-pt'),
        ],
        'public'             => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'menu_icon'          => 'dashicons-email-alt',
        'supports'           => ['title'],
        'capability_type'    => 'post',
        'has_archive'        => false,
        'exclude_from_search'=> true,
    ]);
}
add_action('init', 'elevate_register_enquiry_cpt');

/**
 * Handle Contact Form AJAX Submission
 */
function elevate_handle_contact_form() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'] ?? '', 'elevate_form_nonce')) {
        wp_send_json_error(['message' => 'Security check failed.']);
    }

    // Honeypot check
    if (!empty($_POST['website_url'])) {
        wp_send_json_error(['message' => 'Spam detected.']);
    }

    // Sanitize fields
    $name    = sanitize_text_field($_POST['full_name'] ?? '');
    $email   = sanitize_email($_POST['email'] ?? '');
    $phone   = sanitize_text_field($_POST['phone'] ?? '');
    $goal    = sanitize_text_field($_POST['fitness_goal'] ?? '');
    $service = sanitize_text_field($_POST['interested_service'] ?? '');
    $contact_method = sanitize_text_field($_POST['contact_method'] ?? '');
    $contact_time   = sanitize_text_field($_POST['contact_time'] ?? '');
    $message = sanitize_textarea_field($_POST['message'] ?? '');
    $form_type = sanitize_text_field($_POST['form_type'] ?? 'contact');

    // Validate required fields
    $errors = [];
    if (empty($name)) $errors['full_name'] = 'Full name is required.';
    if (empty($email) || !is_email($email)) $errors['email'] = 'A valid email address is required.';
    if (empty($goal)) $errors['fitness_goal'] = 'Please tell us about your fitness goal.';

    if (!empty($errors)) {
        wp_send_json_error(['errors' => $errors]);
    }

    // Create enquiry post
    $enquiry_id = wp_insert_post([
        'post_type'   => 'enquiry',
        'post_title'  => sprintf('%s - %s', $name, $form_type === 'challenge' ? 'Challenge Interest' : 'Consultation'),
        'post_status' => 'publish',
    ]);

    if ($enquiry_id) {
        update_post_meta($enquiry_id, '_enquiry_name', $name);
        update_post_meta($enquiry_id, '_enquiry_email', $email);
        update_post_meta($enquiry_id, '_enquiry_phone', $phone);
        update_post_meta($enquiry_id, '_enquiry_goal', $goal);
        update_post_meta($enquiry_id, '_enquiry_service', $service);
        update_post_meta($enquiry_id, '_enquiry_contact_method', $contact_method);
        update_post_meta($enquiry_id, '_enquiry_contact_time', $contact_time);
        update_post_meta($enquiry_id, '_enquiry_message', $message);
        update_post_meta($enquiry_id, '_enquiry_form_type', $form_type);
        update_post_meta($enquiry_id, '_enquiry_date', current_time('mysql'));

        // Send admin notification email
        $admin_email = get_option('admin_email');
        $subject = sprintf('[Elevate PT] New %s from %s',
            $form_type === 'challenge' ? 'Challenge Registration' : 'Consultation Request',
            $name
        );
        $body = sprintf(
            "New enquiry received:\n\nName: %s\nEmail: %s\nPhone: %s\nGoal: %s\nService: %s\nPreferred Contact: %s\nPreferred Time: %s\nMessage: %s\n\nView in admin: %s",
            $name, $email, $phone, $goal, $service, $contact_method, $contact_time, $message,
            admin_url('post.php?post=' . $enquiry_id . '&action=edit')
        );
        wp_mail($admin_email, $subject, $body);

        // Send confirmation to user
        $user_subject = 'Thanks for reaching out - Elevate Personal Training';
        $user_body = sprintf(
            "Hi %s,\n\nThanks for reaching out. Your enquiry has been received, and we'll be in touch shortly.\n\nBest regards,\nElevate Personal Training\n\n(This is a concept website for portfolio demonstration. All details are fictional.)",
            $name
        );
        wp_mail($email, $user_subject, $user_body);
    }

    wp_send_json_success([
        'message' => 'Thanks for reaching out. Your enquiry has been received, and we\'ll be in touch shortly.',
    ]);
}
add_action('wp_ajax_elevate_contact_form', 'elevate_handle_contact_form');
add_action('wp_ajax_nopriv_elevate_contact_form', 'elevate_handle_contact_form');

/**
 * Enquiry Admin Columns
 */
function elevate_enquiry_columns($columns) {
    return [
        'cb'       => '<input type="checkbox" />',
        'title'    => __('Enquiry', 'elevate-pt'),
        'email'    => __('Email', 'elevate-pt'),
        'service'  => __('Service', 'elevate-pt'),
        'type'     => __('Type', 'elevate-pt'),
        'date'     => __('Date', 'elevate-pt'),
    ];
}
add_filter('manage_enquiry_posts_columns', 'elevate_enquiry_columns');

function elevate_enquiry_column_data($column, $post_id) {
    switch ($column) {
        case 'email':
            echo esc_html(get_post_meta($post_id, '_enquiry_email', true));
            break;
        case 'service':
            echo esc_html(get_post_meta($post_id, '_enquiry_service', true) ?: '—');
            break;
        case 'type':
            $type = get_post_meta($post_id, '_enquiry_form_type', true);
            echo $type === 'challenge' ? 'Challenge' : 'Consultation';
            break;
    }
}
add_action('manage_enquiry_posts_custom_column', 'elevate_enquiry_column_data', 10, 2);

/**
 * Enquiry Detail Meta Box
 */
function elevate_enquiry_meta_box() {
    add_meta_box(
        'enquiry_details',
        __('Enquiry Details', 'elevate-pt'),
        'elevate_enquiry_meta_box_callback',
        'enquiry',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'elevate_enquiry_meta_box');

function elevate_enquiry_meta_box_callback($post) {
    $fields = [
        '_enquiry_name'           => 'Name',
        '_enquiry_email'          => 'Email',
        '_enquiry_phone'          => 'Phone',
        '_enquiry_goal'           => 'Fitness Goal',
        '_enquiry_service'        => 'Interested Service',
        '_enquiry_contact_method' => 'Preferred Contact',
        '_enquiry_contact_time'   => 'Preferred Time',
        '_enquiry_message'        => 'Message',
        '_enquiry_form_type'      => 'Form Type',
        '_enquiry_date'           => 'Submitted',
    ];

    echo '<table class="form-table">';
    foreach ($fields as $key => $label) {
        $value = get_post_meta($post->ID, $key, true);
        echo '<tr>';
        echo '<th>' . esc_html($label) . '</th>';
        echo '<td>' . esc_html($value ?: '—') . '</td>';
        echo '</tr>';
    }
    echo '</table>';
}

/**
 * Export Enquiries to CSV
 */
function elevate_export_enquiries() {
    if (!current_user_can('manage_options')) return;
    if (!isset($_GET['elevate_export']) || $_GET['elevate_export'] !== 'csv') return;

    $enquiries = get_posts([
        'post_type'      => 'enquiry',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
    ]);

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename=elevate-enquiries-' . date('Y-m-d') . '.csv');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['Name', 'Email', 'Phone', 'Goal', 'Service', 'Contact Method', 'Contact Time', 'Message', 'Type', 'Date']);

    foreach ($enquiries as $enquiry) {
        fputcsv($output, [
            get_post_meta($enquiry->ID, '_enquiry_name', true),
            get_post_meta($enquiry->ID, '_enquiry_email', true),
            get_post_meta($enquiry->ID, '_enquiry_phone', true),
            get_post_meta($enquiry->ID, '_enquiry_goal', true),
            get_post_meta($enquiry->ID, '_enquiry_service', true),
            get_post_meta($enquiry->ID, '_enquiry_contact_method', true),
            get_post_meta($enquiry->ID, '_enquiry_contact_time', true),
            get_post_meta($enquiry->ID, '_enquiry_message', true),
            get_post_meta($enquiry->ID, '_enquiry_form_type', true),
            get_post_meta($enquiry->ID, '_enquiry_date', true),
        ]);
    }

    fclose($output);
    exit;
}
add_action('admin_init', 'elevate_export_enquiries');

/**
 * Add export button to admin
 */
function elevate_admin_export_button() {
    $screen = get_current_screen();
    if ($screen->post_type !== 'enquiry') return;

    $url = admin_url('edit.php?post_type=enquiry&elevate_export=csv');
    echo '<script>
        jQuery(function($) {
            $(".wrap h1").after(\'<a href="' . esc_url($url) . '" class="page-title-action">Export CSV</a>\');
        });
    </script>';
}
add_action('admin_footer', 'elevate_admin_export_button');

/**
 * Theme Customizer Settings
 */
function elevate_customizer($wp_customize) {
    // Hero Section
    $wp_customize->add_section('elevate_hero', [
        'title'    => __('Hero Section', 'elevate-pt'),
        'priority' => 30,
    ]);

    $wp_customize->add_setting('hero_eyebrow', ['default' => 'PERSONAL TRAINING IN SYDNEY & ONLINE', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('hero_eyebrow', ['label' => 'Eyebrow Text', 'section' => 'elevate_hero', 'type' => 'text']);

    $wp_customize->add_setting('hero_heading', ['default' => 'Build Strength. Move Better. Feel Confident.', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('hero_heading', ['label' => 'Heading', 'section' => 'elevate_hero', 'type' => 'text']);

    $wp_customize->add_setting('hero_description', ['default' => 'Personal training designed around your goals, fitness level and lifestyle. Get a clear plan, professional guidance and the accountability you need to make lasting progress.', 'sanitize_callback' => 'sanitize_textarea_field']);
    $wp_customize->add_control('hero_description', ['label' => 'Description', 'section' => 'elevate_hero', 'type' => 'textarea']);

    // Contact Info
    $wp_customize->add_section('elevate_contact_info', [
        'title'    => __('Contact Information', 'elevate-pt'),
        'priority' => 35,
    ]);

    $wp_customize->add_setting('contact_email', ['default' => 'hello@elevate-pt.com.au', 'sanitize_callback' => 'sanitize_email']);
    $wp_customize->add_control('contact_email', ['label' => 'Email', 'section' => 'elevate_contact_info', 'type' => 'email']);

    $wp_customize->add_setting('contact_phone', ['default' => '+61 4XX XXX XXX', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('contact_phone', ['label' => 'Phone', 'section' => 'elevate_contact_info', 'type' => 'text']);

    $wp_customize->add_setting('contact_area', ['default' => 'Sydney CBD, Inner West & Online', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('contact_area', ['label' => 'Service Area', 'section' => 'elevate_contact_info', 'type' => 'text']);

    $wp_customize->add_setting('contact_hours', ['default' => 'Mon–Fri 6am–7pm, Sat 7am–12pm', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('contact_hours', ['label' => 'Business Hours', 'section' => 'elevate_contact_info', 'type' => 'text']);

    // Social Links
    $wp_customize->add_setting('social_instagram', ['default' => '#', 'sanitize_callback' => 'esc_url_raw']);
    $wp_customize->add_control('social_instagram', ['label' => 'Instagram URL', 'section' => 'elevate_contact_info', 'type' => 'url']);

    $wp_customize->add_setting('social_facebook', ['default' => '#', 'sanitize_callback' => 'esc_url_raw']);
    $wp_customize->add_control('social_facebook', ['label' => 'Facebook URL', 'section' => 'elevate_contact_info', 'type' => 'url']);

    // Challenge Section
    $wp_customize->add_section('elevate_challenge', [
        'title'    => __('Challenge Settings', 'elevate-pt'),
        'priority' => 40,
    ]);

    $wp_customize->add_setting('challenge_intake', ['default' => 'To be announced', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('challenge_intake', ['label' => 'Next Intake Date', 'section' => 'elevate_challenge', 'type' => 'text']);
}
add_action('customize_register', 'elevate_customizer');

/**
 * Helper: Get SVG icon
 */
function elevate_icon($name, $class = '') {
    $icons = [
        'check' => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>',
        'plus' => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>',
        'arrow-right' => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>',
        'x-circle' => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>',
        'clipboard' => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/></svg>',
        'users' => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
        'monitor' => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>',
        'bar-chart' => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>',
        'calendar' => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
        'mail' => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
        'phone' => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
        'map-pin' => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
        'clock' => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
        'instagram' => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>',
        'facebook' => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>',
    ];
    return $icons[$name] ?? '';
}

/**
 * Disable WordPress admin bar on frontend for non-admins
 */
if (!current_user_can('manage_options')) {
    add_filter('show_admin_bar', '__return_false');
}

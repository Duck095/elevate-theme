<?php
/**
 * Elevate PT - Auto Setup
 * Creates required pages on theme activation
 *
 * @package Elevate_PT
 */

if (!defined('ABSPATH')) exit;

/**
 * Create default pages on theme activation
 */
function elevate_activate_theme() {
    // Pages to create: slug => [title, template]
    $pages = [
        'home' => [
            'title'    => 'Home',
            'template' => 'front-page.php',
            'content'  => '',
        ],
        'programs-pricing' => [
            'title'    => 'Programs & Pricing',
            'template' => 'page-programs-pricing.php',
            'content'  => '',
        ],
        'challenges' => [
            'title'    => 'Challenges',
            'template' => 'page-challenges.php',
            'content'  => '',
        ],
        'contact' => [
            'title'    => 'Contact',
            'template' => 'page-contact.php',
            'content'  => '',
        ],
        'privacy-policy' => [
            'title'    => 'Privacy Policy',
            'template' => 'page-privacy-policy.php',
            'content'  => '',
        ],
    ];

    $home_page_id = 0;

    foreach ($pages as $slug => $page_data) {
        // Check if page already exists
        $existing = get_page_by_path($slug);
        if ($existing) {
            // Update template if needed
            update_post_meta($existing->ID, '_wp_page_template', $page_data['template']);
            if ($slug === 'home') $home_page_id = $existing->ID;
            continue;
        }

        $page_id = wp_insert_post([
            'post_title'   => $page_data['title'],
            'post_name'    => $slug,
            'post_content' => $page_data['content'],
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_author'  => 1,
        ]);

        if ($page_id && !is_wp_error($page_id)) {
            update_post_meta($page_id, '_wp_page_template', $page_data['template']);
            if ($slug === 'home') $home_page_id = $page_id;
        }
    }

    // Set static front page
    if ($home_page_id) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $home_page_id);
    }

    // Set permalink structure
    update_option('permalink_structure', '/%postname%/');
    flush_rewrite_rules();

    // Set site options
    update_option('blogname', 'Elevate Personal Training');
    update_option('blogdescription', 'Personal Trainer in Sydney | Build Strength. Move Better. Feel Confident.');

    // Create navigation menu
    $menu_name = 'Primary Navigation';
    $menu_exists = wp_get_nav_menu_object($menu_name);

    if (!$menu_exists) {
        $menu_id = wp_create_nav_menu($menu_name);

        if (!is_wp_error($menu_id)) {
            // Add menu items
            $menu_items = [
                'Home'      => home_url('/'),
                'Programs'  => home_url('/programs-pricing/'),
                'Challenge' => home_url('/challenges/'),
                'About'     => home_url('/#about'),
                'Contact'   => home_url('/contact/'),
            ];

            $i = 1;
            foreach ($menu_items as $title => $url) {
                wp_update_nav_menu_item($menu_id, 0, [
                    'menu-item-title'    => $title,
                    'menu-item-url'      => $url,
                    'menu-item-status'   => 'publish',
                    'menu-item-position' => $i,
                    'menu-item-type'     => 'custom',
                ]);
                $i++;
            }

            // Assign menu to location
            $locations = get_theme_mod('nav_menu_locations');
            $locations['primary'] = $menu_id;
            set_theme_mod('nav_menu_locations', $locations);
        }
    }
}
add_action('after_switch_theme', 'elevate_activate_theme');

/**
 * Add admin notice to run setup manually if needed
 */
function elevate_admin_setup_notice() {
    $home_page = get_page_by_path('home');
    if (!$home_page) {
        echo '<div class="notice notice-warning is-dismissible">';
        echo '<p><strong>Elevate PT Theme:</strong> Required pages have not been created yet. ';
        echo '<a href="' . admin_url('admin.php?elevate_setup=1') . '">Click here to run setup</a>.</p>';
        echo '</div>';
    }
}
add_action('admin_notices', 'elevate_admin_setup_notice');

/**
 * Manual setup trigger via admin URL
 */
function elevate_manual_setup() {
    if (isset($_GET['elevate_setup']) && $_GET['elevate_setup'] === '1' && current_user_can('manage_options')) {
        elevate_activate_theme();
        wp_redirect(admin_url('edit.php?post_type=page&elevate_setup_done=1'));
        exit;
    }
}
add_action('admin_init', 'elevate_manual_setup');

function elevate_setup_done_notice() {
    if (isset($_GET['elevate_setup_done'])) {
        echo '<div class="notice notice-success is-dismissible">';
        echo '<p><strong>Elevate PT Theme:</strong> All pages have been created and configured successfully!</p>';
        echo '</div>';
    }
}
add_action('admin_notices', 'elevate_setup_done_notice');

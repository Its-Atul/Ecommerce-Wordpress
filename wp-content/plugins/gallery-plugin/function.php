<?php
function custom_gallery_styles() {
    wp_enqueue_style('custom-gallery-style', plugin_dir_url(__FILE__) . 'style.css');
}
add_action('wp_enqueue_scripts', 'custom_gallery_styles');

function custom_gallery_plugin_activate() {
    // Code to run when the plugin is activated (e.g., create custom post types, options, etc.)
}
register_activation_hook(__FILE__, 'custom_gallery_plugin_activate');

function custom_gallery_scripts() {
    wp_enqueue_script('custom-gallery-js', plugin_dir_url(__FILE__) . 'script.js', array(), null, true);
}
add_action('wp_enqueue_scripts', 'custom_gallery_scripts');

// Plugin settings page add karne ka code
// Admin menu ko add karne ka sahi tareeka
function custom_gallery_plugin_menu() {
    // Main menu page
    add_menu_page(
        'Custom Gallery Settings', // Page title
        'Custom Gallery', // Menu title
        'manage_options', // Capability required to access
        'custom-gallery-settings', // Menu slug
        'custom_gallery_settings_page', // Function to display settings page
        'dashicons-format-gallery', // Menu icon
        81 // Menu position
    );

    // Submenu under Settings
    add_submenu_page(
        'options-general.php', // Parent menu slug (Settings)
        'Custom Gallery Settings', // Page title
        'Custom Gallery', // Submenu title
        'manage_options', // Capability required to access
        'custom-gallery-settings', // Menu slug
        'custom_gallery_settings_page' // Function to display settings page
    );
}
add_action('admin_menu', 'custom_gallery_plugin_menu');


// Register settings aur settings fields
function custom_gallery_register_settings() {
    // Register the settings group
    register_setting(
        'custom_gallery_settings_group',    // Group name
        'custom_gallery_columns',           // Option name
        'intval'                            // Sanitize callback (only allow integers)
    );
    register_setting(
        'custom_gallery_settings_group',    // Group name
        'custom_gallery_category'           // Option name
    );

    // Add settings section (optional)
    add_settings_section(
        'custom_gallery_section',           // Section ID
        'Gallery Settings',                 // Section title
        null,                               // Callback function (leave null if no intro)
        'custom-gallery-settings'           // Settings page slug
    );

    // Add individual settings fields
    add_settings_field(
        'custom_gallery_columns_field',     // Field ID
        'Number of Columns',                // Field title
        'custom_gallery_columns_field',     // Callback function to display field
        'custom-gallery-settings',          // Settings page slug
        'custom_gallery_section'            // Section ID
    );

    add_settings_field(
        'custom_gallery_category_field',
        'Gallery Category',
        'custom_gallery_category_field',
        'custom-gallery-settings',
        'custom_gallery_section'
    );
}
add_action('admin_init', 'custom_gallery_register_settings');

// Callback functions to display form fields
function custom_gallery_columns_field() {
    $value = get_option('custom_gallery_columns', 3);
    echo '<input type="number" name="custom_gallery_columns" value="' . esc_attr($value) . '" />';
}

function custom_gallery_category_field() {
    $value = get_option('custom_gallery_category', 'default');
    echo '<input type="text" name="custom_gallery_category" value="' . esc_attr($value) . '" />';
}
// Get the saved options
$columns = get_option('custom_gallery_columns', 3);
$category = get_option('custom_gallery_category', 'default');

// Use these options in your gallery shortcode or functionality

?>
<?php
/*
Plugin Name: Rotowash Savings Calculator
Description: A Custom React plugin to display the Rotowash savings calculator.
Version: 1.0
Author: Neueleaf
*/

// Hook into the REST API initialization to register the new endpoint
add_action('rest_api_init', function () {
    // Register the '/products' endpoint
    register_rest_route('rotowash-savings-calc/v1', '/products', array(
        'methods'             => 'GET',
        'callback'            => 'get_products_info',
        'args'                => array(
            'skus' => array(
                'required'          => true,
                'sanitize_callback' => 'sanitize_text_field',
                'validate_callback' => function ($param, $request, $key) {
                    // Ensure that 'skus' is a comma-separated string
                    return preg_match('/^[A-Za-z0-9,\-]+$/', $param);
                },
            ),
        ),
        'permission_callback' => '__return_true', // Publicly accessible. Adjust as needed.
    ));
});


/**
 * Callback function to retrieve image_url and product_url for multiple SKUs.
 *
 * @param WP_REST_Request $request The REST request object.
 * @return WP_REST_Response|WP_Error The products data or an error if not found.
 */
function get_products_info($request) {
    $skus_param = $request->get_param('skus');

    // Convert the comma-separated SKUs into an array and trim whitespace
    $skus = array_map('trim', explode(',', $skus_param));

    if (empty($skus)) {
        return new WP_Error('no_skus', 'No SKUs provided.', array('status' => 400));
    }

    $products_data = array();

    foreach ($skus as $sku) {
        // Retrieve the product ID based on SKU
        $product_id = wc_get_product_id_by_sku($sku);

        if (!$product_id) {
            // Log the missing product and skip to the next SKU
            error_log("Product not found for SKU: $sku");
            $products_data[$sku] = array(
                'error' => 'Product not found.',
            );
            continue;
        }

        $product = wc_get_product($product_id);

        // Retrieve product image URL
        $image_id  = $product->get_image_id();
        $image_url = wp_get_attachment_image_url($image_id, 'full');

        // Retrieve product URL
        $product_url = get_permalink($product_id);

        // Add the data to the response array
        $products_data[$sku] = array(
            'image_url'   => $image_url ? esc_url($image_url) : null,
            'product_url' => esc_url($product_url),
        );
    }

    return rest_ensure_response($products_data);
}


/**
 * Function to get the asset paths from asset-manifest.json
 *
 * @return array|false Array of asset files or false on failure.
 */
function get_rotowash_savings_calculator_assets() {
    $build_dir = plugin_dir_path(__FILE__) . 'build/';
    $manifest_file = $build_dir . 'asset-manifest.json';

    if (!file_exists($manifest_file)) {
        error_log('Asset manifest file not found: ' . $manifest_file);
        return false;
    }

    $manifest = file_get_contents($manifest_file);
    $decoded_manifest = json_decode($manifest, true);

    if (!isset($decoded_manifest['files'])) {
        error_log('Asset manifest does not contain "files" key.');
        return false;
    }

    return $decoded_manifest['files'];
}


/**
 * Register the React app's JS and CSS files without enqueuing them.
 */
function register_rotowash_savings_calculator_assets() {
    $assets = get_rotowash_savings_calculator_assets();

    if (!$assets) {
        return;
    }

    // Register the main JavaScript file
    if (isset($assets['main.js'])) {
        wp_register_script(
            'rotowash-savings-calculator-js',
            plugins_url('build/' . $assets['main.js'], __FILE__),
            array(),
            null,
            true
        );
    }

    // Register the main CSS file
    if (isset($assets['main.css'])) {
        wp_register_style(
            'rotowash-savings-calculator-css',
            plugins_url('build/' . $assets['main.css'], __FILE__),
            array(),
            null
        );
    }
}


add_action('wp_enqueue_scripts', 'register_rotowash_savings_calculator_assets');


/**
 * Shortcode to render the React app container and enqueue assets.
 *
 * @return string HTML container for the React app.
 */
function rotowash_savings_calculator_shortcode() {
    // Enqueue the React app's JS and CSS
    $assets = get_rotowash_savings_calculator_assets();

    if ($assets) {
        // Enqueue the main JavaScript file
        if (isset($assets['main.js'])) {
            wp_enqueue_script('rotowash-savings-calculator-js');
        }

        // Enqueue the main CSS file
        if (isset($assets['main.css'])) {
            wp_enqueue_style('rotowash-savings-calculator-css');
        }

        // Define configuration variables with unique prefixes
        $rotowash_config = array(
            'REACT_APP_VERSION'         => getenv('REACT_APP_VERSION') ?: '1.0.0',
            'REACT_APP_INVOKE_API_URL'  => getenv('REACT_APP_INVOKE_API_URL') ?: 'https://calculator.rotowash.com/api/calculate-savings',
            'REACT_APP_ENVIRONMENT'     => getenv('REACT_APP_ENVIRONMENT') ?: 'production',
            'PLUGIN_URL'                => plugin_dir_url(__FILE__),
            // Add more variables as needed
        );

        // Localize PHP variables to JavaScript
        wp_localize_script(
            'rotowash-savings-calculator-js',
            'EnvironmentVariables',
            $rotowash_config
        );
    } else {
        // Optionally, display a message or handle the error as needed
        error_log('Assets not found for Rotowash Savings Calculator.');
    }

    // Return the container for React
    return '<div id="root"></div>';
}


add_shortcode('rotowash_savings_calculator', 'rotowash_savings_calculator_shortcode');
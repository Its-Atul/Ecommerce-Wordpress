<?php
/**
 * Plugin Name:     Divi Gravity Forms
 * Description:     Embed & style gravity forms in Divi Visual Builder. Tons of styling options.
 * Author:          WP Tools
 * Author URI:      https://wptools.app
 * Text Domain:     wp-tools-gravity-forms-divi-module
 * Domain Path:     /languages
 * Version:         8.5.0
 *
 * @package         Wp_Tools_Gravity_Divi_Module
 */

require_once __DIR__ . '/vendor/autoload.php';

$loader = \WPT\DiviGravity\Loader::get_instance();

$loader['name']    = 'Divi Gravity Forms';
$loader['version'] = '8.5.0';
$loader['dir']     = __DIR__;
$loader['url']     = plugins_url( '/' . basename( __DIR__ ) );
$loader['file']    = __FILE__;
$loader['slug']    = 'wp-tools-gravity-forms-divi-module';

$loader->run();

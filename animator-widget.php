<?php
/**
 * Plugin Name:       Animator Widget
 * Plugin URI:        https://example.com/animator-widget
 * Description:       Advanced animation widgets for Elementor — scroll triggers, text effects, sliders, and more.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Animator Widget
 * Author URI:        https://example.com
 * Text Domain:       animator-widget
 * Domain Path:       /languages
 *
 * @package AnimatorWidget
 */

defined( 'ABSPATH' ) || exit;

define( 'ANIMATOR_WIDGET_VERSION', '1.0.0' );
define( 'ANIMATOR_WIDGET_FILE', __FILE__ );
define( 'ANIMATOR_WIDGET_PATH', plugin_dir_path( __FILE__ ) );
define( 'ANIMATOR_WIDGET_URL', plugin_dir_url( __FILE__ ) );
define( 'ANIMATOR_WIDGET_MIN_ELEMENTOR_VERSION', '3.0.0' );

require_once ANIMATOR_WIDGET_PATH . 'vendor/autoload.php';

/**
 * Initialize the plugin after all plugins are loaded.
 */
function animator_widget_init(): void {
	\AnimatorWidget\Plugin::instance();
}
add_action( 'plugins_loaded', 'animator_widget_init' );

register_activation_hook( __FILE__, [ \AnimatorWidget\Plugin::class, 'activate' ] );

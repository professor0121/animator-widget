<?php
/**
 * Main plugin bootstrap.
 *
 * @package AnimatorWidget
 */

namespace AnimatorWidget;

use AnimatorWidget\Admin\Notices;
use AnimatorWidget\Managers\Assets;
use AnimatorWidget\Managers\Controls;
use AnimatorWidget\Managers\Widgets;

defined( 'ABSPATH' ) || exit;

/**
 * Singleton plugin orchestrator.
 */
final class Plugin {

	/**
	 * @var self|null
	 */
	private static $instance = null;

	/**
	 * @var Widgets
	 */
	private $widgets;

	/**
	 * @var Assets
	 */
	private $assets;

	/**
	 * @var Controls
	 */
	private $controls;

	/**
	 * @return self
	 */
	public static function instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Activation hook — flush rewrite rules if needed.
	 */
	public static function activate(): void {
		if ( ! self::is_elementor_active() ) {
			deactivate_plugins( plugin_basename( ANIMATOR_WIDGET_FILE ) );
			wp_die(
				esc_html__( 'Animator Widget requires Elementor to be installed and activated.', 'animator-widget' ),
				esc_html__( 'Plugin Activation Error', 'animator-widget' ),
				[ 'back_link' => true ]
			);
		}
	}

	private function __construct() {
		if ( ! self::is_elementor_active() ) {
			Notices::elementor_missing();
			return;
		}

		if ( ! self::is_elementor_version_ok() ) {
			Notices::elementor_version();
			return;
		}

		$this->widgets  = new Widgets();
		$this->assets   = new Assets();
		$this->controls = new Controls();

		add_action( 'init', [ $this, 'load_textdomain' ] );
	}

	/**
	 * Load plugin translations.
	 */
	public function load_textdomain(): void {
		load_plugin_textdomain(
			'animator-widget',
			false,
			dirname( plugin_basename( ANIMATOR_WIDGET_FILE ) ) . '/languages'
		);
	}

	/**
	 * @return bool
	 */
	public static function is_elementor_active(): bool {
		return did_action( 'elementor/loaded' );
	}

	/**
	 * @return bool
	 */
	public static function is_elementor_version_ok(): bool {
		if ( ! defined( 'ELEMENTOR_VERSION' ) ) {
			return false;
		}

		return version_compare( ELEMENTOR_VERSION, ANIMATOR_WIDGET_MIN_ELEMENTOR_VERSION, '>=' );
	}

	/**
	 * @return Widgets
	 */
	public function widgets(): Widgets {
		return $this->widgets;
	}

	/**
	 * @return Assets
	 */
	public function assets(): Assets {
		return $this->assets;
	}
}

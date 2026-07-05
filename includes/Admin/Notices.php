<?php
/**
 * Admin notices for dependency checks.
 *
 * @package AnimatorWidget
 */

namespace AnimatorWidget\Admin;

defined( 'ABSPATH' ) || exit;

/**
 * Displays admin notices when requirements are not met.
 */
class Notices {

	/**
	 * Notice when Elementor is not active.
	 */
	public static function elementor_missing(): void {
		add_action( 'admin_notices', function () {
			if ( ! current_user_can( 'activate_plugins' ) ) {
				return;
			}

			printf(
				'<div class="notice notice-error"><p><strong>%1$s</strong> %2$s</p></div>',
				esc_html__( 'Animator Widget', 'animator-widget' ),
				esc_html__( 'requires Elementor to be installed and activated.', 'animator-widget' )
			);
		} );
	}

	/**
	 * Notice when Elementor version is too old.
	 */
	public static function elementor_version(): void {
		add_action( 'admin_notices', function () {
			if ( ! current_user_can( 'activate_plugins' ) ) {
				return;
			}

			printf(
				'<div class="notice notice-error"><p><strong>%1$s</strong> %2$s <code>%3$s</code>.</p></div>',
				esc_html__( 'Animator Widget', 'animator-widget' ),
				esc_html__( 'requires Elementor version', 'animator-widget' ),
				esc_html( ANIMATOR_WIDGET_MIN_ELEMENTOR_VERSION )
			);
		} );
	}
}

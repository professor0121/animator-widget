<?php
/**
 * Conditional asset loading per widget.
 *
 * @package AnimatorWidget
 */

namespace AnimatorWidget\Managers;

defined( 'ABSPATH' ) || exit;

/**
 * Enqueues scripts and styles only when a widget is present on the page.
 */
class Assets {

	/**
	 * Widgets detected on the current page.
	 *
	 * @var string[]
	 */
	private $used_widgets = [];

	/**
	 * Shared libraries already enqueued.
	 *
	 * @var string[]
	 */
	private $enqueued_libs = [];

	/**
	 * Widget → required library map.
	 *
	 * @var array<string, string[]>
	 */
	private const WIDGET_LIBS = [
		'scroll-parallax'     => [ 'gsap', 'scrolltrigger' ],
		'split-text'          => [ 'gsap', 'scrolltrigger' ],
		'text-typewriter'     => [ 'gsap' ],
		'marquee-slider'      => [ 'gsap' ],
		'before-after-slider' => [],
		'counter-animation'   => [ 'gsap', 'scrolltrigger' ],
	];

	/**
	 * Library handle → CDN/local registration config.
	 *
	 * @var array<string, array{src: string, deps: string[], version: string, in_footer: bool}>
	 */
	private const LIBRARIES = [
		'gsap'           => [
			'src'       => 'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js',
			'deps'      => [],
			'version'   => '3.12.5',
			'in_footer' => true,
		],
		'scrolltrigger'  => [
			'src'       => 'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js',
			'deps'      => [ 'gsap' ],
			'version'   => '3.12.5',
			'in_footer' => true,
		],
	];

	public function __construct() {
		add_action( 'wp_enqueue_scripts', [ $this, 'register_assets' ], 5 );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_frontend' ], 20 );
		add_action( 'elementor/editor/after_enqueue_scripts', [ $this, 'enqueue_editor' ] );
		add_action( 'elementor/preview/enqueue_scripts', [ $this, 'enqueue_editor' ] );
	}

	/**
	 * Mark a widget as used on the current page.
	 *
	 * @param string $slug Widget slug.
	 */
	public function mark_widget_used( string $slug ): void {
		if ( ! in_array( $slug, $this->used_widgets, true ) ) {
			$this->used_widgets[] = $slug;
		}
	}

	/**
	 * Register all script/style handles (without enqueuing).
	 */
	public function register_assets(): void {
		$build_url = ANIMATOR_WIDGET_URL . 'assets/build/';

		wp_register_style(
			'animator-widget-base',
			$build_url . 'animator-base.css',
			[],
			ANIMATOR_WIDGET_VERSION
		);

		wp_register_script(
			'animator-widget-frontend',
			ANIMATOR_WIDGET_URL . 'assets/js/frontend.js',
			[],
			ANIMATOR_WIDGET_VERSION,
			true
		);

		foreach ( self::LIBRARIES as $handle => $config ) {
			wp_register_script(
				'animator-' . $handle,
				$config['src'],
				$config['deps'],
				$config['version'],
				$config['in_footer']
			);
		}

		foreach ( array_keys( self::WIDGET_LIBS ) as $slug ) {
			$css_path = ANIMATOR_WIDGET_PATH . 'assets/build/widgets/' . $slug . '.css';
			$js_path  = ANIMATOR_WIDGET_PATH . 'assets/js/widgets/' . $slug . '.js';

			if ( file_exists( $css_path ) ) {
				wp_register_style(
					'animator-widget-' . $slug,
					$build_url . 'widgets/' . $slug . '.css',
					[ 'animator-widget-base' ],
					ANIMATOR_WIDGET_VERSION
				);
			}

			if ( file_exists( $js_path ) ) {
				$lib_deps = array_map(
					static function ( string $lib ): string {
						return 'animator-' . $lib;
					},
					self::WIDGET_LIBS[ $slug ] ?? []
				);

				wp_register_script(
					'animator-widget-' . $slug,
					ANIMATOR_WIDGET_URL . 'assets/js/widgets/' . $slug . '.js',
					array_merge( [ 'animator-widget-frontend' ], $lib_deps ),
					ANIMATOR_WIDGET_VERSION,
					true
				);
			}
		}
	}

	/**
	 * Enqueue assets for widgets used on the current page.
	 */
	public function enqueue_frontend(): void {
		if ( empty( $this->used_widgets ) ) {
			return;
		}

		wp_enqueue_style( 'animator-widget-base' );

		foreach ( $this->used_widgets as $slug ) {
			$this->enqueue_widget_assets( $slug );
		}

		wp_enqueue_script( 'animator-widget-frontend' );

		wp_localize_script(
			'animator-widget-frontend',
			'animatorWidget',
			[
				'isEditor' => false,
			]
		);
	}

	/**
	 * Enqueue all assets in the Elementor editor/preview.
	 */
	public function enqueue_editor(): void {
		wp_enqueue_style( 'animator-widget-base' );

		foreach ( array_keys( self::WIDGET_LIBS ) as $slug ) {
			$this->enqueue_widget_assets( $slug );
		}

		wp_enqueue_script( 'animator-widget-frontend' );

		wp_localize_script(
			'animator-widget-frontend',
			'animatorWidget',
			[
				'isEditor' => true,
			]
		);
	}

	/**
	 * Enqueue CSS, JS, and libraries for a single widget.
	 *
	 * @param string $slug Widget slug.
	 */
	private function enqueue_widget_assets( string $slug ): void {
		if ( wp_style_is( 'animator-widget-' . $slug, 'registered' ) ) {
			wp_enqueue_style( 'animator-widget-' . $slug );
		}

		$libs = self::WIDGET_LIBS[ $slug ] ?? [];
		foreach ( $libs as $lib ) {
			$this->enqueue_library( $lib );
		}

		if ( wp_script_is( 'animator-widget-' . $slug, 'registered' ) ) {
			wp_enqueue_script( 'animator-widget-' . $slug );
		}
	}

	/**
	 * Enqueue a shared animation library once.
	 *
	 * @param string $lib Library handle key.
	 */
	private function enqueue_library( string $lib ): void {
		if ( in_array( $lib, $this->enqueued_libs, true ) ) {
			return;
		}

		wp_enqueue_script( 'animator-' . $lib );
		$this->enqueued_libs[] = $lib;
	}
}

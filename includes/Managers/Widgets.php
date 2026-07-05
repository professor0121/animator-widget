<?php
/**
 * Widget registration and category management.
 *
 * @package AnimatorWidget
 */

namespace AnimatorWidget\Managers;

use AnimatorWidget\Widgets\Before_After_Slider;
use AnimatorWidget\Widgets\Counter_Animation;
use AnimatorWidget\Widgets\Marquee_Slider;
use AnimatorWidget\Widgets\Scroll_Parallax;
use AnimatorWidget\Widgets\Split_Text;
use AnimatorWidget\Widgets\Text_Typewriter;

defined( 'ABSPATH' ) || exit;

/**
 * Registers the custom Elementor category and all animation widgets.
 */
class Widgets {

	/**
	 * Widget class map: slug => FQCN.
	 *
	 * @var array<string, class-string>
	 */
	private const WIDGET_MAP = [
		'scroll-parallax'     => Scroll_Parallax::class,
		'split-text'          => Split_Text::class,
		'text-typewriter'     => Text_Typewriter::class,
		'marquee-slider'      => Marquee_Slider::class,
		'before-after-slider' => Before_After_Slider::class,
		'counter-animation'   => Counter_Animation::class,
	];

	/**
	 * @var array<string, class-string>
	 */
	private $widgets = [];

	public function __construct() {
		$this->widgets = self::WIDGET_MAP;

		add_action( 'elementor/elements/categories_registered', [ $this, 'register_category' ] );
		add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
	}

	/**
	 * Register the Animator Widgets category in Elementor.
	 *
	 * @param \Elementor\Elements_Manager $elements_manager Elementor elements manager.
	 */
	public function register_category( $elements_manager ): void {
		$elements_manager->add_category(
			'animator-widgets',
			[
				'title' => esc_html__( 'Animator Widgets', 'animator-widget' ),
				'icon'  => 'fa fa-magic',
			]
		);
	}

	/**
	 * Register all widget classes with Elementor.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 */
	public function register_widgets( $widgets_manager ): void {
		foreach ( $this->widgets as $class ) {
			if ( class_exists( $class ) ) {
				$widgets_manager->register( new $class() );
			}
		}
	}

	/**
	 * Get all registered widget slugs.
	 *
	 * @return string[]
	 */
	public function get_widget_slugs(): array {
		return array_keys( $this->widgets );
	}

	/**
	 * Get widget class by slug.
	 *
	 * @param string $slug Widget slug.
	 * @return class-string|null
	 */
	public function get_widget_class( string $slug ): ?string {
		return $this->widgets[ $slug ] ?? null;
	}
}

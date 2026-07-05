<?php
/**
 * Abstract base class for all Animator widgets.
 *
 * @package AnimatorWidget
 */

namespace AnimatorWidget\Abstracts;

use AnimatorWidget\Managers\Assets;
use AnimatorWidget\Managers\Controls;
use AnimatorWidget\Plugin;
use Elementor\Widget_Base;

defined( 'ABSPATH' ) || exit;

/**
 * Base widget with shared render logic, asset marking, and animation config.
 */
abstract class Animator_Widget_Base extends Widget_Base {

	/**
	 * Widget slug used for asset handles and data attributes.
	 *
	 * @return string
	 */
	abstract public function get_animator_slug(): string;

	/**
	 * @return string
	 */
	public function get_name(): string {
		return 'animator-' . $this->get_animator_slug();
	}

	/**
	 * @return string[]
	 */
	public function get_categories(): array {
		return [ 'animator-widgets' ];
	}

	/**
	 * @return string[]
	 */
	public function get_keywords(): array {
		return [ 'animation', 'animator', 'gsap', 'scroll' ];
	}

	/**
	 * Mark widget assets as needed when rendering.
	 *
	 * @return void
	 */
	protected function mark_assets(): void {
		Plugin::instance()->assets()->mark_widget_used( $this->get_animator_slug() );
	}

	/**
	 * Build data attributes for the animation JS layer.
	 *
	 * @param array $settings Widget settings.
	 * @return string
	 */
	protected function get_animation_attrs( array $settings ): string {
		$config = Controls::get_animation_config( $settings );

		$attrs = [
			'data-animator-widget' => $this->get_animator_slug(),
			'data-animator-config' => wp_json_encode( $config ),
		];

		$output = '';
		foreach ( $attrs as $key => $value ) {
			$output .= sprintf( ' %s="%s"', esc_attr( $key ), esc_attr( $value ) );
		}

		return $output;
	}

	/**
	 * Wrapper class names including Tailwind prefix namespace.
	 *
	 * @return string
	 */
	protected function get_wrapper_classes(): string {
		return 'aw-widget aw-' . $this->get_animator_slug();
	}

	/**
	 * Add shared animation control sections.
	 *
	 * @return void
	 */
	protected function register_animation_controls(): void {
		Controls::add_animation_section( $this );
	}

	/**
	 * Add scroll trigger control section.
	 *
	 * @return void
	 */
	protected function register_scroll_trigger_controls(): void {
		Controls::add_scroll_trigger_section( $this );
	}

	/**
	 * @return void
	 */
	protected function render(): void {
		$this->mark_assets();
		$this->render_widget();
	}

	/**
	 * Widget-specific render output.
	 *
	 * @return void
	 */
	abstract protected function render_widget(): void;

	/**
	 * Content template for editor live preview.
	 * Subclasses override render_widget_script() for JS init hints.
	 *
	 * @return void
	 */
	protected function content_template(): void {
		// Each widget implements its own content_template when needed.
	}
}

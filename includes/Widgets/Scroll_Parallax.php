<?php
/**
 * Scroll Parallax widget — multi-layer parallax with optional pinning.
 *
 * @package AnimatorWidget
 */

namespace AnimatorWidget\Widgets;

use AnimatorWidget\Abstracts\Animator_Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Advanced scroll-triggered parallax layers widget.
 */
class Scroll_Parallax extends Animator_Widget_Base {

	public function get_animator_slug(): string {
		return 'scroll-parallax';
	}

	public function get_title(): string {
		return esc_html__( 'Scroll Parallax', 'animator-widget' );
	}

	public function get_icon(): string {
		return 'eicon-scroll';
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Parallax Layers', 'animator-widget' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'layer_image',
			[
				'label' => esc_html__( 'Image', 'animator-widget' ),
				'type'  => Controls_Manager::MEDIA,
			]
		);

		$repeater->add_control(
			'layer_speed',
			[
				'label'   => esc_html__( 'Speed', 'animator-widget' ),
				'type'    => Controls_Manager::SLIDER,
				'range'   => [
					'px' => [ 'min' => -200, 'max' => 200, 'step' => 5 ],
				],
				'default' => [ 'size' => 50 ],
			]
		);

		$repeater->add_control(
			'layer_direction',
			[
				'label'   => esc_html__( 'Direction', 'animator-widget' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'y',
				'options' => [
					'y' => esc_html__( 'Vertical', 'animator-widget' ),
					'x' => esc_html__( 'Horizontal', 'animator-widget' ),
				],
			]
		);

		$this->add_control(
			'layers',
			[
				'label'       => esc_html__( 'Layers', 'animator-widget' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[ 'layer_speed' => [ 'size' => 30 ] ],
					[ 'layer_speed' => [ 'size' => 60 ] ],
				],
				'title_field' => esc_html__( 'Layer', 'animator-widget' ),
			]
		);

		$this->add_control(
			'container_height',
			[
				'label'   => esc_html__( 'Container Height (vh)', 'animator-widget' ),
				'type'    => Controls_Manager::SLIDER,
				'range'   => [
					'px' => [ 'min' => 50, 'max' => 200, 'step' => 10 ],
				],
				'default' => [ 'size' => 100 ],
			]
		);

		$this->end_controls_section();

		$this->register_animation_controls();
		$this->register_scroll_trigger_controls();
	}

	protected function render_widget(): void {
		$settings = $this->get_settings_for_display();
		$height   = (int) ( $settings['container_height']['size'] ?? 100 );
		$layers   = $settings['layers'] ?? [];

		?>
		<div class="<?php echo esc_attr( $this->get_wrapper_classes() ); ?> aw-relative aw-overflow-hidden"
			style="height: <?php echo esc_attr( $height ); ?>vh;"
			<?php echo $this->get_animation_attrs( $settings ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			data-animator-layers="<?php echo esc_attr( wp_json_encode( $layers ) ); ?>">
			<?php foreach ( $layers as $index => $layer ) : ?>
				<?php
				$image_url = $layer['layer_image']['url'] ?? '';
				if ( ! $image_url ) {
					continue;
				}
				?>
				<div class="aw-parallax-layer aw-absolute aw-inset-0"
					data-layer-index="<?php echo esc_attr( $index ); ?>"
					data-speed="<?php echo esc_attr( $layer['layer_speed']['size'] ?? 50 ); ?>"
					data-direction="<?php echo esc_attr( $layer['layer_direction'] ?? 'y' ); ?>">
					<img src="<?php echo esc_url( $image_url ); ?>"
						alt=""
						class="aw-w-full aw-h-full aw-object-cover"
						loading="lazy" />
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
}

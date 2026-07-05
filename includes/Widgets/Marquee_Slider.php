<?php
/**
 * Marquee Slider widget — infinite scroll slider.
 *
 * @package AnimatorWidget
 */

namespace AnimatorWidget\Widgets;

use AnimatorWidget\Abstracts\Animator_Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Infinite marquee / auto-scroll slider widget.
 */
class Marquee_Slider extends Animator_Widget_Base {

	public function get_animator_slug(): string {
		return 'marquee-slider';
	}

	public function get_title(): string {
		return esc_html__( 'Marquee Slider', 'animator-widget' );
	}

	public function get_icon(): string {
		return 'eicon-slider-push';
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Slides', 'animator-widget' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'slide_image',
			[
				'label' => esc_html__( 'Image', 'animator-widget' ),
				'type'  => Controls_Manager::MEDIA,
			]
		);

		$repeater->add_control(
			'slide_title',
			[
				'label'   => esc_html__( 'Title', 'animator-widget' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Slide Title', 'animator-widget' ),
			]
		);

		$this->add_control(
			'slides',
			[
				'label'       => esc_html__( 'Slides', 'animator-widget' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[ 'slide_title' => esc_html__( 'Slide 1', 'animator-widget' ) ],
					[ 'slide_title' => esc_html__( 'Slide 2', 'animator-widget' ) ],
					[ 'slide_title' => esc_html__( 'Slide 3', 'animator-widget' ) ],
				],
				'title_field' => '{{{ slide_title }}}',
			]
		);

		$this->add_control(
			'direction',
			[
				'label'   => esc_html__( 'Direction', 'animator-widget' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'left',
				'options' => [
					'left'  => esc_html__( 'Left', 'animator-widget' ),
					'right' => esc_html__( 'Right', 'animator-widget' ),
				],
			]
		);

		$this->add_control(
			'speed',
			[
				'label'   => esc_html__( 'Speed (seconds per loop)', 'animator-widget' ),
				'type'    => Controls_Manager::SLIDER,
				'range'   => [
					'px' => [ 'min' => 5, 'max' => 60, 'step' => 1 ],
				],
				'default' => [ 'size' => 20 ],
			]
		);

		$this->add_control(
			'pause_on_hover',
			[
				'label'        => esc_html__( 'Pause on Hover', 'animator-widget' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'animator-widget' ),
				'label_off'    => esc_html__( 'No', 'animator-widget' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->end_controls_section();

		$this->register_animation_controls();
	}

	protected function render_widget(): void {
		$settings = $this->get_settings_for_display();
		$slides   = $settings['slides'] ?? [];

		?>
		<div class="<?php echo esc_attr( $this->get_wrapper_classes() ); ?> aw-marquee aw-overflow-hidden"
			<?php echo $this->get_animation_attrs( $settings ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			data-direction="<?php echo esc_attr( $settings['direction'] ?? 'left' ); ?>"
			data-speed="<?php echo esc_attr( $settings['speed']['size'] ?? 20 ); ?>"
			data-pause-hover="<?php echo esc_attr( $settings['pause_on_hover'] ?? 'yes' ); ?>">
			<div class="aw-marquee-track aw-flex aw-gap-4">
				<?php foreach ( array_merge( $slides, $slides ) as $slide ) : ?>
					<div class="aw-marquee-slide aw-flex-shrink-0 aw-rounded-lg aw-overflow-hidden aw-bg-gray-100 aw-p-4">
						<?php if ( ! empty( $slide['slide_image']['url'] ) ) : ?>
							<img src="<?php echo esc_url( $slide['slide_image']['url'] ); ?>"
								alt="<?php echo esc_attr( $slide['slide_title'] ?? '' ); ?>"
								class="aw-w-48 aw-h-32 aw-object-cover aw-rounded"
								loading="lazy" />
						<?php endif; ?>
						<?php if ( ! empty( $slide['slide_title'] ) ) : ?>
							<p class="aw-mt-2 aw-text-sm aw-font-medium"><?php echo esc_html( $slide['slide_title'] ); ?></p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}

<?php
/**
 * Before/After Slider widget.
 *
 * @package AnimatorWidget
 */

namespace AnimatorWidget\Widgets;

use AnimatorWidget\Abstracts\Animator_Widget_Base;
use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

/**
 * Interactive before/after image comparison slider.
 */
class Before_After_Slider extends Animator_Widget_Base {

	public function get_animator_slug(): string {
		return 'before-after-slider';
	}

	public function get_title(): string {
		return esc_html__( 'Before / After Slider', 'animator-widget' );
	}

	public function get_icon(): string {
		return 'eicon-exchange';
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Images', 'animator-widget' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'before_image',
			[
				'label' => esc_html__( 'Before Image', 'animator-widget' ),
				'type'  => Controls_Manager::MEDIA,
			]
		);

		$this->add_control(
			'after_image',
			[
				'label' => esc_html__( 'After Image', 'animator-widget' ),
				'type'  => Controls_Manager::MEDIA,
			]
		);

		$this->add_control(
			'before_label',
			[
				'label'   => esc_html__( 'Before Label', 'animator-widget' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Before', 'animator-widget' ),
			]
		);

		$this->add_control(
			'after_label',
			[
				'label'   => esc_html__( 'After Label', 'animator-widget' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'After', 'animator-widget' ),
			]
		);

		$this->add_control(
			'initial_position',
			[
				'label'   => esc_html__( 'Initial Handle Position (%)', 'animator-widget' ),
				'type'    => Controls_Manager::SLIDER,
				'range'   => [
					'px' => [ 'min' => 0, 'max' => 100, 'step' => 1 ],
				],
				'default' => [ 'size' => 50 ],
			]
		);

		$this->end_controls_section();

		$this->register_animation_controls();
	}

	protected function render_widget(): void {
		$settings     = $this->get_settings_for_display();
		$before_url   = $settings['before_image']['url'] ?? '';
		$after_url    = $settings['after_image']['url'] ?? '';
		$position     = (int) ( $settings['initial_position']['size'] ?? 50 );

		if ( ! $before_url || ! $after_url ) {
			echo '<p class="aw-text-gray-500">' . esc_html__( 'Please add both before and after images.', 'animator-widget' ) . '</p>';
			return;
		}

		?>
		<div class="<?php echo esc_attr( $this->get_wrapper_classes() ); ?> aw-before-after aw-relative aw-overflow-hidden aw-rounded-lg aw-select-none"
			<?php echo $this->get_animation_attrs( $settings ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			data-initial-position="<?php echo esc_attr( $position ); ?>">
			<img src="<?php echo esc_url( $after_url ); ?>"
				alt="<?php echo esc_attr( $settings['after_label'] ?? '' ); ?>"
				class="aw-w-full aw-h-auto aw-block"
				loading="lazy" />
			<div class="aw-before-clip aw-absolute aw-inset-0 aw-overflow-hidden"
				style="clip-path: inset(0 <?php echo esc_attr( 100 - $position ); ?>% 0 0);">
				<img src="<?php echo esc_url( $before_url ); ?>"
					alt="<?php echo esc_attr( $settings['before_label'] ?? '' ); ?>"
					class="aw-w-full aw-h-full aw-object-cover"
					loading="lazy" />
			</div>
			<div class="aw-ba-handle aw-absolute aw-top-0 aw-bottom-0 aw-w-1 aw-bg-white aw-cursor-ew-resize aw-shadow-lg"
				style="left: <?php echo esc_attr( $position ); ?>%;">
				<div class="aw-absolute aw-top-1/2 aw-left-1/2 aw--translate-x-1/2 aw--translate-y-1/2 aw-w-8 aw-h-8 aw-bg-white aw-rounded-full aw-shadow-md aw-flex aw-items-center aw-justify-center">
					<svg class="aw-w-4 aw-h-4 aw-text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"/>
					</svg>
				</div>
			</div>
			<?php if ( ! empty( $settings['before_label'] ) ) : ?>
				<span class="aw-ba-label-before aw-absolute aw-top-4 aw-left-4 aw-bg-black/60 aw-text-white aw-px-3 aw-py-1 aw-rounded aw-text-sm">
					<?php echo esc_html( $settings['before_label'] ); ?>
				</span>
			<?php endif; ?>
			<?php if ( ! empty( $settings['after_label'] ) ) : ?>
				<span class="aw-ba-label-after aw-absolute aw-top-4 aw-right-4 aw-bg-black/60 aw-text-white aw-px-3 aw-py-1 aw-rounded aw-text-sm">
					<?php echo esc_html( $settings['after_label'] ); ?>
				</span>
			<?php endif; ?>
		</div>
		<?php
	}
}

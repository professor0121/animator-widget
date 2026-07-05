<?php
/**
 * Counter Animation widget.
 *
 * @package AnimatorWidget
 */

namespace AnimatorWidget\Widgets;

use AnimatorWidget\Abstracts\Animator_Widget_Base;
use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

/**
 * Animated counter with custom easing.
 */
class Counter_Animation extends Animator_Widget_Base {

	public function get_animator_slug(): string {
		return 'counter-animation';
	}

	public function get_title(): string {
		return esc_html__( 'Counter Animation', 'animator-widget' );
	}

	public function get_icon(): string {
		return 'eicon-counter';
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Counter', 'animator-widget' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'start_value',
			[
				'label'   => esc_html__( 'Start Value', 'animator-widget' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 0,
			]
		);

		$this->add_control(
			'end_value',
			[
				'label'   => esc_html__( 'End Value', 'animator-widget' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 1000,
			]
		);

		$this->add_control(
			'prefix',
			[
				'label'   => esc_html__( 'Prefix', 'animator-widget' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '',
			]
		);

		$this->add_control(
			'suffix',
			[
				'label'   => esc_html__( 'Suffix', 'animator-widget' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '+',
			]
		);

		$this->add_control(
			'separator',
			[
				'label'        => esc_html__( 'Thousands Separator', 'animator-widget' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'animator-widget' ),
				'label_off'    => esc_html__( 'No', 'animator-widget' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'title',
			[
				'label'   => esc_html__( 'Title', 'animator-widget' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Happy Clients', 'animator-widget' ),
			]
		);

		$this->end_controls_section();

		$this->register_animation_controls();
		$this->register_scroll_trigger_controls();
	}

	protected function render_widget(): void {
		$settings = $this->get_settings_for_display();

		?>
		<div class="<?php echo esc_attr( $this->get_wrapper_classes() ); ?> aw-counter aw-text-center"
			<?php echo $this->get_animation_attrs( $settings ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			data-start="<?php echo esc_attr( $settings['start_value'] ?? 0 ); ?>"
			data-end="<?php echo esc_attr( $settings['end_value'] ?? 1000 ); ?>"
			data-prefix="<?php echo esc_attr( $settings['prefix'] ?? '' ); ?>"
			data-suffix="<?php echo esc_attr( $settings['suffix'] ?? '' ); ?>"
			data-separator="<?php echo esc_attr( $settings['separator'] ?? 'yes' ); ?>">
			<div class="aw-counter-value aw-text-5xl aw-font-bold aw-tabular-nums">
				<span class="aw-counter-prefix"><?php echo esc_html( $settings['prefix'] ?? '' ); ?></span><span class="aw-counter-number">0</span><span class="aw-counter-suffix"><?php echo esc_html( $settings['suffix'] ?? '' ); ?></span>
			</div>
			<?php if ( ! empty( $settings['title'] ) ) : ?>
				<p class="aw-counter-title aw-mt-2 aw-text-lg aw-text-gray-600"><?php echo esc_html( $settings['title'] ); ?></p>
			<?php endif; ?>
		</div>
		<?php
	}
}

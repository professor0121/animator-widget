<?php
/**
 * Text Typewriter widget.
 *
 * @package AnimatorWidget
 */

namespace AnimatorWidget\Widgets;

use AnimatorWidget\Abstracts\Animator_Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Typewriter text animation widget.
 */
class Text_Typewriter extends Animator_Widget_Base {

	public function get_animator_slug(): string {
		return 'text-typewriter';
	}

	public function get_title(): string {
		return esc_html__( 'Text Typewriter', 'animator-widget' );
	}

	public function get_icon(): string {
		return 'eicon-animation-text';
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Content', 'animator-widget' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'phrase',
			[
				'label'   => esc_html__( 'Phrase', 'animator-widget' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Hello World', 'animator-widget' ),
			]
		);

		$this->add_control(
			'phrases',
			[
				'label'       => esc_html__( 'Phrases', 'animator-widget' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[ 'phrase' => esc_html__( 'Design.', 'animator-widget' ) ],
					[ 'phrase' => esc_html__( 'Animate.', 'animator-widget' ) ],
					[ 'phrase' => esc_html__( 'Inspire.', 'animator-widget' ) ],
				],
				'title_field' => '{{{ phrase }}}',
			]
		);

		$this->add_control(
			'type_speed',
			[
				'label'   => esc_html__( 'Type Speed (ms/char)', 'animator-widget' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 80,
				'min'     => 20,
				'max'     => 300,
			]
		);

		$this->add_control(
			'delete_speed',
			[
				'label'   => esc_html__( 'Delete Speed (ms/char)', 'animator-widget' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 40,
				'min'     => 10,
				'max'     => 200,
			]
		);

		$this->add_control(
			'pause_duration',
			[
				'label'   => esc_html__( 'Pause Between Phrases (s)', 'animator-widget' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 2,
				'min'     => 0.5,
				'max'     => 10,
				'step'    => 0.5,
			]
		);

		$this->add_control(
			'show_cursor',
			[
				'label'        => esc_html__( 'Show Cursor', 'animator-widget' ),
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
		$phrases  = array_column( $settings['phrases'] ?? [], 'phrase' );

		?>
		<div class="<?php echo esc_attr( $this->get_wrapper_classes() ); ?> aw-typewriter aw-text-2xl aw-font-bold"
			<?php echo $this->get_animation_attrs( $settings ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			data-phrases="<?php echo esc_attr( wp_json_encode( $phrases ) ); ?>"
			data-type-speed="<?php echo esc_attr( $settings['type_speed'] ?? 80 ); ?>"
			data-delete-speed="<?php echo esc_attr( $settings['delete_speed'] ?? 40 ); ?>"
			data-pause="<?php echo esc_attr( $settings['pause_duration'] ?? 2 ); ?>"
			data-cursor="<?php echo esc_attr( $settings['show_cursor'] ?? 'yes' ); ?>">
			<span class="aw-typewriter-text"></span>
			<?php if ( ( $settings['show_cursor'] ?? 'yes' ) === 'yes' ) : ?>
				<span class="aw-typewriter-cursor aw-inline-block aw-w-0.5 aw-h-6 aw-bg-current aw-ml-1 aw-animate-pulse"></span>
			<?php endif; ?>
		</div>
		<?php
	}
}

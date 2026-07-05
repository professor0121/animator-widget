<?php
/**
 * Split Text widget — character/word stagger reveal.
 *
 * @package AnimatorWidget
 */

namespace AnimatorWidget\Widgets;

use AnimatorWidget\Abstracts\Animator_Widget_Base;
use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

/**
 * Text animation with split-text reveal.
 */
class Split_Text extends Animator_Widget_Base {

	public function get_animator_slug(): string {
		return 'split-text';
	}

	public function get_title(): string {
		return esc_html__( 'Split Text Reveal', 'animator-widget' );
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

		$this->add_control(
			'text',
			[
				'label'       => esc_html__( 'Text', 'animator-widget' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => esc_html__( 'Animate Every Word', 'animator-widget' ),
				'placeholder' => esc_html__( 'Enter your text', 'animator-widget' ),
			]
		);

		$this->add_control(
			'html_tag',
			[
				'label'   => esc_html__( 'HTML Tag', 'animator-widget' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => [
					'h1' => 'H1',
					'h2' => 'H2',
					'h3' => 'H3',
					'h4' => 'H4',
					'p'  => 'P',
					'div'=> 'DIV',
				],
			]
		);

		$this->add_control(
			'split_by',
			[
				'label'   => esc_html__( 'Split By', 'animator-widget' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'words',
				'options' => [
					'chars' => esc_html__( 'Characters', 'animator-widget' ),
					'words' => esc_html__( 'Words', 'animator-widget' ),
					'lines' => esc_html__( 'Lines', 'animator-widget' ),
				],
			]
		);

		$this->add_control(
			'animation_type',
			[
				'label'   => esc_html__( 'Animation', 'animator-widget' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'fadeUp',
				'options' => [
					'fadeUp'   => esc_html__( 'Fade Up', 'animator-widget' ),
					'fadeDown' => esc_html__( 'Fade Down', 'animator-widget' ),
					'fadeLeft' => esc_html__( 'Fade Left', 'animator-widget' ),
					'fadeRight'=> esc_html__( 'Fade Right', 'animator-widget' ),
					'scale'    => esc_html__( 'Scale', 'animator-widget' ),
				],
			]
		);

		$this->end_controls_section();

		$this->register_animation_controls();
		$this->register_scroll_trigger_controls();
	}

	protected function render_widget(): void {
		$settings = $this->get_settings_for_display();
		$allowed_tags = [ 'h1', 'h2', 'h3', 'h4', 'p', 'div' ];
		$tag          = in_array( $settings['html_tag'] ?? 'h2', $allowed_tags, true ) ? $settings['html_tag'] : 'h2';
		$text     = $settings['text'] ?? '';

		?>
		<<?php echo esc_attr( $tag ); ?>
			class="<?php echo esc_attr( $this->get_wrapper_classes() ); ?> aw-split-text"
			<?php echo $this->get_animation_attrs( $settings ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			data-split-by="<?php echo esc_attr( $settings['split_by'] ?? 'words' ); ?>"
			data-animation-type="<?php echo esc_attr( $settings['animation_type'] ?? 'fadeUp' ); ?>">
			<?php echo esc_html( $text ); ?>
		</<?php echo esc_attr( $tag ); ?>>
		<?php
	}
}

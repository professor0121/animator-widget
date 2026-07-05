<?php
/**
 * Reusable Elementor control groups for animation settings.
 *
 * @package AnimatorWidget
 */

namespace AnimatorWidget\Managers;

defined( 'ABSPATH' ) || exit;

/**
 * Registers shared animation control sections used across widgets.
 */
class Controls {

	/**
	 * Default easing options for animation controls.
	 *
	 * @var array<string, string>
	 */
	public const EASING_OPTIONS = [
		'none'       => 'None',
		'power1.out' => 'Power1 Out',
		'power2.out' => 'Power2 Out',
		'power3.out' => 'Power3 Out',
		'power4.out' => 'Power4 Out',
		'back.out'   => 'Back Out',
		'elastic.out'=> 'Elastic Out',
		'bounce.out' => 'Bounce Out',
		'sine.out'   => 'Sine Out',
	];

	/**
	 * Default trigger options for scroll-based animations.
	 *
	 * @var array<string, string>
	 */
	public const TRIGGER_OPTIONS = [
		'top 80%'    => 'Top 80%',
		'top 70%'    => 'Top 70%',
		'top center' => 'Top Center',
		'center center' => 'Center',
		'top bottom' => 'Top Bottom',
	];

	public function __construct() {
		// Reserved for future custom control type registration.
	}

	/**
	 * Add a reusable animation settings section to a widget.
	 *
	 * @param \Elementor\Widget_Base $widget       Widget instance.
	 * @param string                 $tab          Controls tab constant.
	 * @param array                  $args         Section overrides.
	 */
	public static function add_animation_section( $widget, string $tab = \Elementor\Controls_Manager::TAB_CONTENT, array $args = [] ): void {
		$defaults = [
			'label'     => esc_html__( 'Animation', 'animator-widget' ),
			'tab'       => $tab,
			'condition' => [],
		];

		$section = array_merge( $defaults, $args );

		$widget->start_controls_section( 'animator_animation_section', $section );

		$widget->add_control(
			'animator_enable_animation',
			[
				'label'        => esc_html__( 'Enable Animation', 'animator-widget' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'animator-widget' ),
				'label_off'    => esc_html__( 'No', 'animator-widget' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$widget->add_control(
			'animator_duration',
			[
				'label'     => esc_html__( 'Duration (s)', 'animator-widget' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min'  => 0.1,
						'max'  => 5,
						'step' => 0.1,
					],
				],
				'default'   => [
					'size' => 1,
				],
				'condition' => [
					'animator_enable_animation' => 'yes',
				],
			]
		);

		$widget->add_control(
			'animator_delay',
			[
				'label'     => esc_html__( 'Delay (s)', 'animator-widget' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min'  => 0,
						'max'  => 3,
						'step' => 0.1,
					],
				],
				'default'   => [
					'size' => 0,
				],
				'condition' => [
					'animator_enable_animation' => 'yes',
				],
			]
		);

		$widget->add_control(
			'animator_easing',
			[
				'label'     => esc_html__( 'Easing', 'animator-widget' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'power2.out',
				'options'   => self::EASING_OPTIONS,
				'condition' => [
					'animator_enable_animation' => 'yes',
				],
			]
		);

		$widget->add_control(
			'animator_stagger',
			[
				'label'     => esc_html__( 'Stagger (s)', 'animator-widget' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min'  => 0,
						'max'  => 1,
						'step' => 0.01,
					],
				],
				'default'   => [
					'size' => 0.05,
				],
				'condition' => [
					'animator_enable_animation' => 'yes',
				],
			]
		);

		$widget->end_controls_section();
	}

	/**
	 * Add scroll-trigger settings section.
	 *
	 * @param \Elementor\Widget_Base $widget Widget instance.
	 * @param array                  $args   Section overrides.
	 */
	public static function add_scroll_trigger_section( $widget, array $args = [] ): void {
		$defaults = [
			'label'     => esc_html__( 'Scroll Trigger', 'animator-widget' ),
			'tab'       => \Elementor\Controls_Manager::TAB_CONTENT,
			'condition' => [
				'animator_enable_animation' => 'yes',
			],
		];

		$section = array_merge( $defaults, $args );

		$widget->start_controls_section( 'animator_scroll_trigger_section', $section );

		$widget->add_control(
			'animator_trigger_start',
			[
				'label'   => esc_html__( 'Trigger Start', 'animator-widget' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'top 80%',
				'options' => self::TRIGGER_OPTIONS,
			]
		);

		$widget->add_control(
			'animator_scrub',
			[
				'label'        => esc_html__( 'Scrub (scroll-linked)', 'animator-widget' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'animator-widget' ),
				'label_off'    => esc_html__( 'No', 'animator-widget' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$widget->add_control(
			'animator_pin',
			[
				'label'        => esc_html__( 'Pin Element', 'animator-widget' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'animator-widget' ),
				'label_off'    => esc_html__( 'No', 'animator-widget' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$widget->end_controls_section();
	}

	/**
	 * Extract animation settings from widget settings array.
	 *
	 * @param array $settings Widget settings.
	 * @return array<string, mixed>
	 */
	public static function get_animation_config( array $settings ): array {
		return [
			'enabled'  => ( $settings['animator_enable_animation'] ?? 'yes' ) === 'yes',
			'duration' => (float) ( $settings['animator_duration']['size'] ?? 1 ),
			'delay'    => (float) ( $settings['animator_delay']['size'] ?? 0 ),
			'easing'   => $settings['animator_easing'] ?? 'power2.out',
			'stagger'  => (float) ( $settings['animator_stagger']['size'] ?? 0.05 ),
			'trigger'  => $settings['animator_trigger_start'] ?? 'top 80%',
			'scrub'    => ( $settings['animator_scrub'] ?? '' ) === 'yes',
			'pin'      => ( $settings['animator_pin'] ?? '' ) === 'yes',
		];
	}
}

/** @type {import('tailwindcss').Config} */
module.exports = {
	content: [
		'./includes/**/*.php',
		'./assets/js/**/*.js',
	],
	// Prefix all utilities to avoid collisions with theme/Elementor CSS.
	prefix: 'aw-',
	corePlugins: {
		// Disable preflight — prevents breaking WP admin, Elementor, and other plugins.
		preflight: false,
	},
	theme: {
		extend: {
			keyframes: {
				'marquee-left': {
					'0%': { transform: 'translateX(0)' },
					'100%': { transform: 'translateX(-50%)' },
				},
				'marquee-right': {
					'0%': { transform: 'translateX(-50%)' },
					'100%': { transform: 'translateX(0)' },
				},
			},
			animation: {
				'marquee-left': 'marquee-left linear infinite',
				'marquee-right': 'marquee-right linear infinite',
			},
		},
	},
	plugins: [],
};

/**
 * Animator Widget — frontend initializer.
 *
 * Uses IntersectionObserver for lazy init and supports Elementor editor re-renders.
 */
(function () {
	'use strict';

	const initialized = new WeakSet();

	function parseConfig(el) {
		try {
			return JSON.parse(el.dataset.animatorConfig || '{}');
		} catch {
			return {};
		}
	}

	function initWidget(el) {
		if (initialized.has(el)) {
			return;
		}

		const slug = el.dataset.animatorWidget;
		const initFn = window.AnimatorWidgets && window.AnimatorWidgets[slug];

		if (typeof initFn === 'function') {
			initFn(el, parseConfig(el));
			initialized.add(el);
		}
	}

	function initAll(root) {
		const scope = root || document;
		scope.querySelectorAll('[data-animator-widget]').forEach(initWidget);
	}

	function observeWidgets() {
		if (!('IntersectionObserver' in window)) {
			initAll();
			return;
		}

		const observer = new IntersectionObserver(
			(entries) => {
				entries.forEach((entry) => {
					if (entry.isIntersecting) {
						initWidget(entry.target);
						observer.unobserve(entry.target);
					}
				});
			},
			{ rootMargin: '100px' }
		);

		document.querySelectorAll('[data-animator-widget]').forEach((el) => {
			if (!initialized.has(el)) {
				observer.observe(el);
			}
		});
	}

	document.addEventListener('DOMContentLoaded', observeWidgets);

	// Elementor editor live preview support.
	if (typeof elementorFrontend !== 'undefined') {
		elementorFrontend.hooks.addAction('frontend/element_ready/global', function ($scope) {
			const el = $scope[0];
			if (el) {
				initAll(el);
			}
		});

		// Re-init on widget settings change in editor.
		if (window.elementor && elementor.on) {
			elementor.on('preview:loaded', function () {
				observeWidgets();
			});
		}
	}

	window.AnimatorWidget = { initAll, initWidget };
})();

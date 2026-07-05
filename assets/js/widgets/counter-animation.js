window.AnimatorWidgets = window.AnimatorWidgets || {};

window.AnimatorWidgets['counter-animation'] = function (el, config) {
	const numberEl = el.querySelector('.aw-counter-number');
	if (!numberEl) {
		return;
	}

	const start = parseFloat(el.dataset.start) || 0;
	const end = parseFloat(el.dataset.end) || 1000;
	const useSeparator = el.dataset.separator === 'yes';

	function formatNumber(val) {
		const rounded = Math.round(val);
		if (useSeparator) {
			return rounded.toLocaleString();
		}
		return String(rounded);
	}

	function animate() {
		if (typeof gsap !== 'undefined') {
			const counter = { val: start };
			const animConfig = {
				val: end,
				duration: config.duration || 2,
				ease: config.easing || 'power2.out',
				delay: config.delay || 0,
				onUpdate: () => {
					numberEl.textContent = formatNumber(counter.val);
				},
			};

			if (typeof ScrollTrigger !== 'undefined' && config.enabled !== false) {
				gsap.registerPlugin(ScrollTrigger);
				animConfig.scrollTrigger = {
					trigger: el,
					start: config.trigger || 'top 80%',
					toggleActions: 'play none none none',
				};
			}

			gsap.to(counter, animConfig);
		} else {
			numberEl.textContent = formatNumber(end);
		}
	}

	animate();
};

window.AnimatorWidgets = window.AnimatorWidgets || {};

window.AnimatorWidgets['scroll-parallax'] = function (el, config) {
	if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') {
		return;
	}

	gsap.registerPlugin(ScrollTrigger);

	const layers = el.querySelectorAll('.aw-parallax-layer');

	layers.forEach((layer) => {
		const speed = parseFloat(layer.dataset.speed) || 50;
		const direction = layer.dataset.direction || 'y';
		const prop = direction === 'x' ? 'x' : 'y';
		const value = speed;

		const scrollConfig = {
			trigger: el,
			start: config.trigger || 'top bottom',
			end: 'bottom top',
			scrub: config.scrub || true,
		};

		if (config.pin) {
			scrollConfig.pin = el;
		}

		gsap.to(layer, {
			[prop]: value,
			ease: 'none',
			scrollTrigger: scrollConfig,
		});
	});
};

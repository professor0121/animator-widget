window.AnimatorWidgets = window.AnimatorWidgets || {};

window.AnimatorWidgets['split-text'] = function (el, config) {
	if (typeof gsap === 'undefined') {
		return;
	}

	const text = el.textContent.trim();
	const splitBy = el.dataset.splitBy || 'words';
	const animType = el.dataset.animationType || 'fadeUp';

	let units;
	if (splitBy === 'chars') {
		units = text.split('');
	} else if (splitBy === 'lines') {
		units = text.split('\n');
	} else {
		units = text.split(/\s+/);
	}

	el.innerHTML = '';
	el.style.visibility = 'visible';

	const spans = units.map((unit, i) => {
		const span = document.createElement('span');
		span.className = 'aw-split-unit aw-inline-block';
		span.textContent = splitBy === 'words' && i < units.length - 1 ? unit + '\u00A0' : unit;
		span.style.opacity = '0';
		el.appendChild(span);
		return span;
	});

	const fromVars = { opacity: 0 };
	const toVars = { opacity: 1, duration: config.duration || 1, ease: config.easing || 'power2.out', stagger: config.stagger || 0.05 };

	switch (animType) {
		case 'fadeDown':
			fromVars.y = -30;
			toVars.y = 0;
			break;
		case 'fadeLeft':
			fromVars.x = 30;
			toVars.x = 0;
			break;
		case 'fadeRight':
			fromVars.x = -30;
			toVars.x = 0;
			break;
		case 'scale':
			fromVars.scale = 0.5;
			toVars.scale = 1;
			break;
		default:
			fromVars.y = 30;
			toVars.y = 0;
	}

	if (typeof ScrollTrigger !== 'undefined' && config.enabled !== false) {
		gsap.registerPlugin(ScrollTrigger);
		gsap.from(spans, {
			...fromVars,
			...toVars,
			delay: config.delay || 0,
			scrollTrigger: {
				trigger: el,
				start: config.trigger || 'top 80%',
				toggleActions: 'play none none none',
			},
		});
	} else {
		gsap.from(spans, { ...fromVars, ...toVars, delay: config.delay || 0 });
	}
};

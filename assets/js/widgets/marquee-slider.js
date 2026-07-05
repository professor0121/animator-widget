window.AnimatorWidgets = window.AnimatorWidgets || {};

window.AnimatorWidgets['marquee-slider'] = function (el) {
	const track = el.querySelector('.aw-marquee-track');
	if (!track) {
		return;
	}

	const direction = el.dataset.direction || 'left';
	const speed = parseFloat(el.dataset.speed) || 20;
	const pauseHover = el.dataset.pauseHover === 'yes';

	track.style.display = 'flex';
	track.style.width = 'max-content';
	track.style.animation = `aw-marquee-${direction} ${speed}s linear infinite`;

	if (pauseHover) {
		el.addEventListener('mouseenter', () => {
			track.style.animationPlayState = 'paused';
		});
		el.addEventListener('mouseleave', () => {
			track.style.animationPlayState = 'running';
		});
	}
};

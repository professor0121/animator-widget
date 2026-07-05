window.AnimatorWidgets = window.AnimatorWidgets || {};

window.AnimatorWidgets['text-typewriter'] = function (el) {
	const textEl = el.querySelector('.aw-typewriter-text');
	if (!textEl) {
		return;
	}

	let phrases;
	try {
		phrases = JSON.parse(el.dataset.phrases || '[]');
	} catch {
		phrases = [];
	}

	if (!phrases.length) {
		return;
	}

	const typeSpeed = parseInt(el.dataset.typeSpeed, 10) || 80;
	const deleteSpeed = parseInt(el.dataset.deleteSpeed, 10) || 40;
	const pause = parseFloat(el.dataset.pause) || 2;
	let phraseIndex = 0;
	let charIndex = 0;
	let isDeleting = false;

	function tick() {
		const current = phrases[phraseIndex];

		if (isDeleting) {
			textEl.textContent = current.substring(0, charIndex - 1);
			charIndex--;
		} else {
			textEl.textContent = current.substring(0, charIndex + 1);
			charIndex++;
		}

		let speed = isDeleting ? deleteSpeed : typeSpeed;

		if (!isDeleting && charIndex === current.length) {
			speed = pause * 1000;
			isDeleting = true;
		} else if (isDeleting && charIndex === 0) {
			isDeleting = false;
			phraseIndex = (phraseIndex + 1) % phrases.length;
		}

		setTimeout(tick, speed);
	}

	tick();
};

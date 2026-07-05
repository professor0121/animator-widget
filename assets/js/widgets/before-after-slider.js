window.AnimatorWidgets = window.AnimatorWidgets || {};

window.AnimatorWidgets['before-after-slider'] = function (el) {
	const handle = el.querySelector('.aw-ba-handle');
	const clip = el.querySelector('.aw-before-clip');
	if (!handle || !clip) {
		return;
	}

	let position = parseFloat(el.dataset.initialPosition) || 50;
	let isDragging = false;

	function setPosition(percent) {
		position = Math.max(0, Math.min(100, percent));
		handle.style.left = position + '%';
		clip.style.clipPath = `inset(0 ${100 - position}% 0 0)`;
	}

	function onMove(clientX) {
		const rect = el.getBoundingClientRect();
		const percent = ((clientX - rect.left) / rect.width) * 100;
		setPosition(percent);
	}

	handle.addEventListener('mousedown', (e) => {
		isDragging = true;
		e.preventDefault();
	});

	document.addEventListener('mousemove', (e) => {
		if (isDragging) {
			onMove(e.clientX);
		}
	});

	document.addEventListener('mouseup', () => {
		isDragging = false;
	});

	el.addEventListener('touchstart', (e) => {
		isDragging = true;
		onMove(e.touches[0].clientX);
	}, { passive: true });

	el.addEventListener('touchmove', (e) => {
		if (isDragging) {
			onMove(e.touches[0].clientX);
		}
	}, { passive: true });

	el.addEventListener('touchend', () => {
		isDragging = false;
	});

	setPosition(position);
};

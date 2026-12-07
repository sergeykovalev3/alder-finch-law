(function () {
	/* Full-screen mobile menu */
	var root = document.documentElement;
	var btn = document.querySelector('.nav-toggle');
	var nav = document.getElementById('site-nav');
	function setMenu(open) {
		// Measure the scrollbar before it disappears so the page does not shift sideways.
		if (open) { root.style.setProperty('--sbw', (window.innerWidth - root.clientWidth) + 'px'); }
		nav.classList.toggle('is-open', open);
		root.classList.toggle('menu-open', open);
		btn.setAttribute('aria-expanded', open ? 'true' : 'false');
		if (!open) { root.style.removeProperty('--sbw'); }
	}
	if (btn && nav) {
		btn.addEventListener('click', function () { setMenu(!nav.classList.contains('is-open')); });
		nav.addEventListener('click', function (e) { if (e.target.closest('a')) setMenu(false); });
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && nav.classList.contains('is-open')) { setMenu(false); btn.focus(); } });
		window.addEventListener('resize', function () { if (window.innerWidth > 960 && nav.classList.contains('is-open')) setMenu(false); });
	}

	/* FAQ accordion (animation is pure CSS) */
	document.querySelectorAll('.faq__q').forEach(function (q) {
		q.addEventListener('click', function () {
			var item = q.closest('.faq__item');
			var open = item.classList.toggle('is-open');
			q.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	});
})();

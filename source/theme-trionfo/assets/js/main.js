/* Trionfo — navigation mobile, filtres du menu, consentement cookies (RGPD/CNIL). */
(function () {
	'use strict';
	var KEY = 'trionfo_consent_v1';
	var MAX_AGE = 1000 * 60 * 60 * 24 * 182; // 6 mois (recommandation CNIL).
	var CFG = {};
	try { CFG = JSON.parse((document.getElementById('trionfo-config') || {}).textContent || '{}') || {}; } catch (e) { CFG = {}; }

	// Navigation mobile
	var toggle = document.querySelector('.nav-toggle');
	var nav = document.getElementById('nav-principale');
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var open = nav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			toggle.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
		});
		nav.addEventListener('click', function (e) {
			if (e.target.closest('a') && nav.classList.contains('is-open')) { toggle.click(); }
		});
	}

	// Filtres de la carte
	var chips = document.querySelectorAll('.chip[data-filter]');
	if (chips.length) {
		var empty = document.querySelector('.menu-empty');
		chips.forEach(function (chip) {
			chip.addEventListener('click', function () {
				chips.forEach(function (c) { c.setAttribute('aria-pressed', c === chip ? 'true' : 'false'); });
				var f = chip.getAttribute('data-filter');
				var shown = 0;
				document.querySelectorAll('.menu-cat').forEach(function (cat) {
					var catOk = f === 'all' || f.indexOf('tag:') === 0 || f === 'cat:' + cat.getAttribute('data-cat');
					var visibleItems = 0;
					cat.querySelectorAll('.menu-item').forEach(function (it) {
						var ok = catOk && (f.indexOf('tag:') !== 0 || (' ' + it.getAttribute('data-tags') + ' ').indexOf(' ' + f.slice(4) + ' ') > -1);
						it.hidden = !ok; if (ok) { visibleItems++; }
					});
					cat.hidden = visibleItems === 0; shown += visibleItems;
				});
				if (empty) { empty.hidden = shown > 0; }
			});
		});
	}

	// Consentement
	function read() {
		try {
			var v = JSON.parse(localStorage.getItem(KEY));
			if (v && Date.now() - v.t < MAX_AGE) { return v; }
		} catch (e) {}
		return null;
	}
	function write(maps, analytics) {
		var v = { maps: !!maps, analytics: !!analytics, t: Date.now() };
		try { localStorage.setItem(KEY, JSON.stringify(v)); } catch (e) {}
		apply(v);
		return v;
	}
	function loadMap() {
		document.querySelectorAll('.map[data-map-src]').forEach(function (m) {
			if (m.querySelector('iframe')) { return; }
			var f = document.createElement('iframe');
			f.src = m.getAttribute('data-map-src');
			f.title = CFG.mapTitle || 'Google Maps';
			f.loading = 'lazy';
			f.referrerPolicy = 'strict-origin-when-cross-origin';
			m.innerHTML = '';
			m.appendChild(f);
		});
	}
	var analyticsLoaded = false;
	function loadAnalytics() {
		var src = CFG.analyticsSrc;
		if (src && !/^https:\/\//.test(src) && src.charAt(0) !== '/') { return; }
		if (!src || analyticsLoaded) { return; }
		var s = document.createElement('script');
		s.src = src; s.defer = true; document.head.appendChild(s);
		analyticsLoaded = true;
	}
	function apply(v) {
		if (v.maps) { loadMap(); }
		if (v.analytics) { loadAnalytics(); }
	}

	var banner = document.querySelector('.consent');
	var options = banner && banner.querySelector('.consent__options');
	function show(custom) {
		if (!banner) { return; }
		var v = read() || { maps: false, analytics: false };
		banner.querySelector('input[name="maps"]').checked = v.maps;
		banner.querySelector('input[name="analytics"]').checked = v.analytics;
		options.hidden = !custom;
		banner.querySelector('[data-consent="save"]').hidden = !custom;
		banner.querySelector('[data-consent="custom"]').hidden = !!custom;
		banner.hidden = false;
	}
	function hide() { if (banner) { banner.hidden = true; } }

	if (banner) {
		banner.addEventListener('click', function (e) {
			var b = e.target.closest('[data-consent]');
			if (!b) { return; }
			var a = b.getAttribute('data-consent');
			if (a === 'accept') { write(true, true); hide(); }
			if (a === 'refuse') { write(false, false); hide(); }
			if (a === 'custom') { show(true); }
			if (a === 'save') {
				write(banner.querySelector('input[name="maps"]').checked, banner.querySelector('input[name="analytics"]').checked);
				hide();
			}
		});
	}
	document.querySelectorAll('[data-consent-open]').forEach(function (b) {
		b.addEventListener('click', function () { show(true); });
	});
	document.querySelectorAll('[data-map-accept]').forEach(function (b) {
		b.addEventListener('click', function () {
			var v = read() || { analytics: false };
			write(true, v.analytics);
			hide();
		});
	});

	var current = read();
	if (current) { apply(current); } else { show(false); }
})();

// Carrousel : photo active centrée, transitions douces, glisser à la souris, flèches du clavier.
// Pas de lecture automatique (WCAG 2.2.2).
(function () {
	var track = document.querySelector('[data-gallery-track]');
	if (!track) { return; }
	var slides = Array.prototype.slice.call(track.querySelectorAll('.gallery__slide'));
	var prev = document.querySelector('[data-gallery-prev]');
	var next = document.querySelector('[data-gallery-next]');
	var current = document.querySelector('[data-gallery-current]');
	var bar = document.querySelector('[data-gallery-progress]');
	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var active = 0;

	function centerOf(el) { return el.offsetLeft + el.offsetWidth / 2; }
	function nearest() {
		var mid = track.scrollLeft + track.clientWidth / 2, best = 0, dist = Infinity;
		slides.forEach(function (s, i) {
			var d = Math.abs(centerOf(s) - mid);
			if (d < dist) { dist = d; best = i; }
		});
		return best;
	}
	function go(i, instant) {
		i = Math.max(0, Math.min(slides.length - 1, i));
		track.scrollTo({ left: centerOf(slides[i]) - track.clientWidth / 2, behavior: (reduce || instant) ? 'auto' : 'smooth' });
	}
	function setActive(i) {
		if (i === active && slides[i].classList.contains('is-active')) { return; }
		slides[active].classList.remove('is-active');
		active = i;
		slides[i].classList.add('is-active');
		if (current) { current.textContent = i + 1; }
		if (bar) { bar.style.width = ((i + 1) / slides.length * 100) + '%'; }
		if (prev) { prev.disabled = i === 0; }
		if (next) { next.disabled = i === slides.length - 1; }
	}
	var raf;
	track.addEventListener('scroll', function () {
		cancelAnimationFrame(raf);
		raf = requestAnimationFrame(function () { setActive(nearest()); });
	}, { passive: true });

	if (prev) { prev.addEventListener('click', function () { go(active - 1); }); }
	if (next) { next.addEventListener('click', function () { go(active + 1); }); }
	track.addEventListener('keydown', function (e) {
		if (e.key === 'ArrowRight') { e.preventDefault(); go(active + 1); }
		if (e.key === 'ArrowLeft') { e.preventDefault(); go(active - 1); }
		if (e.key === 'Home') { e.preventDefault(); go(0); }
		if (e.key === 'End') { e.preventDefault(); go(slides.length - 1); }
	});
	slides.forEach(function (s, i) {
		s.addEventListener('click', function () { if (!moved && i !== active) { go(i); } });
	});

	// Glisser à la souris (le tactile utilise le défilement natif).
	var down = false, startX = 0, startLeft = 0, moved = false;
	track.addEventListener('pointerdown', function (e) {
		if (e.pointerType !== 'mouse' || e.button !== 0) { return; }
		down = true; moved = false; startX = e.clientX; startLeft = track.scrollLeft;
		track.classList.add('is-dragging');
	});
	window.addEventListener('pointermove', function (e) {
		if (!down) { return; }
		var dx = e.clientX - startX;
		if (Math.abs(dx) > 4) { moved = true; }
		track.scrollLeft = startLeft - dx;
	});
	window.addEventListener('pointerup', function () {
		if (!down) { return; }
		down = false;
		track.classList.remove('is-dragging');
		go(nearest());
		setTimeout(function () { moved = false; }, 0);
	});

	window.addEventListener('resize', function () { go(active, true); });
	setActive(0);
	go(0, true);
})();

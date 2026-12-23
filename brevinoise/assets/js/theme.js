/* La Brévinoise — interactions du site : menu mobile, recherche, filtres, fenêtres d'infos. */
(function () {
	'use strict';
	var $ = function (id) { return document.getElementById(id); };

	/* Menu mobile */
	var burger = $('burger'), menu = $('menu');
	if (burger && menu) {
		burger.addEventListener('click', function () {
			var o = menu.classList.toggle('open');
			burger.setAttribute('aria-expanded', String(o));
		});
	}

	/* Recherche et filtres des pages Jeux, BD, Escape Box */
	var q = $('q'), kinds = $('kinds'), list = $('list'), kind = '';
	function filter() {
		if (!list) return;
		var t = q ? q.value.toLowerCase().trim() : '', shown = 0;
		list.querySelectorAll('.card').forEach(function (c) {
			var ok = (!t || (c.dataset.search || '').indexOf(t) > -1) && (!kind || c.dataset.kind === kind);
			c.hidden = !ok; if (ok) shown++;
		});
		var nr = $('noresult'); if (nr) nr.hidden = shown > 0;
	}
	if (q) q.addEventListener('input', filter);
	if (kinds) kinds.addEventListener('click', function (e) {
		var b = e.target.closest('.chip'); if (!b) return;
		kind = b.dataset.k;
		kinds.querySelectorAll('.chip').forEach(function (c) { c.classList.toggle('on', c === b); });
		filter();
	});

	/* Fenêtre d'infos : survol = petite fenêtre à côté ; clic ou toucher = grande fenêtre au centre.
	   Exception : un élément [data-pop] qui est un lien (<a>, ex. adhérents) garde la petite fenêtre au survol,
	   mais le clic suit le lien au lieu d'ouvrir la grande fenêtre. */
	var pop = document.createElement('div'), bg = document.createElement('div');
	pop.className = 'pop'; pop.hidden = true; pop.setAttribute('role', 'dialog'); pop.id = 'pop';
	bg.className = 'popbg'; bg.hidden = true;
	document.body.appendChild(bg); document.body.appendChild(pop);
	var timer = 0, owner = null, canHover = window.matchMedia('(hover: hover) and (pointer: fine)');
	function content(el) { var tp = $('pop-' + el.dataset.pop); return tp ? tp.innerHTML : ''; }
	function hide() {
		clearTimeout(timer); pop.hidden = true; bg.hidden = true; pop.className = 'pop'; pop.removeAttribute('aria-modal');
		if (owner && pop.contains(document.activeElement)) owner.focus();
		owner = null;
	}
	function showFloat(el) {
		var html = content(el); if (!html) return;
		owner = el; pop.className = 'pop float'; pop.innerHTML = html; pop.hidden = false; bg.hidden = true;
		var r = el.getBoundingClientRect(), pw = pop.offsetWidth, ph = pop.offsetHeight, m = 12, W = window.innerWidth, H = window.innerHeight, left;
		if (r.right + m + pw <= W - 8) left = r.right + m;
		else if (r.left - m - pw >= 8) left = r.left - m - pw;
		else left = Math.max(8, Math.min(W - pw - 8, r.left + (r.width - pw) / 2));
		pop.style.left = left + 'px';
		pop.style.top = Math.max(8, Math.min(H - ph - 8, r.top + (r.height - ph) / 2)) + 'px';
	}
	function showModal(el) {
		var html = content(el); if (!html) return;
		clearTimeout(timer); owner = el; pop.className = 'pop modal'; pop.style.left = pop.style.top = '';
		pop.innerHTML = '<button class="pclose" aria-label="Fermer">✕</button>' + html;
		pop.setAttribute('aria-modal', 'true');
		pop.hidden = false; bg.hidden = false; pop.querySelector('.pclose').focus();
	}
	document.addEventListener('mouseover', function (e) {
		if (!canHover.matches || pop.classList.contains('modal')) return;
		var t = e.target.closest('[data-pop]');
		if (t) { clearTimeout(timer); if (owner !== t) timer = setTimeout(function () { showFloat(t); }, 120); }
		else if (e.target.closest('#pop')) clearTimeout(timer);
		else if (owner) { clearTimeout(timer); timer = setTimeout(hide, 220); }
	});
	document.addEventListener('click', function (e) {
		if (e.target.closest('.pclose') || e.target === bg) return hide();
		if (e.target.closest('#pop')) return;
		var t = e.target.closest('[data-pop]');
		if (t && t.tagName === 'A') return hide();
		if (t) showModal(t); else if (!pop.hidden) hide();
	});
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && !pop.hidden) return hide();
		/* Grande fenêtre : la touche Tab reste dans la fenêtre tant qu'elle est ouverte. */
		if (e.key === 'Tab' && pop.classList.contains('modal')) {
			var f = [].filter.call(pop.querySelectorAll('a[href], button, input, select, textarea, [tabindex]:not([tabindex="-1"])'), function (x) { return !x.disabled && x.offsetParent !== null; });
			if (!f.length) return;
			var first = f[0], last = f[f.length - 1];
			if (!pop.contains(document.activeElement)) { e.preventDefault(); first.focus(); }
			else if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
			else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
			return;
		}
		var t = e.target.closest && e.target.closest('[data-pop]');
		if (t && t.tagName !== 'A' && (e.key === 'Enter' || e.key === ' ')) { e.preventDefault(); showModal(t); }
	});
	window.addEventListener('scroll', function () { if (pop.classList.contains('float')) hide(); }, { passive: true });
	/* Page de présentation : onglets Images / Vidéo, carrousel, vidéo chargée à l'ouverture de l'onglet */
	document.querySelectorAll('[data-carousel]').forEach(function (c) {
		var track = c.querySelector('.car-track'), prev = c.querySelector('.prev'), next = c.querySelector('.next');
		var count = c.parentNode.querySelector('.car-count'), slides = track.children;
		var calm = window.matchMedia('(prefers-reduced-motion: reduce)');
		function idx() { var w = track.clientWidth; return w ? Math.round(track.scrollLeft / w) : 0; }
		function update() {
			var n = slides.length, i = Math.min(n - 1, Math.max(0, idx()));
			if (count) count.textContent = (i + 1) + ' / ' + n;
			if (prev) prev.disabled = i <= 0;
			if (next) next.disabled = i >= n - 1;
			c.classList.toggle('single', n < 2);
			if (count) count.hidden = n < 2;
		}
		function go(d) { track.scrollTo({ left: (idx() + d) * track.clientWidth, behavior: calm.matches ? 'auto' : 'smooth' }); }
		if (prev) prev.addEventListener('click', function () { go(-1); });
		if (next) next.addEventListener('click', function () { go(1); });
		track.addEventListener('scroll', function () { window.requestAnimationFrame(update); }, { passive: true });
		track.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowRight') { e.preventDefault(); go(1); }
			else if (e.key === 'ArrowLeft') { e.preventDefault(); go(-1); }
		});
		window.addEventListener('resize', update);
		c.update = update; update();
	});
	/* Événements d'une newsletter : une fenêtre de « size » événements ; ˄ ˅ la décalent d'un événement.
	   Le premier se replie pendant que le suivant se déplie (transition CSS sur .news-item.off). */
	document.querySelectorAll('[data-news]').forEach(function (box) {
		var items = [].slice.call(box.querySelectorAll('.news-item')), size = parseInt(box.dataset.size, 10) || 1;
		var nav = box.querySelector('.news-nav'), first = parseInt(box.dataset.first, 10) || 0;
		if (!nav || items.length <= size) return;
		var prev = nav.querySelector('.news-prev'), next = nav.querySelector('.news-next'), count = nav.querySelector('.news-count');
		function show() {
			items.forEach(function (li, i) {
				var on = i >= first && i < first + size;
				li.classList.toggle('off', !on);
				li.classList.toggle('before', i < first);
				li.inert = !on;
				if (on) li.removeAttribute('aria-hidden'); else li.setAttribute('aria-hidden', 'true');
			});
			var focused = document.activeElement;
			prev.disabled = first <= 0;
			next.disabled = first + size >= items.length;
			if (focused === prev && prev.disabled) next.focus();
			else if (focused === next && next.disabled) prev.focus();
			count.textContent = (size > 1 ? (first + 1) + '–' + (first + size) : (first + 1)) + ' sur ' + items.length;
		}
		function go(d) { first = Math.max(0, Math.min(items.length - size, first + d)); show(); }
		prev.addEventListener('click', function () { go(-1); });
		next.addEventListener('click', function () { go(1); });
		nav.hidden = false;
		show();
	});

	/* Newsletter de l'accueil : ‹ › affichent la newsletter du mois précédent ou suivant.
	   Les newsletters sont empilées (style.css) ; celle qui part glisse d'un côté, celle qui arrive vient de l'autre.
	   Les images des autres mois ne se chargent qu'à l'approche (data-src). */
	document.querySelectorAll('[data-nl]').forEach(function (box) {
		var panels = [].slice.call(box.querySelectorAll('.nl-panel')), cur = 0;
		var prev = box.querySelector('.nl-prev'), next = box.querySelector('.nl-next'), label = box.querySelector('.nl-month');
		panels.forEach(function (p, i) { if (p.classList.contains('is-on')) cur = i; });
		if (panels.length < 2) return;
		function load(i) {
			if (!panels[i]) return;
			panels[i].querySelectorAll('img[data-src]').forEach(function (im) { im.src = im.getAttribute('data-src'); im.removeAttribute('data-src'); });
		}
		function show() {
			panels.forEach(function (p, i) {
				p.classList.toggle('is-on', i === cur);
				p.classList.toggle('is-left', i < cur);
				p.classList.toggle('is-right', i > cur);
				p.inert = i !== cur;
				if (i === cur) p.removeAttribute('aria-hidden'); else p.setAttribute('aria-hidden', 'true');
			});
			label.textContent = panels[cur].dataset.month;
			var focused = document.activeElement;
			prev.disabled = cur <= 0;
			next.disabled = cur >= panels.length - 1;
			prev.setAttribute('aria-label', 'Newsletter précédente' + (cur > 0 ? ' : ' + panels[cur - 1].dataset.month : ''));
			next.setAttribute('aria-label', 'Newsletter suivante' + (cur < panels.length - 1 ? ' : ' + panels[cur + 1].dataset.month : ''));
			if (focused === prev && prev.disabled) next.focus();
			else if (focused === next && next.disabled) prev.focus();
			load(cur); load(cur - 1); load(cur + 1);
		}
		function go(d) { cur = Math.max(0, Math.min(panels.length - 1, cur + d)); show(); }
		prev.addEventListener('click', function () { go(-1); });
		next.addEventListener('click', function () { go(1); });
		/* Écran tactile : glisser vers la gauche = mois suivant, vers la droite = mois précédent. */
		var x0 = null, y0 = null, stack = box.querySelector('.nl-stack');
		stack.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; y0 = e.touches[0].clientY; }, { passive: true });
		stack.addEventListener('touchend', function (e) {
			if (x0 === null) return;
			var dx = e.changedTouches[0].clientX - x0, dy = e.changedTouches[0].clientY - y0;
			x0 = null;
			if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy) * 1.5) go(dx < 0 ? 1 : -1);
		}, { passive: true });
		prev.hidden = next.hidden = false;
		show();
	});
	var medias = document.querySelector('.medias');
	if (medias) {
		var tabs = [].slice.call(medias.querySelectorAll('[role=tab]'));
		var panels = [].slice.call(medias.querySelectorAll('[role=tabpanel]'));
		var openTab = function (name, focus) {
			tabs.forEach(function (t) {
				var on = t.id === 'tab-' + name;
				t.classList.toggle('on', on); t.setAttribute('aria-selected', String(on)); t.tabIndex = on ? 0 : -1;
				if (on && focus) t.focus();
			});
			panels.forEach(function (p) { p.hidden = p.id !== name; });
			var f = medias.querySelector('#' + name + ' iframe[data-src]');
			if (f) { f.src = f.getAttribute('data-src'); f.removeAttribute('data-src'); }
			var c = medias.querySelector('#' + name + ' [data-carousel]');
			if (c && c.update) c.update();
		};
		tabs.forEach(function (t, i) {
			t.addEventListener('click', function () { openTab(t.id.replace('tab-', '')); });
			t.addEventListener('keydown', function (e) {
				var d = e.key === 'ArrowRight' ? 1 : (e.key === 'ArrowLeft' ? -1 : 0);
				if (!d) return;
				e.preventDefault();
				openTab(tabs[(i + d + tabs.length) % tabs.length].id.replace('tab-', ''), true);
			});
		});
		var fromHash = function () {
			var h = location.hash.replace('#', '');
			if (h && /^[a-z]+$/.test(h) && medias.querySelector('#' + h + '[role=tabpanel]')) { openTab(h); medias.scrollIntoView(); return true; }
			return false;
		};
		if (!fromHash()) openTab(tabs[0].id.replace('tab-', ''));
		window.addEventListener('hashchange', fromHash);
	}
})();

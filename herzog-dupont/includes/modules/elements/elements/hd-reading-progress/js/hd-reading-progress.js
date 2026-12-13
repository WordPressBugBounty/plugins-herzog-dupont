/* Herzog Dupont for YOOtheme Pro Copyright (C) 2026 Thomas Weidlich GNU GPL v3 */

UIkit.util.ready(() => {

	const elements = UIkit.util.$$('.hd-reading-progress');

	if (!elements.length) {
		return;
	}

	// Reads a number from an attribute. A missing or empty attribute is not a number.
	const number = (el, name) => {
		const value = el.getAttribute(name);
		return value === null || value.trim() === '' ? NaN : Number(value);
	};

	// Returns the article of an element. An invalid or unmatched article selector falls
	// back to the main content of the theme.
	const getArticle = el => {

		let article = null;

		try {
			article = document.querySelector(el.getAttribute('data-article-selector') || '#tm-main');
		} catch (e) {
			// An invalid selector matches nothing
		}

		return article || document.querySelector('#tm-main') || document.body;

	};

	// Counts the words of an article in the same way as the element template: letters and
	// digits form a word, an apostrophe or a hyphen inside a word doesn't split it, and
	// every text node is counted on its own.
	const countWords = article => {

		const walker = document.createTreeWalker(article, NodeFilter.SHOW_TEXT, {
			acceptNode: node => node.parentElement && node.parentElement.closest('script, style, template, noscript, .hd-reading-progress')
				? NodeFilter.FILTER_REJECT
				: NodeFilter.FILTER_ACCEPT
		});

		let wordCount = 0;

		while (walker.nextNode()) {
			const words = walker.currentNode.nodeValue.match(/[\p{L}\p{N}]+(?:['’-][\p{L}\p{N}]+)*/gu);
			wordCount += words ? words.length : 0;
		}

		return wordCount;

	};

	// Formats a number for the language of the page.
	const format = number => {
		try {
			return new Intl.NumberFormat(document.documentElement.lang || undefined).format(number);
		} catch (e) {
			return String(number);
		}
	};

	// Returns the singular or plural text with the number in place of %s.
	const text = (number, singular, plural, formatted = String(number)) =>
		((number === 1 ? singular : plural) || '').replace('%s', formatted);

	const bars = [];

	elements.forEach(el => {

		const article        = getArticle(el),
		      readingTimeEl  = UIkit.util.$('.el-reading-time', el),
		      wordCountEl    = UIkit.util.$('.el-word-count', el),
		      bar            = UIkit.util.$('.hd-reading-progress-bar', el);

		// The word count from the server, or counted here if the server doesn't know it.
		let wordCount = wordCountEl ? number(wordCountEl, 'data-word-count') : NaN;

		const getWordCount = () => {

			if (!Number.isFinite(wordCount)) {
				wordCount = countWords(article);
			}

			return wordCount;

		};

		// The reading velocity is only set if the server left the reading time open.
		if (readingTimeEl && readingTimeEl.hasAttribute('data-reading-velocity')) {

			const readingVelocity = Math.max(1, number(readingTimeEl, 'data-reading-velocity') || 250),
			      // The reading time in minutes is rounded up and at least one minute.
			      readingTime     = Math.max(1, Math.ceil(getWordCount() / readingVelocity));

			readingTimeEl.textContent = text(
				readingTime,
				readingTimeEl.getAttribute('data-reading-time-singular'),
				readingTimeEl.getAttribute('data-reading-time-plural')
			);

		}

		if (wordCountEl) {

			wordCountEl.textContent = text(
				getWordCount(),
				wordCountEl.getAttribute('data-word-count-singular'),
				wordCountEl.getAttribute('data-word-count-plural'),
				format(getWordCount())
			);

		}

		if (bar) {

			bars.push({
				el,
				article,
				bar,
				barValue: UIkit.util.$('.hd-reading-progress-bar-value', bar),
				barPosition: bar.getAttribute('data-bar-position') === 'bottom' ? 'bottom' : 'header',
				barOffset: number(bar, 'data-bar-offset') || 0
			});

			// A fixed position doesn't work inside an ancestor with a transform, for
			// example a parallax or an animation, so the bar moves to the end of the page.
			document.body.appendChild(bar);

		}

	});

	if (!bars.length) {
		return;
	}

	const headers = UIkit.util.$$('.tm-header-mobile, .tm-header');

	// Returns the bottom edge of the header in the viewport. It is 0 once the header has
	// left the viewport, and it follows a sticky navbar while it shrinks or slides out.
	const getHeaderBottom = () => {

		// Either the mobile or the desktop header is shown
		const header   = headers.find(header => header.getClientRects().length),
		      sticky   = header ? UIkit.util.$('[uk-sticky], [data-uk-sticky]', header) : null,
		      // The toolbar of logged in users covers the top of the viewport (WordPress)
		      adminBar = document.getElementById('wpadminbar');

		return Math.max(
			0,
			header ? header.getBoundingClientRect().bottom : 0,
			sticky ? sticky.getBoundingClientRect().bottom : 0,
			adminBar ? adminBar.getBoundingClientRect().bottom : 0
		);

	};

	// the window outlives an element that is replaced in the builder, so its listeners are removed
	const controller = new AbortController(),
	      observer   = 'ResizeObserver' in window ? new ResizeObserver(() => request()) : null;

	let frame    = 0,
	    animated = 0;

	const request = () => {
		if (!frame) {
			frame = requestAnimationFrame(update);
		}
	};

	const update = () => {

		frame = 0;

		// The bar of a replaced element is at the end of the page, so it is removed with it.
		for (let i = bars.length - 1; i >= 0; i--) {
			if (!bars[i].el.isConnected) {
				bars[i].bar.remove();
				bars.splice(i, 1);
			}
		}

		if (!bars.length) {
			controller.abort();
			observer?.disconnect();
			return;
		}

		// Only one bar per page: the bar of the first element that is shown. An element
		// can be hidden by its visibility setting.
		const active = bars.find(({ el }) => el.getClientRects().length);

		bars.forEach(item => {
			item.bar.hidden = item !== active;
		});

		if (active) {

			const { article, bar, barValue, barPosition, barOffset } = active;

			const headerBottom = getHeaderBottom(),
			      rect         = article.getBoundingClientRect(),
			      // The article is read from the moment its top reaches the header until
			      // its bottom reaches the bottom of the viewport.
			      range        = rect.height - (window.innerHeight - headerBottom);

			let progress;

			if (range > 0) {
				progress = Math.min(Math.max((headerBottom - rect.top) / range, 0), 1);
			} else {
				// The article is shorter than the viewport
				progress = rect.top <= headerBottom ? 1 : 0;
			}

			barValue.style.transform = `scaleX(${progress})`;

			if (barPosition === 'header') {
				bar.style.setProperty('--hd-reading-progress-top', `${headerBottom + barOffset}px`);
			}

		}

		// The sticky navbar slides in and out without the page being scrolled, so the bar
		// follows it on every frame until the animation has ended.
		if (performance.now() < animated) {
			request();
		}

	};

	const { signal } = controller;

	window.addEventListener('scroll', request, { passive: true, signal });
	window.addEventListener('resize', request, { passive: true, signal });
	window.addEventListener('load', request, { signal });

	headers.forEach(header => {

		header.addEventListener('animationstart', () => {
			// The limit ends the loop if the end of the animation is never reported
			animated = performance.now() + 1000;
			request();
		}, { signal });

		['animationend', 'animationcancel'].forEach(type => {
			header.addEventListener(type, () => {
				animated = 0;
				request();
			}, { signal });
		});

	});

	// Images that load late, accordions or a navbar that changes its height on scroll
	// change the range without a scroll or resize event.
	if (observer) {

		bars.forEach(({ article }) => observer.observe(article));

		headers.forEach(header => {
			observer.observe(header);
			UIkit.util.$$('[uk-sticky], [data-uk-sticky]', header).forEach(sticky => observer.observe(sticky));
		});

	}

	update();

});

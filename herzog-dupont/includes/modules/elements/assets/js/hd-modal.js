/* Herzog Dupont for YOOtheme Pro Copyright (C) 2026 Thomas Weidlich GNU GPL v3 */

UIkit.util.ready(() => {

	// Elements a modal took from the page, each with the comment that marks where it was.
	const moved = new WeakMap();

	const isModal = el => el instanceof Element && el.hasAttribute('data-hd-modal');

	// A selector comes from a setting and may be invalid, which counts as no match.
	const query = selector => {
		try {
			return Array.from(document.querySelectorAll(selector));
		} catch (e) {
			return [];
		}
	};

	const show = modal => {
		// An interrupted transition rejects the promise, which needs no handling.
		Promise.resolve(UIkit.modal(modal).show()).catch(() => {});
	};

	// Whether the cookie says that the modal was shown before.
	const shownOnce = modal => {
		const cookieName = modal.getAttribute('data-cookie-name');
		return modal.hasAttribute('data-show-once')
			&& cookieName !== null
			&& document.cookie.split('; ').includes(`${cookieName}=1`);
	};

	const setCookie = modal => {
		const cookieName = modal.getAttribute('data-cookie-name');

		if (!modal.hasAttribute('data-show-once') || !cookieName) {
			return;
		}

		// Without a lifetime the cookie lasts for the browser session.
		const cookieExpires = Number(modal.getAttribute('data-cookie-expires'));
		const maxAge = Number.isFinite(cookieExpires) && cookieExpires > 0
			? `; max-age=${Math.round(cookieExpires * 86400)}`
			: '';

		document.cookie = `${cookieName}=1; path=/; SameSite=Lax${maxAge}`;
	};

	// Moves the elements matching the selector into the modal.
	const moveIn = modal => {
		const selector = modal.getAttribute('data-selector');
		const content = modal.querySelector('.hd-modal-selector');

		if (!selector || !content) {
			return;
		}

		const elements = moved.get(modal) ?? [];

		query(selector)
			// An element that contains the modal cannot be moved into it.
			.filter(el => !modal.contains(el) && !el.contains(modal))
			.forEach(el => {
				const placeholder = document.createComment('hd-modal');
				el.before(placeholder);
				content.append(el);
				elements.push({ el, placeholder });
			});

		moved.set(modal, elements);
	};

	// Puts the elements back where they were, so that they can be edited in the customizer.
	const moveOut = modal => {
		(moved.get(modal) ?? []).forEach(({ el, placeholder }) => {
			if (placeholder.isConnected) {
				placeholder.replaceWith(el);
			}
		});

		moved.delete(modal);
	};

	// Modals that were copied in the builder, or added in the same builder session, share
	// their ID. An ID must be unique on the page, so a repeated one gets a suffix.
	query('[data-hd-modal]').forEach(modal => {
		const id = modal.id;

		// The first element with an ID keeps it.
		if (id === '' || document.getElementById(id) === modal) {
			return;
		}

		let suffix = 2;

		while (document.getElementById(`${id}-${suffix}`) !== null) {
			suffix++;
		}

		modal.id = `${id}-${suffix}`;

		// A cookie name derived from the ID follows it, so that each modal is remembered
		// on its own.
		if (modal.getAttribute('data-cookie-name') === id) {
			modal.setAttribute('data-cookie-name', modal.id);
		}

		// The button of the modal has to open this modal and not the first one.
		const button = modal.closest('.hd-modal')?.querySelector(':scope > a[uk-toggle]');

		if (button) {
			button.setAttribute('href', `#${modal.id}`);
		}
	});

	// The events of nested components bubble up as well, so the target is checked.
	document.addEventListener('beforeshow', e => {
		if (isModal(e.target)) {
			moveIn(e.target);
		}
	});

	// The customizer reloads the preview when a setting of the modal changes. The ID of the
	// open modal is kept for the session, so that it can be opened again after the reload.
	const storageKey = 'hd-modal-open';

	const remember = id => {
		try {
			if (id === null) {
				sessionStorage.removeItem(storageKey);
			} else {
				sessionStorage.setItem(storageKey, id);
			}
		} catch (error) {
			// Without storage the modal stays closed after a reload.
		}
	};

	const remembered = () => {
		try {
			return sessionStorage.getItem(storageKey);
		} catch (error) {
			return null;
		}
	};

	document.addEventListener('shown', e => {
		if (!isModal(e.target)) {
			return;
		}

		setCookie(e.target);

		if (e.target.hasAttribute('data-customizer')) {
			remember(e.target.id);
		}
	});

	document.addEventListener('hidden', e => {
		if (isModal(e.target) && e.target.hasAttribute('data-customizer')) {
			moveOut(e.target);
			remember(null);
		}
	});

	// The modal whose ID is the hash of a link or of the page address
	const modalByHash = hash => {
		if (hash.length < 2) {
			return null;
		}

		let id = hash.slice(1);

		try {
			id = decodeURIComponent(id);
		} catch (error) {
			// A malformed hash is used as it is.
		}

		const target = document.getElementById(id);

		return isModal(target) ? target : null;
	};

	// Opens a modal by a link to its ID or by a click on an element matching its trigger
	// selector. The listener runs before UIkit would scroll to the ID.
	document.addEventListener('click', e => {
		if (e.defaultPrevented || !(e.target instanceof Element)) {
			return;
		}

		let modal = null;

		const link = e.target.closest('a[href*="#"]');

		if (link
			&& !link.hasAttribute('uk-toggle')
			&& link.origin === location.origin
			&& link.pathname === location.pathname
			&& link.search === location.search
		) {
			modal = modalByHash(link.hash);
		}

		if (modal === null) {
			modal = query('[data-hd-modal][data-trigger-selector]').find(candidate => {
				try {
					return e.target.closest(candidate.getAttribute('data-trigger-selector')) !== null;
				} catch (error) {
					return false;
				}
			}) ?? null;
		}

		if (modal === null) {
			return;
		}

		e.preventDefault();
		show(modal);
	}, true);

	// In the customizer the modal that was open before the preview reloaded opens again.
	const reopen = document.getElementById(remembered() ?? '');

	if (isModal(reopen) && reopen.hasAttribute('data-customizer')) {
		show(reopen);
	}

	// The element around each modal with a trigger. UIkit moves the modal away when it opens,
	// so the element is looked up while the modal is still inside it.
	const elements = new WeakMap();

	// The visibility settings of the element, or of its section, row or column, hide it on
	// some screen sizes. A hidden element has no boxes, and a trigger does not open its modal.
	const isHidden = modal => elements.get(modal)?.getClientRects().length === 0;

	// A modal opened by a trigger counts as open from the call on. UIkit marks it as open a
	// little later, and a second trigger in between would replace it.
	let opening = null;

	const isOpen = () => opening !== null || document.querySelector('.uk-modal.uk-open') !== null;

	// Modals of triggers that fired while another modal was open, in the order of the triggers
	const queue = [];

	const showNext = () => {
		while (queue.length > 0 && !isOpen()) {
			const modal = queue.shift();

			// The element may be hidden by now, or a modal with the same cookie was shown.
			if (!isHidden(modal) && !shownOnce(modal)) {
				opening = modal;
				show(modal);
			}
		}
	};

	// A trigger does not replace an open modal. Its modal waits until no modal is open.
	const showAutomatic = modal => {
		if (!queue.includes(modal)) {
			queue.push(modal);
		}

		showNext();
	};

	document.addEventListener('shown', e => {
		if (e.target === opening) {
			opening = null;
		}
	});

	// The events of other components bubble up as well, so only modals count.
	document.addEventListener('hidden', e => {
		if (!(e.target instanceof Element) || !e.target.classList.contains('uk-modal')) {
			return;
		}

		if (e.target === opening) {
			opening = null;
		}

		// A modal that opens in place of the closed one, such as a linked modal, goes first.
		setTimeout(showNext, 100);
	});

	// A link from another page, or from another address of this page, opens the modal named
	// in its hash once the page has loaded. UIkit has no option for this, but users often
	// ask for it. Modals of triggers wait until it is closed.
	const linked = modalByHash(location.hash);

	if (linked !== null && !linked.hasAttribute('data-customizer')) {
		opening = linked;
		show(linked);
	}

	// Modals that open when the pointer leaves the page, in the order of the page
	const exitModals = [];

	// Triggers that open the modal by themselves. The modal opened by the link does not open
	// a second time.
	query('[data-hd-modal][data-trigger]').forEach(modal => {

		if (shownOnce(modal) || modal === linked) {
			return;
		}

		// The modal itself is hidden, so the element around it marks the position.
		const el = modal.closest('.hd-modal');

		if (el !== null) {
			elements.set(modal, el);
		}

		const trigger = modal.getAttribute('data-trigger');

		if (trigger === 'pageload') {
			const triggerDelay = Number(modal.getAttribute('data-trigger-delay'));

			setTimeout(
				() => {
					if (!isHidden(modal)) {
						showAutomatic(modal);
					}
				},
				Number.isFinite(triggerDelay) && triggerDelay > 0 ? triggerDelay * 1000 : 0
			);
		}

		if (trigger === 'inview') {
			if (el === null) {
				return;
			}

			const observer = new IntersectionObserver(entries => {
				if (entries.some(entry => entry.isIntersecting)) {
					observer.disconnect();
					showAutomatic(modal);
				}
			});

			observer.observe(el);
		}

		if (trigger === 'exit_intent') {
			exitModals.push(modal);
		}

	});

	// The pointer leaves the page at the top, towards the tabs and the address bar. Each exit
	// opens one modal, so that a second one does not replace the first right away. A modal
	// opens once per page view and not while another modal is open.
	const onMouseleave = e => {
		if (e.clientY > 0 || isOpen()) {
			return;
		}

		// A modal that shares its cookie with one shown before is skipped as well. A hidden
		// element keeps its modal for a later exit, when the window may be wider or narrower.
		const index = exitModals.findIndex(modal => !shownOnce(modal) && !isHidden(modal));

		if (index === -1) {
			if (exitModals.every(shownOnce)) {
				document.documentElement.removeEventListener('mouseleave', onMouseleave);
			}

			return;
		}

		showAutomatic(exitModals.splice(index, 1)[0]);

		if (exitModals.length === 0) {
			document.documentElement.removeEventListener('mouseleave', onMouseleave);
		}
	};

	if (exitModals.length > 0) {
		document.documentElement.addEventListener('mouseleave', onMouseleave);
	}

});

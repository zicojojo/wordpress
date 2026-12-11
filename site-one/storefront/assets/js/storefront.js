(() => {
	'use strict';

	// 1. Newsletter form feedback.
	document.querySelectorAll('.site-newsletter-form').forEach((form) => {
		form.addEventListener('submit', (event) => {
			event.preventDefault();
			const input = form.querySelector('input[type="email"]');
			const feedback = form.parentElement?.querySelector('.site-newsletter-feedback');
			if (!input || !feedback) return;
			const email = input.value.trim();
			feedback.hidden = false;
			if (!email || !input.checkValidity()) {
				feedback.classList.add('is-error');
				feedback.textContent = 'Please enter a valid email address.';
				input.focus();
				return;
			}
			feedback.classList.remove('is-error');
			feedback.textContent = 'Subscribed to store updates and discounts.';
			input.value = '';
		});
	});

	// 2. Cookie Preferences banner persistence.
	const cookieBanner = document.getElementById('vapestore-cookie-banner');
	if (cookieBanner) {
		try {
			if (window.localStorage.getItem('vapestore_cookie_consent')) {
				cookieBanner.hidden = true;
			}
		} catch (e) {}
		cookieBanner.querySelectorAll('[data-cookie-choice]').forEach((btn) => {
			btn.addEventListener('click', () => {
				const choice = btn.getAttribute('data-cookie-choice') || 'necessary';
				try {
					window.localStorage.setItem('vapestore_cookie_consent', choice);
				} catch (e) {}
				cookieBanner.hidden = true;
			});
		});
	}

	// 3. Single product copy-link button.
	document.querySelectorAll('.site-pdp-copy-link').forEach((btn) => {
		btn.addEventListener('click', async () => {
			const url = btn.getAttribute('data-copy-url') || window.location.href;
			try {
				await navigator.clipboard.writeText(url);
				btn.classList.add('is-copied');
				btn.setAttribute('aria-label', 'Link copied');
				setTimeout(() => {
					btn.classList.remove('is-copied');
					btn.setAttribute('aria-label', 'Copy product link');
				}, 1800);
			} catch (e) {}
		});
	});

	// 4. Desktop search clear (X) button.
	document.querySelectorAll('.site-desktop-search').forEach((form) => {
		const input = form.querySelector('input[type="search"]');
		const clearBtn = form.querySelector('.site-desktop-search-clear');
		if (!input || !clearBtn) return;
		const syncClear = () => {
			clearBtn.hidden = input.value.trim().length === 0;
		};
		syncClear();
		input.addEventListener('input', syncClear);
		clearBtn.addEventListener('click', () => {
			input.value = '';
			syncClear();
			input.focus();
		});
	});

	// 5. Header Cart label opens the slide-over Mini-Cart drawer.
	document.querySelectorAll('.site-cart-label').forEach((labelBtn) => {
		labelBtn.addEventListener('click', (event) => {
			event.preventDefault();
			const miniCartBtn = document.querySelector('.site-cart .wc-block-mini-cart__button');
			if (miniCartBtn) {
				miniCartBtn.click();
			} else {
				window.location.href = '/cart/';
			}
		});
	});

	// 6. Product scroll reveal animation matching source cards.
	const cards = Array.from(document.querySelectorAll('.vapestore-product-grid .wc-block-product, .site-pdp-related .wc-block-product'));
	if (cards.length > 0 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches && 'IntersectionObserver' in window) {
		const observer = new IntersectionObserver(
			(entries) => {
				entries.forEach((entry) => {
					if (!entry.isIntersecting) return;
					entry.target.classList.remove('is-reveal-pending');
					entry.target.classList.add('is-revealed');
					observer.unobserve(entry.target);
				});
			},
			{ threshold: 0.05, rootMargin: '0px 0px -24px 0px' }
		);
		cards.forEach((card, idx) => {
			card.style.setProperty('--reveal-delay', `${(idx % 4) * 60}ms`);
			const rect = card.getBoundingClientRect();
			if (rect.top < window.innerHeight * 0.95) {
				card.classList.add('is-revealed');
			} else {
				card.classList.add('is-reveal-pending');
				observer.observe(card);
			}
		});
	}

	// 7. Archive/Search Filters drawer & Grid/List toggle.
	const filtersDrawer = document.getElementById('vapestore-filters-drawer');
	const filtersOpenBtn = document.querySelector('.site-filters-btn');
	if (filtersDrawer && filtersOpenBtn) {
		const closeFilters = () => {
			filtersDrawer.hidden = true;
			filtersOpenBtn.setAttribute('aria-expanded', 'false');
			filtersOpenBtn.focus();
		};
		filtersOpenBtn.addEventListener('click', () => {
			filtersDrawer.hidden = false;
			filtersOpenBtn.setAttribute('aria-expanded', 'true');
			filtersDrawer.querySelector('.site-filters-close')?.focus();
		});
		filtersDrawer.querySelectorAll('[data-filters-close]').forEach((el) => {
			el.addEventListener('click', closeFilters);
		});
		document.addEventListener('keydown', (e) => {
			if (e.key === 'Escape' && !filtersDrawer.hidden) closeFilters();
		});
	}

	const viewBtns = document.querySelectorAll('.site-view-btn[data-view]');
	const archiveGrid = document.querySelector('.site-archive-main .vapestore-product-grid');
	if (viewBtns.length > 0 && archiveGrid) {
		viewBtns.forEach((btn) => {
			btn.addEventListener('click', () => {
				const mode = btn.getAttribute('data-view');
				archiveGrid.classList.toggle('is-list-view', mode === 'list');
				viewBtns.forEach((b) => {
					const active = b === btn;
					b.classList.toggle('is-active', active);
					b.setAttribute('aria-pressed', active ? 'true' : 'false');
				});
			});
		});
	}

	// 8. Live Add-to-Cart Stepper [-  qty  +] synced with WooCommerce Interactivity Cart Store.
	let wcStore = null;

	const getWcStore = async () => {
		if (wcStore) return wcStore;
		try {
			await import('@woocommerce/stores/woocommerce/cart');
			const iapi = await import('@wordpress/interactivity');
			const s = iapi.store('woocommerce');
			if (s && s.state && s.actions) {
				wcStore = s;
				return wcStore;
			}
		} catch (e) {}
		return null;
	};

	const buildCartMap = (items) => {
		const map = new Map();
		if (Array.isArray(items)) {
			items.forEach((item) => {
				if (item && item.id) {
					map.set(Number(item.id), { key: item.key, quantity: Number(item.quantity || 0) });
				}
			});
		}
		return map;
	};

	const renderCardControls = (items) => {
		const cartMap = buildCartMap(items);
		document.querySelectorAll('.wc-block-product').forEach((card) => {
			const wrap = card.querySelector('.wp-block-button, .wc-block-components-product-button');
			const addBtn = card.querySelector('.add_to_cart_button[data-product_id]');
			if (!wrap || !addBtn) return;
			const productId = parseInt(addBtn.getAttribute('data-product_id') || '0', 10);
			if (!productId) return;

			const entry = cartMap.get(productId);
			let stepper = wrap.querySelector('.vapestore-card-qty-stepper');

			if (entry && entry.quantity > 0) {
				addBtn.hidden = true;
				addBtn.style.display = 'none';
				if (!stepper) {
					stepper = document.createElement('div');
					stepper.className = 'vapestore-card-qty-stepper';
					stepper.innerHTML =
						'<button type="button" class="vapestore-card-qty-btn" data-step="-1" aria-label="Decrease quantity">&minus;</button>' +
						'<span class="vapestore-card-qty-val" aria-live="polite"></span>' +
						'<button type="button" class="vapestore-card-qty-btn" data-step="1" aria-label="Increase quantity">+</button>';
					stepper.querySelectorAll('.vapestore-card-qty-btn').forEach((btn) => {
						btn.addEventListener('click', async (ev) => {
							ev.preventDefault();
							ev.stopPropagation();
							const store = await getWcStore();
							if (!store) return;
							const cur = buildCartMap(store.state.cart?.items).get(productId);
							if (!cur) return;
							const delta = parseInt(btn.getAttribute('data-step') || '0', 10);
							const nextQty = cur.quantity + delta;
							stepper.querySelectorAll('button').forEach((b) => { b.disabled = true; });
							try {
								if (nextQty <= 0) {
									await store.actions.removeCartItem(cur.key);
								} else {
									await store.actions.addCartItem({ id: productId, key: cur.key, quantity: nextQty });
								}
								renderCardControls(store.state.cart?.items);
							} finally {
								stepper.querySelectorAll('button').forEach((b) => { b.disabled = false; });
							}
						});
					});
					wrap.appendChild(stepper);
				}
				const valEl = stepper.querySelector('.vapestore-card-qty-val');
				if (valEl) valEl.textContent = String(entry.quantity);
			} else {
				if (stepper) stepper.remove();
				addBtn.hidden = false;
				addBtn.style.display = '';
				addBtn.classList.remove('is-adding');
				addBtn.removeAttribute('aria-disabled');
			}
		});
	};

	// Intercept card Add to Cart click so it uses WooCommerce's store action with "Adding..." UI & swaps to stepper.
	document.addEventListener('click', async (event) => {
		const addBtn = event.target.closest?.('.wc-block-product .add_to_cart_button[data-product_id]');
		if (!addBtn) return;
		event.preventDefault();
		event.stopImmediatePropagation();
		if (addBtn.classList.contains('is-adding')) return;
		const productId = parseInt(addBtn.getAttribute('data-product_id') || '0', 10);
		if (!productId) return;
		const store = await getWcStore();
		if (!store) return;
		const origLabel = addBtn.textContent;
		addBtn.classList.add('is-adding');
		addBtn.textContent = 'Adding...';
		try {
			await store.actions.addCartItem({ id: productId, quantityToAdd: 1 });
			renderCardControls(store.state.cart?.items);
		} finally {
			addBtn.classList.remove('is-adding');
			addBtn.textContent = origLabel;
		}
	}, true);

	// Keep card steppers synced with WooCommerce Mini-Cart drawer changes & initial load.
	if (document.querySelector('.wc-block-product') || document.querySelector('.wc-block-mini-cart')) {
		getWcStore().then(async (store) => {
			if (!store) return;
			try {
				await store.actions.refreshCartItems();
			} catch (e) {}
			renderCardControls(store.state.cart?.items);
			const drawer = document.querySelector('.wc-block-mini-cart__drawer');
			if (drawer) {
				drawer.addEventListener('click', () => {
					setTimeout(() => renderCardControls(store.state.cart?.items), 600);
				});
			}
		});
	}
})();

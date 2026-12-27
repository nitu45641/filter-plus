/**
 * Attribute sidebar: updates the results in place and keeps the URL in step.
 * Without this script the sidebar is a plain form with an Apply button.
 */
(function () {
	'use strict';

	const root = document.getElementById('fps');
	if (!root) {
		return;
	}
	root.classList.add('is-live');
	let request;

	// The page URL for what is ticked now, in WooCommerce's own parameter names.
	function currentUrl() {
		const url = new URL(window.location.href);
		[...url.searchParams.keys()].forEach((key) => {
			if (/^(filter_|query_type_|fps_)/.test(key)) {
				url.searchParams.delete(key);
			}
		});
		const picked = {};
		root.querySelectorAll('input[data-attribute]:checked').forEach((input) => {
			(picked[input.dataset.attribute] = picked[input.dataset.attribute] || []).push(input.value);
		});
		Object.keys(picked).forEach((name) => {
			url.searchParams.set('filter_' + name, picked[name].join(','));
			url.searchParams.set('query_type_' + name, 'or');
		});
		return url;
	}

	async function load(url, push) {
		if (request) {
			request.abort();
		}
		const mine = (request = new AbortController());
		root.setAttribute('aria-busy', 'true');
		try {
			const response = await fetch(url, { signal: mine.signal, credentials: 'same-origin' });
			const next = new DOMParser().parseFromString(await response.text(), 'text/html').getElementById('fps');
			if (!response.ok || !next) {
				throw new Error('No results in the response');
			}
			if (mine !== request) {
				return;
			}
			const focused = root.contains(document.activeElement) ? document.activeElement.id : '';
			root.replaceChildren(...next.childNodes);
			syncToggle();
			if (focused && document.getElementById(focused)) {
				document.getElementById(focused).focus({ preventScroll: true });
			}
			if (push) {
				window.history.pushState({ fps: true }, '', url);
			}
			root.removeAttribute('aria-busy');
			root.dispatchEvent(new CustomEvent('filterplus:updated', { bubbles: true }));
		} catch (error) {
			if (error.name !== 'AbortError') {
				window.location.assign(url); // fall back to a normal page load
			}
		}
	}

	function syncToggle() {
		const toggle = root.querySelector('.fps-toggle');
		if (toggle) {
			toggle.setAttribute('aria-expanded', root.classList.contains('is-open'));
		}
	}

	root.addEventListener('change', (event) => {
		if (event.target.matches('input[data-attribute]')) {
			load(currentUrl().href, true);
		} else if (event.target.matches('.fps-sort')) {
			const url = currentUrl();
			url.searchParams.set('orderby', event.target.value);
			load(url.href, true);
		}
	});

	root.addEventListener('submit', (event) => {
		if (event.target.id === 'fps-form') {
			event.preventDefault();
			load(currentUrl().href, true);
		}
	});

	root.addEventListener('click', (event) => {
		// Single choice: clicking the current value again clears it. defaultChecked
		// is what the server rendered, i.e. the filter in effect before this click.
		if (event.target.matches('input[type=radio][data-attribute]') && event.target.defaultChecked) {
			event.target.checked = false;
			load(currentUrl().href, true);
			return;
		}
		if (event.target.closest('.fps-toggle')) {
			root.classList.toggle('is-open');
			syncToggle();
			return;
		}
		const link = event.target.closest('a[data-fps-link], .fps-pages a');
		if (!link || event.metaKey || event.ctrlKey || event.shiftKey) {
			return;
		}
		event.preventDefault();
		load(link.href, true).then(() => {
			if (link.closest('.fps-pages') || root.getBoundingClientRect().top < 0) {
				root.scrollIntoView({ block: 'start' });
			}
		});
	});

	window.addEventListener('popstate', () => load(window.location.href, false));
})();

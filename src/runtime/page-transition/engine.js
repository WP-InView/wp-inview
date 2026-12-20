//
// PageTransitionEngine: orchestrates outro (outgoing page) and intro (incoming
// page) sequences, handles link interception and history/bfcache events.

import { STORAGE_KEY, OVERLAY_ID, PRE_CLASS } from "./constants.js";
import { sanitizeDuration, sanitizeEasing, sanitizeColor, sanitizeOpacity, sanitizeVariant, sanitizeDirection, sanitizeBlurAmount, parseSafeState } from "./validators.js";
import { ensureOverlay, unlockBody, setVariantClass, setDirection, setState, clearAll, applyCssVars } from "./overlay.js";
import { introFade, introBlur, introCurtain } from "./intros.js";

function now() {
	return Date.now();
}
function wait(ms) {
	return new Promise((r) => setTimeout(r, ms));
}
function raf() {
	return new Promise((r) => requestAnimationFrame(r));
}

export class PageTransitionEngine {
	constructor(config = {}) {
		this.config = config;
		this.isTransitioning = false;
		this.overlay = ensureOverlay();

		this._bindHistory();
		this._bindLinks();
		this.runIntro();
	}

	// ── Variant resolution ───────────────────────────────────────────────────

	_getActiveVariant() {
		const key = sanitizeVariant(this.config.activeVariant || "fade");
		const config = (this.config.variants || {})[key];
		if (!config) {
		}
		return config ? { key, config } : { key: "fade", config: { duration: 450, easing: "cubic-bezier(0.22, 1, 0.36, 1)", overlayColor: "#ffffff", overlayOpacity: 1 } };
	}

	// ── Link / history binding ───────────────────────────────────────────────

	_shouldSkipTransition(link, href, url) {
		if (href.startsWith("#")) return true;
		if (href.startsWith("mailto:") || href.startsWith("tel:") || href.startsWith("javascript:")) return true;
		if (link.hostname && link.hostname !== window.location.hostname) return true;
		if (link.hasAttribute("download")) return true;
		if (link.target === "_blank") return true;
		if (link.hasAttribute("data-no-transition")) return true;
		if (link.relList && link.relList.contains("external")) return true;
		if (href.includes("/wp-admin/") || href.includes("/wp-login.php")) return true;
		if (href === window.location.href) return true;

		// Same document, only the fragment differs (/page/#section clicked on
		// /page/): the browser scrolls, there is no navigation to animate.
		if (url.origin === location.origin && url.pathname === location.pathname && url.search === location.search && url.hash !== "") return true;

		// Lightbox libraries (extra safety: they normally call preventDefault(),
		// which the bubbling listener below already respects).
		const lightboxClasses = ["glightbox", "lightbox", "fancybox", "pswp", "venobox"];
		if (lightboxClasses.some((cls) => link.classList.contains(cls))) return true;
		if (link.hasAttribute("data-fancybox") || link.hasAttribute("data-gallery") || link.hasAttribute("data-lightbox")) return true;

		// Direct links to media files
		if (/\.(jpe?g|png|gif|webp|svg|mp4|mov|webm|pdf)$/i.test(url.pathname)) return true;

		return false;
	}

	_bindHistory() {
		window.addEventListener("pageshow", (e) => {
			if (!e.persisted) return;
			// Back/forward cache restore — clean up any leftover transition state.
			unlockBody();
			clearAll(this.overlay);
			this.overlay.style.cssText = "";
			this.isTransitioning = false;
			try {
				sessionStorage.removeItem(STORAGE_KEY);
			} catch (_) {}
		});
	}

	_bindLinks() {
		// Bubbling phase on window: runs after every handler on the target and on
		// document (also ones added later than this), so a script that handles the
		// click itself (modal, preview, toggle) and calls preventDefault() or
		// stopPropagation() keeps it.
		window.addEventListener("click", (e) => {
			if (this.isTransitioning) return;
			if (e.defaultPrevented) return;
			if (e.button !== 0) return;
			if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

			const link = e.target instanceof Element ? e.target.closest("a[href]") : null;
			if (!link) return;
			const href = link.getAttribute("href");
			if (!href) return;

			let url;
			try {
				url = new URL(href, location.href);
			} catch (_) {
				return;
			}
			if (url.origin !== location.origin) return;
			if (url.href === location.href) return;
			if (this._shouldSkipTransition(link, href, url)) return;

			e.preventDefault();
			this.outro(url.href);
		});
	}

	// Start fetching the next page now, while the outro plays, instead of after it.
	_prefetch(url) {
		try {
			if (window.HTMLScriptElement && typeof HTMLScriptElement.supports === "function" && HTMLScriptElement.supports("speculationrules")) {
				const s = document.createElement("script");
				s.type = "speculationrules";
				s.textContent = JSON.stringify({ prefetch: [{ source: "list", urls: [url] }] });
				document.head.appendChild(s);
				return;
			}
			const l = document.createElement("link");
			l.rel = "prefetch";
			l.as = "document";
			l.href = url;
			document.head.appendChild(l);
		} catch (_) {}
	}

	// ── Outro (outgoing page) ────────────────────────────────────────────────

	async outro(url) {
		if (this.isTransitioning) return;
		this.isTransitioning = true;

		this._prefetch(url);

		const { key: variantKey, config: cfg } = this._getActiveVariant();
		const duration = sanitizeDuration(cfg.duration, 450);

		applyCssVars(this.overlay, cfg, duration);

		// Build a sanitized payload — parseSafeState() will re-validate on
		// the other side, but sanitizing on write keeps stored data clean.
		const payload = {
			ts: now(),
			variant: variantKey,
			duration,
			easing: sanitizeEasing(cfg.easing),
			overlayColor: sanitizeColor(cfg.overlayColor),
			overlayOpacity: sanitizeOpacity(cfg.overlayOpacity),
		};

		if (variantKey === "curtain") {
			const dir = sanitizeDirection(cfg.direction || "left");
			payload.direction = dir;

			// Set opacity inline before adding classes — bypasses the base
			// "opacity:0" rule so the browser can see the curtain off-screen.
			// Without this, opacity:0→1 and transform both change in the same
			// frame and there is no starting state for the transition to animate from.
			this.overlay.style.opacity = String(sanitizeOpacity(cfg.overlayOpacity));
			this.overlay.style.transition = "none";

			setVariantClass(this.overlay, variantKey);
			setDirection(this.overlay, dir);

			void this.overlay.offsetHeight; // force reflow — commit off-screen position
			await raf();

			this.overlay.style.transition = "";
			await raf();

			setState(this.overlay, "out");
			await wait(duration);

			this._persist(payload);
			location.href = url;
			return;
		}

		if (variantKey === "blur") {
			payload.blurAmount = sanitizeBlurAmount(cfg.blurAmount);
		}

		// Fade / Blur outro
		setVariantClass(this.overlay, variantKey);
		setState(this.overlay, "out");
		await wait(duration);

		this._persist(payload);
		location.href = url;
	}

	_persist(payload) {
		try {
			sessionStorage.setItem(STORAGE_KEY, JSON.stringify(payload));
		} catch (_) {}
	}

	// ── Intro (incoming page) ────────────────────────────────────────────────

	async runIntro() {
		let state = null;
		try {
			const raw = sessionStorage.getItem(STORAGE_KEY);
			sessionStorage.removeItem(STORAGE_KEY);
			state = parseSafeState(raw); // validates every field before use
		} catch (_) {}

		if (!state) {
			unlockBody();
			return;
		}

		// The <head> bootstrap lock already ended (its short safety limit passed
		// before this footer script ran, or it never ran): the page is on screen,
		// so playing the intro now would cover it again.
		if (!document.documentElement.classList.contains(PRE_CLASS)) {
			unlockBody();
			return;
		}

		const { duration, variant: variantKey } = state;
		applyCssVars(this.overlay, state, duration);
		setVariantClass(this.overlay, variantKey);

		if (variantKey === "curtain") {
			await introCurtain(this.overlay, state, duration);
		} else if (variantKey === "blur") {
			await introBlur(this.overlay, state, duration, OVERLAY_ID);
		} else {
			await introFade(this.overlay, state, duration, OVERLAY_ID);
		}
	}
}

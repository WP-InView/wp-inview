/**
 * Page Transition Runtime
 * src/runtime/page-transition.js
 */

const STORAGE_KEY = "wp_inview_page_transition_v1";
const OVERLAY_ID = "wp-inview-pt-overlay";
const PRE_CLASS = "wp-inview-pt-pre";

const VARIANT_CLASSES = ["wp-inview-pt-fade", "wp-inview-pt-curtain", "wp-inview-pt-blur"];

const DIRECTION_CLASSES = ["wp-inview-pt-from-left", "wp-inview-pt-from-right", "wp-inview-pt-from-top", "wp-inview-pt-from-bottom"];
const STATE_CLASSES = ["wp-inview-pt-out", "wp-inview-pt-in", "wp-inview-pt-active"];

const OPPOSITE = { left: "right", right: "left", top: "bottom", bottom: "top" };

function now() {
	return Date.now();
}
function wait(ms) {
	return new Promise((r) => setTimeout(r, ms));
}
function raf() {
	return new Promise((r) => requestAnimationFrame(r));
}

function getTargets() {
	const main = document.getElementById("page") || document.getElementById("content") || document.querySelector("main");
	if (main) return [main];
	return Array.from(document.body.children).filter((el) => el.id !== OVERLAY_ID);
}

export class PageTransitionEngine {
	constructor(config = {}) {
		this.config = config;
		this.isTransitioning = false;
		this.overlay = null;
		this.targets = getTargets();

		this.ensureOverlay();
		this.bindHistory();
		this.bindLinks();
		this.runIntro();
	}

	ensureOverlay() {
		let el = document.getElementById(OVERLAY_ID);
		if (!el) {
			el = document.createElement("div");
			el.id = OVERLAY_ID;
			document.body.appendChild(el);
		}
		this.overlay = el;
	}

	unlockBody() {
		document.documentElement.classList.remove(PRE_CLASS);
		document.documentElement.style.overflow = "";
	}

	setVariant(key) {
		this.overlay.classList.remove(...VARIANT_CLASSES);
		if (key) this.overlay.classList.add(`wp-inview-pt-${key}`);
	}

	setDirection(dir) {
		this.overlay.classList.remove(...DIRECTION_CLASSES);
		if (dir) this.overlay.classList.add(`wp-inview-pt-from-${dir}`);
	}

	setState(state) {
		this.overlay.classList.remove(...STATE_CLASSES);
		if (state === "out") this.overlay.classList.add("wp-inview-pt-active", "wp-inview-pt-out");
		if (state === "in") this.overlay.classList.add("wp-inview-pt-active", "wp-inview-pt-in");
	}

	clearAll() {
		this.overlay.classList.remove(...VARIANT_CLASSES, ...DIRECTION_CLASSES, ...STATE_CLASSES);
		this.overlay.style.opacity = "";
	}

	applyCssVars(cfg, duration) {
		const o = this.overlay;
		o.style.setProperty("--wp-inview-pt-duration", `${duration}ms`);
		o.style.setProperty("--wp-inview-pt-easing", cfg.easing || "cubic-bezier(0.22, 1, 0.36, 1)");
		o.style.setProperty("--wp-inview-pt-color", cfg.overlayColor || "#ffffff");
		o.style.setProperty("--wp-inview-pt-opacity", String(cfg.overlayOpacity ?? 1));
		o.style.setProperty("--wp-inview-pt-blur", `${cfg.blurAmount ?? 10}px`);
	}

	getActiveVariant() {
		const key = this.config.activeVariant || "fade";
		const config = (this.config.variants || {})[key];
		if (!config) {
			console.warn(`[WP InView PT] Unknown variant: ${key}, falling back to fade`);
		}
		return config ? { key, config } : { key: "fade", config: { duration: 450, easing: "cubic-bezier(0.22, 1, 0.36, 1)", overlayColor: "#ffffff", overlayOpacity: 1 } };
	}

	shouldSkipTransition(link, href) {
		if (href.startsWith("#")) return true;
		if (href.startsWith("mailto:") || href.startsWith("tel:") || href.startsWith("javascript:")) return true;
		if (link.hostname && link.hostname !== window.location.hostname) return true;
		if (link.hasAttribute("download")) return true;
		if (link.target === "_blank") return true;
		if (link.hasAttribute("data-no-transition")) return true;
		if (href.includes("/wp-admin/") || href.includes("/wp-login.php")) return true;
		if (href === window.location.href) return true;
		return false;
	}

	bindHistory() {
		window.addEventListener("pageshow", (e) => {
			if (e.persisted) {
				this.unlockBody();
				this.clearAll();
				for (const el of this.targets) {
					el.style.transition = "";
					el.style.opacity = "";
					el.style.filter = "";
				}
				this.isTransitioning = false;
				try {
					sessionStorage.removeItem(STORAGE_KEY);
				} catch (_) {}
			}
		});
	}

	bindLinks() {
		document.addEventListener(
			"click",
			(e) => {
				if (this.isTransitioning) return;
				if (e.defaultPrevented) return;
				if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

				const link = e.target.closest("a");
				if (!link) return;
				const href = link.getAttribute("href");
				if (!href) return;
				if (this.shouldSkipTransition(link, href)) return;

				const url = new URL(href, location.href);
				if (url.origin !== location.origin) return;
				if (url.href === location.href) return;

				e.preventDefault();
				this.outro(url.href);
			},
			true,
		);
	}

	async outro(url) {
		if (this.isTransitioning) return;
		this.isTransitioning = true;

		const { key, config: cfg } = this.getActiveVariant();
		const duration = cfg.duration || 450;

		this.applyCssVars(cfg, duration);

		const payload = {
			ts: now(),
			variant: key,
			duration,
			easing: cfg.easing || "cubic-bezier(0.22, 1, 0.36, 1)",
			overlayColor: cfg.overlayColor || "#ffffff",
			overlayOpacity: cfg.overlayOpacity ?? 1,
		};

		if (key === "curtain") {
			const dir = cfg.direction || "left";
			payload.direction = dir;

			// Ensure we start clean.
			this.overlay.classList.remove(...STATE_CLASSES);
			this.overlay.style.transition = "none";

			this.setVariant(key);
			this.setDirection(dir);

			// Commit the off-screen starting position.
			void this.overlay.offsetHeight;
			await raf();

			// Re-enable CSS transitions.
			this.overlay.style.transition = "";
			await raf();

			// Animate to covering state.
			this.setState("out");
			await wait(duration);

			sessionStorage.setItem(STORAGE_KEY, JSON.stringify(payload));
			location.href = url;

			return;
		}

		// Fade path
		this.setVariant(key);
		this.setState("out");
		await wait(duration);

		try {
			sessionStorage.setItem(STORAGE_KEY, JSON.stringify(payload));
		} catch (_) {}
		location.href = url;
	}

	async runIntro() {
		let state = null;
		try {
			const raw = sessionStorage.getItem(STORAGE_KEY);
			if (raw) state = JSON.parse(raw);
			sessionStorage.removeItem(STORAGE_KEY);
		} catch (_) {}

		if (!state || !state.ts || now() - state.ts > 10000) {
			this.unlockBody();
			return;
		}

		const duration = state.duration || 450;
		const key = state.variant || "fade";

		this.applyCssVars(state, duration);
		this.setVariant(key);

		if (key === "curtain") {
			await this.introCurtain(state, duration);
		} else {
			await this.introFade(state, duration);
		}
	}

	async introFade(state, duration) {
		for (const el of this.targets) {
			el.style.transition = "none";
			el.style.opacity = "0";
		}
		this.unlockBody();
		this.setState("out");

		await raf();
		await raf();

		for (const el of this.targets) {
			el.style.transition = `opacity ${duration}ms ${state.easing || "cubic-bezier(0.22, 1, 0.36, 1)"}`;
			el.style.opacity = "1";
		}
		this.setState("in");

		await wait(duration);

		this.clearAll();
		for (const el of this.targets) {
			el.style.transition = "";
			el.style.opacity = "";
		}
	}
	async introBlur(state, duration) {
		const blurAmount = state.blurAmount ?? 10;
		const easing = state.easing || "cubic-bezier(0.22, 1, 0.36, 1)";

		// Start content hidden + blurred (matching end of outro)
		for (const el of this.targets) {
			el.style.transition = "none";
			el.style.opacity = "0";
			el.style.filter = `blur(${blurAmount}px)`;
			el.style.willChange = "filter, opacity";
		}

		// Overlay covering, then we reveal content while overlay goes away
		this.unlockBody();
		this.setState("out");

		await raf();
		await raf();

		// Animate content back
		for (const el of this.targets) {
			el.style.transition = `filter ${duration}ms ${easing}, opacity ${duration}ms ${easing}`;
			el.style.opacity = "1";
			el.style.filter = "blur(0px)";
		}

		// Overlay exits
		this.setState("in");

		await wait(duration);

		// Cleanup
		this.clearAll();
		for (const el of this.targets) {
			el.style.transition = "";
			el.style.opacity = "";
			el.style.filter = "";
			el.style.willChange = "";
		}
	}

	async introCurtain(state, duration) {
		const entryDir = state.direction || "left";
		const exitDir = state.direction || "right";

		// Position curtain at "out" (covering) state — same position it ended in during outro.
		// Use entry direction so CSS puts it at translateX/Y(0).
		this.setDirection(entryDir);
		this.setState("out");
		this.unlockBody();

		// Force reflow so browser commits the covering position,
		// then switch direction so it exits the opposite way.
		void this.overlay.offsetHeight;
		await raf();

		this.setDirection(exitDir);
		this.setState("in");

		await wait(duration);
		this.clearAll();
	}
}

export function initPageTransitions() {
	const config = (window.WP_INVIEW_GLOBALS || {}).pageTransition || {};
	if (!config.enabled) return null;
	const pt = new PageTransitionEngine(config);
	window.wpInViewPageTransition = pt;
	return pt;
}

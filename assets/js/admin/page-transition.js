/**
 * Page Transition Runtime
 * src/runtime/page-transition.js
 */

const STORAGE_KEY = "wp_inview_page_transition_v1";
const OVERLAY_ID = "wp-inview-pt-overlay";
const PRE_CLASS = "wp-inview-pt-pre";

const DIRECTIONS = ["left", "right", "top", "bottom"];

/** Opposite direction for curtain exit */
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
		const existing = document.getElementById(OVERLAY_ID);
		if (existing) {
			this.overlay = existing;
			return;
		}

		const el = document.createElement("div");
		el.id = OVERLAY_ID;
		document.body.appendChild(el);

		this.overlay = el;
	}

	unlockBody() {
		document.documentElement.classList.remove(PRE_CLASS);
		document.documentElement.style.overflow = "";
	}

	setVariantClass(key) {
		this.overlay.classList.remove("fade", "curtain");
		this.overlay.classList.add(key);
	}

	setCurtainDirection(direction) {
		DIRECTIONS.forEach((d) => this.overlay.classList.remove(`curtain--${d}`));
		if (direction && DIRECTIONS.includes(direction)) {
			this.overlay.classList.add(`curtain--${direction}`);
		}
	}

	getActiveVariant() {
		const activeKey = this.config.activeVariant || "fade";
		const variants = this.config.variants || {};
		const variantConfig = variants[activeKey];

		if (!variantConfig) {
			return {
				key: "fade",
				config: {
					duration: 450,
					easing: "cubic-bezier(0.22, 1, 0.36, 1)",
					overlayColor: "#ffffff",
					overlayOpacity: 1,
				},
			};
		}

		return { key: activeKey, config: variantConfig };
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

				if (this.overlay) {
					this.overlay.classList.remove("active", "in", "out");
					DIRECTIONS.forEach((d) => this.overlay.classList.remove(`curtain--${d}`));
				}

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

	applyOverlayCssVars(cfg, duration) {
		this.overlay.style.setProperty("--wp-inview-transition-duration", `${duration}ms`);
		this.overlay.style.setProperty("--wp-inview-transition-easing", cfg.easing || "cubic-bezier(0.22, 1, 0.36, 1)");
		this.overlay.style.setProperty("--wp-inview-overlay-color", cfg.overlayColor || "#ffffff");
		this.overlay.style.setProperty("--wp-inview-overlay-opacity", String(cfg.overlayOpacity ?? 1));
	}

	async outro(url) {
		if (this.isTransitioning) return;
		this.isTransitioning = true;

		const variant = this.getActiveVariant();
		const cfg = variant.config || {};
		const duration = cfg.duration || 450;
		const variantKey = variant.key;

		this.applyOverlayCssVars(cfg, duration);
		this.setVariantClass(variantKey);

		const payload = {
			ts: now(),
			variant: key,
			duration,
			easing: cfg.easing || "cubic-bezier(0.22, 1, 0.36, 1)",
			overlayColor: cfg.overlayColor || "#ffffff",
			overlayOpacity: cfg.overlayOpacity ?? 1,
			blurAmount: cfg.blurAmount ?? 10,
		};

		if (variantKey === "curtain") {
			const direction = cfg.direction || "left";
			this.setCurtainDirection(direction);
			payload.direction = direction;

			// Paint off-screen position first, then animate in
			await raf();
			await raf();
		}
		if (key === "blur") {
			const blurAmount = cfg.blurAmount ?? 10;

			this.setVariant(key);

			// Prepare target animation
			for (const el of this.targets) {
				el.style.transition = `filter ${duration}ms ${cfg.easing || "cubic-bezier(0.22, 1, 0.36, 1)"}, opacity ${duration}ms ${cfg.easing || "cubic-bezier(0.22, 1, 0.36, 1)"}`;
				el.style.willChange = "filter, opacity";
			}

			// Ensure starting state is committed
			void this.overlay.offsetHeight;
			await raf();

			// Animate overlay + blur content
			this.setState("out");
			for (const el of this.targets) {
				el.style.filter = `blur(${blurAmount}px)`;
				el.style.opacity = "0";
			}

			await wait(duration);

			try {
				sessionStorage.setItem(STORAGE_KEY, JSON.stringify(payload));
			} catch (_) {}

			location.href = url;
			return;
		}

		this.overlay.classList.add("active", "out");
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
		const variantKey = state.variant || "fade";

		this.applyOverlayCssVars(state, duration);
		this.setVariantClass(variantKey);

		if (key === "curtain") {
			await this.introCurtain(state, duration);
		} else if (key === "blur") {
			await this.introBlur(state, duration);
		} else {
			await this.introFade(state, duration);
		}
	}

	async runIntroFade(state, duration) {
		for (const el of this.targets) {
			el.style.transition = "none";
			el.style.opacity = "0";
		}

		this.unlockBody();
		this.overlay.classList.add("active", "out");

		await raf();
		await raf();

		for (const el of this.targets) {
			el.style.transition = `opacity ${duration}ms ${state.easing || "cubic-bezier(0.22, 1, 0.36, 1)"}`;
			el.style.opacity = "1";
		}

		this.overlay.classList.remove("out");
		this.overlay.classList.add("in");

		await wait(duration);

		this.overlay.classList.remove("active", "in");

		for (const el of this.targets) {
			el.style.transition = "";
			el.style.opacity = "";
		}
	}

	async runIntroCurtain(state, duration) {
		const direction = state.direction || "left";

		// Curtain arrives already covering the page (same direction as outro).
		// Position it there, unlock body, then slide it out to the opposite side.
		this.setCurtainDirection(direction);
		this.overlay.classList.add("active", "out");

		this.unlockBody();

		await raf();
		await raf();

		// Flip to opposite direction and trigger exit
		this.setCurtainDirection(OPPOSITE[direction] || "right");
		this.overlay.classList.remove("out");
		this.overlay.classList.add("in");

		await wait(duration);

		this.overlay.classList.remove("active", "in");
		DIRECTIONS.forEach((d) => this.overlay.classList.remove(`curtain--${d}`));
	}
}

export function initPageTransitions() {
	const globals = window.WP_INVIEW_GLOBALS || {};
	const config = globals.pageTransition || {};

	if (!config.enabled) return null;

	const pt = new PageTransitionEngine(config);
	window.wpInViewPageTransition = pt;
	return pt;
}

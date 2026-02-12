import { CLASS_READY, CLASS_INVIEW } from "./constants.js";
import { applyCssVars } from "./css-vars.js";

const childrenMap = new WeakMap();

const getChildrenForStagger = (el) => {
	const tag = (el.tagName || "").toUpperCase();

	if (tag === "UL" || tag === "OL") {
		return Array.from(el.querySelectorAll(":scope > li"));
	}

	return Array.from(el.children);
};

export const prepareStaggerChildren = (el, cfg) => {
	const kids = getChildrenForStagger(el).filter((n) => n && n.nodeType === 1);

	const prepared = [];
	const baseDelay = cfg.delay ?? 0;
	const step = cfg.staggerStep ?? 80;

	for (let i = 0; i < kids.length; i++) {
		const child = kids[i];

		child.classList.add("wp-inview", `wp-inview--preset-${cfg.preset}`);
		child.classList.remove(CLASS_INVIEW);
		child.classList.remove(CLASS_READY);

		const childCfg = {
			...cfg,
			delay: baseDelay + i * step,
		};

		applyCssVars(child, childCfg);

		void child.offsetHeight;
		child.classList.add(CLASS_READY);

		prepared.push(child);
	}

	childrenMap.set(el, prepared);
};

export const enterStagger = (el) => {
	const kids = childrenMap.get(el);
	if (!kids || !kids.length) return;

	requestAnimationFrame(() => {
		for (const child of kids) child.classList.add(CLASS_INVIEW);
	});
};

export const leaveStagger = (el, cfg) => {
	if (cfg.once) return;

	const kids = childrenMap.get(el);
	if (!kids || !kids.length) return;

	for (const child of kids) child.classList.remove(CLASS_INVIEW);
};

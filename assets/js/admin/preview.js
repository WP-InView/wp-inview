(function (w) {
	const Core = w.WPInViewAdminCore;
	if (!Core) return;

	const Preview = {};

	function initPreview(card) {
		const wrap = Core.qs('[data-wp-inview-preview="1"]', card);
		if (!wrap) return;

		const item = Core.qs(".wp-inview-preview__item", wrap);
		if (!item) return;

		const preset = card.getAttribute("data-wp-inview-preset") || "move";
		const isFade = preset === "fade";

		const q = (name) => card.querySelector(`[name="${CSS.escape(name)}"]`);

		const read = (key, fallback) => {
			const name = `wp_inview_settings[animation][presets][${preset}][${key}]`;
			const el = q(name);
			return el ? el.value : fallback;
		};

		const replay = () => {
			item.classList.remove("wp-inview--preview-in");
			void item.offsetHeight;
			item.classList.add("wp-inview--preview-in");
		};

		const update = () => {
			const duration = parseInt(read("duration", "650"), 10) || 650;
			const delay = parseInt(read("delay", "0"), 10) || 0;
			const easing = read("easing", "cubic-bezier(0.22, 1, 0.36, 1)");
			const opacityFrom = parseFloat(read("opacityFrom", "0")) || 0;

			let x = 0,
				y = 0;
			if (!isFade) {
				const dist = parseInt(read("distance", "24"), 10) || 24;
				const dir = read("direction", "up");
				if (dir === "up") y = dist;
				if (dir === "down") y = -dist;
				if (dir === "left") x = dist;
				if (dir === "right") x = -dist;
			}

			item.style.setProperty("--wp-inview-duration", `${duration}ms`);
			item.style.setProperty("--wp-inview-delay", `${delay}ms`);
			item.style.setProperty("--wp-inview-easing", easing);
			item.style.setProperty("--wp-inview-opacity-from", String(opacityFrom));
			item.style.setProperty("--wp-inview-x", `${x}px`);
			item.style.setProperty("--wp-inview-y", `${y}px`);

			replay();
		};

		card.addEventListener("input", update);
		card.addEventListener("change", update);

		const btn = Core.qs('[data-wp-inview-preview-replay="1"]', card);
		if (btn) {
			Core.on(btn, "click", (e) => {
				e.preventDefault();
				replay();
			});
		}

		update();
	}

	Preview.init = (root) => {
		Core.qsa('[data-wp-inview-card="1"]', root).forEach((card) => initPreview(card));
	};

	w.WPInViewAdminPreview = Preview;
})(window);

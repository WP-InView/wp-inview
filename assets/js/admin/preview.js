(function (w) {
	const Core = w.SFAnimAdminCore;
	if (!Core) return;

	const Preview = {};

	function initPreview(card) {
		const wrap = Core.qs('[data-sf-preview="1"]', card);
		if (!wrap) return;

		const item = Core.qs(".sf-anim-preview__item", wrap);
		if (!item) return;

		const preset = card.getAttribute("data-sf-preset") || "move";
		const isFade = preset === "fade";

		const q = (name) => card.querySelector(`[name="${CSS.escape(name)}"]`);

		const read = (key, fallback) => {
			const name = `sf_anim_settings[animation][presets][${preset}][${key}]`;
			const el = q(name);
			return el ? el.value : fallback;
		};

		const replay = () => {
			item.classList.remove("sf-anim--preview-in");
			void item.offsetHeight;
			item.classList.add("sf-anim--preview-in");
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

			item.style.setProperty("--sf-anim-duration", `${duration}ms`);
			item.style.setProperty("--sf-anim-delay", `${delay}ms`);
			item.style.setProperty("--sf-anim-easing", easing);
			item.style.setProperty("--sf-anim-opacity-from", String(opacityFrom));
			item.style.setProperty("--sf-anim-x", `${x}px`);
			item.style.setProperty("--sf-anim-y", `${y}px`);

			replay();
		};

		card.addEventListener("input", update);
		card.addEventListener("change", update);

		const btn = Core.qs('[data-sf-preview-replay="1"]', card);
		if (btn) {
			Core.on(btn, "click", (e) => {
				e.preventDefault();
				replay();
			});
		}

		update();
	}

	Preview.init = (root) => {
		Core.qsa('[data-sf-anim-card="1"]', root).forEach((card) => initPreview(card));
	};

	w.SFAnimAdminPreview = Preview;
})(window);

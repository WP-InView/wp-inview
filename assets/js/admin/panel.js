(function () {
	const root = document.querySelector('[data-sf-anim-admin="1"]');
	if (!root) return;

	const parseJSON = (str, fallback) => {
		try {
			return JSON.parse(str);
		} catch {
			return fallback;
		}
	};

	const getCards = () => Array.from(root.querySelectorAll("[data-sf-anim-scope]"));

	const getTargetsInCard = (card) => {
		const map = {};
		card.querySelectorAll("[data-sf-anim-target]").forEach((el) => {
			const key = el.getAttribute("data-sf-anim-target");
			if (!key) return;
			map[key] = el;
		});
		return map;
	};

	const getSyncInputs = (card) => {
		const byKey = {};
		card.querySelectorAll("[data-sf-anim-sync]").forEach((el) => {
			const key = el.getAttribute("data-sf-anim-sync");
			if (!key) return;
			byKey[key] = byKey[key] || [];
			byKey[key].push(el);
		});
		return byKey;
	};

	const normalize = (v) => String(v ?? "").trim();

	const setTarget = (targets, key, value) => {
		const el = targets[key];
		if (!el) return;
		el.value = String(value);
	};

	const getTarget = (targets, key, fallback = "") => {
		const el = targets[key];
		if (!el) return fallback;
		return el.value ?? fallback;
	};

	const setSync = (syncByKey, key, value) => {
		const list = syncByKey[key] || [];
		list.forEach((el) => {
			el.value = String(value);
		});
	};

	const updateChipStates = (card, targets) => {
		card.querySelectorAll("[data-sf-anim-quick]").forEach((btn) => {
			const key = btn.getAttribute("data-sf-anim-quick");
			const v = btn.getAttribute("data-value");
			if (!key || v == null) return;

			const current = normalize(getTarget(targets, key, ""));
			const isActive = normalize(v) === current;
			btn.classList.toggle("is-active", isActive);
			btn.setAttribute("aria-pressed", isActive ? "true" : "false");
		});
	};

	const openAdvanced = (card, scope) => {
		const chk = card.querySelector(`[data-sf-anim-advanced-toggle="${CSS.escape(scope)}"]`);
		const panel = card.querySelector(`[data-sf-anim-advanced="${CSS.escape(scope)}"]`);
		if (!panel) return;

		if (chk && !chk.checked) {
			chk.checked = true;
		}
		panel.style.display = "";
	};

	const focusFirst = (el) => {
		if (!el) return;
		el.scrollIntoView({ block: "nearest", inline: "nearest" });
		try {
			el.focus({ preventScroll: true });
		} catch {
			el.focus();
		}
	};

	const setupSync = (card, targets, syncByKey, onChange) => {
		Object.keys(syncByKey).forEach((key) => {
			const inputs = syncByKey[key];
			if (!inputs || inputs.length < 1) return;

			const apply = (val) => {
				setSync(syncByKey, key, val);
				setTarget(targets, key, val);
				updateChipStates(card, targets);
				onChange();
			};

			inputs.forEach((input) => {
				input.addEventListener("input", () => apply(input.value));
				input.addEventListener("change", () => apply(input.value));
			});
		});
	};

	const setupQuickChips = (card, targets, syncByKey, onChange) => {
		card.querySelectorAll("[data-sf-anim-quick]").forEach((btn) => {
			btn.addEventListener("click", () => {
				const key = btn.getAttribute("data-sf-anim-quick");
				const value = btn.getAttribute("data-value");
				if (!key || value == null) return;

				setTarget(targets, key, value);
				setSync(syncByKey, key, value);
				updateChipStates(card, targets);
				onChange();
			});
		});
	};

	const setupAdvancedToggle = (card) => {
		const scope = card.getAttribute("data-sf-anim-scope");
		if (!scope) return;

		card.querySelectorAll("[data-sf-anim-advanced-toggle]").forEach((chk) => {
			chk.addEventListener("change", () => {
				const key = chk.getAttribute("data-sf-anim-advanced-toggle");
				if (!key || key !== scope) return;

				const panel = card.querySelector(`[data-sf-anim-advanced="${CSS.escape(scope)}"]`);
				if (!panel) return;
				panel.style.display = chk.checked ? "" : "none";
			});
		});
	};

	const setupExtendDuration = (card, targets, syncByKey, onChange) => {
		const scope = card.getAttribute("data-sf-anim-scope");
		if (!scope) return;

		const durationKey = scope + ".duration";

		card.querySelectorAll("[data-sf-anim-extend-range]").forEach((chk) => {
			chk.addEventListener("change", () => {
				const key = chk.getAttribute("data-sf-anim-extend-range");
				if (!key || key !== durationKey) return;

				const max = chk.checked ? 5000 : 1200;

				const inputs = (syncByKey[durationKey] || []).filter((el) => {
					const t = (el.getAttribute("type") || "").toLowerCase();
					return t === "range" || t === "number";
				});

				inputs.forEach((el) => {
					el.max = String(max);
				});

				const current = parseInt(getTarget(targets, durationKey, "650"), 10);
				const clamped = Math.min(max, Math.max(100, current));

				setSync(syncByKey, durationKey, clamped);
				setTarget(targets, durationKey, clamped);

				updateChipStates(card, targets);
				onChange();
			});
		});
	};

	const setupEasing = (card, targets, onChange) => {
		const scope = card.getAttribute("data-sf-anim-scope");
		if (!scope) return;

		const select = card.querySelector('[data-sf-anim-easing-ui="1"]');
		if (!select) return;

		const map = parseJSON(select.getAttribute("data-sf-anim-easing-map") || "{}", {});
		const customWrap = card.querySelector('[data-sf-anim-easing-custom-wrap="1"]');
		const customInput = card.querySelector('[data-sf-anim-easing-custom="1"]');

		const keyEasing = scope + ".easing";

		const apply = (uiKey) => {
			if (uiKey === "custom") {
				if (customWrap) customWrap.style.display = "";
				const current = getTarget(targets, keyEasing, map.normal || "cubic-bezier(0.22, 1, 0.36, 1)");
				if (customInput) customInput.value = current;
				focusFirst(customInput);
				return;
			}

			if (customWrap) customWrap.style.display = "none";
			const easing = map[uiKey] || map.normal || "cubic-bezier(0.22, 1, 0.36, 1)";
			setTarget(targets, keyEasing, easing);
			updateChipStates(card, targets);
			onChange();
		};

		select.addEventListener("change", () => apply(select.value));

		if (customInput) {
			customInput.addEventListener("input", () => {
				setTarget(targets, keyEasing, customInput.value);
				onChange();
			});
		}
	};

	const setupTrigger = (card, targets, syncByKey, onChange) => {
		const scope = card.getAttribute("data-sf-anim-scope");
		if (!scope) return;

		const select = card.querySelector('[data-sf-anim-trigger-ui="1"]');
		if (!select) return;

		const map = parseJSON(select.getAttribute("data-sf-anim-trigger-map") || "{}", {});
		const keyThreshold = scope + ".threshold";
		const keyRootMargin = scope + ".rootMargin";

		const apply = (uiKey) => {
			if (uiKey === "custom") {
				openAdvanced(card, scope);
				const rm = card.querySelector(`[data-sf-anim-sync="${CSS.escape(keyRootMargin)}"]`);
				focusFirst(rm);
				return;
			}

			const cfg = map[uiKey];
			if (!cfg) return;

			setTarget(targets, keyThreshold, cfg.threshold);
			setTarget(targets, keyRootMargin, cfg.rootMargin);

			setSync(syncByKey, keyThreshold, cfg.threshold);
			setSync(syncByKey, keyRootMargin, cfg.rootMargin);

			updateChipStates(card, targets);
			onChange();
		};

		select.addEventListener("change", () => apply(select.value));
	};

	const setupPreview = (card, targets, onChange) => {
		const box = card.querySelector('[data-sf-anim-preview-box="1"]');
		const btn = card.querySelector('[data-sf-anim-preview-replay="1"]');
		if (!box) return;

		const scope = card.getAttribute("data-sf-anim-scope") || "preset";
		const isFade = scope === "fade";

		const replay = () => {
			box.classList.remove("sf-anim--preview-in");
			box.offsetHeight;
			box.classList.add("sf-anim--preview-in");
		};

		const update = () => {
			const duration = parseInt(getTarget(targets, scope + ".duration", "650"), 10);
			const delay = parseInt(getTarget(targets, scope + ".delay", "0"), 10);
			const easing = getTarget(targets, scope + ".easing", "cubic-bezier(0.22, 1, 0.36, 1)");
			const opacityFrom = parseFloat(getTarget(targets, scope + ".opacityFrom", "0"));

			let x = 0;
			let y = 0;

			if (!isFade) {
				const distance = parseInt(getTarget(targets, scope + ".distance", "24"), 10);
				const dir = card.querySelector('[data-sf-anim-move-direction="1"]')?.value || "up";
				if (dir === "up") y = distance;
				if (dir === "down") y = -distance;
				if (dir === "left") x = distance;
				if (dir === "right") x = -distance;
			}

			box.style.setProperty("--sf-anim-duration", `${duration}ms`);
			box.style.setProperty("--sf-anim-delay", `${delay}ms`);
			box.style.setProperty("--sf-anim-easing", easing);
			box.style.setProperty("--sf-anim-opacity-from", String(opacityFrom));
			box.style.setProperty("--sf-anim-x", `${x}px`);
			box.style.setProperty("--sf-anim-y", `${y}px`);

			replay();
		};

		if (btn) btn.addEventListener("click", replay);

		card.addEventListener("change", (e) => {
			if (!e.target) return;
			if (!isFade && e.target.matches('[data-sf-anim-move-direction="1"]')) update();
		});

		onChange(update);
		update();
	};

	const runCard = (card) => {
		const targets = getTargetsInCard(card);
		const syncByKey = getSyncInputs(card);

		let previewUpdate = null;
		const onChange = (fn) => {
			if (typeof fn === "function") previewUpdate = fn;
			if (previewUpdate) previewUpdate();
		};

		setupAdvancedToggle(card);
		setupSync(card, targets, syncByKey, () => onChange());
		setupQuickChips(card, targets, syncByKey, () => onChange());
		setupExtendDuration(card, targets, syncByKey, () => onChange());
		setupEasing(card, targets, () => onChange());
		setupTrigger(card, targets, syncByKey, () => onChange());
		setupPreview(card, targets, onChange);

		updateChipStates(card, targets);
		onChange();
	};

	getCards().forEach(runCard);
})();

(function () {
	const root = document.querySelector('[data-wp-inview-admin="1"]');
	if (!root) return;

	const globals = window.WP_INVIEW_GLOBALS || {};
	const ui = globals.ui && globals.ui.animation ? globals.ui.animation : {};
	const triggerRows = Array.isArray(ui.triggers) ? ui.triggers : [];
	const easingRows = Array.isArray(ui.easing) ? ui.easing : [];

	const triggerMap = {};
	triggerRows.forEach((r) => {
		if (!r || r.type !== "preset") return;
		triggerMap[r.key] = { threshold: r.threshold, rootMargin: r.rootMargin };
	});

	const easingValues = new Set();
	easingRows.forEach((r) => {
		if (!r || r.type !== "preset") return;
		easingValues.add(String(r.value));
	});

	const setSelectToCurrentEasing = (card) => {
		const select = card.querySelector('[data-wp-inview-easing-select="1"]');
		const input = card.querySelector('[data-wp-inview-easing-input="1"]');
		const customWrap = card.querySelector('[data-wp-inview-easing-custom-wrap="1"]');
		if (!select || !input || !customWrap) return;

		const v = String(input.value || "");
		if (easingValues.has(v)) {
			select.value = v;
			customWrap.style.display = "none";
		} else {
			select.value = "__custom__";
			customWrap.style.display = "";
		}
	};

	const setSelectToCurrentTrigger = (card) => {
		const select = card.querySelector('[data-wp-inview-trigger-select="1"]');
		const thr = card.querySelector('[data-wp-inview-trigger-threshold="1"]');
		const rm = card.querySelector('[data-wp-inview-trigger-rootMargin="1"]');
		const customWrap = card.querySelector('[data-wp-inview-trigger-custom-wrap="1"]');
		if (!select || !thr || !rm || !customWrap) return;

		const threshold = parseFloat(thr.value);
		const rootMargin = String(rm.value || "");
		let match = "__custom__";

		Object.keys(triggerMap).forEach((k) => {
			const row = triggerMap[k];
			if (Number(row.threshold) === Number(threshold) && String(row.rootMargin) === rootMargin) match = k;
		});

		select.value = match;
		customWrap.style.display = match === "__custom__" ? "" : "none";
	};

	const applyExtendedDuration = (card) => {
		const chk = card.querySelector('[data-wp-inview-extended-duration="1"]');
		const input = card.querySelector('[data-wp-inview-duration-input="1"]');
		if (!chk || !input) return;

		const maxDefault = parseInt(chk.getAttribute("data-max-default") || "1200", 10);
		const maxExtended = parseInt(chk.getAttribute("data-max-extended") || "5000", 10);

		input.max = chk.checked ? String(maxExtended) : String(maxDefault);

		const v = parseInt(input.value || "0", 10);
		if (!chk.checked && v > maxDefault) input.value = String(maxDefault);
	};

	function initPreview(card) {
		const wrap = card.querySelector('[data-wp-inview-preview="1"]');
		if (!wrap) return;

		const item = wrap.querySelector(".wp-inview-preview__item");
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

		const btn = card.querySelector('[data-wp-inview-preview-replay="1"]');
		if (btn)
			btn.addEventListener("click", (e) => {
				e.preventDefault();
				replay();
			});

		update();
	}

	root.querySelectorAll('[data-wp-inview-card="1"]').forEach((card) => {
		setSelectToCurrentEasing(card);
		setSelectToCurrentTrigger(card);
		applyExtendedDuration(card);
		initPreview(card);

		const easingSelect = card.querySelector('[data-wp-inview-easing-select="1"]');
		const easingInput = card.querySelector('[data-wp-inview-easing-input="1"]');
		const easingWrap = card.querySelector('[data-wp-inview-easing-custom-wrap="1"]');

		if (easingSelect && easingInput && easingWrap) {
			easingSelect.addEventListener("change", () => {
				if (easingSelect.value === "__custom__") {
					easingWrap.style.display = "";
					return;
				}
				easingInput.value = easingSelect.value;
				easingWrap.style.display = "none";
			});
		}

		const triggerSelect = card.querySelector('[data-wp-inview-trigger-select="1"]');
		const thr = card.querySelector('[data-wp-inview-trigger-threshold="1"]');
		const rm = card.querySelector('[data-wp-inview-trigger-rootMargin="1"]');
		const triggerWrap = card.querySelector('[data-wp-inview-trigger-custom-wrap="1"]');

		if (triggerSelect && thr && rm && triggerWrap) {
			triggerSelect.addEventListener("change", () => {
				if (triggerSelect.value === "__custom__") {
					triggerWrap.style.display = "";
					return;
				}
				const row = triggerMap[triggerSelect.value];
				if (!row) return;
				thr.value = String(row.threshold);
				rm.value = String(row.rootMargin);
				triggerWrap.style.display = "none";
			});
		}

		const ext = card.querySelector('[data-wp-inview-extended-duration="1"]');
		if (ext) ext.addEventListener("change", () => applyExtendedDuration(card));
	});

	// General: Cascade globals
	(function initCascadeGlobals() {
		const wrap = root.querySelector('[data-wp-inview-general-cascade="1"]');
		if (!wrap) return;

		const modeSelect = wrap.querySelector('[data-wp-inview-cascade-mode="1"]');
		const stepInput = wrap.querySelector('[data-wp-inview-cascade-step="1"]');
		const stepWrap = wrap.querySelector('[data-wp-inview-cascade-step-wrap="1"]');
		const presets = wrap.querySelector('[data-wp-inview-cascade-presets="1"]');

		const syncModeUi = () => {
			if (!modeSelect || !stepInput || !stepWrap) return;
			// In Use current delay, step is a fallback when delay is 0.
			const isFixed = modeSelect.value === "fixed";
			stepWrap.style.opacity = isFixed ? "1" : "0.85";
			stepInput.setAttribute("aria-describedby", "");
		};

		if (modeSelect) modeSelect.addEventListener("change", syncModeUi);
		syncModeUi();

		if (presets && modeSelect && stepInput) {
			presets.addEventListener("click", (e) => {
				const btn = e.target && e.target.closest ? e.target.closest("[data-wp-inview-cascade-preset]") : null;
				if (!btn) return;
				e.preventDefault();

				const key = btn.getAttribute("data-wp-inview-cascade-preset") || "";
				if (key === "useDelay") {
					modeSelect.value = "useDelay";
					syncModeUi();
					modeSelect.dispatchEvent(new Event("change", { bubbles: true }));
					return;
				}

				const step = btn.getAttribute("data-step");
				modeSelect.value = "fixed";
				if (step) stepInput.value = String(step);
				syncModeUi();
				modeSelect.dispatchEvent(new Event("change", { bubbles: true }));
				stepInput.dispatchEvent(new Event("input", { bubbles: true }));
			});
		}
	})();
})();

///

// assets/js/admin/admin.js
(function () {
	const qsa = (sel, root = document) => Array.from(root.querySelectorAll(sel));

	const setChipActive = (groupEl, value) => {
		qsa(".wp-inview-chip", groupEl).forEach((chip) => {
			chip.classList.toggle("is-active", String(chip.dataset.value) === String(value));
		});
	};

	const initOpacityGroups = () => {
		qsa('[data-wp-inview-opacity-group="1"]').forEach((group) => {
			const hidden = group.querySelector('input[type="hidden"][data-role="opacity-value"]');
			const customWrap = group.querySelector('[data-role="opacity-custom-wrap"]');
			const customInput = group.querySelector('input[type="number"][data-role="opacity-custom"]');

			if (!hidden) return;

			const apply = (val) => {
				hidden.value = val;
				setChipActive(group, val);

				const isCustom = String(val) === "custom";
				if (customWrap) customWrap.classList.toggle("wp-inview-hidden", !isCustom);

				if (isCustom && customInput) {
					// If no value set yet, seed with 0.2
					if (!customInput.value) customInput.value = "0.2";
					hidden.value = String(customInput.value);
				}
			};

			// initial
			const current = hidden.value === "" ? "0" : hidden.value;
			// if current doesn't match any chip, select custom
			const hasExact = qsa(".wp-inview-chip", group).some((c) => c.dataset.value === String(current));
			apply(hasExact ? current : "custom");

			qsa(".wp-inview-chip", group).forEach((chip) => {
				chip.addEventListener("click", (e) => {
					e.preventDefault();
					apply(chip.dataset.value);
				});
			});

			if (customInput) {
				customInput.addEventListener("input", () => {
					const v = String(customInput.value || "").trim();
					if (v) hidden.value = v;
				});
			}
		});
	};

	const initEasingGroups = () => {
		qsa('[data-wp-inview-easing-group="1"]').forEach((group) => {
			const select = group.querySelector('select[data-role="easing-select"]');
			const input = group.querySelector('input[type="text"][data-role="easing-custom"]');
			const wrap = group.querySelector('[data-role="easing-custom-wrap"]');
			const hidden = group.querySelector('input[type="hidden"][data-role="easing-value"]');

			if (!select || !hidden) return;

			const map = {};
			qsa("option", select).forEach((opt) => {
				const key = opt.value;
				const val = opt.dataset.value;
				if (val) map[key] = val;
			});

			const apply = (key) => {
				const isCustom = String(key) === "custom";
				if (wrap) wrap.classList.toggle("wp-inview-hidden", !isCustom);

				if (!isCustom) {
					const presetValue = map[key] || "";
					if (presetValue) hidden.value = presetValue;
				} else {
					const v = String((input && input.value) || "").trim();
					if (v) hidden.value = v;
				}
			};

			select.addEventListener("change", () => apply(select.value));

			if (input) {
				input.addEventListener("input", () => {
					if (select.value === "custom") {
						const v = String(input.value || "").trim();
						if (v) hidden.value = v;
					}
				});
			}

			// initial: pick matching preset or custom
			const current = String(hidden.value || "").trim();
			let matched = null;
			Object.keys(map).forEach((k) => {
				if (String(map[k]).trim() === current) matched = k;
			});

			select.value = matched || "custom";

			// seed custom input from stored value if custom
			if (select.value === "custom" && input && current) input.value = current;

			apply(select.value);
		});
	};

	document.addEventListener("DOMContentLoaded", () => {
		initOpacityGroups();
		initEasingGroups();
	});
})();

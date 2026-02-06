/* assets/js/admin/chips.js */
(function (w) {
	const Admin = w.WPInViewAdmin;
	if (!Admin) return;

	const Chips = {
		name: "chips",

		init(root, ctx, api) {
			const groups = api.qsa("[data-wp-inview-chip-group]", root);
			if (!groups.length) {
				this.initScaleSync(root, api, ctx.ui);
				return;
			}

			const triggerMap = this.buildTriggerMap(ctx.ui);

			groups.forEach((group) => {
				const type = String(group.getAttribute("data-wp-inview-chip-group") || "").trim();
				if (!type) return;

				if (type === "opacity") this.initValueGroup(group, api, { kind: "opacity", seed: "0.2" });
				if (type === "easing") this.initValueGroup(group, api, { kind: "easing", seed: "cubic-bezier(0.22, 1, 0.36, 1)" });
				if (type === "trigger") this.initTriggerGroup(group, api, triggerMap);
				if (type === "rubber") this.initRubberGroup(group, api, ctx.ui);
			});

			// zoom scale sync (percent ↔ scale)
			this.initScaleSync(root, api, ctx.ui);
		},

		buildTriggerMap(ui) {
			const rows = Array.isArray(ui.triggers) ? ui.triggers : [];
			const map = {};
			rows.forEach((r) => {
				if (!r) return;
				const type = String(r.type || "");
				const key = String(r.key || "");
				if (!key || type !== "preset") return;
				map[key] = { threshold: r.threshold, rootMargin: r.rootMargin };
			});
			return map;
		},

		setActive(group, value, api, attr) {
			api.qsa(".wp-inview-chip", group).forEach((chip) => {
				const v = String(chip.getAttribute(attr) || "");
				chip.classList.toggle("is-active", v === String(value));
			});
		},

		initValueGroup(group, api, opts) {
			const chips = api.qsa(".wp-inview-chip[data-value]", group);
			const hidden = api.qs('[data-wp-inview-value="1"]', group);
			const wrap = api.qs('[data-wp-inview-custom-wrap="1"]', group);
			const input = api.qs('[data-wp-inview-custom-input="1"]', group);

			if (!hidden || !chips.length) return;

			const isPresetValue = (val) => chips.some((c) => String(c.getAttribute("data-value")) === String(val) && String(val) !== "custom");

			const apply = (val) => {
				const v = String(val);

				this.setActive(group, v, api, "data-value");

				const isCustom = v === "custom";
				if (wrap) wrap.classList.toggle("wp-inview-hidden", !isCustom);

				if (!isCustom) {
					hidden.value = v;
					return;
				}

				const current = String(hidden.value || "").trim();
				if (input) {
					if (!String(input.value || "").trim()) {
						input.value = isPresetValue(current) ? String(opts.seed) : current || String(opts.seed);
					}
					hidden.value = String(input.value || "").trim();
				}
			};

			// initial
			const current = String(hidden.value || "").trim();
			apply(isPresetValue(current) ? current : "custom");

			// clicks
			chips.forEach((chip) => {
				chip.addEventListener("click", (e) => {
					e.preventDefault();
					apply(String(chip.getAttribute("data-value") || ""));
					if (String(chip.getAttribute("data-value")) === "custom" && input) input.focus();
				});
			});

			// custom typing
			if (input) {
				input.addEventListener("input", () => {
					const v = String(input.value || "").trim();
					if (v) hidden.value = v;
				});
			}
		},

		initRubberGroup(group, api, ui) {
			const chips = api.qsa(".wp-inview-chip[data-key]", group);
			const hiddenMode = api.qs('[data-wp-inview-value="1"]', group);
			const hiddenAmp = api.qs('[data-wp-inview-rubber-amp="1"]', group);
			const hiddenBool = api.qs('[data-wp-inview-rubber-bool="1"]', group);
			const wrap = api.qs('[data-wp-inview-custom-wrap="1"]', group);
			const input = api.qs('[data-wp-inview-rubber-amp-percent="1"]', group);

			if (!hiddenMode || !chips.length) return;

			const ampPresets = {
				off: 0,
				soft: 0.02,
				medium: 0.035,
				hard: 0.055,
			};

			const clamp = (n, min, max) => Math.max(min, Math.min(max, n));

			const setAmp = (amp) => {
				const a = Number(amp);
				if (!hiddenAmp) return;
				hiddenAmp.value = String(clamp(isFinite(a) ? a : 0, 0, 0.1));
			};

			const setBool = (mode) => {
				if (!hiddenBool) return;
				hiddenBool.value = mode && mode !== "off" ? "1" : "0";
			};

			const apply = (mode) => {
				const m = String(mode || "off");
				hiddenMode.value = m;

				this.setActive(group, m, api, "data-key");

				const isCustom = m === "custom";
				if (wrap) wrap.classList.toggle("wp-inview-hidden", !isCustom);

				setBool(m);

				if (m === "off") {
					setAmp(0);
					if (input) input.value = "0";
					return;
				}

				if (!isCustom) {
					const presetAmp = ampPresets[m] ?? 0.035;
					setAmp(presetAmp);
					if (input) input.value = String(Math.round(presetAmp * 1000) / 10);
					return;
				}

				// custom
				if (input) {
					const current = Number(parseFloat(String(input.value || "").replace(",", ".")));
					const fallback = hiddenAmp ? Number(parseFloat(String(hiddenAmp.value || ""))) : 0.035;
					const amp = isFinite(current) ? current / 100 : isFinite(fallback) ? fallback : 0.035;
					input.value = String(Math.round(clamp(amp, 0, 0.1) * 1000) / 10);
					setAmp(amp);
				}
			};

			// initial
			const currentMode = String(hiddenMode.value || "").trim() || "off";
			apply(currentMode);

			chips.forEach((chip) => {
				chip.addEventListener("click", (e) => {
					e.preventDefault();
					const k = String(chip.getAttribute("data-key") || "off");
					apply(k);
					if (k === "custom" && input) input.focus();
				});
			});

			if (input) {
				input.addEventListener("input", () => {
					const pct = Number(parseFloat(String(input.value || "").replace(",", ".")));
					if (!isFinite(pct)) return;
					setAmp(clamp(pct / 100, 0, 0.1));
				});
			}
		},

		initScaleSync(root, api, ui) {
			const wraps = api.qsa('[data-wp-inview-scale-wrap="1"]', root);
			if (!wraps.length) return;

			const clamp = (n, min, max) => Math.max(min, Math.min(max, n));

			wraps.forEach((wrap) => {
				const percentInput = api.qs('[data-wp-inview-scale-percent="1"]', wrap);
				const hiddenScale = api.qs('[data-wp-inview-scale-value="1"]', wrap);
				const readout = api.qs('[data-wp-inview-scale-readout="1"]', wrap);

				const card = wrap.closest('[data-wp-inview-card="1"]') || root;
				const modeSelect = api.qs('[data-wp-inview-zoom-mode="1"]', card);

				if (!percentInput || !hiddenScale) return;

				const getRanges = () => {
					const modes = ui && ui.fields && ui.fields.scaleFrom && ui.fields.scaleFrom.modes ? ui.fields.scaleFrom.modes : {};
					const mode = modeSelect ? String(modeSelect.value || "in") : "in";
					const r = modes[mode] || {};
					return {
						min: Number(r.min ?? (mode === "out" ? 1.01 : 0.85)),
						max: Number(r.max ?? (mode === "out" ? 1.2 : 0.99)),
					};
				};

				const syncFromPercent = () => {
					const ranges = getRanges();
					const pct = Number(parseInt(String(percentInput.value || "100"), 10));
					const scale = clamp(pct / 100, ranges.min, ranges.max);

					hiddenScale.value = String(scale);
					percentInput.value = String(Math.round(scale * 100));
					if (readout) readout.textContent = scale.toFixed(2);
				};

				percentInput.addEventListener("input", syncFromPercent);
				if (modeSelect) modeSelect.addEventListener("change", syncFromPercent);

				// initial
				syncFromPercent();
			});
		},

		initTriggerGroup(group, api, triggerMap) {
			const chips = api.qsa(".wp-inview-chip[data-key]", group);
			const wrap = api.qs('[data-wp-inview-custom-wrap="1"]', group);
			const thr = api.qs('[data-wp-inview-trigger-threshold="1"]', group);
			const rm = api.qs('[data-wp-inview-trigger-rootMargin="1"]', group);

			if (!chips.length || !thr || !rm) return;

			const matchPreset = () => {
				const threshold = Number(parseFloat(thr.value));
				const rootMargin = String(rm.value || "");

				let found = "custom";
				Object.keys(triggerMap).forEach((k) => {
					const row = triggerMap[k];
					if (Number(row.threshold) === threshold && String(row.rootMargin) === rootMargin) found = k;
				});
				return found;
			};

			const apply = (key) => {
				const k = String(key);

				this.setActive(group, k, api, "data-key");

				const isCustom = k === "custom";
				if (wrap) wrap.classList.toggle("wp-inview-hidden", !isCustom);

				if (isCustom) return;

				const row = triggerMap[k];
				if (!row) return;

				thr.value = String(row.threshold);
				rm.value = String(row.rootMargin);
			};

			// initial
			apply(matchPreset());

			// clicks
			chips.forEach((chip) => {
				chip.addEventListener("click", (e) => {
					e.preventDefault();
					apply(String(chip.getAttribute("data-key") || "custom"));
				});
			});

			// manual changes => recompute selected chip
			thr.addEventListener("input", () => apply(matchPreset()));
			rm.addEventListener("input", () => apply(matchPreset()));
		},
	};

	Admin.register(Chips);
})(window);

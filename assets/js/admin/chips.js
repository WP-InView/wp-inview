(function (w) {
	const Admin = w.WPInViewAdmin;
	if (!Admin) return;

	const Chips = {
		name: "chips",

		init(root, ctx, api) {
			const groups = api.qsa("[data-wp-inview-chip-group]", root);
			if (!groups.length) return;

			const triggerMap = this.buildTriggerMap(ctx.ui);

			groups.forEach((group) => {
				const type = String(group.getAttribute("data-wp-inview-chip-group") || "").trim();
				if (!type) return;

				if (type === "opacity") this.initValueGroup(group, api, { kind: "opacity", seed: "0.2" });
				if (type === "easing") this.initValueGroup(group, api, { kind: "easing", seed: "cubic-bezier(0.22, 1, 0.36, 1)" });
				if (type === "trigger") this.initTriggerGroup(group, api, triggerMap);
			});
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

			// initial selection based on current values
			apply(matchPreset());

			// chip clicks
			chips.forEach((chip) => {
				chip.addEventListener("click", (e) => {
					e.preventDefault();
					apply(String(chip.getAttribute("data-key") || ""));
				});
			});

			// if user types custom values, keep selection as custom
			const onCustomChange = () => apply("custom");
			thr.addEventListener("input", onCustomChange);
			rm.addEventListener("input", onCustomChange);
		},
	};

	Admin.register(Chips);
})(window);

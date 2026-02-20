(function (w) {
	alert("działa");
	const Core = w.WPInViewAdminCore;
	if (!Core) return;

	const Cascade = {};

	Cascade.init = (root) => {
		const wrap = Core.qs('[data-wp-inview-general-cascade="1"]', root);
		if (!wrap) return;

		const modeSelect = Core.qs('[data-wp-inview-cascade-mode="1"]', wrap);
		const stepInput = Core.qs('[data-wp-inview-cascade-step="1"]', wrap);
		const stepWrap = Core.qs('[data-wp-inview-cascade-step-wrap="1"]', wrap);
		const presets = Core.qs('[data-wp-inview-cascade-presets="1"]', wrap);

		const syncModeUi = () => {
			if (!modeSelect || !stepInput || !stepWrap) return;
			const isFixed = modeSelect.value === "fixed";
			stepWrap.style.opacity = isFixed ? "1" : "0.85";
			stepInput.setAttribute("aria-describedby", "");
		};

		if (modeSelect) Core.on(modeSelect, "change", syncModeUi);
		syncModeUi();

		if (presets && modeSelect && stepInput) {
			Core.on(presets, "click", (e) => {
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
	};

	w.WPInViewAdminCascade = Cascade;
})(window);

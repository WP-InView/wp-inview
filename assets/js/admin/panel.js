(function () {
	const root = document.querySelector('[data-sf-anim-admin="1"]');
	if (!root) return;

	const targets = {};
	root.querySelectorAll("[data-sf-anim-target]").forEach((el) => {
		const key = el.getAttribute("data-sf-anim-target");
		if (!key) return;
		targets[key] = el;
	});

	const setTarget = (key, value) => {
		if (!targets[key]) return;
		targets[key].value = String(value);
	};

	const getTarget = (key, fallback = "") => {
		if (!targets[key]) return fallback;
		return targets[key].value ?? fallback;
	};

	const syncGroup = (key) => {
		const inputs = root.querySelectorAll(`[data-sf-anim-sync="${key}"]`);
		const target = targets[key];
		if (!inputs.length || !target) return;

		const apply = (val) => {
			inputs.forEach((i) => (i.value = String(val)));
			target.value = String(val);
			updatePreview();
		};

		inputs.forEach((input) => {
			input.addEventListener("input", () => apply(input.value));
			input.addEventListener("change", () => apply(input.value));
		});
	};

	["distance", "duration", "delay", "threshold", "rootMargin"].forEach(syncGroup);

	root.querySelectorAll("[data-sf-anim-extend-range]").forEach((chk) => {
		chk.addEventListener("change", () => {
			const key = chk.getAttribute("data-sf-anim-extend-range");
			if (key !== "duration") return;

			const slider = root.querySelector(`input[type="range"][data-sf-anim-sync="${key}"]`);
			if (!slider) return;

			if (chk.checked) {
				slider.min = "0";
				slider.max = "5000";
				slider.step = "50";
			} else {
				slider.min = "100";
				slider.max = "1200";
				slider.step = "50";
			}

			const val = parseInt(getTarget("duration", "650"), 10);
			slider.value = String(val);
		});
	});

	root.querySelectorAll("[data-sf-anim-quick]").forEach((btn) => {
		btn.addEventListener("click", () => {
			const key = btn.getAttribute("data-sf-anim-quick");
			const value = btn.getAttribute("data-value");
			if (!key || value == null) return;

			setTarget(key, value);

			root.querySelectorAll(`[data-sf-anim-sync="${key}"]`).forEach((i) => (i.value = String(value)));

			updatePreview();
		});
	});

	const easingSelect = root.querySelector('[data-sf-anim-easing-ui="1"]');
	const easingCustomWrap = root.querySelector('[data-sf-anim-easing-custom-wrap="1"]');
	const easingCustomInput = root.querySelector('[data-sf-anim-easing-custom="1"]');

	const parseJSON = (str, fallback) => {
		try {
			return JSON.parse(str);
		} catch {
			return fallback;
		}
	};

	const easingMap = easingSelect ? parseJSON(easingSelect.getAttribute("data-sf-anim-easing-map") || "{}", {}) : {};

	const applyEasingPreset = (key) => {
		if (key === "custom") {
			if (easingCustomWrap) easingCustomWrap.style.display = "";
			const current = getTarget("easing", "cubic-bezier(0.22, 1, 0.36, 1)");
			if (easingCustomInput) easingCustomInput.value = current;
			return;
		}

		if (easingCustomWrap) easingCustomWrap.style.display = "none";
		const easing = easingMap[key] || "cubic-bezier(0.22, 1, 0.36, 1)";
		setTarget("easing", easing);
		updatePreview();
	};

	if (easingSelect) {
		easingSelect.addEventListener("change", () => applyEasingPreset(easingSelect.value));
	}

	if (easingCustomInput) {
		easingCustomInput.addEventListener("input", () => {
			setTarget("easing", easingCustomInput.value);
			updatePreview();
		});
	}

	const triggerSelect = root.querySelector('[data-sf-anim-trigger-ui="1"]');
	const triggerMap = triggerSelect ? parseJSON(triggerSelect.getAttribute("data-sf-anim-trigger-map") || "{}", {}) : {};

	const applyTriggerPreset = (key) => {
		if (key === "custom") return;
		const cfg = triggerMap[key];
		if (!cfg) return;

		setTarget("threshold", cfg.threshold);
		setTarget("rootMargin", cfg.rootMargin);

		root.querySelectorAll(`[data-sf-anim-sync="threshold"]`).forEach((i) => (i.value = String(cfg.threshold)));

		root.querySelectorAll(`[data-sf-anim-sync="rootMargin"]`).forEach((i) => (i.value = String(cfg.rootMargin)));

		updatePreview();
	};

	if (triggerSelect) {
		triggerSelect.addEventListener("change", () => applyTriggerPreset(triggerSelect.value));
	}

	root.querySelectorAll("[data-sf-anim-advanced-toggle]").forEach((chk) => {
		chk.addEventListener("change", () => {
			const key = chk.getAttribute("data-sf-anim-advanced-toggle");
			if (!key) return;

			const panel = root.querySelector(`[data-sf-anim-advanced="${key}"]`);
			if (!panel) return;

			panel.style.display = chk.checked ? "" : "none";
		});
	});

	const previewWrap = root.querySelector('[data-sf-anim-preview="1"]');
	const previewBox = root.querySelector('[data-sf-anim-preview-box="1"]');
	const previewBtn = root.querySelector('[data-sf-anim-preview-replay="1"]');

	const updatePreview = () => {
		if (!previewBox) return;

		const duration = parseInt(getTarget("duration", "650"), 10);
		const delay = parseInt(getTarget("delay", "0"), 10);
		const easing = getTarget("easing", "cubic-bezier(0.22, 1, 0.36, 1)");
		const opacityFrom = root.querySelector("#sf-anim-move-opacity")?.value ?? "0";
		const distance = parseInt(getTarget("distance", "24"), 10);
		const dir = root.querySelector("#sf-anim-move-direction")?.value ?? "up";

		let x = 0;
		let y = 0;
		if (dir === "up") y = distance;
		if (dir === "down") y = -distance;
		if (dir === "left") x = distance;
		if (dir === "right") x = -distance;

		previewBox.style.setProperty("--sf-anim-duration", `${duration}ms`);
		previewBox.style.setProperty("--sf-anim-delay", `${delay}ms`);
		previewBox.style.setProperty("--sf-anim-easing", easing);
		previewBox.style.setProperty("--sf-anim-opacity-from", String(opacityFrom));
		previewBox.style.setProperty("--sf-anim-x", `${x}px`);
		previewBox.style.setProperty("--sf-anim-y", `${y}px`);

		replayPreview();
	};

	const replayPreview = () => {
		if (!previewBox) return;
		previewBox.classList.remove("sf-anim--preview-in");
		previewBox.offsetHeight;
		previewBox.classList.add("sf-anim--preview-in");
	};

	if (previewBtn) {
		previewBtn.addEventListener("click", replayPreview);
	}

	updatePreview();
})();

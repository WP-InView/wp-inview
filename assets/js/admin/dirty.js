/* assets/js/admin/dirty.js */
(function (w, d) {
	const Admin = w.WPInViewAdmin;
	if (!Admin) return;

	const Dirty = {
		name: "dirty",

		init(root, ctx, api) {
			if (Admin.__dirtyMounted) return;
			Admin.__dirtyMounted = true;

			if (!Admin.state) Admin.state = {};
			if (typeof Admin.state.isDirty !== "boolean") Admin.state.isDirty = false;
			if (typeof Admin.state.isSaving !== "boolean") Admin.state.isSaving = false;

			// We arm dirty tracking AFTER initial JS has done its sync work.
			let isArmed = false;

			const markDirty = (ev) => {
				if (!isArmed) return;
				if (Admin.state.isSaving) return;

				// Only user initiated events should mark dirty.
				// Programmatic dispatch typically has isTrusted=false.
				if (ev && ev.isTrusted === false) return;

				Admin.state.isDirty = true;
			};

			const clearDirty = () => {
				Admin.state.isDirty = false;
			};

			const setSaving = () => {
				Admin.state.isSaving = true;
				clearDirty();

				w.setTimeout(() => {
					Admin.state.isSaving = false;
				}, 1500);
			};

			// Mark dirty on any input/select/textarea change inside our page
			api.qsa("input, select, textarea", root).forEach((el) => {
				const tag = (el.tagName || "").toLowerCase();
				const type = (el.getAttribute("type") || "").toLowerCase();

				if (tag === "input" && (type === "submit" || type === "button" || type === "reset")) return;

				el.addEventListener("change", markDirty, { passive: true });
				el.addEventListener("input", markDirty, { passive: true });
			});

			// Save button click
			const saveBtn = api.qs("#submit", root) || api.qs('input[type="submit"][name="submit"]', root) || api.qs('button[type="submit"]', root);

			if (saveBtn) {
				saveBtn.addEventListener(
					"click",
					() => {
						setSaving();
					},
					{ capture: true },
				);
			}

			// Any form submit inside root
			api.qsa("form", root).forEach((form) => {
				form.addEventListener(
					"submit",
					() => {
						setSaving();
					},
					{ capture: true },
				);
			});

			// Confirm on leaving page
			w.addEventListener("beforeunload", (e) => {
				if (Admin.state.isSaving) return;
				if (!Admin.state.isDirty) return;
				e.preventDefault();
				e.returnValue = "";
			});

			// Arm after initial mounts (chips sync etc.)
			// requestAnimationFrame twice is a good cheap "after paint + after other mounts" barrier.
			w.requestAnimationFrame(() => {
				w.requestAnimationFrame(() => {
					isArmed = true;
				});
			});

			// Expose helpers (useful if some modules want to mark dirty manually)
			Admin.setDirty = () => {
				if (Admin.state.isSaving) return;
				Admin.state.isDirty = true;
			};
			Admin.clearDirty = () => clearDirty();
			Admin.isDirty = () => !!Admin.state.isDirty;
			Admin.setSaving = () => setSaving();
		},
	};

	Admin.register(Dirty);
})(window, document);

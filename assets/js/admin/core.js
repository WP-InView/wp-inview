(function (w) {
	const Admin = {
		modules: [],
		register(mod) {
			if (!mod || typeof mod.init !== "function") return;
			this.modules.push(mod);
		},
		qs(sel, root) {
			return (root || document).querySelector(sel);
		},
		qsa(sel, root) {
			return Array.from((root || document).querySelectorAll(sel));
		},
		getRoot() {
			return document.querySelector('[data-sf-anim-admin="1"]');
		},
		getCtx() {
			const g = w.SF_ANIM_GLOBALS || {};
			const ui = g.ui && g.ui.animation ? g.ui.animation : {};
			return { globals: g, ui };
		},
		boot() {
			const root = this.getRoot();
			if (!root) return;

			const ctx = this.getCtx();

			this.modules.forEach((m) => {
				try {
					m.init(root, ctx, this);
				} catch (e) {
					// Fail-safe: one module must not kill the whole admin
					console.error("[SF Animation] Admin module failed:", m && m.name ? m.name : "unknown", e);
				}
			});
		},
	};

	w.SFAnimAdmin = Admin;
})(window);

(function (w) {
	const Admin = w.WPInViewAdmin;
	if (!Admin) return;

	const Switches = {
		name: "switches",
		init(root, ctx, api) {
			api.qsa(".wp-inview-switch", root).forEach((sw) => {
				const input = api.qs('input[type="checkbox"]', sw);
				const text = api.qs(".wp-inview-switch__text", sw);
				if (!input || !text) return;

				const render = () => {
					text.textContent = input.checked ? "On" : "Off";
				};

				input.addEventListener("change", render);
				render();
			});
		},
	};

	Admin.register(Switches);
})(window);

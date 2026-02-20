//assets/js/admin/index.js
(function () {
	const Admin = window.WPInViewAdmin;
	if (!Admin) return;

	const boot = () => Admin.boot();

	if (document.readyState === "loading") {
		document.addEventListener("DOMContentLoaded", boot);
	} else {
		boot();
	}
})();

(function () {
	const Admin = window.SFAnimAdmin;
	if (!Admin) return;

	const boot = () => Admin.boot();

	if (document.readyState === "loading") {
		document.addEventListener("DOMContentLoaded", boot);
	} else {
		boot();
	}
})();

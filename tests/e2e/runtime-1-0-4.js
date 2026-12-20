/* eslint-disable no-console */
/**
 * Runtime tests for 1.0.4 (Playwright, already in node_modules via @wordpress/scripts).
 *
 *   WPIV_WP="wp --path=/path/to/wp"  node tests/e2e/runtime-1-0-4.js [--old]
 *
 * WPIV_WP   wp-cli command prefix for the test site (eval-file paths are relative
 *           to the WordPress root), e.g.
 *           "docker exec -i -u www-data wordpress_wp-inview php /tmp/wp --path=/var/www/html"
 * CHROME    Chrome binary (default /usr/bin/google-chrome)
 * --old     serve build/runtime.js and build/style.css from tag v1.0.3 (to reproduce
 *           the problems this release fixes; failures are expected then).
 *
 * The script creates its fixture pages, changes wp_inview_settings while it runs
 * and restores the original option value at the end. Exit code 0 = all passed.
 * The directory tests/ is not shipped in the plugin zip.
 */
const { execSync } = require("child_process");
const path = require("path");
const { chromium } = require("playwright");

const ROOT = path.resolve(__dirname, "../..");
const WP = process.env.WPIV_WP;
const CHROME = process.env.CHROME || "/usr/bin/google-chrome";
const OLD = process.argv.includes("--old");
const FIXTURES = "wp-content/plugins/wp-inview/tests/e2e/fixtures.php";

if (!WP) {
	console.error("Set WPIV_WP to the wp-cli command prefix of the test site.");
	process.exit(1);
}

const wp = (args, input) => execSync(`${WP} eval-file ${FIXTURES} ${args}`, { input, encoding: "utf8" }).trim();

const results = { passed: 0, failed: [] };
const check = (label, ok, details = "") => {
	if (ok) {
		results.passed++;
		console.log(`  PASS  ${label}`);
	} else {
		results.failed.push(label);
		console.log(`  FAIL  ${label}${details !== "" ? ` — ${details}` : ""}`);
	}
};

const oldAssets = OLD
	? {
			runtime: execSync("git show v1.0.3:build/runtime.js", { cwd: ROOT }),
			style: execSync("git show v1.0.3:build/style.css", { cwd: ROOT }),
		}
	: null;

// Effective opacity: element and ancestors (a hidden parent hides the child).
const effOpacity = (page, sel) =>
	page.evaluate((s) => {
		let el = document.querySelector(s);
		if (!el) return -1;
		let op = 1;
		for (; el && el.nodeType === 1; el = el.parentElement) op *= parseFloat(getComputedStyle(el).opacity);
		return Math.round(op * 100) / 100;
	}, sel);

const htmlClass = (page) => page.evaluate(() => document.documentElement.className);

(async () => {
	const urls = JSON.parse(wp("create"));
	const original = wp("get-option");
	const browser = await chromium.launch({ executablePath: CHROME, headless: true });
	const errors = [];

	const newPage = async (opts = {}, { runtime = "normal" } = {}) => {
		const ctx = await browser.newContext({ viewport: { width: 1200, height: 900 }, ...opts });
		if (oldAssets) {
			await ctx.route(/build\/style\.css/, (r) => r.fulfill({ contentType: "text/css", body: oldAssets.style }));
		}
		await ctx.route(/build\/runtime\.js/, async (r) => {
			if (runtime === "block") return r.abort();
			if (runtime === "delay") await new Promise((res) => setTimeout(res, 2000));
			if (oldAssets) return r.fulfill({ contentType: "application/javascript", body: oldAssets.runtime });
			return r.continue();
		});
		const page = await ctx.newPage();
		page.on("pageerror", (e) => errors.push(`${page.url()}: ${e}`));
		page.on("console", (m) => {
			// net::ERR_FAILED = runtime.js blocked on purpose by this test.
			if (m.type() === "error" && !m.text().includes("net::ERR_FAILED")) errors.push(`${page.url()}: ${m.text()}`);
		});
		return { ctx, page };
	};

	try {
		wp("set pageTransition 0");

		// ── 1. Server HTML ─────────────────────────────────────────────────────
		console.log("\n[1] server HTML");
		{
			const html = execSync(`curl -sL ${urls.hero}`, { encoding: "utf8" });
			const hero = (html.match(/<div[^>]*id="t-hero"[^>]*>/) || [""])[0];
			check("hero has wp-inview but not wp-inview--ready", /\bwp-inview\b/.test(hero) && !/wp-inview--ready/.test(hero), hero);
		}

		// ── 2. animateOnLoad ON (existing installs) ────────────────────────────
		console.log("\n[2] animateOnLoad = on");
		wp("set animateOnLoad 1");
		{
			const { ctx, page } = await newPage({}, { runtime: "delay" });
			await page.goto(urls.cascade, { waitUntil: "commit" });
			await page.waitForSelector("#t-below-6", { state: "attached" });
			await page.waitForTimeout(700); // runtime still delayed
			check("before runtime: html.wp-inview-pre set", (await htmlClass(page)).includes("wp-inview-pre"));
			check("before runtime: cascade root visible", (await page.evaluate(() => getComputedStyle(document.getElementById("t-casc")).opacity)) === "1");
			check("before runtime: cascade items hidden", (await effOpacity(page, "#t-casc-1")) === 0);
			await page.waitForLoadState("load");
			await page.waitForTimeout(1500);
			const cls = await htmlClass(page);
			check("after runtime: html.wp-inview-js, no pre", cls.includes("wp-inview-js") && !cls.includes("wp-inview-pre"), cls);
			check("after runtime: cascade items animated in", (await effOpacity(page, "#t-casc-3")) === 1);
			await ctx.close();
		}
		{
			const { ctx, page } = await newPage({}, { runtime: "delay" });
			await page.goto(urls.hero, { waitUntil: "commit" });
			await page.waitForSelector("#t-hero-p", { state: "attached" });
			await page.waitForTimeout(700);
			check("before runtime: hero hidden (animated on load)", (await effOpacity(page, "#t-hero-p")) === 0);
			await page.waitForLoadState("load");
			await page.waitForTimeout(1500);
			check("after runtime: hero animated in", (await effOpacity(page, "#t-hero-p")) === 1);
			await ctx.close();
		}
		{
			const { ctx, page } = await newPage({}, { runtime: "block" });
			await page.goto(urls.hero, { waitUntil: "load" });
			check("runtime blocked: pre removed at DOMContentLoaded", !(await htmlClass(page)).includes("wp-inview-pre"));
			check("runtime blocked: hero visible", (await effOpacity(page, "#t-hero-p")) === 1);
			check("runtime blocked: below-fold content visible", (await effOpacity(page, "#t-below-6")) === 1);
			await ctx.close();
		}

		// ── 3. animateOnLoad OFF (new installs) ────────────────────────────────
		console.log("\n[3] animateOnLoad = off");
		wp("set animateOnLoad 0");
		{
			const { ctx, page } = await newPage({}, { runtime: "delay" });
			await page.goto(urls.hero, { waitUntil: "commit" });
			await page.waitForSelector("#t-hero-p", { state: "attached" });
			await page.waitForTimeout(700);
			check("before runtime: no pre class", !(await htmlClass(page)).includes("wp-inview-pre"));
			check("before runtime: hero visible", (await effOpacity(page, "#t-hero-p")) === 1);
			await page.waitForLoadState("load");
			await page.waitForTimeout(100);
			check("after runtime: hero stays visible (final state)", (await effOpacity(page, "#t-hero-p")) === 1);
			check("after runtime: below-fold element hidden until scrolled", (await effOpacity(page, "#t-below-6")) === 0);
			await page.evaluate(() => document.getElementById("t-below-6").scrollIntoView({ block: "center" }));
			await page.waitForTimeout(1500);
			check("scrolled: below-fold element animated in", (await effOpacity(page, "#t-below-6")) === 1);
			await ctx.close();
		}
		{
			const { ctx, page } = await newPage();
			await page.goto(urls.cascade, { waitUntil: "load" });
			await page.waitForTimeout(100);
			check("cascade in first screen: items visible at once", (await effOpacity(page, "#t-casc-1")) === 1);
			await ctx.close();
		}
		wp("set animateOnLoad 1");

		// ── 4. Focus and anchors ───────────────────────────────────────────────
		console.log("\n[4] focus and anchors");
		{
			const { ctx, page } = await newPage();
			await page.goto(urls.hero, { waitUntil: "load" });
			await page.waitForTimeout(1200);
			// Focus the link before section 5 without scrolling, then Tab into section 5.
			await page.evaluate(() => document.getElementById("t-below-link-4").focus({ preventScroll: true }));
			await page.keyboard.press("Tab");
			const focused = await page.evaluate(() => document.activeElement && document.activeElement.id);
			const op = await effOpacity(page, "#t-below-5");
			check("Tab into hidden section: focused link's section shown at once", focused === "t-below-link-5" && op === 1, `focused=${focused} opacity=${op}`);
			await ctx.close();
		}
		{
			const { ctx, page } = await newPage();
			await page.goto(`${urls.hero}#t-below-4`, { waitUntil: "load" });
			await page.waitForTimeout(50);
			check("load with #anchor: target shown at once", (await effOpacity(page, "#t-below-4")) === 1);
			await page.evaluate(() => {
				location.hash = "#t-below-6";
			});
			await page.waitForTimeout(50);
			check("hashchange: target shown at once", (await effOpacity(page, "#t-below-6")) === 1);
			await ctx.close();
		}

		// ── 5. Page transitions: clicks ────────────────────────────────────────
		console.log("\n[5] page transitions: clicks");
		wp("set pageTransition 1");
		const overlayActive = (page) => page.evaluate(() => (document.getElementById("wp-inview-pt-overlay") || { className: "" }).className.includes("wp-inview-pt-active"));
		{
			const { ctx, page } = await newPage();
			await page.goto(urls.start, { waitUntil: "load" });
			await page.waitForTimeout(500);
			await page.evaluate(() => {
				document.getElementById("t-modal").addEventListener("click", (e) => {
					e.preventDefault();
					window.__modal = (window.__modal || 0) + 1;
				});
			});
			await page.click("#t-modal");
			await page.waitForTimeout(1000);
			check("link handled by another script (preventDefault on the link): no transition", page.url() === urls.start && (await page.evaluate(() => window.__modal)) === 1, page.url());

			await page.evaluate(() => {
				document.addEventListener("click", (e) => {
					if (e.target.closest("#t-ext")) {
						e.preventDefault();
						window.__docHandled = true;
					}
				});
			});
			await page.click("#t-ext");
			await page.waitForTimeout(1000);
			check("preventDefault in a document handler added later: no transition", page.url() === urls.start && (await page.evaluate(() => window.__docHandled)) === true, page.url());

			const mid = await page.evaluate(() => {
				const a = document.getElementById("t-go");
				a.addEventListener("click", (e) => e.preventDefault(), { once: true }); // keep the page
				a.dispatchEvent(new MouseEvent("click", { bubbles: true, cancelable: true, button: 1 }));
				return (document.getElementById("wp-inview-pt-overlay") || { className: "" }).className;
			});
			check("non-left button click: no transition", !mid.includes("wp-inview-pt-active"), mid);
			await ctx.close();
		}
		{
			const { ctx, page } = await newPage();
			await page.goto(urls.start, { waitUntil: "load" });
			await page.waitForTimeout(500);
			const cls = await page.evaluate(() => {
				const a = document.getElementById("t-ext"); // rel="external"
				a.addEventListener("click", (e) => e.preventDefault()); // runs before the window listener
				const ev = new MouseEvent("click", { bubbles: true, cancelable: true, button: 0 });
				// Clear defaultPrevented effect: test the rel check alone.
				Object.defineProperty(ev, "defaultPrevented", { get: () => false });
				a.dispatchEvent(ev);
				return document.getElementById("wp-inview-pt-overlay").className;
			});
			check('rel="external": no transition', !cls.includes("wp-inview-pt-active"), cls);
			const cls2 = await page.evaluate(() => {
				const a = document.getElementById("t-go");
				a.setAttribute("data-no-transition", "");
				a.addEventListener("click", (e) => e.preventDefault());
				const ev = new MouseEvent("click", { bubbles: true, cancelable: true, button: 0 });
				Object.defineProperty(ev, "defaultPrevented", { get: () => false });
				a.dispatchEvent(ev);
				return document.getElementById("wp-inview-pt-overlay").className;
			});
			check("data-no-transition: no transition", !cls2.includes("wp-inview-pt-active"), cls2);
			await ctx.close();
		}
		{
			const { ctx, page } = await newPage();
			await page.goto(urls.hero, { waitUntil: "load" });
			await page.waitForTimeout(500);
			await page.evaluate(() => {
				window.__marker = 1;
				const a = document.createElement("a");
				a.id = "t-same-doc";
				a.href = `${location.origin}${location.pathname}${location.search}#t-below-4`;
				a.textContent = "same document";
				document.body.prepend(a);
			});
			await page.click("#t-same-doc");
			await page.waitForTimeout(800);
			const st = await page.evaluate(() => ({ marker: window.__marker, hash: location.hash, y: window.scrollY }));
			check("same-page link with #fragment: scrolls, no reload, no transition", st.marker === 1 && st.hash === "#t-below-4" && st.y > 0 && !(await overlayActive(page)), JSON.stringify(st));
			await ctx.close();
		}
		{
			const { ctx, page } = await newPage();
			await page.goto(urls.start, { waitUntil: "load" });
			await page.waitForTimeout(500);
			const t0 = Date.now();
			await Promise.all([page.waitForURL(urls.hero, { timeout: 15000 }), page.click("#t-go")]);
			check("normal link: transition runs and navigates", true, `${Date.now() - t0} ms`);
			await page.waitForLoadState("load");
			await page.waitForTimeout(1500);
			check("incoming page: lock released, content visible", !(await htmlClass(page)).includes("wp-inview-pt-pre") && (await effOpacity(page, "#t-hero-p")) === 1);

			// Back button (bfcache or reload): the previous page must not stay covered.
			await page.goBack({ waitUntil: "load" });
			await page.waitForTimeout(800);
			const back = await page.evaluate(() => ({
				cls: document.documentElement.className,
				overlay: (document.getElementById("wp-inview-pt-overlay") || { className: "" }).className,
			}));
			check("back button: page not covered", !back.cls.includes("wp-inview-pt-pre") && !back.overlay.includes("wp-inview-pt-active"), JSON.stringify(back));
			await ctx.close();
		}
		{
			// Incoming page whose runtime never comes: the lock must end by itself, fast.
			const { ctx, page } = await newPage({}, { runtime: "normal" });
			await page.goto(urls.start, { waitUntil: "load" });
			await page.waitForTimeout(500);
			await ctx.route(/build\/runtime\.js/, (r) => r.abort());
			await ctx.addInitScript(() => {
				new MutationObserver(() => {
					const h = document.documentElement;
					if (!h) return;
					if (window.__lockOn === undefined && h.classList.contains("wp-inview-pt-pre")) window.__lockOn = performance.now();
					if (window.__lockOn !== undefined && window.__lockOff === undefined && !h.classList.contains("wp-inview-pt-pre")) window.__lockOff = performance.now();
				}).observe(document, { subtree: true, childList: true, attributes: true, attributeFilter: ["class"] });
			});
			await Promise.all([page.waitForURL(urls.hero, { timeout: 15000 }), page.click("#t-go")]);
			await page.waitForTimeout(2500);
			const lock = await page.evaluate(() => ({ on: window.__lockOn, off: window.__lockOff }));
			const held = lock.off !== undefined && lock.on !== undefined ? Math.round(lock.off - lock.on) : -1;
			check("runtime missing on incoming page: lock ends by itself within ~1 s", held >= 0 && held <= 1300, `held ${held} ms`);
			await ctx.close();
		}

		// ── 6. Reduced motion and no JS ────────────────────────────────────────
		console.log("\n[6] reduced motion, no JS");
		{
			const { ctx, page } = await newPage({ reducedMotion: "reduce" });
			await page.goto(urls.start, { waitUntil: "load" });
			await page.waitForTimeout(300);
			await Promise.all([page.waitForURL(urls.hero), page.click("#t-go")]);
			await page.waitForLoadState("load");
			await page.waitForTimeout(100);
			const cls = await htmlClass(page);
			check("reduced motion: no pre class, animations off", !cls.includes("wp-inview-pre") && (await effOpacity(page, "#t-below-6")) === 1, cls);
			check("reduced motion: no page-transition lock", !cls.includes("wp-inview-pt-pre"), cls);
			await ctx.close();
		}
		{
			const { ctx, page } = await newPage({ javaScriptEnabled: false });
			await page.goto(urls.hero, { waitUntil: "load" });
			check("no JS: hero visible", (await effOpacity(page, "#t-hero-p")) === 1);
			check("no JS: below-fold visible", (await effOpacity(page, "#t-below-6")) === 1);
			await ctx.close();
		}

		console.log("\n[7] console");
		check("no JS errors on the tested pages", errors.length === 0, errors.slice(0, 5).join(" | "));
	} finally {
		await browser.close();
		wp("put-option", original);
		wp("delete");
	}

	console.log(`\n${results.passed} passed, ${results.failed.length} failed`);
	process.exit(results.failed.length ? 1 : 0);
})().catch((e) => {
	console.error(e);
	process.exit(1);
});

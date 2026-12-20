#!/usr/bin/env node
/* eslint-disable no-console */

/**
 * make-zip.js — builds a WordPress-ready distribution ZIP.
 *
 * Usage:
 *   node ./tools/make-zip.js
 *
 * Output:
 *   dist/wp-inview-{version}.zip
 *
 * The ZIP contains runtime files plus source (src/, tools/, package files)
 * required to rebuild build/. node_modules, dist and .pot files are excluded.
 */

const fs = require("fs");
const path = require("path");
const { execSync } = require("child_process");

// ─── Config ──────────────────────────────────────────────────────────────────

const root = process.cwd();
const pkg = JSON.parse(fs.readFileSync(path.join(root, "package.json"), "utf8"));
const pluginSlug = pkg.name; // "wp-inview"
const version = pkg.version; // e.g. "0.9.0"
const distDir = path.join(root, "dist");
const zipName = `${pluginSlug}-${version}.zip`;
const zipPath = path.join(distDir, zipName);

// Files and folders to include (relative to root).
// Folders are included recursively; individual files are listed explicitly.
// src/, tools/ and package files are shipped so the build can be reproduced
// (WordPress.org guideline: human-readable source for compiled code).
const INCLUDE = [
	"wp-inview.php",
	"uninstall.php",
	"readme.txt",
	"includes",
	"assets",
	"build",
	"languages",
	"src",
	"tools",
	"package.json",
	"package-lock.json",
];

// Glob patterns to exclude even if they fall inside an included folder.
// Uses zip's -x flag — patterns must match the path inside the archive.
const EXCLUDE_PATTERNS = [
	// Translation source — not needed at runtime
	`${pluginSlug}/languages/*.pot`,
	// Any backup files left by editors
	`${pluginSlug}/*.bak`,
	`${pluginSlug}/**/*.bak`,
	// macOS noise
	`${pluginSlug}/**/.DS_Store`,
	`${pluginSlug}/**/.__*`,
	// Windows noise
	`${pluginSlug}/**/Thumbs.db`,
];

// ─── Helpers ─────────────────────────────────────────────────────────────────

function ensureDir(dir) {
	if (!fs.existsSync(dir)) {
		fs.mkdirSync(dir, { recursive: true });
	}
}

function checkZipAvailable() {
	try {
		execSync("zip --version", { stdio: "ignore" });
	} catch {
		console.error("❌  'zip' command not found. Install it and try again.");
		process.exit(1);
	}
}

function removeOldZip() {
	if (fs.existsSync(zipPath)) {
		fs.unlinkSync(zipPath);
		console.log(`🗑  Removed old ${zipName}`);
	}
}

function verifyBuildExists() {
	const buildDir = path.join(root, "build");
	if (!fs.existsSync(buildDir) || fs.readdirSync(buildDir).length === 0) {
		console.error("❌  build/ directory is empty or missing. Run 'npm run build' first.");
		process.exit(1);
	}
}

function buildZip() {
	// We cd to the parent of root so the archive contains wp-inview/... paths.
	const parent = path.dirname(root);
	const dirName = path.basename(root); // "wp-inview"

	// Build include list — prefix each entry with the plugin directory name.
	const includeArgs = INCLUDE.map((entry) => `${dirName}/${entry}`).join(" ");

	// Build exclude list for zip -x.
	const excludeArgs = EXCLUDE_PATTERNS.map((p) => `-x "${p}"`).join(" ");

	const cmd = `cd "${parent}" && zip -rq "${zipPath}" ${includeArgs} ${excludeArgs}`;

	console.log(`📦  Building ${zipName}…`);
	execSync(cmd, { stdio: "inherit" });
}

function printResult() {
	const stats = fs.statSync(zipPath);
	const sizeMB = (stats.size / 1024 / 1024).toFixed(2);
	console.log(`✅  dist/${zipName}  (${sizeMB} MB)`);
}

// ─── Main ────────────────────────────────────────────────────────────────────

checkZipAvailable();
ensureDir(distDir);
removeOldZip();
verifyBuildExists();
buildZip();
printResult();

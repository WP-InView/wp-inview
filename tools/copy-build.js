/* eslint-disable no-console */
const fs = require("fs");
const path = require("path");

const sass = require("sass");
const esbuild = require("esbuild");

const root = process.cwd();
const buildDir = path.join(root, "build");

const ensureDir = (dir) => {
	if (!fs.existsSync(dir)) fs.mkdirSync(dir, { recursive: true });
};

const compileScss = (inFile, outFile) => {
	const inputPath = path.join(root, inFile);
	const outputPath = path.join(root, outFile);

	if (!fs.existsSync(inputPath)) {
		console.error(`Missing SCSS input: ${inFile}`);
		process.exit(1);
	}

	const result = sass.renderSync({
		file: inputPath,
		outputStyle: "compressed",
		sourceMap: false,

		// 🔇 suppress all deprecation warnings
		quietDeps: true,
		logger: {
			warn() {},
			debug() {},
		},
	});
	fs.writeFileSync(outputPath, result.css);
};

const bundleRuntime = async (inFile, outFile) => {
	const inputPath = path.join(root, inFile);
	const outputPath = path.join(root, outFile);

	if (!fs.existsSync(inputPath)) {
		console.error(`Missing runtime entry: ${inFile}`);
		process.exit(1);
	}

	await esbuild.build({
		entryPoints: [inputPath],
		outfile: outputPath,
		bundle: true,
		minify: true,
		sourcemap: false,
		format: "iife",
		target: ["es2018"],
	});
};

(async () => {
	ensureDir(buildDir);

	compileScss("src/styles/frontend/index.scss", "build/style.css");
	compileScss("src/editor/styles/index.scss", "build/editor.css");
	await bundleRuntime("src/runtime/index.js", "build/runtime.js");
})();

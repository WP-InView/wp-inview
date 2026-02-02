const fs = require('fs');
const path = require('path');

const root = process.cwd();

const copy = (from, to) => {
  const src = path.join(root, from);
  const dst = path.join(root, to);

  if (!fs.existsSync(src)) {
    console.error(`Missing source file: ${from}`);
    process.exit(1);
  }

  fs.mkdirSync(path.dirname(dst), { recursive: true });
  fs.copyFileSync(src, dst);
};

fs.mkdirSync(path.join(root, 'build'), { recursive: true });

copy('assets/runtime/runtime.js', 'build/runtime.js');
copy('assets/css/style.css', 'build/style.css');
copy('assets/css/editor.css', 'build/editor.css');

console.log('Copied runtime and css into build/');

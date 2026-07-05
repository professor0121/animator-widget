/**
 * Build per-widget Tailwind CSS bundles.
 */
const { execSync } = require('child_process');
const fs = require('fs');
const path = require('path');

const srcDir = path.join(__dirname, '../assets/css/src/widgets');
const outDir = path.join(__dirname, '../assets/build/widgets');

if (!fs.existsSync(outDir)) {
	fs.mkdirSync(outDir, { recursive: true });
}

const widgets = fs.readdirSync(srcDir).filter((f) => f.endsWith('.css'));

widgets.forEach((file) => {
	const slug = file.replace('.css', '');
	const input = path.join(srcDir, file);
	const output = path.join(outDir, `${slug}.css`);

	execSync(`npx tailwindcss -i "${input}" -o "${output}" --minify`, {
		stdio: 'inherit',
		cwd: path.join(__dirname, '..'),
	});

	console.log(`Built ${slug}.css`);
});

console.log('All widget CSS bundles built.');

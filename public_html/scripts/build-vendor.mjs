import { mkdir, readdir, readFile, writeFile } from 'node:fs/promises';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = dirname(dirname(fileURLToPath(import.meta.url)));
const assetRoot = join(root, 'assets');
const phosphorSource = join(root, 'node_modules', '@phosphor-icons', 'web', 'src');
const gsapSource = join(root, 'node_modules', 'gsap', 'dist');
const phosphorDestination = join(assetRoot, 'vendor', 'phosphor');
const usedIcons = new Set();

async function collectIconClasses(directory) {
  for (const entry of await readdir(directory, { withFileTypes: true })) {
    if (entry.isDirectory()) {
      if (!['node_modules', 'kpi', 'my-project'].includes(entry.name)) {
        await collectIconClasses(join(directory, entry.name));
      }
      continue;
    }

    if (entry.isFile() && entry.name.endsWith('.php')) {
      const source = await readFile(join(directory, entry.name), 'utf8');
      for (const [icon] of source.matchAll(/\bph-[a-z0-9-]+\b/g)) {
        usedIcons.add(icon);
      }
      for (const [, icon] of source.matchAll(/["']icon["']\s*=>\s*["']([a-z0-9-]+)["']/gi)) {
        usedIcons.add(`ph-${icon}`);
      }
    }
  }
}

await mkdir(join(assetRoot, 'js'), { recursive: true });
await mkdir(phosphorDestination, { recursive: true });
await collectIconClasses(root);

const gsap = await readFile(join(gsapSource, 'gsap.min.js'), 'utf8');
const scrollTrigger = await readFile(join(gsapSource, 'ScrollTrigger.min.js'), 'utf8');
await writeFile(join(assetRoot, 'js', 'vendor.min.js'), `${gsap}\n${scrollTrigger}\n`);

for (const weight of ['regular', 'bold', 'fill', 'duotone']) {
  const fontName = {
    regular: 'Phosphor.woff2',
    bold: 'Phosphor-Bold.woff2',
    fill: 'Phosphor-Fill.woff2',
    duotone: 'Phosphor-Duotone.woff2',
  }[weight];
  const font = await readFile(join(phosphorSource, weight, fontName));
  const fontFamily = {
    regular: 'ph',
    bold: 'ph-bold',
    fill: 'ph-fill',
    duotone: 'ph-duotone',
  }[weight];
  const sourceCss = await readFile(join(phosphorSource, weight, 'style.css'), 'utf8');
  const css = [...sourceCss.matchAll(/([^{}]+)\{([^{}]*)\}/g)]
    .filter(([, rawSelector]) => {
      const selector = rawSelector.replace(/\/\*[\s\S]*?\*\//g, '').trim();
      if (selector === '@font-face' || selector === `.${fontFamily}`) {
        return true;
      }
      return [...selector.matchAll(/\.(ph-[a-z0-9-]+):(before|after)/g)]
        .some(([, icon]) => usedIcons.has(icon));
    })
    .map(([, selector, declarations]) => {
      const normalizedDeclarations = declarations
        .replace(
          /src:\s*[\s\S]*?;\s*font-weight:/,
          `src: url("/assets/vendor/phosphor/${fontName}") format("woff2");\n  font-weight:`,
        )
        .replace(/font-display:\s*block;/g, 'font-display: swap;');
      return `${selector.trim()}{${normalizedDeclarations.trim()}}`;
    })
    .join('\n');

  await writeFile(join(phosphorDestination, `${weight}.css`), css);
  await writeFile(join(phosphorDestination, fontName), font);
}

import { mkdir, readdir, readFile, writeFile } from 'node:fs/promises';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import subsetFont from 'subset-font';

const root = dirname(dirname(fileURLToPath(import.meta.url)));
const assetRoot = join(root, 'assets');
const phosphorSource = join(root, 'node_modules', '@phosphor-icons', 'web', 'src');
const gsapSource = join(root, 'node_modules', 'gsap', 'dist');
const phosphorDestination = join(assetRoot, 'vendor', 'phosphor');
const weightNames = ['regular', 'bold', 'fill', 'duotone'];
const weightClass = { regular: 'ph', bold: 'ph-bold', fill: 'ph-fill', duotone: 'ph-duotone' };
const weightClassList = Object.values(weightClass);
const usedIcons = Object.fromEntries(weightNames.map((weight) => [weight, new Set()]));

async function collectIconClasses(directory) {
  for (const entry of await readdir(directory, { withFileTypes: true })) {
    if (entry.isDirectory()) {
      if (!['node_modules', 'kpi', 'my-project', 'oldcode', 'php', 'portal', 'quote', 'website-manager'].includes(entry.name)) {
        await collectIconClasses(join(directory, entry.name));
      }
      continue;
    }

    // .js and .html are scanned too: icons swapped in by scripts (menu ph-list/ph-x, Instagram hover)
    // would otherwise be dropped from the CSS and disappear.
    if (entry.isFile() && /\.(php|js|html)$/.test(entry.name) && !entry.name.endsWith('.min.js')) {
      const source = await readFile(join(directory, entry.name), 'utf8');
      // Pair each icon with the weight classes written next to it (class="ph-fill ph-phone"), so a
      // weight's CSS and font only carry the icons used in that weight. An icon written without a
      // weight (a script swapping ph-list for ph-x, an 'icon' => 'name' array) is kept in every weight.
      for (const [, text] of source.matchAll(/["'`]([^"'`\n]*\bph-[a-z0-9-]+[^"'`\n]*)["'`]/g)) {
        const tokens = text.split(/[\s.]+/);
        const weights = weightNames.filter((weight) => tokens.includes(weightClass[weight]));
        const icons = tokens.filter((token) => /^ph-[a-z0-9-]+$/.test(token) && !weightClassList.includes(token));
        for (const icon of icons) {
          for (const weight of weights.length ? weights : weightNames) {
            usedIcons[weight].add(icon);
          }
        }
      }
      for (const [, icon] of source.matchAll(/["']icon["']\s*=>\s*["']([a-z0-9-]+)["']/gi)) {
        for (const weight of weightNames) {
          usedIcons[weight].add(`ph-${icon}`);
        }
      }
    }
  }
}

await mkdir(join(assetRoot, 'js'), { recursive: true });
await mkdir(phosphorDestination, { recursive: true });
await collectIconClasses(root);

const gsap = await readFile(join(gsapSource, 'gsap.min.js'), 'utf8');
const scrollTrigger = await readFile(join(gsapSource, 'ScrollTrigger.min.js'), 'utf8');
const runtime = await readFile(join(root, 'scripts', 'fd-runtime.js'), 'utf8');
await writeFile(join(assetRoot, 'js', 'vendor.min.js'), `${gsap}\n${scrollTrigger}\n${runtime}`);

for (const weight of weightNames) {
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
        .some(([, icon]) => usedIcons[weight].has(icon));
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

  // Subset the icon font to the glyphs the kept rules use (the full fonts are 130–165 KB each).
  const glyphs = [...css.matchAll(/content:\s*"\\([0-9a-f]+)"/gi)]
    .map(([, hex]) => String.fromCodePoint(parseInt(hex, 16)))
    .join('');
  const subset = await subsetFont(font, glyphs, { targetFormat: 'woff2' });

  await writeFile(join(phosphorDestination, `${weight}.css`), css);
  await writeFile(join(phosphorDestination, fontName), subset);
  console.log(`${weight}: ${[...new Set(glyphs)].length} glyphs, ${font.length} -> ${subset.length} bytes`);
}

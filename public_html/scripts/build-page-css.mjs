// Builds a page-specific stylesheet that is inlined into the page's <head>, so the first paint does
// not wait for a separate CSS request. Same Tailwind build as site.min.css (same site.css, config and
// custom CSS), but only scanning the files that make up that page, and only the Phosphor icons that
// those files use. site.min.css is still loaded after the page has loaded (see index.php), so any
// class that only arrives later (e.g. from CMS content) is covered too.
//
//   npm run build:page-css      (writes assets/css/home.min.css)
import { execFileSync } from 'node:child_process';
import { readFileSync, writeFileSync, unlinkSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = join(dirname(fileURLToPath(import.meta.url)), '..');
const pages = {
  home: ['index.php', 'includes/navbar.php', 'includes/footer.php', 'includes/floating-contact.php', 'includes/cms.php'],
};

const siteCss = readFileSync(join(root, 'assets/css/site.css'), 'utf8');
for (const [name, files] of Object.entries(pages)) {
  const sources = files.map((file) => `@source "../../${file}";`).join('\n');
  const input = siteCss.replace(/^@source .*\n/gm, '').replace(/(@config [^\n]+\n)/, `$1${sources}\n`);
  const inputPath = join(root, `assets/css/.page-${name}.input.css`);
  const outputPath = join(root, `assets/css/${name}.min.css`);
  writeFileSync(inputPath, input);
  try {
    execFileSync(join(root, 'node_modules/.bin/tailwindcss'), ['-i', inputPath, '-o', outputPath, '--minify'], { cwd: root, stdio: 'inherit' });
  } finally {
    unlinkSync(inputPath);
  }

  // Phosphor: keep the base rules and only the icons that appear in the page's files.
  const text = files.map((file) => readFileSync(join(root, file), 'utf8')).join('\n');
  const used = new Set(text.match(/\bph-[a-z0-9-]+/g) || []);
  let css = readFileSync(outputPath, 'utf8');
  css = css.replace(/(^|})([^{}@]*\.ph-[a-z0-9-]+[^{}]*)\{([^{}]*)\}/g, (rule, before, selector, body) => {
    const kept = selector.split(',').filter((part) => {
      const icons = part.match(/\.ph-[a-z0-9-]+/g) || [];
      // weight classes (.ph-bold, .ph-fill, …) are base rules, not icons
      return icons.every((icon) => /^\.ph-(bold|fill|duotone|light|thin)$/.test(icon) || used.has(icon.slice(1)));
    });
    return kept.length ? `${before}${kept.join(',')}{${body}}` : before;
  });
  writeFileSync(outputPath, css);
  console.log(`${name}.min.css: ${css.length} bytes, ${used.size} icon classes`);
}

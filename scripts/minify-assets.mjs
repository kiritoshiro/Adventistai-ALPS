// Writes the minified copies the theme loads or embeds, from the readable
// sources (the theme falls back to a source when SCRIPT_DEBUG is on or the
// copy is missing). lightningcss and terser are already build dependencies.
//
//   node scripts/minify-assets.mjs           rebuild
//   node scripts/minify-assets.mjs --check   fail if any copy is out of date (CI)
import { readFileSync, writeFileSync, existsSync } from 'node:fs';
import { transform } from 'lightningcss';
import { minify } from 'terser';

const assets = [
  ['assets/css/site-overrides.css', 'assets/css/site-overrides.min.css'],
  ['assets/css/card-scroller.css', 'assets/css/card-scroller.min.css'],
  ['assets/css/page-hero.css', 'assets/css/page-hero.min.css'],
  ['assets/css/responsive-zoom-fixes.css', 'assets/css/responsive-zoom-fixes.min.css'],
  ['assets/css/brand-identity.css', 'assets/css/brand-identity.min.css'],
  ['assets/css/front-page.css', 'assets/css/front-page.min.css'],
  ['assets/css/sabbath-timer.css', 'assets/css/sabbath-timer.min.css'],
  ['assets/css/campaign-band.css', 'assets/css/campaign-band.min.css'],
  ['assets/css/adv-search.css', 'assets/css/adv-search.min.css'],
  ['assets/css/sidebar-layout.css', 'assets/css/sidebar-layout.min.css'],
  ['assets/css/side-sections.css', 'assets/css/side-sections.min.css'],
  ['assets/css/sidebar-rail.css', 'assets/css/sidebar-rail.min.css'],
  ['assets/css/sidebar-rail-steps.css', 'assets/css/sidebar-rail-steps.min.css'],
  ['assets/css/sidebar-rail-scaled.css', 'assets/css/sidebar-rail-scaled.min.css'],
  ['assets/js/sabbath-timer.js', 'assets/js/sabbath-timer.min.js'],
  ['assets/js/slider-images.js', 'assets/js/slider-images.min.js'],
  ['assets/js/side-column.js', 'assets/js/side-column.min.js'],
  ['assets/js/page-hero-zoom.js', 'assets/js/page-hero-zoom.min.js'],
];

const check = process.argv.includes('--check');
let failed = false;
for (const [source, target] of assets) {
  // Same bytes on Windows (CRLF checkouts) and in CI.
  const code = readFileSync(source, 'utf8').replace(/\r\n/g, '\n');
  const output = source.endsWith('.css')
    ? transform({ filename: source, code: Buffer.from(code), minify: true }).code.toString() + '\n'
    : (await minify(code, { ecma: 2020, compress: true, mangle: true, format: { comments: false } })).code + '\n';

  if (check) {
    const current = existsSync(target) ? readFileSync(target, 'utf8').replace(/\r\n/g, '\n') : '';
    if (current !== output) {
      console.error(`${target} is out of date: run node scripts/minify-assets.mjs`);
      failed = true;
    } else {
      console.log(`PASS: ${target} is up to date (${output.length} bytes from ${code.length}).`);
    }
  } else {
    writeFileSync(target, output);
    console.log(`Wrote ${target}: ${output.length} bytes from ${code.length}.`);
  }
}
process.exit(failed ? 1 : 0);

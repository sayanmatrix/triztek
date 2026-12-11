/**
 * Full-page screenshots of the Playground site at phone, tablet and desktop widths.
 *
 * Usage: npm run shots [-- /services/ /about-us/]
 *   BASE_URL  Playground address (default http://127.0.0.1:9400)
 *   PAGES     Comma-separated paths, used when no paths are passed (default: the three
 *             Figma example pages and the Services listing page)
 *
 * Saves tests/screenshots/<page>-<width>.png and exits with an error if a page fails to
 * load, returns an HTTP error, prints a PHP error, or logs a JavaScript error.
 */
import { chromium } from 'playwright';
import { mkdir, writeFile } from 'node:fs/promises';
import { fileURLToPath } from 'node:url';
import path from 'node:path';

const BASE_URL = (process.env.BASE_URL || 'http://127.0.0.1:9400').replace(/\/$/, '');
const pages = process.argv.slice(2).length
	? process.argv.slice(2)
	: (process.env.PAGES || '/services/crystal-reports/,/solutions/sap-business-one-cloud/,/industries/process-manufacturing/,/services/').split(',').map((p) => p.trim()).filter(Boolean);
const widths = [
	{ width: 375, height: 812 },
	{ width: 768, height: 1024 },
	{ width: 1440, height: 900 },
];
const outDir = path.join(path.dirname(fileURLToPath(import.meta.url)), 'screenshots');
const phpError = /(Fatal error|Parse error|Warning|Notice|Deprecated)<\/b>:|There has been a critical error/;

await mkdir(outDir, { recursive: true });

const browser = await chromium.launch();
const problems = [];
const saved = [];

for (const pagePath of pages) {
	const slug = pagePath.replace(/^\/|\/$/g, '').replace(/[^a-z0-9]+/gi, '-') || 'home';

	for (const viewport of widths) {
		const context = await browser.newContext({ viewport, reducedMotion: 'reduce' });
		const page = await context.newPage();
		const label = `${pagePath} at ${viewport.width}px`;

		page.on('pageerror', (error) => problems.push(`${label}: JavaScript error: ${error.message}`));
		page.on('console', (msg) => {
			if (msg.type() === 'error') problems.push(`${label}: console error: ${msg.text()}`);
		});

		try {
			const response = await page.goto(BASE_URL + pagePath, { waitUntil: 'networkidle', timeout: 60000 });
			if (!response || response.status() >= 400) {
				problems.push(`${label}: HTTP ${response ? response.status() : 'no response'}`);
			}

			const html = await page.content();
			if (phpError.test(html)) problems.push(`${label}: PHP error printed on the page`);

			// Scroll to the bottom and back so lazy-loaded images load before the capture.
			await page.evaluate(async () => {
				for (let y = 0; y < document.body.scrollHeight; y += window.innerHeight) {
					window.scrollTo(0, y);
					await new Promise((resolve) => setTimeout(resolve, 100));
				}
				window.scrollTo(0, 0);
			});
			await page.waitForLoadState('networkidle');
			await page.evaluate(() => document.fonts.ready);

			const file = path.join(outDir, `${slug}-${viewport.width}.png`);
			await page.screenshot({ path: file, fullPage: true });
			saved.push(path.relative(process.cwd(), file));
		} catch (error) {
			problems.push(`${label}: ${error.message.split('\n')[0]}`);
		}

		await context.close();
	}
}

await browser.close();

await writeFile(path.join(outDir, 'report.json'), JSON.stringify({ baseUrl: BASE_URL, saved, problems }, null, '\t'));

saved.forEach((file) => console.log(`Saved ${file}`));
if (problems.length) {
	console.error(`\n${problems.length} problem(s):\n- ${problems.join('\n- ')}`);
	process.exit(1);
}
console.log('\nAll pages loaded without errors.');

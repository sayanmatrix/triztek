/**
 * One-step check: starts Playground, waits for the site, takes the screenshots, stops Playground.
 *
 * Usage: npm run verify [-- /services/ /about-us/]
 * Exits with the screenshot script's result, so a failed page fails the run.
 */
import { spawn } from 'node:child_process';

// Matches --port in the "playground" script in package.json.
const BASE_URL = 'http://127.0.0.1:9400';
const npm = process.platform === 'win32' ? 'npm.cmd' : 'npm';

const server = spawn(npm, ['run', 'playground'], {
	stdio: ['ignore', 'inherit', 'inherit'],
	// Behind a proxy (as in Claude Code cloud runs), Node's fetch only uses HTTPS_PROXY with this set.
	env: process.env.HTTPS_PROXY ? { ...process.env, NODE_USE_ENV_PROXY: '1' } : process.env,
	detached: process.platform !== 'win32',
	shell: process.platform === 'win32',
});

const stop = () => {
	try {
		process.platform === 'win32' ? server.kill() : process.kill(-server.pid, 'SIGTERM');
	} catch {}
};
process.on('exit', stop);
process.on('SIGINT', () => process.exit(130));

let exited = false;
server.on('exit', () => (exited = true));

// Wait up to 5 minutes for the blueprint to finish and the Services page to answer.
const deadline = Date.now() + 5 * 60 * 1000;
let ready = false;
while (!ready && !exited && Date.now() < deadline) {
	try {
		const res = await fetch(`${BASE_URL}/services/`);
		ready = res.status < 500;
	} catch {}
	if (!ready) await new Promise((resolve) => setTimeout(resolve, 2000));
}

if (!ready) {
	console.error(exited ? 'Playground stopped before the site was ready.' : 'Playground did not answer within 5 minutes.');
	process.exit(1);
}

const shots = spawn(process.execPath, ['tests/screenshot.mjs', ...process.argv.slice(2)], {
	stdio: 'inherit',
	env: { ...process.env, BASE_URL },
});
shots.on('exit', (code) => process.exit(code ?? 1));

// Captures réelles du backoffice (données de démo) + vidéo de visite pour la page commerciale.
// Pilote Chrome via le protocole DevTools (aucune dépendance npm).
//
// 1. google-chrome --headless=new --remote-debugging-port=9333 --user-data-dir=/tmp/rfl-cap about:blank &
// 2. node scripts/landing-captures.mjs 9333 /tmp/rfl-out http://sys-gestion.localhost
// 3. cd /tmp/rfl-out && ffmpeg -f concat -safe 0 -i frames.txt -vf "fps=30,scale=1280:-2,format=yuv420p" \
//      -c:v libx264 -crf 26 -movflags +faststart -an demo.mp4
// 4. Convertir hero-dashboard.png / hero-mobile.png en WebP dans public/assets/landing/img/,
//    copier demo.mp4 dans public/assets/landing/video/.
import { writeFileSync, mkdirSync } from 'node:fs';

const [port, out, base] = process.argv.slice(2);
mkdirSync(`${out}/frames`, { recursive: true });

const cibles = await (await fetch(`http://127.0.0.1:${port}/json/list`)).json();
const page = cibles.find((c) => c.type === 'page');
const ws = new WebSocket(page.webSocketDebuggerUrl);
await new Promise((r) => ws.addEventListener('open', r, { once: true }));

let id = 0;
const attente = new Map();
const ecouteurs = [];
ws.addEventListener('message', (e) => {
    const m = JSON.parse(e.data);
    if (m.id && attente.has(m.id)) { attente.get(m.id)(m); attente.delete(m.id); }
    else ecouteurs.forEach((f) => f(m));
});
const cmd = (method, params = {}) => new Promise((r) => { const i = ++id; attente.set(i, r); ws.send(JSON.stringify({ id: i, method, params })); });
const pause = (ms) => new Promise((r) => setTimeout(r, ms));
const evalue = async (expr) => (await cmd('Runtime.evaluate', { expression: expr, awaitPromise: true, returnByValue: true })).result?.result?.value;

await cmd('Page.enable');
await cmd('Runtime.enable');
const ecran = async (w, h, dpr = 1, mobile = false) =>
    cmd('Emulation.setDeviceMetricsOverride', { width: w, height: h, deviceScaleFactor: dpr, mobile });

const aller = async (chemin, delai = 1800) => {
    await cmd('Page.navigate', { url: base + chemin });
    await pause(delai);
};
const capture = async (fichier, opts = {}) => {
    const r = await cmd('Page.captureScreenshot', { format: 'png', ...opts });
    writeFileSync(`${out}/${fichier}`, Buffer.from(r.result.data, 'base64'));
    console.log('capture', fichier);
};

// ---- Connexion avec le compte administrateur de démonstration ----
await ecran(1440, 900);
await aller('/login', 1500);
await evalue(`(() => {
    document.querySelector('#email').value = 'admin@mairie.ci';
    document.querySelector('#password').value = 'password';
    document.querySelector('form').submit();
})()`);
await pause(2500);
console.log('après connexion :', await evalue('location.pathname'));

// ---- Captures fixes ----
await aller('/dashboard', 3000);
await capture('hero-dashboard.png');

await ecran(390, 844, 2, true);
await aller('/dashboard', 3000);
await capture('hero-mobile.png');

// ---- Vidéo : visite guidée enregistrée par screencast ----
await ecran(1440, 900);
const images = [];
ecouteurs.push(async (m) => {
    if (m.method !== 'Page.screencastFrame') return;
    const n = images.length;
    writeFileSync(`${out}/frames/f${String(n).padStart(5, '0')}.jpg`, Buffer.from(m.params.data, 'base64'));
    images.push(m.params.metadata.timestamp);
    cmd('Page.screencastFrameAck', { sessionId: m.params.sessionId });
});

const defiler = async (duree = 2600) => {
    await evalue(`new Promise((ok) => {
        const fin = document.documentElement.scrollHeight - innerHeight;
        const t0 = performance.now();
        const pas = (t) => {
            const p = Math.min((t - t0) / ${duree}, 1);
            const e = p < .5 ? 2 * p * p : 1 - Math.pow(-2 * p + 2, 2) / 2;
            scrollTo(0, fin * e);
            p < 1 ? requestAnimationFrame(pas) : ok();
        };
        requestAnimationFrame(pas);
    })`);
};

const visite = [
    ['/dashboard', true],
    ['/contribuables', false],
    ['/etablissements', false],
    ['/emissions', false],
    ['/recouvrements', false],
    ['/pilotage/statistiques', true],
    ['/controle-fiscal', false],
    ['/referentiel/territorial', false],
];

await aller('/dashboard', 2500);
await cmd('Page.startScreencast', { format: 'jpeg', quality: 82, maxWidth: 1440, maxHeight: 900 });
for (const [chemin, longue] of visite) {
    await aller(chemin, 1600);
    await pause(900);
    if (longue) await defiler(3200); else await defiler(1800);
    await pause(900);
}
await cmd('Page.stopScreencast');
await pause(300);

// Durées par image pour ffmpeg (concat demuxer)
let liste = '';
for (let i = 0; i < images.length; i++) {
    const d = i + 1 < images.length ? images[i + 1] - images[i] : 1.5;
    liste += `file 'frames/f${String(i).padStart(5, '0')}.jpg'\nduration ${Math.max(d, 0.01).toFixed(3)}\n`;
}
liste += `file 'frames/f${String(images.length - 1).padStart(5, '0')}.jpg'\n`;
writeFileSync(`${out}/frames.txt`, liste);
console.log('images vidéo :', images.length, 'durée ≈', (images.at(-1) - images[0]).toFixed(1), 's');
ws.close();

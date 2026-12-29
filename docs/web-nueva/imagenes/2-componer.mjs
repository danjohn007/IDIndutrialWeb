// Paso 2 de los banners de enlace: compone cada imagen (foto en grises + logo + nombre del
// servicio + trazos en amarillo) y la captura con Chrome. Dos medidas: 1920 × 640 para
// computadora y 900 × 720 para celular. Uso, desde la raíz del repo:
//   node docs/web-nueva/imagenes/2-componer.mjs CARPETA_TEMPORAL [nombre…]
// La carpeta debe traer base/ (paso 1) y out/. Después se corre 3-exportar.py.
import { spawn } from 'child_process';
import fs from 'fs';

const dir = process.argv[2];
const solo = process.argv.slice(3);
const b64 = (f, t) => `data:image/${t};base64,${fs.readFileSync(f).toString('base64')}`;
const LOGO = b64(`${dir}/base/logo.png`, 'png');

// Trazos: van en coordenadas de la foto (1240 × 640) y se escalan con ella.
const esquinas = (x, y, w, h, l = 34) =>
  `<path class="t" d="M${x} ${y + l}V${y}H${x + l}M${x + w - l} ${y}H${x + w}V${y + l}M${x + w} ${y + h - l}V${y + h}H${x + w - l}M${x + l} ${y + h}H${x}V${y + h - l}"/>`;
const etiqueta = (x, y, texto, punto = true) => {
  const w = texto.length * 13.7 + (punto ? 54 : 32);
  return `<g><rect x="${x}" y="${y}" width="${w}" height="38" fill="#0b0f13" fill-opacity=".86" stroke="#f9b509" stroke-width="1.5"/>${punto ? `<circle cx="${x + 20}" cy="${y + 19}" r="5.5" fill="#f9b509"/>` : ''}<text x="${x + (punto ? 36 : 16)}" y="${y + 25.5}">${texto}</text></g>`;
};
const nodo = (x, y, r = 7) => `<circle cx="${x}" cy="${y}" r="${r}" fill="#f9b509"/><circle cx="${x}" cy="${y}" r="${r + 9}" class="f"/>`;
const aros = (x, y, rs) => rs.map((r, i) => `<circle cx="${x}" cy="${y}" r="${r}" class="${i ? 'f' : 't'}" stroke-dasharray="${i % 2 ? '4 12' : 'none'}"/>`).join('');

// pos: encuadre de la foto · lado: dónde va el texto · luz: brillo de la foto
const B = {
  'cctv-a': { fondo: 'CCTV', nombre: ['CCTV', 'industrial'], lema: 'Videovigilancia para naves y plantas', lado: 'izq', pos: '50% 12%', luz: 0.86,
    hud: esquinas(176, 150, 332, 440) + `<path class="t" d="M508 180H590L640 130"/>` + etiqueta(640, 92, 'CÁM 01 · EN VIVO') + `<path class="f" d="M600 400L700 300H760"/>` + nodo(600, 400) + etiqueta(760, 281, 'CÁM 02') + nodo(860, 470) + `<path class="f" d="M860 470L960 400H1010"/>` + etiqueta(1010, 381, 'CÁM 03') },
  'cctv-b': { fondo: 'CCTV', nombre: ['Cámaras de', 'seguridad'], lema: 'Monitoreo y analítica de video', lado: 'der', pos: '40% 62%', luz: 0.95,
    hud: esquinas(292, 62, 190, 326, 26) + etiqueta(292, 402, 'PERSONA EN ACCESO') + `<path class="f" d="M40 590H1180"/><path class="t" d="M40 590H520"/>` + nodo(520, 590) },
  'accesos-a': { fondo: 'ACCESO', nombre: ['Control de', 'accesos'], lema: 'Torniquetes, biometría y tarjetas RFID', lado: 'izq', pos: '50% 46%', luz: 1.05,
    hud: aros(620, 262, [92, 128, 168]) + `<path d="M592 262l20 21 40-44" stroke="#f9b509" stroke-width="8" fill="none" stroke-linecap="round" stroke-linejoin="round"/>` + etiqueta(700, 120, 'ACCESO AUTORIZADO') + `<path class="t" d="M700 158L684 190"/>` },
  'accesos-b': { fondo: 'ACCESO', nombre: ['Acceso', 'vehicular'], lema: 'Plumas y lectores para naves industriales', lado: 'der', pos: '30% 42%', luz: 0.74,
    hud: esquinas(170, 92, 260, 300) + etiqueta(170, 408, 'LECTOR') + `<path class="t" d="M640 470H1040" stroke-dasharray="14 12"/>` + nodo(640, 470) + nodo(1040, 470) + etiqueta(690, 496, 'PLUMA VEHICULAR') },
  'cableado-a': { fondo: 'REDES', nombre: ['Cableado', 'estructurado'], lema: 'Voz y datos, fibra óptica, racks y sites', lado: 'izq', pos: '20% 40%', luz: 0.95,
    hud: `<path class="t" d="M300 250H470L560 160H760L830 230H1010"/><path class="f" d="M560 160V60M830 230V420H1150"/>` + nodo(300, 250) + nodo(560, 160) + nodo(830, 230) + nodo(1010, 230) + nodo(1150, 420) + etiqueta(1000, 160, 'FIBRA ÓPTICA') + etiqueta(930, 446, 'RACKS Y SITES') },
  'cableado-b': { fondo: 'REDES', nombre: ['Cableado', 'estructurado'], lema: 'Nodos de red, fibra óptica y servidores', lado: 'der', pos: '30% 60%', luz: 0.92,
    hud: esquinas(150, 288, 640, 214) + etiqueta(150, 516, 'PANEL DE PARCHEO') + `<path class="t" d="M860 60V360L960 460V640"/>` + nodo(860, 60) + nodo(860, 360) + nodo(960, 460) },
  'datacenter-a': { fondo: 'DATA CENTER', nombre: ['Data centers', '& sites'], lema: 'Diseño, construcción y puesta en marcha', lado: 'izq', pos: '50% 52%', luz: 1,
    hud: `<rect x="570" y="230" width="140" height="140" class="t"/><rect x="480" y="140" width="320" height="320" class="f"/><rect x="330" y="-10" width="620" height="620" class="f"/>` + etiqueta(820, 150, 'PASILLO FRÍO') + etiqueta(300, 470, 'RACK A-01') },
  'mitigacion-a': { fondo: 'MITIGACIÓN', nombre: ['Mitigación', 'de incendios'], lema: 'Agentes limpios, rociadores e hidrantes', lado: 'izq', pos: '30% 30%', luz: 0.9,
    hud: aros(515, 208, [46, 66]) + `<path class="t" d="M548 162L640 82H760"/>` + etiqueta(760, 63, 'PRESIÓN') + `<path class="f" d="M140 560C280 520 320 600 460 560S640 520 780 560 960 600 1100 560"/><path class="t" d="M140 594C280 554 320 634 460 594S640 554 780 594 960 634 1100 594"/>` },
  'mitigacion-b': { fondo: 'MITIGACIÓN', nombre: ['Hidrantes y', 'rociadores'], lema: 'Ingeniería hidráulica contra incendios', lado: 'der', pos: '0% 74%', luz: 0.9,
    hud: aros(322, 270, [186, 214, 244]) + `<path class="t" d="M508 270H700"/>` + nodo(508, 270) + etiqueta(700, 251, 'GABINETE DE HIDRANTE') },
  'alarmas-a': { fondo: 'DETECCIÓN', nombre: ['Alarmas y', 'detección'], lema: 'Detectores de humo, paneles y PhotoBeams', lado: 'izq', pos: '50% 0%', luz: 0.82,
    hud: `<path class="t" d="M420 330A260 260 0 0 0 880 330"/><path class="f" d="M360 370A330 330 0 0 0 940 370M300 410A400 400 0 0 0 1000 410"/>` + etiqueta(930, 200, 'HUMO DETECTADO') + `<path class="t" d="M930 219H860"/>` + nodo(860, 219, 5) },
  'alarmas-b': { fondo: 'DETECCIÓN', nombre: ['Alarma contra', 'incendios'], lema: 'Paneles, estaciones manuales y detectores', lado: 'der', pos: '50% 24%', luz: 1.7,
    hud: esquinas(330, 60, 400, 430) + etiqueta(330, 504, 'PANEL DE ALARMA') + `<path class="f" d="M730 250H830M830 250V120H880M830 250V400H880"/>` + nodo(830, 250) + etiqueta(880, 101, 'ZONA 1') + etiqueta(880, 381, 'ZONA 2') },
  'reloj-a': { fondo: 'ASISTENCIA', nombre: ['Reloj', 'checador'], lema: 'Registro electrónico de entradas y salidas', lado: 'izq', pos: '0% 78%', luz: 1.25,
    hud: `<g><rect x="640" y="96" width="470" height="330" rx="4" fill="#0b0f13" fill-opacity=".92" stroke="#f9b509" stroke-width="1.5"/><text x="672" y="146" class="a">REGISTRO DE HOY</text><path class="f" d="M672 168H1078M672 250H1078M672 332H1078"/><text x="672" y="219">Entrada</text><text x="1078" y="219" text-anchor="end" class="g">08:00</text><text x="672" y="301">Comida</text><text x="1078" y="301" text-anchor="end" class="g">13:30</text><text x="672" y="387">Salida</text><text x="1078" y="387" text-anchor="end" class="g">17:30</text></g><path class="t" d="M640 260H400L262 345"/>` + nodo(262, 345) },
  'ojo-a': { fondo: 'INTEGRACIÓN', nombre: ['Ojo de', 'Dios'], lema: 'CCTV, sensores y sistemas de seguridad', lado: 'izq', pos: '50% 40%', luz: 1.25,
    hud: aros(470, 400, [80, 122, 164]) + `<path class="t" d="M550 400H640L700 540H800"/>` + nodo(550, 400) + etiqueta(800, 521, 'EVENTOS INTEGRADOS') },
  'bitacora-a': { fondo: 'BITÁCORA', nombre: ['Bitácora', 'ID'], lema: 'Seguimiento, historial y mantenimiento', lado: 'izq', pos: '50% 20%', luz: 1.35,
    hud: `<g transform="translate(232 40)"><rect width="286" height="560" rx="38" fill="#0b0f13" stroke="#f9b509" stroke-width="3"/><rect x="100" y="16" width="86" height="12" rx="6" fill="#2a3238"/><text x="28" y="76" class="a">BITÁCORA ID</text>${[['Reporte técnico', 'Recibida'], ['Alcance', 'En revisión'], ['Visita técnica', 'Programada'], ['Mantenimiento', 'Resuelta']].map(([a, b], i) => `<g transform="translate(22 ${102 + i * 106})"><rect width="242" height="90" rx="12" fill="#1b2329"/><circle cx="30" cy="45" r="11" class="${i < 3 ? 't' : 'l'}"/><text x="56" y="40" class="m">${a}</text><text x="56" y="66" class="s">${b}</text></g>`).join('')}</g><path class="t" d="M518 330H600"/>` + nodo(600, 330) },
  'quienes-a': { fondo: 'INGENIERÍA', nombre: ['Ingeniería', 'y obra civil'], lema: 'DRO, planos y supervisión en Querétaro', lado: 'der', pos: '20% 10%', luz: 1.3,
    hud: `<path class="f" d="${Array.from({ length: 15 }, (_, i) => `M${i * 88} 430V640`).join('')}M0 474H1240M0 540H1240M0 606H1240"/><path class="t" d="M90 60H760M90 44V76M760 44V76"/><path class="t" d="M150 606V474H480V540H640V474H980V606Z"/>` + etiqueta(350, 41, 'PROYECTO EJECUTIVO') },
};

const pagina = (n, movil) => {
  const b = B[n];
  const der = b.lado === 'der' && !movil;
  const W = movil ? 900 : 1920, H = movil ? 720 : 640;
  const fw = movil ? 900 : 1240, fx = movil ? 0 : der ? 0 : 680, fh = movil ? 465 : 640;
  const corte = movil ? 'none' : der ? 'polygon(0 0,100% 0,84% 100%,0 100%)' : 'polygon(16% 0,100% 0,100% 100%,0 100%)';
  const tag = (x1, x2) => `<svg class="corte" viewBox="0 0 1920 640"><path d="M${x1} 0L${x2} 640" stroke="#f9b509" stroke-width="7"/><path d="M${x1 + (der ? 26 : -26)} 0L${x2 + (der ? 26 : -26)} 640" stroke="#f9b509" stroke-opacity=".4" stroke-width="2"/></svg>`;
  return `<!doctype html><meta charset="utf-8"><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=block"><style>
*{box-sizing:border-box;margin:0}body{width:${W}px;height:${H}px;overflow:hidden;position:relative;background:linear-gradient(115deg,#0b0f13,#161d23);font-family:Montserrat;color:#fff}
.foto{position:absolute;left:${fx}px;top:0;width:${fw}px;height:${fh}px;clip-path:${corte};overflow:hidden;background:#0b0f13}
.foto img{width:100%;height:100%;object-fit:cover;object-position:${b.pos};filter:brightness(${b.luz * 0.8})}
.foto:after{content:"";position:absolute;inset:0;background:${movil ? 'linear-gradient(0deg,#10161b 0,rgba(16,22,27,0) 34%)' : `linear-gradient(${der ? 270 : 90}deg,rgba(11,15,19,.78),rgba(11,15,19,0) 40%)`}}
.foto svg{position:absolute;inset:0;width:100%;height:100%;z-index:2}
.corte{position:absolute;inset:0;width:100%;height:100%}
.fondo{position:absolute;${der ? 'right:-14px' : 'left:-10px'};bottom:${movil ? -34 : -44}px;font-size:${movil ? 150 : 210}px;font-weight:900;letter-spacing:-.04em;line-height:1;white-space:nowrap;color:transparent;-webkit-text-stroke:2px rgba(255,255,255,.075)}
.logo{position:absolute;${der || movil ? 'right:0' : 'left:0'};top:${movil ? 372 : 84}px;width:${movil ? 330 : 440}px;height:${movil ? 72 : 90}px;background:#fff;z-index:3;display:flex;align-items:center;justify-content:center}
.logo i{display:block;width:${movil ? 200 : 236}px;height:${movil ? 53 : 62}px;background:url(${LOGO}) center/contain no-repeat;}
.txt{position:absolute;${der ? 'left:1290px' : 'left:' + (movil ? 48 : 96) + 'px'};top:${movil ? 470 : 222}px;width:${movil ? 800 : 600}px}
.txt b{display:block;font-size:${movil ? 76 : 78}px;line-height:1.02;letter-spacing:-.035em;font-weight:800}
.txt b+b{color:#f9b509}
.txt p{margin-top:${movil ? 16 : 26}px;padding-left:20px;border-left:5px solid #f9b509;font-size:${movil ? 27 : 27}px;line-height:1.3;font-weight:500;color:#e4e8ea;max-width:${movil ? 760 : 470}px}
text{font:600 19px Montserrat;fill:#fff;letter-spacing:.02em}text.a{fill:#f9b509;font-weight:800;font-size:21px}text.g{font-size:30px;font-weight:700}text.m{font-size:18px}text.s{font-size:15px;fill:#b9c2c8;font-weight:500}
.t{fill:none;stroke:#f9b509;stroke-width:3.5}.f{fill:none;stroke:#fff;stroke-opacity:.42;stroke-width:1.6}.l{fill:#f9b509}
</style><body>${movil ? '' : `<div class="fondo">${b.fondo}</div>`}<div class="foto"><img src="${b64(`${dir}/base/${n}.jpg`, 'jpeg')}"><svg viewBox="0 0 1240 640" preserveAspectRatio="xMidYMid slice">${b.hud}</svg></div>${movil ? '' : der ? tag(1240, 1042) : tag(878, 680)}<div class="logo"><i></i></div><div class="txt">${b.nombre.map((l) => `<b>${l}</b>`).join('')}<p>${b.lema}</p></div>`;
};

// Portada de Bitácora ID: 1920 × 800, sin nombre (el H1 va encima, a la izquierda).
const portadaBitacora = () => `<!doctype html><meta charset="utf-8"><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;800&display=block"><style>
*{margin:0}body{width:1920px;height:800px;overflow:hidden;position:relative;background:#0b0f13}
img{position:absolute;right:0;top:0;width:1500px;height:845px;object-fit:cover;filter:brightness(1.15)}
i{position:absolute;inset:0;background:linear-gradient(90deg,#0b0f13 22%,rgba(11,15,19,0) 52%)}</style>
<body><img src="${b64(`${dir}/base/bitacora-a.jpg`, 'jpeg')}"><i></i>`;

const chrome = spawn('C:/Program Files/Google/Chrome/Application/chrome.exe', ['--headless=new', '--remote-debugging-port=9381', `--user-data-dir=${dir}/perfil`, '--no-first-run', '--hide-scrollbars', 'about:blank'], { stdio: 'ignore' });
const espera = (t) => new Promise((r) => setTimeout(r, t));
let destino;
for (let i = 0; i < 40 && !destino; i++) { await espera(250); try { destino = (await (await fetch('http://127.0.0.1:9381/json')).json()).find((x) => x.type === 'page'); } catch {} }
const ws = new WebSocket(destino.webSocketDebuggerUrl);
await new Promise((r) => (ws.onopen = r));
let id = 0; const pend = {};
ws.onmessage = (m) => { m = JSON.parse(m.data); pend[m.id]?.(m.result); };
const cmd = (method, params = {}) => new Promise((r) => { pend[++id] = r; ws.send(JSON.stringify({ id, method, params })); });
await cmd('Page.enable');
const marco = (await cmd('Page.getFrameTree')).frameTree.frame.id;
// Se espera a que Montserrat esté cargada antes de cada captura: sin eso, la primera sale sin letra.
for (const n of solo.length ? solo : Object.keys(B)) {
  for (const movil of [false, true]) {
    await cmd('Emulation.setDeviceMetricsOverride', { width: movil ? 900 : 1920, height: movil ? 720 : 640, deviceScaleFactor: 1, mobile: false });
    await cmd('Page.setDocumentContent', { frameId: marco, html: pagina(n, movil) });
    await espera(150);
    await cmd('Runtime.evaluate', { expression: "(async()=>{for(let i=0;i<60&&!document.fonts.size;i++)await new Promise(r=>setTimeout(r,100));if(!document.fonts.size)throw 0})().then(()=>Promise.all([800,700,600,500,900].map(p=>document.fonts.load(p+' 20px Montserrat','Aá')))).then(()=>document.fonts.ready).then(()=>Promise.all([...document.images].map(i=>i.decode())))", awaitPromise: true });
    fs.writeFileSync(`${dir}/out/${n}${movil ? '-movil' : ''}.png`, Buffer.from((await cmd('Page.captureScreenshot', { format: 'png' })).data, 'base64'));
  }
}
if (!solo.length) {
  await cmd('Emulation.setDeviceMetricsOverride', { width: 1920, height: 800, deviceScaleFactor: 1, mobile: false });
  await cmd('Page.setDocumentContent', { frameId: marco, html: portadaBitacora() });
  await espera(600);
  fs.writeFileSync(`${dir}/out/portada-bitacora.png`, Buffer.from((await cmd('Page.captureScreenshot', { format: 'png' })).data, 'base64'));
}
await cmd('Browser.close');
process.exit();

# Qué piden: web nueva de ID Industrial

Documento de arranque para la web nueva de `https://idindustrial.com.mx`. Sale de leer el Word de
la página de inicio, el Word de requisitos técnicos (el que el cliente ya revisó), los 8 PDF de
secciones y las 25 imágenes de `WEB ID INDUSTRIAL2026`. Fecha: 14-dic-2026.

Las fuentes están en `C:\Users\angel\Downloads\documentos nueva web id industrial\`. Cuando aquí
dice «el doc de X», se refiere al PDF de esa sección. «Requisitos» es el Word
`Requisitos técnicos GEO on-page, Search Console, metatags y datos estructurados.docx`.

**Dónde se hace:** en el repo del sitio actual, `danjohn007/IDIndutrialWeb` (así, sin «s»), a partir
de la rama `feature/integracion-iot`, que es la que está publicada (§7.1). Este documento vive en
`docs/web-nueva/`; `docs/.htaccess` impide que se vea en el servidor, porque el repo se sube completo
a `public_html`.

---

## 0. Lo decidido y lo que falta (actualizado el 14-dic-2026)

Respuestas de Luis a las dudas de §8, más lo que se vio en el sitio actual
(`https://idindustrial.com.mx/`, su `robots.txt`, su `sitemap.xml` y su repo, revisados el
14-dic-2026).

### 0.1 Decidido

| Tema | Decisión |
|---|---|
| AMP | **No se hace.** El «lo omitimos» del cliente era AMP. |
| ID human | La página «Control de acceso y reloj checador» se queda con el texto del PDF. Su botón «ID human» / «solicita un demo» lleva a `https://idhuman.online/sistema`. Hoy da 404 porque el sistema está en un servidor temporal y lo están pasando ahí: es la dirección definitiva. Antes de publicar, se revisa que ya abra. |
| Contacto y Data Center | **Una sola página** (cambio del 28-dic-2026, como en el PDF): `/design-build-data-center-queretaro/`, con los datos, el formulario y el acceso de clientes. Es «Contacto» en el menú; `/contacto/` redirige ahí. Donde este documento hable de dos páginas, manda este renglón. |
| Correo | **ventas@idindustrial.com.mx** en todo el sitio (28-dic-2026). |
| Quiénes somos | Se queda la página de DRO como «Quiénes somos» en el menú, con su URL de DRO (§3.1). |
| Acceso clientes | **Ya existe y se conserva:** es el botón del encabezado y lleva a `/crm/portal`, el portal de Bitácora ID («Bitacora ID \| Acceso cliente»), en el mismo dominio. La carpeta `/crm/` **no se toca** al subir el sitio nuevo y sigue bloqueada en `robots.txt`. |
| Bitácora ID (texto) | Nadie lo ha escrito. Mientras, se arma con la sección «Bitácora ID» de la página de inicio actual (§3.2), que ya tiene texto, más los pedazos de los PDF. |
| Dirección | Av. Paseo de la Constitución 100, int. 3, Villas del Parque, 76140 Santiago de Querétaro, Qro. El código postal es **76140**. |
| Teléfonos | **Los dos se usan y van los dos:** 442 598 6318 (también WhatsApp: `https://wa.me/524425986318`, como hoy) y 442 219 8567 (el del PDF de Contacto). En el pie, Contacto y el JSON-LD. |
| Clientes | Se pueden publicar (Luis: «me parece que sí»; confirmarlo por escrito con el cliente). |
| Cableado | Se queda en `/industriales/cableado-estructurado-queretaro/`: es la URL que ya existe y está en el sitemap actual. |
| Analítica actual | El sitio actual no tiene GA ni GTM instalados: se empieza de cero. |
| Formulario | El de cotización de hoy ya manda cada solicitud al CRM (`crm/`, como oportunidad). El nuevo sigue igual: no hace falta un PHP de correo aparte. |
| Repo y forma de hacerlo | El sitio nuevo se hace **en el repo actual y con su misma estructura PHP** (§7.1), no en un proyecto nuevo con Astro: el CRM y el IoT viven en el mismo repo y se suben juntos. |
| Aviso de privacidad | Ya existe en `/aviso-de-privacidad/` (y `/terminos-y-condiciones/`). Se pasan al sitio nuevo tal cual. |

### 0.2 Lo que falta y de quién

| # | Falta | Quién | Bloquea |
|---|---|---|---|
| 1 | Accesos: hosting (cPanel o FTP), DNS, Search Console, GA4, GTM y Google Ads | Cliente (Luis no los tiene) | Subir el sitio, las 301, Search Console y la analítica |
| 2 | Respaldo de «estamos certificados», «20+ años», «proveedores oficiales» y hospitales | Cliente | Publicar esas frases; mientras, van suavizadas |
| 3 | Texto de Bitácora ID, o el visto bueno al que armemos | Cliente | Cerrar esa página |
| 4 | Que `idhuman.online/sistema` ya abra (lo están pasando de un servidor temporal) | Quien lleve ID human | Solo el lanzamiento del botón |
| 5 | Correo: el PDF dice `ventas@`, el sitio de hoy usa `tecnologia@` (inicio y pie) y `contacto@` (páginas de servicio y JSON-LD). ¿Cuál va en cada lugar? | Cliente | Pie, Contacto y JSON-LD |
| 6 | Qué pasa con «Aire acondicionado industrial» (`/instalacion-aire-acondicionado-industrial-queretaro/`): no está en el menú nuevo. **Resuelto el 28-dic-2026: se quitó, con 301 a Data Center** | Cliente | La tabla de 301 (§3.5) |
| 7 | Imágenes que faltan y versiones sin texto (§5) | Rodrigo | Diseño final |
| 8 | Confirmación por escrito para publicar clientes, con nombres y ubicaciones que faltan (§8.2, punto 4) | Cliente | Sección de clientes |
| 9 | Normas del Word de inicio, bots de IA y remarketing (§8.2) | Cliente | Detalles; no frenan el arranque |

Lo que **no** depende de nadie y ya se puede hacer: pasar los textos a Markdown (paso 4 de §7.2),
renombrar las imágenes que sí hay (paso 5) y hacer la primera página en el repo (paso 6).

---

## 1. En corto

1. Te piden un sitio nuevo de 9 secciones (más 1 o 2 páginas extra) con el texto que ya escribieron
   en los PDF, **sin cambiarlo**, salvo las correcciones que vienen en Requisitos.
2. De la página de inicio actual solo se queda la sección de clientes (tarjetas con zona, nombre y
   «Ver ubicación»). Lo demás se reemplaza por el Word de inicio.
3. Cada vez que el texto menciona un servicio va un **banner con imagen que enlaza a esa sección**.
   Así se arman los enlaces internos.
4. Las 25 imágenes se **renombran con palabras clave** y llevan su `alt`.
5. La parte técnica es igual de importante que el diseño: un H1 por página, metatags, datos
   estructurados (JSON-LD), sitemap, robots.txt, velocidad en celular, Search Console, Bing y
   Google Tag Manager con GA4 y Google Ads.
6. Según el cliente, lo que se haga en Search Console es «al menos el 50 % de la meta». No es un
   trámite que se hace al final: hay que dejarlo bien configurado y darle seguimiento.
7. AMP no se hace (§0).
8. Aparte: poner Google Analytics en `domunhotel.com` (§9).

---

## 2. Glosario rápido

| Término | Qué es, en simple |
|---|---|
| **SEO on-page** | Lo que se hace *dentro* de cada página para que Google la entienda: título, descripción, encabezados, texto, imágenes, enlaces y velocidad. |
| **GEO** (Generative Engine Optimization) | Que los buscadores con IA (AI Overviews y AI Mode de Google, ChatGPT, Perplexity, Copilot) **citen** tu página en sus respuestas. Para Google es SEO bien hecho; no hay etiquetas especiales para IA. Ayudan las respuestas directas, los datos concretos y las fuentes citadas. |
| **AI Overviews / AI Mode** | Las respuestas que Google genera con IA arriba de los resultados. Search Console ya mide cuántas veces sale el sitio ahí. |
| **Google Search Console** | Herramienta gratis de Google para ver cómo te ve: qué páginas indexó, con qué búsquedas sales, errores y rendimiento en funciones de IA. |
| **Bing Webmaster Tools** | Lo mismo, pero de Bing. Importa porque Bing alimenta a Copilot y a otros buscadores. Se puede importar desde Search Console. |
| **Indexar / rastrear** | Rastrear: el robot de Google visita la página. Indexar: la guarda para mostrarla en resultados. Que la rastree no garantiza que la indexe. |
| **Sitemap XML** | Archivo `sitemap.xml` con la lista de URL del sitio, para que los buscadores las encuentren todas. |
| **robots.txt** | Archivo en la raíz que dice a qué robots se les permite entrar y dónde está el sitemap. Si bloqueas una URL ahí, Google ni siquiera ve su `noindex`. |
| **Metatags** | Etiquetas en el `<head>`. Las que importan: `<title>`, `meta description`, `meta robots`, `viewport` y `charset`. Google ignora `meta keywords`. |
| **Title** | El título azul del resultado de Google. Único por página, que coincida con el H1, con la marca al final («… \| ID Industrial»). |
| **Meta description** | El texto gris debajo del título. Única por página; Google a veces la cambia por texto de la página. |
| **Canonical** | `<link rel="canonical">`: le dice a Google cuál es la URL «oficial» de la página, para que no cuente duplicados (con o sin `/`, con parámetros, etc.). |
| **Open Graph** | Etiquetas `og:title`, `og:description` y `og:image` para que el enlace se vea bien al compartirlo en WhatsApp, LinkedIn o Facebook. Google usa `og:title` como una de sus fuentes para el título. |
| **H1 / H2 / H3** | Los encabezados en el HTML. Un solo H1 (el tema de la página); H2 para secciones (servicios, soluciones, beneficios, experiencia, cobertura, preguntas); H3 para subtemas dentro de un H2. **Se eligen por jerarquía, no por tamaño de letra**: el tamaño se cambia con CSS. |
| **schema.org** | El vocabulario estándar para describir cosas (una empresa, un servicio, un menú de migas) de forma que las máquinas lo entiendan. |
| **JSON-LD** | El formato en que se escribe schema.org dentro de la página: un `<script type="application/ld+json">` con un objeto JSON. Es el que recomienda Google. |
| **Datos estructurados / fragmentos (resultados) enriquecidos** | Datos estructurados: el JSON-LD. Fragmentos o resultados enriquecidos (*rich results*): lo que Google *a veces* muestra gracias a ellos (estrellas, migas, logo). Tener el marcado no garantiza el resultado enriquecido. |
| **Organization** | Tipo de schema para la empresa: nombre, logo, teléfono, dirección y redes. Va **una sola vez**, en Inicio (o en Quiénes somos), con un `@id` fijo al que las demás páginas hacen referencia. |
| **LocalBusiness** | Como Organization, pero para un negocio con **dirección física pública** (pide `address` sí o sí; recomienda coordenadas y horario). Úsalo solo cuando tengamos la dirección completa (§4). |
| **WebSite / WebPage** | WebSite describe el sitio completo (Google lo usa para el nombre del sitio); WebPage describe cada página. |
| **Service** | Tipo de schema para un servicio (por ejemplo, «Instalación de control de acceso biométrico»), con quién lo da (`provider`) y dónde (`areaServed`). No da resultado enriquecido, pero le da contexto a la página. |
| **BreadcrumbList** | Las «migas de pan»: Inicio › Control de accesos. Google sí las muestra en resultados. Mínimo dos niveles. |
| **FAQPage** | Schema de preguntas frecuentes. **Desde el 7 de mayo de 2026 Google ya no muestra resultados enriquecidos de FAQ**: no lo uses esperando ese resultado. Las preguntas en el texto sí sirven para GEO. |
| **AMP** | Versión «ligera» de una página con reglas propias (sin JavaScript propio, CSS limitado). Ya no da ninguna ventaja en Google y duplica el trabajo. |
| **Google Tag Manager (GTM)** | Un contenedor que se instala una vez en el sitio; desde su panel se cargan GA4, Google Ads y otras etiquetas sin volver a tocar el código. |
| **GA4** (Google Analytics 4) | Mide lo que hace la gente *dentro* del sitio: visitas, páginas y, lo importante aquí, cuántos mandan el formulario de cotización. |
| **Google Ads (conversiones)** | La etiqueta de Ads le dice a Google qué anuncio generó una cotización. Se dispara con el mismo evento del formulario. |
| **dataLayer / `generate_lead`** | El canal por el que el sitio le avisa a GTM que algo pasó. `generate_lead` es el evento que recomienda Google para formularios de prospectos. |
| **Consent Mode** | Modo de Google para que las etiquetas esperen el consentimiento de cookies. Solo es obligatorio para visitantes de Europa; aquí es decisión del cliente (§6.5). |
| **WebP** | Formato de imagen más ligero que JPG o PNG con la misma calidad. Las 25 imágenes ya vienen en WebP. |
| **`alt`** | Texto alternativo de una imagen: lo lee el lector de pantalla y Google lo usa para entender la imagen. Describe lo que se ve, con la palabra clave de forma natural. |
| **Enlaces internos** | Enlaces de una página del sitio a otra. Aquí se hacen con banners. Ayudan a Google a entender qué página trata qué tema y a repartir autoridad. |
| **Core Web Vitals** | Las 3 métricas de experiencia de Google: LCP (qué tan rápido se ve lo principal, meta ≤ 2.5 s), INP (qué tan rápido responde a un clic, ≤ 200 ms) y CLS (que no brinque el contenido, ≤ 0.1). |
| **E-E-A-T** | Experiencia, Pericia, Autoridad y Confianza: lo que Google y las IA buscan para fiarse de una página. Aquí se demuestra con clientes reales, proyectos con año, responsable técnico con registro (DRO), datos de contacto verificables y normas citadas con enlace. |
| **Redirección 301** | Mandar una URL vieja a la nueva de forma permanente, para no perder lo que ya estaba posicionado. |

---

## 3. Mapa del sitio

### 3.1 Menú contra documentos

El menú que pidió el cliente y el documento que corresponde a cada sección:

| Menú | Documento fuente | URL propuesta | Nota |
|---|---|---|---|
| INICIO | `página de inicio ID industrial Nov 26.docx` | `/` | Solo se conserva la sección de clientes de la página actual. |
| QUIÉNES SOMOS | `SEO & GEO Quienes somos ID industrial DRO Querétaro Nov 2026.pdf` | `/dro-director-responsable-obra-queretaro/` | El doc trae `dro-director-reponsable-obraqueretaro` (le falta una «s» y un guion). La página mezcla «Quiénes somos» con DRO; su H1 es de DRO. **Decidido:** se queda así (§0). |
| ALARMAS INCENDIO | `Detección de Incendios ID industrial Nov2026.pdf` | `/sistema-alarma-deteccion-incendios-queretaro/` | Igual que el doc. |
| CONTROL DE ACCESOS | `SEO & GEO Control de accesos Querétaro Nov 2026.pdf` | `/control-de-acceso-empresarial-queretaro/` | El doc no trae la `/` final: se agrega (Requisitos lo pide). |
| *(sin menú)* | `SEO & GEO ID human.pdf` | `/control-acceso-reloj-checador/` | **El PDF «ID human» no es Bitácora ID**: es la página «Control de acceso y reloj checador», que presenta la app *ID human* (registro de jornada). Va como submenú de Control de accesos; su botón de ID human lleva a `https://idhuman.online/sistema` (§0). |
| CCTV INDUSTRIAL | `SEO & GEO Instalación de cámaras de seguridad Querétaro Nov 2026.pdf` | `/instalacion-camaras-seguridad-queretaro/` | Igual que el doc. |
| CABLEADO ESTRUCTURADO | `SEO & GEO Cableado estructurado Querétaro Nov 2026.pdf` | `/industriales/cableado-estructurado-queretaro/` | Es la única con subcarpeta, pero **ya existe** en el sitio actual y está en su sitemap: se conserva (§0). |
| SISTEMAS CONTRAINCENDIOS | `SEO & GEO Sistemas mitigación de incendios Querétaro Nov 2026.pdf` | `/sistemas-contra-incendios-queretaro/` | Igual que el doc. Es la página **general** de «sistemas contra incendios» (ver conflicto en §3.3). |
| BITÁCORA ID | **No hay documento** | `/bitacora-id/` | Nadie ha escrito su texto (§0). Se arma con la sección «Bitácora ID» de la página de inicio actual y los pedazos del Word de inicio, Detección, Mitigación y Contacto. |
| CONTACTO | `SEO & GEO Contacto ID industrial Design & Build Data Center Querétaro Nov 2026.pdf` (parte de contacto) | `/contacto/` | **Decidido: se separa** (§0). Lleva teléfono, WhatsApp, correo, horario, dirección, formulario y «¿Ya eres cliente?». |
| *(sin menú; banners y pie)* | El mismo PDF (lo demás) | `/design-build-data-center-queretaro/` | La landing de Data Centers. El ejemplo de JSON-LD del PDF usa otra URL (`/construccion-data-center/`): se corrige. ¿Va en el menú? Propuesta: no; se llega por banners y por el pie. |
| ACCESO CLIENTES *(botón del encabezado)* | No hay | `/crm/portal` | **Ya existe** y se conserva: es el portal de Bitácora ID. No es parte del sitio nuevo ni se sube encima. |
| *(pie de página)* | No hay | `/aviso-de-privacidad/` | Obligatorio por GTM y Analytics: debe haber enlace al aviso en el pie y junto al formulario (Requisitos, regla GTM-07, severidad «Error»). |

Reglas de URL para todas: minúsculas, sin acentos, con guiones, **todas terminan en `/`**, y la
otra variante (sin `/`) redirige con 301. La misma URL va en el canonical, en el sitemap y en los
enlaces internos.

### 3.2 Página por página

Abajo va cada página con su palabra clave principal y secundarias (sacadas del doc), un title
propuesto, el H1 y los H2 **tal como vienen**, y las correcciones que hay que aplicar. Los H3 se
mencionan solo cuando ayudan a entender la estructura. Los banners se describen en §3.4 y las
imágenes en §5.

#### Inicio — `/`

- **Fuente:** Word de inicio. **No trae H1, H2, title ni palabras clave**: van propuestos.
- **Palabra clave principal (propuesta):** infraestructura industrial en Querétaro.
- **Secundarias (propuestas, salen del texto):** CCTV para naves industriales, cableado
  estructurado y fibra óptica, data centers, detección y mitigación de incendios, Bitácora ID,
  control de accesos y registro de jornada laboral, DRO para obra civil industrial.
- **Title propuesto:** `ID Industrial | Infraestructura industrial en Querétaro`.
- **H1 propuesto:** Ingeniería e instalación de infraestructura industrial en Querétaro.
- **H2 propuestos**, uno por bloque del Word:
  1. CCTV, cableado estructurado y fibra óptica para empresas (párrafo 1) → banners CCTV y Cableado.
  2. Data centers, sites y climatización (párrafo 2) → banner Data Center/Contacto.
  3. Detección y mitigación de incendios con tecnología 4.0 (párrafos 3 a 7) → banners Alarmas
     incendio y Sistemas contraincendios.
  4. Con Bitácora ID recibes (la lista de 7 puntos) → banner Bitácora ID.
  5. Control de accesos y registro electrónico de la jornada laboral (párrafos 17 a 19) → banners
     Control de accesos y Reloj checador.
  6. Obra civil industrial con DRO y corresponsables (párrafo 20) → banner Quiénes somos/DRO.
  7. Nuestros clientes (las tarjetas que se conservan) → ancla `#clientes`; el «conócelos aquí»
     del párrafo 7 enlaza ahí.
  8. Normas: el Word termina con una lista de 5 NOM sin contexto. **Duda:** ¿para qué es?
- **Correcciones al texto del Word** (proponerlas al cliente, no aplicarlas sin su visto bueno):
  «ISO 45000» probablemente es ISO 45001; «Harwareless» → «hardwareless»; «ZKteko» → ZKTeco;
  «wiFi» → WiFi; plurales con apóstrofo («CCTV's», «IDF's», «DRO's») → sin apóstrofo; unificar el
  formato de las normas (`NOM-002-STPS-2010`). Revisar contra el DOF las NOM del final antes de
  publicarlas. Frases como «infalible» o «¡Sin una mayor inversión!» son promesas sin respaldo;
  Requisitos (punto 7) pide respaldarlas o suavizarlas.
- **Sección de clientes:** 13 tarjetas (Hansol, Woshing, WIESAUPLAST, AB Mexco, AIQ, Deadong
  HEMEX, DR-ENC, Global Daechang, Harman, Michelin, Pollux, PSSL Seguridad, Samsung EA). Los
  enlaces de «Ver ubicación» se pueden copiar de la página actual. El doc de CCTV trae los de
  AIQ, Pollux, Daechang, Hansol, AB Mexco y Harman, pero **dos están mal** (§8.2, punto 4).

#### Quiénes somos (DRO) — `/dro-director-responsable-obra-queretaro/`

- **Principal:** DRO Querétaro / director responsable de obra Querétaro.
- **Secundarias:** levantamiento topográfico, cálculo estructural nave industrial, análisis
  estructural centros comerciales, mecánica de suelos Querétaro, constructora industrial,
  compactación de suelos, corresponsable seguridad estructural Qro, corresponsable en
  instalaciones Qro, *structural engineering services*.
- **Title:** el del doc, `DRO Director responsable de obra Querétaro | Obra civil industrial`
  (66 caracteres). Alternativa más corta: `DRO y obra civil industrial en Querétaro | ID Industrial`.
- **H1:** DRO y director responsable de obra en Querétaro.
- **H2:** DRO Querétaro · *[bloque «Quiénes Somos — ID Industrial» sin etiqueta: propongo H2
  «Quiénes somos: ingeniería con solvencia técnica», con H3 para las 5 razones y para «Nuestro
  proceso»]* · Además contamos con servicios de ingeniería civil para proyectos industriales,
  comerciales y corporativos (H3: Henoch Raso Ríos, DRO) · Levantamiento topográfico para
  proyectos de construcción · Mecánica de suelos en Querétaro · Cálculo estructural para naves
  industriales y edificios comerciales · Corresponsable en seguridad estructural en Querétaro ·
  Constructora industrial para proyectos empresariales en México · Construcción centro comercial y
  edificios corporativos · Obra civil e infraestructura tecnológica: una solución coordinada (H3:
  los 5 servicios con «Enlace interno») · Ingeniería, construcción e integración para proyectos de
  expansión empresarial.
- **Correcciones:** las preguntas sueltas en negritas («¿Cuál es el precio por m² del cálculo
  estructural…?» y otras 7) van como H3 dentro de su H2; el H3 en inglés «Industrial warehouse
  construction» desentona en una página en español (**duda**); «20+ años», «6 especialidades» y
  «Portafolio 100 % comprobable» necesitan respaldo. Es la página con mejor material de E-E-A-T:
  responsable técnico con nombre, registro R19-004 y padrón del CICQ.
- **Banners que lleva:** los 5 que el doc ya marca como «Enlace interno»: Cableado, Sistemas
  contraincendios, Alarmas incendio, Control de accesos y CCTV.

#### Alarmas incendio — `/sistema-alarma-deteccion-incendios-queretaro/`

- **Principal:** sistemas de detección y alarma contra incendios en Querétaro.
- **Secundarias:** alarma contra incendios Querétaro, alarmas para naves industriales, sistema de
  alarma contra incendios, instalación alarma incendios, equipos de detección de incendios, Fire
  Lite Honeywell, instaladores certificados HikFire, sistema de alarma y detección de incendio SJR.
  «Detector de humo precio»: quitarla o reforzar la sección de factores de precio (Requisitos).
- **Title (corregido por Requisitos):** `Sistemas de detección de incendios en Querétaro | ID Industrial`.
- **Description (corregida):** «Ingeniería e instalación de sistemas de detección y alarma contra
  incendios para naves industriales, hospitales y corporativos en Querétaro.»
- **H1:** Sistemas de detección y alarma contra incendios en Querétaro.
- **H2:** ~~Ingeniería, instalación y monitoreo inteligente…~~ (va como párrafo, es un subtítulo) ·
  Empresa instaladora de sistemas **de detección y alarma** contra incendios en Querétaro · Equipos
  y marcas para sistemas de detección de incendios (H3: Fire-Lite de Honeywell, HikFire de
  Hikvision, Hochiki) · PhotoBeams: detectores de humo por haz proyectado para plantas industriales
  · Ingeniería e instalación de sistemas contra incendios para proyectos corporativos · Instalación
  de sistemas **de detección y alarma** contra incendios en Querétaro y el Bajío · Sistemas contra
  incendios para naves industriales, hospitales y corporativos (H3 por tipo de inmueble y por
  cliente: Samsung EA, Daechang, Hansol Technics) · Nuestros principales proveedores: Syscom y
  ADISES · Bitácora ID para el seguimiento operativo de sistemas contra incendios · Planos,
  memorias técnicas y documentación de instalaciones contra incendios · Cotización de detectores de
  humo, photobeams y sistemas de alarma contra incendios · Cotiza tu sistema de detección y alarma
  contra incendios en Querétaro.
- **Correcciones de Requisitos:** donde dice «sistemas contra incendios» va «detección y alarma
  contra incendios», incluido el botón «Cotizar sistema contra incendios»; cambiar «¿Cuál es la
  mejor empresa…?» por «¿Qué experiencia tiene ID Industrial en hospitales, universidades y
  corporativos?»; quitar «portafolio del PDF» y «documento de referencia» del texto; respaldar o
  quitar «estamos certificados» (el mismo doc pide no publicar certificaciones sin verificar).
- **Banners:** Sistemas contraincendios (mitigación de Samsung EA), Bitácora ID y Control de
  accesos (las puertas se liberan con la alarma).

#### Control de accesos — `/control-de-acceso-empresarial-queretaro/`

- **Principal:** control de acceso biométrico Querétaro.
- **Secundarias:** instalación de control de acceso en Querétaro, control de acceso para naves
  industriales, control de acceso facial con detección de vida, control de acceso con tarjeta
  RFID, instalación de torniquetes de acceso, torniquetes anti tailgating, control de acceso
  integrado con CCTV, integración con nómina y RH, control de acceso con Active Directory, control
  de acceso multisede, cotización de control de acceso empresarial, proveedor de control de acceso
  en Querétaro.
- **Title:** el del doc más la marca: `Instalación de control de acceso biométrico en Querétaro | ID Industrial`
  (70; se corta en celular). Más corto: `Control de acceso biométrico en Querétaro | ID Industrial`.
- **H1:** Instalación de sistemas de control de acceso biométrico en Querétaro (**sin mayúsculas
  sostenidas**; si se quieren, con `text-transform` en CSS).
- **H2:** ¿Qué tecnología de control de acceso necesita una empresa industrial? · Control de acceso
  para naves industriales y plantas de manufactura · Control de acceso para empresas Tier 1, Tier 2
  y cadenas de suministro · … para corporativos en construcción · … para oficinas corporativas · …
  para hospitales · … para universidades y centros de investigación · … para centros y plazas
  comerciales · ¿Cómo evitar el tailgating en una nave industrial con alta rotación de personal? ·
  Control de acceso integrado con CCTV para empresas · Integración de control de acceso con sistemas
  de alarma contra incendios · Control de acceso conectado con recursos humanos y nómina · Sistemas
  de control de acceso para empresas con varias plantas y sucursales · ¿El control de acceso sigue
  funcionando si se cae internet o el servidor? · ¿Qué conviene más: tarjeta RFID, credencial móvil
  BLE/NFC o reconocimiento facial? · ¿Cuánto cuesta instalar un sistema de control de acceso
  empresarial en Querétaro? · ¿Qué soporte debe ofrecer una empresa de control de acceso en
  Querétaro? · *[lista de clientes sin etiqueta: H2 propuesto «Empresas donde hemos instalado
  control de accesos»]* · ¿Estás construyendo una planta, ampliando una sucursal o modernizando tus
  accesos?
- **Correcciones de Requisitos:** las ~8 preguntas H2 del final repiten temas ya tratados
  (tailgating, CCTV, multisede, HRIS/AD, cotización, costo, casco/poca luz): fusionar cada par;
  «En el documento de referencia se contemplan…» → «Trabajamos con estas marcas:»; «En ID
  Industrial garantizamos:» → «Lo que ofrecemos:» («garantizamos» es un compromiso legal).
- **Banners:** CCTV, Alarmas incendio, Cableado y Reloj checador (ID human).

#### Control de acceso y reloj checador (ID human) — `/control-acceso-reloj-checador/`

- **Principal:** control de acceso y reloj checador.
- **Secundarias:** reloj checador, reloj checador de huella, control de asistencia, registro de
  asistencia, ley de registro obligatorio de asistencia vía electrónica, software nómina, software
  RH, software control asistencia, software vacaciones, cálculo prima vacacional, reparación de
  reloj checador Querétaro, instalación, revisión y reparación de controles de acceso Querétaro.
- **Title:** el del doc tiene 85 caracteres. Propuesta: `Control de acceso y reloj checador | ID Industrial`
  o `Reloj checador y registro electrónico de jornada 2027 | ID Industrial`.
- **H1:** Control de acceso y reloj checador.
- **H2:** Instalación, revisión y reparación de controles de acceso empresariales · Instalación y
  revisión de relojes checadores · ¿Ya tienes un control de acceso o reloj checador instalado? ·
  ¿Qué establece la ley de registro obligatorio de asistencia vía electrónica? · ¿Qué significa
  esta obligación para tu infraestructura actual? · *[«No necesitas implementar todo desde el
  primer día»: H2 propuesto, con las etapas 1 a 5 como H3; la 4 no dice «ETAPA»]* · ¿Cómo
  registrar electrónicamente a los colaboradores que no trabajan en una oficina central? · Una
  plataforma para consultar la información de diferentes ubicaciones · ¿Cómo preparar la
  información para una revisión de la autoridad? · ¿Qué revisar en tu sistema actual? · ¿Por qué
  conviene integrar el control de acceso y el registro de asistencia en una sola plataforma? · De
  un reloj checador a una solución de software recursos humanos · Sistema de nómina y software
  nómina · Software vacaciones y cálculo prima vacacional · ¿Cuánto cuesta instalar o reparar un
  control de acceso y un reloj checador? · Ingeniería, instalación e integración tecnológica para
  empresas · Una solución que se adapta a la operación de tu empresa · Preguntas frecuentes (los 6
  H2 de preguntas pasan a H3 bajo este H2).
- **Ojo:** compite con la página de Control de accesos por «control de acceso». Hay que
  diferenciarlas: aquella es *biométrico/empresarial*; esta, *reloj checador y registro de
  jornada*. El enlace al decreto del DOF ya viene en el texto: es de lo mejor para GEO.
  «Solicita un demo aquí» y cualquier mención de ID human llevan a `https://idhuman.online/sistema`
  (§0; hoy da 404). Es un enlace a otro sitio: se abre en la misma pestaña y no lleva `nofollow`.
- **Banners:** Control de accesos.

#### CCTV industrial — `/instalacion-camaras-seguridad-queretaro/`

- **Principal:** instalación de cámaras de seguridad en Querétaro.
- **Secundarias:** CCTV industrial Querétaro, cámaras de seguridad para empresas, cámaras de
  seguridad con IA, y una por parque industrial (FINSA, Benito Juárez, Bernardo Quintana, Jurica,
  Parque Tecnológico Innovación, Terra Park, Novotech Aeropuerto, Aerotech, Aeropark Colón,
  Kaizen, Vesta Park Colón, Agropark 4, Zulú Aeropark, Aeroespacial Querétaro).
- **Title:** `Instalación de cámaras de seguridad en Querétaro | CCTV Industrial` (66, aceptable).
- **H1 (corregido):** Instalación de cámaras de seguridad **en** Querétaro.
- **H2:** ¿Qué empresa instala cámaras de seguridad industriales en Querétaro? · ¿Qué es un VMS y
  cuál me conviene: HikCentral, Milestone o NX Witness? · ¿Cuánto ancho de banda y almacenamiento
  necesita un sistema CCTV industrial con inteligencia artificial? · ¿Qué debe evaluar una empresa
  antes de contratar un sistema CCTV industrial? · Cámaras de seguridad profesionales para entornos
  industriales · ¿Cuánto cuesta instalar cámaras de seguridad industriales con IA? · ¿Cuántas
  cámaras se necesitan para una nave industrial de 8,000 m² en El Marqués…? · ¿Tengo 40 cámaras
  Hikvision sin IA? ¿Puedo agregar analítica…? · Empresas de cámaras de seguridad en Querétaro con
  experiencia en infraestructura industrial · ¿Qué diferencia a un integrador CCTV industrial de un
  instalador convencional? · ¿Cómo puede un sistema CCTV ayudar a una empresa que trabaja con
  clientes Tier 1 y Tier 2? · La seguridad industrial también forma parte de tu competitividad
  comercial · ¿Por qué una empresa manufacturera necesita CCTV…? · ¿Qué sistema de videovigilancia
  con IA recomiendan para un corporativo en construcción…? · ¿Una cámara con IA puede detectar
  intrusiones…? · ¿Las cámaras con IA detectan cruce de línea y merodeo? · ¿Un sistema CCTV
  industrial puede leer las placas…? · ¿Es posible compartir imágenes de CCTV con clientes…? · 6 H2
  por tipo de inmueble (plantas, naves y centros de distribución, oficinas, hospitales,
  universidades, centros comerciales) · ¿Qué sistema de cámaras de seguridad necesita una nave
  industrial? · Instalación de cámaras de seguridad en parques industriales de Querétaro ·
  Instalación de cámaras de seguridad cableadas para empresas · Cámaras de seguridad inalámbricas
  en Querétaro para empresas · ¿Conviene instalar cámaras inalámbricas en una nave industrial? ·
  Tecnología y materiales para instalaciones profesionales de CCTV · Experiencia que respalda
  nuestra capacidad de ejecución · ¿Puedo monitorear varias plantas industriales desde un solo
  centro de control? · ¿Qué cámara con IA me conviene para una nave industrial nueva? · ¿Se puede
  instalar CCTV con IA desde la etapa de obra? · ¿Cuánto cuesta instalar cámaras de seguridad en
  Querétaro? · Cotización de cámaras de seguridad para empresas en Querétaro y parques industriales
  · Sistema de videovigilancia empresa manufactura (H3: almacenamiento de 32 cámaras, ancho de
  banda, retención).
- **Correcciones de Requisitos:** los 16 H3 de parques industriales tienen casi el mismo párrafo:
  **juntarlos en una tabla** (parque, municipio, mapa) o agregar un proyecto real de cada parque;
  no hacer una página por parque (Google las trata como *doorway pages*). Enlaces de Maps
  repetidos: Aeropark Colón = Kaizen y Pollux = Sitmobel. «Novotech Aeropuerto I» y «Novotech
  Aeropuerto»: ¿son el mismo? Errata «levantammiento». Nombres de imagen sin mayúsculas ni
  acentos (§5).
- **Banners:** Control de accesos, Cableado y Data Center (servidores y sites).

#### Cableado estructurado — `/industriales/cableado-estructurado-queretaro/`

- **Principal:** cableado estructurado en Querétaro.
- **Secundarias:** empresas de cableado estructurado, instalación de cableado estructurado,
  cableado de voz y datos, instalación de fibra óptica, cableado estructurado CCTV, venta e
  instalación de racks, instalación de sites y servidores, proveedores de cableado Cat6, servicios
  de cableado Cat5 y Cat6, infraestructura para data centers, cableado para naves industriales,
  hospitales, universidades y oficinas corporativas.
- **Title:** el del doc no trae la marca y usa «IDF's». Propuesta:
  `Cableado estructurado en Querétaro | ID Industrial`.
- **H1:** Cableado estructurado en Querétaro (el doc lo trae en mayúsculas).
- **H2:** Instalación de cableado estructurado de voz y datos para empresas · Instalación de fibra
  óptica para naves industriales y edificios corporativos · Venta e instalación de racks, sites y
  servidores · Cableado estructurado para naves industriales y plantas de manufactura ·
  Infraestructura de red para almacenes industriales y operación logística · Cableado estructurado
  para hospitales y clínicas · Infraestructura de red para hospitales nuevos y proyectos de
  construcción · Cableado estructurado para universidades y centros de investigación · Cableado
  estructurado para edificios escolares y campus universitarios · Canalización y enlaces de fibra
  óptica entre edificios · Componentes de canalización, cableado estructurado y conectividad
  empresarial · Cableado estructurado para edificios y oficinas corporativas · Infraestructura de
  red para oficinas administrativas en plantas industriales · Cableado estructurado para centros
  comerciales y plazas en construcción · Diseño de arquitectura de red para edificios nuevos y
  plantas industriales · *[«Ingeniería de redes, fibra óptica y conectividad industrial», viene sin
  etiqueta: H2 propuesto]* · Diseño de sites para edificios corporativos y plantas industriales ·
  Cotización de cableado estructurado, fibra óptica, sites, data centers Querétaro · *[«Experiencia
  demostrable en infraestructura tecnológica para empresas», sin etiqueta: H2 propuesto]* · ¿Estás
  construyendo una planta industrial, un hospital o un edificio corporativo?
- **Correcciones (mismos criterios de Requisitos, este doc no lo revisó):** «En la información de
  proveeduría compartida por ID Industrial destacan…» es texto de redacción interna → «Trabajamos
  con…»; «proveedores oficiales de ID Industrial» (Panduit y LinkedPRO) necesita respaldo; el
  enlace de LinkedPRO viene roto en el PDF; «SIT MOBEL» → unificar con «Sitmobel». El slide 2
  dice «racks, servidores, sites, minisplits», pero su nombre propuesto es de fibra óptica.
- **Banners:** CCTV, Data Center y Control de accesos.

#### Sistemas contraincendios — `/sistemas-contra-incendios-queretaro/`

- **Principal:** sistemas contra incendios Querétaro.
- **Secundarias:** protección contra incendios, sistema contra incendios nave industrial,
  ingeniería protección contra incendios Querétaro, instalación de rociadores contra incendio,
  hidrantes contra incendio, sistema ESFR Querétaro, sistemas de mitigación de incendios, sistema
  contra incendios data center, proveedor sistemas contra incendio Celaya, NFPA 20 bombas contra
  incendio, NFPA 13 rociadores, NOM-002-STPS-2010 riesgo alto.
- **Title:** `Sistemas contra incendios en Querétaro | Ingeniería e Instalación` (doc) o
  `Sistemas contra incendios en Querétaro | ID Industrial`.
- **Description:** la del doc, agregando el punto final.
- **H1:** Sistemas contra incendios en Querétaro.
- **H2:** Ingeniería e instalación de sistemas de protección contra incendios (H3: cálculo
  hidráulico; normas) · Sistemas de rociadores contra incendio para naves industriales (H3: ESFR)
  · Instalación de hidrantes contra incendio y redes hidráulicas · Bombas contra incendio y cuartos
  de equipos · Sistemas de mitigación de incendios mediante agentes gaseosos · Protección contra
  incendios para oficinas corporativas en Querétaro · Sistemas contra incendios para hospitales y
  centros médicos · Protección contra incendios para universidades y centros de investigación ·
  Sistemas de protección para almacenes y centros de distribución · ¿Cuánto cuesta un sistema
  contra incendios para una nave industrial en Querétaro? · NOM-002-STPS-2010 y prevención de
  incendios en centros de trabajo · Inspección y mantenimiento de sistemas contra incendios ·
  Trazabilidad de incidentes, falsas alarmas y mantenimiento mediante Bitácora ID · Experiencia
  técnica en instalaciones para empresas y organizaciones · Instalación de sistemas contra
  incendios en parques industriales del Bajío · Cotiza tu sistema contra incendios en Querétaro y
  el Bajío.
- **Correcciones de Requisitos:** dice que tiene experiencia en hospitales pero no lista ningún
  proyecto (agregarlo o quitar la frase); validar «simulacros al menos dos veces al año» contra la
  NOM-002 publicada en el DOF y **enlazarla**; enlazar también NFPA; las secciones de ciudades
  (Celaya, Salamanca, San Juan del Río…) tienen una línea cada una: juntarlas o darles contenido;
  los CTA saltan del 6 al 8 (¿se perdió una sección?).
- **Banners:** Alarmas incendio, Data Center (mitigación por gases) y Bitácora ID.

#### Bitácora ID — `/bitacora-id/` (sin documento)

> El 29-dic-2026 el cliente mandó su documento. La página es
> `/programa-interno-proteccion-civil-queretaro/`; ver [02-PLAN-29-DIC.md](02-PLAN-29-DIC.md).

Nadie ha escrito su texto (§0). Se arma con lo que ya existe y se le manda al cliente para su visto
bueno.

**La base: la sección «Bitácora ID» de la página de inicio actual** (14-dic-2026), que ya está
publicada:

> **Soporte posterior a entrega.** Cada proyecto puede continuar con soporte técnico mediante
> Bitácora ID. Al cierre o entrega de un proyecto, podemos habilitar un acceso de soporte para que
> tu equipo reporte necesidades técnicas, consulte avances y conserve el historial operativo en un
> solo lugar.
>
> - **Solicitudes y reportes:** tus equipos pueden levantar reportes técnicos con contexto,
>   ubicación y prioridad desde el portal.
> - **Seguimiento visible:** cada solicitud conserva estatus, respuesta del equipo, fecha objetivo
>   y responsable de atención.
> - **Historial del proyecto:** la bitácora concentra evidencias, cotizaciones, mantenimiento y
>   acuerdos posteriores a la entrega.
>
> Estados: 01 Recibida (solicitud registrada) · 02 En revisión (alcance y prioridad) · 03
> Programada (atención coordinada) · 04 Resuelta (cierre documentado).
>
> **Ya soy cliente:** si ya recibiste tus credenciales, entra para consultar proyectos,
> mantenimientos, solicitudes y cotizaciones. Botones: «Solicitar acceso al soporte» y «Entrar»
> (a `/crm/portal`).

- **Palabra clave principal (propuesta):** soporte técnico y mantenimiento posterior a la entrega
  (o «bitácora de mantenimiento industrial»).
- **H1 propuesto:** Bitácora ID: soporte técnico y mantenimiento después de la entrega.
- **H2 propuestos:** Qué es Bitácora ID (el párrafo de arriba) · Solicitudes, seguimiento e
  historial (los 3 bloques, como H3) · Cómo se atiende una solicitud (los 4 estados) · Para sistemas
  contra incendios (la lista de Detección y Mitigación: incidentes, falsas alarmas, mantenimiento,
  avisos a brigadas) · Qué recibes (la lista del Word de inicio) · Lo que no sustituye (Mitigación ya
  lo dice: no reemplaza dictámenes ni garantiza el VoBo) · ¿Ya eres cliente? (botón a `/crm/portal`)
  · Solicita acceso al soporte (abre el formulario con el servicio «Soporte técnico / Bitácora ID»,
  como hoy).
- **Falta del cliente:** el visto bueno del texto, imágenes del portal y, si existe app, sus enlaces
  de App Store y Google Play.
- **Banners:** Alarmas incendio y Sistemas contraincendios.

#### Contacto — `/contacto/`

**Decidido (§0): se separa de Data Centers.** Sale del bloque «Hablemos de tu proyecto» del PDF de
Contacto, que se describe con la página de Data Centers, abajo.

- **Title propuesto:** `Contacto | ID Industrial` (o `Contacto e ingeniería industrial en
  Querétaro | ID Industrial`).
- **H1 propuesto:** Contacto. **H2:** Hablemos de tu proyecto · Solicita una visita técnica (el
  formulario) · ¿Ya eres cliente? (botón a `/crm/portal`) · Dónde estamos (dirección y mapa).
- **Datos:** dirección Av. Paseo de la Constitución 100, int. 3, Villas del Parque, 76140 Santiago
  de Querétaro, Qro.; teléfonos 442 598 6318 (también WhatsApp) y 442 219 8567; horario del PDF;
  correo **pendiente** (§0.2, punto 5).
- **Formulario:** los campos del PDF, que se listan en la página de Data Centers, abajo. Es la única
  página donde va completo; en las demás,
  el botón «Cotizar» abre el mismo formulario o lleva aquí con el servicio ya elegido.
- **Banners:** los 5 servicios, igual que en el PDF.

#### Design & Build Data Centers — `/design-build-data-center-queretaro/`

- **Principal:** design build data centers Querétaro.
- **Secundarias:** infraestructura centro de datos, proyecto data center, EPC data center,
  commissioning data center, mantenimiento centro de datos, cuarto de servidores, centro de datos
  modular, centro de datos Tier III, sistemas de enfriamiento para centros de datos, *data center
  cooling systems*, *data center substation*, *server room construction*, *data center
  construction cost*.
- **Title:** el del doc, `Proveedores confiables Design Build Data Centers en Querétaro`.
  Propuesta: `Design & Build de data centers en Querétaro | ID Industrial`.
- **H1:** Design build data centers Querétaro (el doc lo trae en mayúsculas).
- **H2:** Ingeniería e integración de infraestructura para centros de datos · *[el bloque «Hablemos
  de tu proyecto» y «¿Ya eres cliente?» se van a `/contacto/`; aquí queda un CTA corto a esa
  página]* · Diseño centro de datos: comenzar con los requerimientos de
  operación · Infraestructura eléctrica para centros de datos · Infraestructura data center:
  cableado estructurado y organización de racks · Costo de cableado estructurado y colocación de
  nodos · Data center cooling systems: diseño e integración de enfriamiento · Sistemas
  especializados de protección contra incendios para centros de datos · Server room construction:
  construcción de cuartos de servidores · Centro de datos modular y modular data center · Centro de
  datos Tier III: disponibilidad y diseño · EPC data center y data center design build ·
  Commissioning data center: validar antes de entregar · Mantenimiento centro de datos: conservar
  la disponibilidad de la infraestructura · Data center construction cost: ¿cuánto cuesta construir
  un centro de datos? · Ingeniería e instalación de infraestructura crítica empresarial.
- **Correcciones:** los «nombres» de los slides vienen como frases («design build data centers
  Querétaro»): se convierten a archivo en §5; el ejemplo JSON-LD del doc usa otra URL; las
  preguntas están escritas como foro («¿Alguien puede recomendar…?», «Busco empresas…»): sirven
  para GEO, pero conviene redactarlas como pregunta neutral.
- **Formulario** (campos del doc; va completo en `/contacto/` y aquí solo el botón): nombre completo, empresa, WhatsApp, correo, ciudad o municipio
  del proyecto, servicio (Cableado estructurado, CCTV industrial, Control de accesos, Detección de
  incendios, Mitigación de incendios, Centro de Datos, Mantenimiento preventivo/correctivo),
  ¿nuevo, existente o por definir?, descripción, ¿requiere visita técnica? Botón «Solicitar visita
  técnica». Debajo: enlace al aviso de privacidad.
- **Banners:** Cableado, Sistemas contraincendios, Alarmas incendio, Control de accesos y CCTV (el
  doc los lista al final como «Servicios especializados»).

### 3.3 Conflicto de palabras clave (corrección de Requisitos)

Alarmas incendio y Sistemas contraincendios competían por «sistemas contra incendios Querétaro».
Quedan así: **Sistemas contraincendios es la página general** y enlaza a Alarmas; **Alarmas usa
siempre «detección y alarma contra incendios»** en H2, H3 y botones. Lo mismo, en menor grado,
entre Control de accesos (biométrico) y Reloj checador (jornada): cada una enlaza a la otra con su
propia palabra clave.

### 3.4 Banners de enlace interno

Un banner = imagen + texto en HTML + enlace a la sección. Va debajo o a un lado del párrafo que
menciona el servicio. El texto del enlace es descriptivo («Conoce nuestros sistemas de control de
acceso biométrico»), nunca «clic aquí».

| Destino | Banners disponibles (número de imagen, §5) | Dónde se ponen |
|---|---|---|
| CCTV industrial | 13, 14, 15, 16 | Inicio, Control de accesos, Cableado, DRO, Contacto |
| Control de accesos | 17, 18, 19 | Inicio, CCTV, Cableado, Alarmas, Reloj checador, DRO, Contacto |
| Alarmas incendio | 20, 22 | Inicio, Sistemas contraincendios, Control de accesos, Bitácora ID, DRO, Contacto |
| Sistemas contraincendios | 23, 24 | Inicio, Alarmas, Bitácora ID, DRO, Contacto |
| Bitácora ID | 21, 25 | Inicio, Alarmas, Sistemas contraincendios |
| Cableado estructurado | **ninguno: pedir a Rodrigo** | Inicio, CCTV, Control de accesos, DRO, Contacto |
| Contacto / Data Center | **ninguno: pedir a Rodrigo** (el 24 sirve mientras) | Inicio, CCTV, Cableado, Sistemas contraincendios |
| Quiénes somos / DRO | **ninguno: pedir a Rodrigo** | Inicio |
| Reloj checador (ID human) | **ninguno: pedir a Rodrigo** | Inicio, Control de accesos |

### 3.5 URL de hoy y sus redirecciones 301

El sitio actual tiene estas URL. Salen de su `sitemap.xml`, de su `robots.txt` y de los enlaces de
su página de inicio, revisados el 14-dic-2026. No es la lista completa: con Search Console se
confirma si hay otras con visitas.

| URL de hoy | En el sitio nuevo |
|---|---|
| `/` | `/` (se queda) |
| `/industriales/cableado-estructurado-queretaro/` | Se queda igual |
| `/deteccion-y-mitigacion-de-incendios-industriales-queretaro/` | 301 → `/sistemas-contra-incendios-queretaro/` (la página general) |
| `/instalacion-camaras-seguridad-industrial-queretaro/` | 301 → `/instalacion-camaras-seguridad-queretaro/` |
| `/control-de-acceso-de-personal-queretaro/` | 301 → `/control-de-acceso-empresarial-queretaro/` |
| `/instalacion-aire-acondicionado-industrial-queretaro/` | 301 → `/design-build-data-center-queretaro/`, que habla de climatización. El cliente pidió quitarla (28-dic-2026). |
| `/aviso-de-privacidad/` y `/terminos-y-condiciones/` | Se quedan igual |
| `/crm/` (portal de Bitácora ID) | **No se toca.** No es parte del sitio nuevo; sigue con `Disallow: /crm/` en `robots.txt` |

El sitio actual es PHP propio (repo `IDIndutrialWeb`, §7.1), sin WordPress, y no tiene GA ni GTM.
Su `.htaccess` ya redirige `http` → `https`, `www` → sin `www` e `index.php` → carpeta; las 301 nuevas
se agregan ahí. Al subir el sitio nuevo no se tocan `crm/` ni `IoT/` ni sus archivos de
configuración del servidor (`crm/config.php`, `IoT/api/config.local.php`).

---

## 4. Datos estructurados

### 4.1 Qué lleva cada página

Aplica las correcciones de Requisitos: «Service + BreadcrumbList» en cada página de servicio, más
WebPage; Organization y WebSite **solo en Inicio**, y las demás los referencian por `@id`. Todo va
en **un solo bloque `@graph` por página**, en el HTML inicial (no inyectado con JavaScript) y sin
comentarios dentro del JSON.

| Página | Tipos | Notas |
|---|---|---|
| Inicio | `Organization` (o `LocalBusiness`), `WebSite`, `WebPage` | Sin BreadcrumbList (necesita mínimo 2 niveles). `@id` fijos: `https://idindustrial.com.mx/#org` y `…/#website`. |
| Quiénes somos / DRO | `AboutPage`, `Service` (DRO y servicios de ingeniería civil), `BreadcrumbList`, `Person` (Henoch Raso Ríos, con lo que se ve en la página: nombre, cargo, registro R19-004 y padrón del CICQ) | `Person` con `worksFor` → `#org`. Opcional, pero suma E-E-A-T. |
| Alarmas incendio | `WebPage`, `Service`, `BreadcrumbList` | `areaServed`: Querétaro y el Bajío (lo que dice la página). |
| Control de accesos | `WebPage`, `Service`, `BreadcrumbList` | Requisitos trae el ejemplo (Querétaro y El Marqués). |
| Reloj checador (ID human) | `WebPage`, `Service`, `BreadcrumbList` | `SoftwareApplication` para ID human solo si hay página o ficha visible; **no** da resultado enriquecido sin precio y reseñas. |
| CCTV industrial | `WebPage`, `Service`, `BreadcrumbList` | `areaServed`: Querétaro, El Marqués, Colón, Celaya, San José Iturbide, San Miguel de Allende, Salamanca. |
| Cableado estructurado | `WebPage`, `Service`, `BreadcrumbList` | |
| Sistemas contraincendios | `WebPage`, `Service`, `BreadcrumbList` | Ejemplo completo en §4.3. |
| Bitácora ID | `WebPage`, `BreadcrumbList` (+ `SoftwareApplication` opcional) | Mismo criterio que ID human. |
| Contacto | `ContactPage`, `BreadcrumbList` | Referencia a `#org`, que ya trae dirección, teléfono y correo. |
| Data Center | `WebPage`, `Service`, `BreadcrumbList` | Corregir la URL del ejemplo del doc. |
| Aviso de privacidad | `WebPage`, `BreadcrumbList` | |

**No usar:** `AggregateRating` ni `Review` (solo reseñas reales visibles en la página), `FAQPage`
esperando resultado enriquecido, `HowTo`. Nada de certificaciones, precios ni cobertura que no
estén en la página: lo marcado tiene que verse.

Validar cada página con el Rich Results Test (lo que soporta Google) y con el Schema Markup
Validator (schema.org en general).

### 4.2 Ejemplo: Inicio (Organization + WebSite + WebPage)

Datos reales sacados del doc de Contacto. Lo marcado `[POR CONFIRMAR]` **no se publica así**: se
pregunta al cliente. La dirección ya está confirmada (§0): Av. Paseo de la Constitución 100, int. 3,
Villas del Parque, 76140. Con ella ya se puede usar `LocalBusiness` en lugar de `Organization`,
agregando `geo` (las coordenadas del pin de Google Maps de la oficina) y
`openingHoursSpecification`. El ejemplo sigue como `Organization` hasta tener esas coordenadas. Van
los dos teléfonos (§0): 442 598 6318 como principal (es el que el sitio ya usa en todas partes) y los
dos en `contactPoint`. El correo sigue pendiente (§0.2, punto 5).

```json
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Organization",
      "@id": "https://idindustrial.com.mx/#org",
      "name": "ID Industrial",
      "url": "https://idindustrial.com.mx/",
      "logo": "https://idindustrial.com.mx/assets/img/logo-idindustrial.webp",
      "description": "Ingeniería e instalación de CCTV, cableado estructurado, fibra óptica, control de accesos, detección y mitigación de incendios y data centers para naves industriales, hospitales y corporativos en Querétaro y el Bajío.",
      "email": "[POR CONFIRMAR: ventas@, tecnologia@ o contacto@]idindustrial.com.mx",
      "telephone": "+52-442-598-6318",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Av. Paseo de la Constitución 100, int. 3, Villas del Parque",
        "addressLocality": "Santiago de Querétaro",
        "addressRegion": "Qro.",
        "postalCode": "76140",
        "addressCountry": "MX"
      },
      "areaServed": [
        { "@type": "City", "name": "Querétaro" },
        { "@type": "City", "name": "El Marqués" },
        { "@type": "City", "name": "Colón" },
        { "@type": "City", "name": "San Juan del Río" },
        { "@type": "City", "name": "Celaya" },
        { "@type": "City", "name": "Salamanca" },
        { "@type": "City", "name": "San José Iturbide" },
        { "@type": "City", "name": "San Miguel de Allende" }
      ],
      "contactPoint": [
        {
          "@type": "ContactPoint",
          "contactType": "sales",
          "telephone": ["+52-442-598-6318", "+52-442-219-8567"],
          "email": "[POR CONFIRMAR]@idindustrial.com.mx",
          "areaServed": "MX",
          "availableLanguage": "es",
          "hoursAvailable": {
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
            "opens": "08:00",
            "closes": "18:00"
          }
        }
      ],
      "sameAs": [
        "https://www.instagram.com/idindustrialmx",
        "[POR CONFIRMAR: URL de la página de Facebook (el sitio actual usa un enlace de compartir), LinkedIn y perfil de Google Business]"
      ]
    },
    {
      "@type": "WebSite",
      "@id": "https://idindustrial.com.mx/#website",
      "url": "https://idindustrial.com.mx/",
      "name": "ID Industrial",
      "inLanguage": "es-MX",
      "publisher": { "@id": "https://idindustrial.com.mx/#org" }
    },
    {
      "@type": "WebPage",
      "@id": "https://idindustrial.com.mx/#webpage",
      "url": "https://idindustrial.com.mx/",
      "name": "ID Industrial | Infraestructura industrial en Querétaro",
      "inLanguage": "es-MX",
      "isPartOf": { "@id": "https://idindustrial.com.mx/#website" },
      "about": { "@id": "https://idindustrial.com.mx/#org" }
    }
  ]
}
```

El WhatsApp es 442 598 6318 (confirmado, §0): en el sitio va como enlace
`https://wa.me/524425986318`, igual que hoy. No va en el JSON-LD porque schema.org no tiene un campo
propio para WhatsApp.

### 4.3 Ejemplo: página de servicio (Sistemas contraincendios)

`description` = la meta description del doc (con punto). `areaServed` = las ciudades que la página
menciona. `hasOfferCatalog` lista solo servicios que tienen su H2 en la página.

```json
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "WebPage",
      "@id": "https://idindustrial.com.mx/sistemas-contra-incendios-queretaro/#webpage",
      "url": "https://idindustrial.com.mx/sistemas-contra-incendios-queretaro/",
      "name": "Sistemas contra incendios en Querétaro | ID Industrial",
      "inLanguage": "es-MX",
      "isPartOf": { "@id": "https://idindustrial.com.mx/#website" },
      "breadcrumb": { "@id": "https://idindustrial.com.mx/sistemas-contra-incendios-queretaro/#breadcrumb" },
      "mainEntity": { "@id": "https://idindustrial.com.mx/sistemas-contra-incendios-queretaro/#service" },
      "primaryImageOfPage": {
        "@type": "ImageObject",
        "url": "https://idindustrial.com.mx/img/sistema-contra-incendios-nave-industrial-queretaro.webp",
        "width": 1920,
        "height": 800
      }
    },
    {
      "@type": "Service",
      "@id": "https://idindustrial.com.mx/sistemas-contra-incendios-queretaro/#service",
      "name": "Ingeniería e instalación de sistemas contra incendios",
      "serviceType": "Sistemas de protección y mitigación contra incendios",
      "description": "Ingeniería e instalación de sistemas contra incendios para naves industriales, hospitales, data centers y corporativos en Querétaro.",
      "provider": { "@id": "https://idindustrial.com.mx/#org" },
      "areaServed": [
        { "@type": "City", "name": "Querétaro" },
        { "@type": "City", "name": "El Marqués" },
        { "@type": "City", "name": "Colón" },
        { "@type": "City", "name": "San Juan del Río" },
        { "@type": "City", "name": "Celaya" },
        { "@type": "City", "name": "Salamanca" },
        { "@type": "City", "name": "San José Iturbide" },
        { "@type": "City", "name": "San Miguel de Allende" }
      ],
      "hasOfferCatalog": {
        "@type": "OfferCatalog",
        "name": "Sistemas contra incendios",
        "itemListElement": [
          { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Sistemas de rociadores automáticos y ESFR" } },
          { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Hidrantes contra incendio y redes hidráulicas" } },
          { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Bombas contra incendio" } },
          { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Mitigación de incendios mediante agentes gaseosos" } }
        ]
      }
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://idindustrial.com.mx/sistemas-contra-incendios-queretaro/#breadcrumb",
      "itemListElement": [
        { "@type": "ListItem", "position": 1, "name": "Inicio", "item": "https://idindustrial.com.mx/" },
        { "@type": "ListItem", "position": 2, "name": "Sistemas contra incendios" }
      ]
    }
  ]
}
```

Las migas de pan **también se ven en la página** (arriba del H1), con el mismo texto que el JSON-LD.

---

## 5. Las 25 imágenes

**Qué son:** 12 *slides* de 1920 × 800 (portadas con carrusel: 3 por página para CCTV, Control de
accesos, Alarmas y Sistemas contraincendios) y 13 *banners* de 1920 × 500 (para los enlaces
internos). Coinciden con los slides que describen los PDF, salvo los casos marcados.

**Problemas a resolver con Rodrigo antes de usarlas:**

1. **Todas traen el texto «quemado» en la imagen** (logo + frase). En celular, una imagen de 1920
   px reducida a 375 px deja esa letra ilegible. Requisitos pide el texto como HTML encima de la
   imagen. Lo ideal es pedir versiones **sin texto** (y, si se puede, un recorte vertical para
   celular). Mientras tanto, el `alt` lleva la frase de la imagen (regla de accesibilidad para
   imágenes con texto).
2. Los slides 2 y 3 (CCTV) muestran logos de **Bosch y Honeywell**, pero la página de CCTV dice
   que trabajan con Hikvision y Ubiquiti. El doc de Detección pide no asignar a una imagen una marca
   distinta a la que aparece: el `alt` no menciona marcas, y conviene preguntarle a Rodrigo si quita
   los logos.
3. Parecen imágenes generadas o de banco. El doc de Detección pide «usar fotografías reales de los
   equipos y proyectos». Sirven para el lanzamiento, pero lo ideal es cambiarlas después.
4. **Faltan imágenes:** no hay slides ni banners para Cableado, Quiénes somos/DRO, Contacto/Data
   Center, Reloj checador (ID human), Bitácora ID ni Inicio. Además, los PDF piden unas 57 imágenes
   de sección (20 en Detección, 15 en Mitigación, 10 en DRO, 12 en Data Center) que no vienen.
   Hay que decidir con el cliente cuáles son indispensables para salir.

**Regla para el `alt`:** describe lo que se ve, incluye la palabra clave de forma natural, sin
repetir keywords, en menos de unos 125 caracteres. Si es un banner que enlaza, el texto del enlace
va en HTML junto a la imagen.

| # | Archivo actual | Qué se ve (texto de la imagen) | Nombre nuevo | `alt` propuesto | Dónde va |
|---|---|---|---|---|---|
| 1 | `ID INDUSTRIAL WEB 2026_1.webp` | Cámara domo «AI» sobre un parque industrial de noche, íconos de monitoreo. «Ingeniería e instalación de CCTV industrial» | `instalacion-cctv-industrial-queretaro.webp` | Ingeniería e instalación de CCTV industrial: cámara domo con IA vigilando una zona industrial de noche | CCTV, slide 1 (nombre del doc) |
| 2 | `…_2.webp` | Técnico con tableta frente a una planta iluminada, cámara domo (marca Bosch). «Videovigilancia inteligente e industria 4.0» | `camaras-seguridad-con-ia.webp` | Videovigilancia inteligente e industria 4.0: técnico revisa en tableta la analítica de las cámaras de una planta | CCTV, slide 2 (nombre del doc, en minúsculas) |
| 3 | `…_3.webp` | Centro de monitoreo con operadores y videowall, alerta de perímetro (logos Bosch y Honeywell). «Seguridad y trazabilidad para cadenas de suministro» | `instalacion-camaras-seguridad-parque-industrial-queretaro.webp` | Seguridad y trazabilidad para cadenas de suministro: centro de monitoreo CCTV de una planta industrial | CCTV, slide 3 (nombre del doc, sin acentos ni mayúsculas) |
| 4 | `…_4.webp` | Dedo sobre lector biométrico de huella. «Control de acceso para personal» | `control-acceso-biometrico-queretaro.webp` | Control de acceso para personal con lector biométrico de huella digital | Control de accesos, slide 1 |
| 5 | `…_5.webp` | Técnicos con casco instalando cámaras y NVR en una nave. «CCTV y Control de Accesos para personal» | `control-acceso-naves-industriales.webp` | Técnicos instalan CCTV y control de accesos para personal en una nave industrial | Control de accesos, slide 2 |
| 6 | `…_6.webp` | Mano acercando una tarjeta a un lector de acceso. «Ingeniería desde la obra hasta la puesta en marcha» | `sistemas-control-acceso-personal.webp` | Ingeniería desde la obra hasta la puesta en marcha: colaborador presenta tarjeta en lector de control de acceso | Control de accesos, slide 3 |
| 7 | `…_7.webp` | Ingeniero con casco revisando un manómetro. «Ingeniería para instalaciones industriales» | `sistema-deteccion-incendios-queretaro.webp` | Ingeniería para instalaciones industriales: ingeniero revisa el manómetro de un sistema contra incendios | Alarmas incendio, slide 1. El doc pedía una nave con equipo de detección; la imagen es más hidráulica. |
| 8 | `…_8.webp` | Mano activando una estación manual «FUEGO/FIRE». «Tecnología de última generación» | `alarma-contra-incendios-queretaro.webp` | Tecnología de última generación: estación manual de alarma contra incendios | Alarmas incendio, slide 2. El doc pedía un detector Fire-Lite: el `alt` **no** dice Fire-Lite. |
| 9 | `…_9.webp` | Pasillo de edificio con gabinete de hidrante y dos extintores. «Hospitales, edificios corporativos, oficinas» | `instalacion-alarma-contra-incendios-oficinas-corporativas.webp` | Hospitales, edificios corporativos y oficinas: gabinete de hidrante y extintores en un pasillo | Alarmas incendio, slide 3. Muestra hidrante, no detección: **pedir a Rodrigo** una con detectores o pasarla a Sistemas contraincendios. |
| 10 | `…_10.webp` | Ingeniero con casco junto a tuberías y válvulas. «Ingeniería e instalación de sistemas contra incendios» | `sistema-contra-incendios-nave-industrial-queretaro.webp` | Ingeniería e instalación de sistemas contra incendios: ingeniero revisa tuberías y válvulas en una nave industrial | Sistemas contraincendios, slide 1 |
| 11 | `…_11.webp` | Rociador descargando agua bajo tuberías industriales. «Ingeniería hidráulica, rociadores, hidrantes y sistemas de bombeo» | `bomba-hidrantes-rociadores-contra-incendio-industrial.webp` | Ingeniería hidráulica, rociadores, hidrantes y sistemas de bombeo: rociador contra incendio en descarga | Sistemas contraincendios, slide 2 |
| 12 | `…_12.webp` | Oficinas con salas de cristal, gabinete de hidrante y extintor. «Protección especializada oficinas corporativas» | `sistema-contra-incendios-oficinas-corporativas-queretaro.webp` | Protección especializada para oficinas corporativas: gabinete de hidrante y extintor junto a salas de juntas | Sistemas contraincendios, slide 3. El doc le daba el nombre de data center, pero la imagen es de oficina; uso el nombre que el mismo doc propone para oficinas. La de data center: **pedir a Rodrigo**. |
| 13 | `…_13.webp` | Cámara bullet en el interior de una nave. «Instalamos CCTV en naves industriales. Portafolio comprobable» | `sistema-cctv-naves-industriales-queretaro.webp` | Instalamos CCTV en naves industriales: cámara de seguridad en el interior de una nave | Banner → CCTV |
| 14 | `…_14.webp` | Plaza comercial y monitor con 4 cámaras. «Protege tu operación y la confianza de tus clientes. CCTV en centros comerciales» | `sistema-camaras-centros-comerciales-queretaro.webp` | CCTV en centros comerciales: monitor con cámaras de pasillos y escaleras de una plaza | Banner → CCTV |
| 15 | `…_15.webp` | Cámara sobre planta industrial con caseta, chip «IA» y trabajador. «Ingeniería CCTV & IA con experiencia en parques y plantas industriales» | `cctv-ia-parques-industriales-queretaro.webp` | Ingeniería CCTV e IA para parques y plantas industriales: cámara con analítica vigila el acceso de una planta | Banner → CCTV |
| 16 | `…_16.webp` | Cámara exterior en la fachada de una planta al atardecer. Mismo texto que la 15 | `instalacion-camaras-seguridad-plantas-industriales.webp` | Cámara de seguridad exterior en la fachada de una planta industrial al atardecer | Banner → CCTV. **Repite el texto de la 15**: usar solo una por página. |
| 17 | `…_17.webp` | Tarjeta RFID en lector, pluma vehicular y andén con montacargas. «Control de acceso para naves industriales» | `control-acceso-tarjeta-rfid-nave-industrial.webp` | Control de acceso para naves industriales: lector de tarjeta RFID y pluma vehicular en el acceso | Banner → Control de accesos |
| 18 | `…_18.webp` | Terminal facial con huella y torniquetes en oficina. «Biometría, torniquetes y CCTV para oficinas corporativas» | `control-acceso-oficinas-corporativas-torniquetes.webp` | Biometría, torniquetes y CCTV para oficinas corporativas: terminal de reconocimiento facial junto a torniquetes | Banner → Control de accesos |
| 19 | `…_19.webp` | Recepción corporativa con torniquetes y terminal facial. «El acceso de tu empresa, bajo control 4.0 & IA» | `control-acceso-reconocimiento-facial-empresas.webp` | El acceso de tu empresa bajo control: recepción con torniquetes y terminal de reconocimiento facial | Banner → Control de accesos (o Reloj checador) |
| 20 | `…_20.webp` | Panel de alarma contra incendios en un pasillo de servicio. «Detectar a tiempo es proteger vidas. Alarmas contraincendios» | `sistema-alarma-contra-incendios-planta-industrial.webp` | Detectar a tiempo es proteger vidas: panel de alarma contra incendios en un pasillo de servicio | Banner → Alarmas incendio (nombre de la lista del doc de Detección) |
| 21 | `…_21.webp` | Detector de humo activado y celular con alerta de fuego. «Tu responsabilidad, respaldada por un sistema que responde directamente a tu celular» | `bitacora-id-seguimiento-sistema-incendios.webp` | Alerta de incendio en el celular: detector de humo activado y aviso recibido en la app Bitácora ID | Banner → Bitácora ID (nombre de la lista del doc de Detección) |
| 22 | `…_22.webp` | Detector de humo en techo industrial con humo. «Que la alarma suene antes de que sea tarde. Detección de incendios» | `detector-humo-deteccion-incendios-nave-industrial.webp` | Que la alarma suene antes de que sea tarde: detector de humo en el techo de una nave industrial | Banner → Alarmas incendio |
| 23 | `…_23.webp` | Ingeniero con casco frente a tablero de control. «Ingeniería de mitigación de incendios para naves industriales» | `ingenieria-proteccion-contra-incendios-queretaro.webp` | Ingeniería de mitigación de incendios para naves industriales: ingeniero frente a tablero de control | Banner → Sistemas contraincendios (nombre del doc de Mitigación) |
| 24 | `…_24.webp` | Subestación eléctrica con transformadores. «Mitigación por gases para data centers o subestaciones eléctricas» | `sistema-mitigacion-incendios-gases-subestacion-electrica.webp` | Mitigación de incendios por gases para data centers y subestaciones eléctricas: transformadores de una subestación | Banner → Sistemas contraincendios (sección de agentes gaseosos). Sirve también en Contacto/Data Center. |
| 25 | `…_25.webp` | Torres y líneas de una subestación. «Conoce Bitácora ID y cómo te apoya al mantenimiento» | `bitacora-id-app-mantenimiento-industrial.webp` | Conoce Bitácora ID y cómo te apoya en el mantenimiento: estructuras de una subestación eléctrica | Banner → Bitácora ID |

**Pedir a Rodrigo** (como mínimo para salir): 3 slides y 1 banner para Cableado (los nombres ya
vienen en el doc: `instalacion-cableado-voz-datos-empresas.webp`, `instalacion-site-data-center-empresarial.webp`,
y otro para «racks, servidores, sites, minisplits»); 3 slides y 1 banner para Quiénes somos/DRO;
3 slides y 1 banner para Contacto/Data Center; 3 slides y 1 banner para Reloj checador; 1 portada
para Bitácora ID (con la app); el logo en alta (mínimo 112 × 112 px, que se vea sobre blanco) y una
imagen para compartir en redes (`og:image`, 1200 × 630).

Los nombres de los slides de DRO y Data Center no vienen en el doc. Propuesta:
`dro-queretaro-id-industrial.webp`, `ingenieria-civil-construccion-industrial.webp`,
`levantamiento-topografico-terreno-industrial.webp` (DRO) y `design-build-data-centers-queretaro.webp`,
`mantenimiento-centro-datos-queretaro.webp`, `construccion-data-center-mexico-id-industrial.webp`
(Data Center). Ojo: en el PDF los nombres de la tabla de imágenes de DRO y Data Center salen sin
algunos guiones por el salto de línea («construccionindustrial», «organizacioncableado»): hay que
escribirlos completos.

**Peso:** los slides pesan de 140 a 300 KB y los banners de 110 a 250 KB. Para celular hay que
generar versiones de 640, 1024 y 1440 px de ancho y servirlas con `srcset`. Todas con `width` y
`height` declarados.

---

## 6. Checklist técnico de entrega

### 6.1 SEO on-page

- [ ] Un solo `<h1>` por página; H2 y H3 sin saltos de nivel. El texto de los slides **no** es
      encabezado (va en `<p>`).
- [ ] Preguntas sueltas del texto → H3 dentro de su H2 (o H2 «Preguntas frecuentes sobre …»).
- [ ] `<title>` único, alineado con el H1, con «| ID Industrial» cuando quepa (~60 caracteres es
      aviso, no error).
- [ ] `meta description` única, redactada (no lista de keywords), ~160 caracteres.
- [ ] `<link rel="canonical">` absoluto, HTTPS, apuntando a sí misma, con `/` final, en el HTML
      inicial.
- [ ] `meta charset="utf-8"` y `viewport`. `<html lang="es-MX">`.
- [ ] Open Graph (`og:title`, `og:description`, `og:image`, `og:url`, `og:type`) y Twitter Card.
- [ ] Sin `meta keywords` (Google la ignora; la lista de keywords es guía interna).
- [ ] `sitemap.xml` con todas las URL canónicas (sin AMP, sin redirecciones, sin `noindex`).
- [ ] `robots.txt` que permita Googlebot y Bingbot, incluidos CSS y JS, y apunte al sitemap.
- [ ] Redirecciones 301: sin `/` → con `/`, `http` → `https`, `www` → sin `www` (o al revés,
      pero una sola versión), y **cada URL del sitio actual a su equivalente nueva**.
- [ ] Página 404 propia que regrese código 404 de verdad.
- [ ] Enlaces internos con banners (§3.4) y con texto descriptivo; todos a la URL canónica.
- [ ] Enlaces externos a fuentes (DOF, NFPA, marcas) con `target="_blank" rel="noopener"`.
- [ ] JSON-LD de §4 en cada página, validado en Rich Results Test y Schema Markup Validator.
- [ ] Migas de pan visibles en todas las páginas menos Inicio.
- [ ] Aplicadas las correcciones de Requisitos (§3.2): texto interno («documento de referencia»,
      «portafolio del PDF»), conflicto de «sistemas contra incendios», preguntas repetidas, H1 en
      mayúsculas, parques en tabla, Maps repetidos y erratas.

### 6.2 GEO (que las IA citen el sitio)

- [ ] Respuesta directa en la primera oración después de cada pregunta (los docs ya lo hacen bien).
- [ ] Datos concretos y verificables en lugar de frases vagas: años y alcance de cada proyecto
      (Samsung EA 2026, Daechang 2021-2026), la fórmula de almacenamiento de CCTV, Cat6A a 10 Gb
      hasta 100 m, 250 a 5,000 UMA de multa y la fecha del 1 de enero de 2027.
- [ ] **Citar fuentes con enlace:** decreto del DOF (ya viene en Reloj checador), NOM-002-STPS-2010
      en el DOF, NFPA 13, 20 y 25. Requisitos dice que es de lo que más funciona.
- [ ] Autoría y E-E-A-T: Quiénes somos con el responsable técnico (Henoch Raso Ríos, R19-004, CICQ),
      equipo, proceso y clientes; datos de contacto completos en el pie de todas las páginas.
- [ ] Fecha de última actualización visible en cada página de servicio (regla GEO-05 de Requisitos).
- [ ] Respaldar o suavizar las promesas: «estamos certificados», «garantizamos», «amplio
      portafolio», «infalible», «100 % comprobable» y «20+ años».
- [ ] Permiso para publicar nombres de clientes (Requisitos, punto 8) y nombres unificados.
- [ ] **No** activar la exclusión de funciones de IA en Search Console.
- [ ] `robots.txt`: no bloquear los bots de *búsqueda* de IA (`OAI-SearchBot`, `Claude-SearchBot`,
      `PerplexityBot`). Bloquear o no los de *entrenamiento* (`GPTBot`, `ClaudeBot`,
      `Google-Extended`) lo decide el cliente.
- [ ] Nada de `nosnippet` ni `max-snippet:0`: sacan la página de AI Overviews.
- [ ] No hace falta `llms.txt` ni versiones en Markdown (Google no los usa).

### 6.3 Rendimiento y Core Web Vitals

- [ ] Meta en celular: LCP ≤ 2.5 s, INP ≤ 200 ms, CLS ≤ 0.1. Revisar con PageSpeed Insights y,
      después del lanzamiento, en Search Console → Métricas web principales.
- [ ] Primera imagen del slider con `fetchpriority="high"` y **sin** `loading="lazy"`; las demás,
      con `loading="lazy"`.
- [ ] `srcset`/`sizes` con versiones de 640, 1024, 1440 y 1920 px; `width` y `height` en todas.
- [ ] Carrusel ligero (CSS o muy poco JS) o, mejor, solo el primer slide hasta que la página
      termine de cargar.
- [ ] Mapas de Google como **enlaces**, no como `<iframe>` (en CCTV son 16 parques más los clientes).
- [ ] Fuentes con `font-display: swap`, alojadas en el propio sitio y con `preload` de la principal.
- [ ] CSS crítico en línea o un solo CSS pequeño; JS diferido.
- [ ] GTM con el mínimo de etiquetas (cada una agrega JavaScript).
- [ ] Compresión gzip o brotli y caché de imágenes, CSS y JS en el servidor.

### 6.4 Search Console y Bing (la mitad de la meta, según el cliente)

- [ ] Propiedad de tipo **Dominio** (`idindustrial.com.mx`), verificada por **registro TXT en el
      DNS**. Necesita acceso al DNS.
- [ ] Todo a nombre de una **cuenta de Google de la empresa**; Luis y la agencia, como usuarios
      con permiso «Completo».
- [ ] Enviar `sitemap.xml` (Indexación → Sitemaps) y revisar que diga «Correcto».
- [ ] Inspección de URL → «Probar URL publicada» → «Solicitar indexación» para cada página nueva.
- [ ] Indexación → Páginas: confirmar las ~11 indexadas; revisar «Rastreada: actualmente sin
      indexar», «Página alternativa con etiqueta canónica» y 404 de URL viejas (para redirigirlas).
- [ ] Mejoras → Rutas de navegación sin errores (BreadcrumbList).
- [ ] Rendimiento → resultados de búsqueda y funciones de IA (AI Overviews y AI Mode).
- [ ] Seguridad y acciones manuales: «No se detectaron problemas».
- [ ] Vincular Search Console con GA4.
- [ ] Bing Webmaster Tools: «Importar desde Google Search Console» (trae propiedad y sitemap sin
      volver a verificar). Opcional: IndexNow para avisar cambios a Bing al instante.
- [ ] Rutina: cada semana el primer mes (Páginas); cada mes, comparar 28 días contra los 28
      anteriores, revisar funciones de IA, Mejoras y Core Web Vitals; correos de Search Console,
      el mismo día.

El paso a paso detallado está en Requisitos, sección «Guía de Google Search Console desde cero».

### 6.5 Tag Manager, GA4 y Google Ads

- [ ] Cuentas a nombre de la empresa: contenedor GTM web (`GTM-XXXXXXX`), propiedad GA4 con zona
      horaria de México y MXN (`G-XXXXXXX`), cuenta de Ads del cliente (`AW-XXXXXXXXX`).
- [ ] Fragmento `<script>` de GTM lo más arriba del `<head>`; `<noscript>` justo después de
      `<body>`. Una sola vez cada uno.
- [ ] **Ningún `gtag.js` cargado aparte** (se contaría doble).
- [ ] El ID del contenedor en una variable de configuración: uno de pruebas en el sitio de prueba y
      el real en producción.
- [ ] `dataLayer.push({ event: 'generate_lead', form_id: 'cotizacion', service: '…', page_path: … })`
      **solo cuando el servidor confirma** que el formulario se envió, y una sola vez.
- [ ] Eventos `click_phone`, `click_whatsapp` y `click_email`.
- [ ] Nunca mandar nombre, correo ni teléfono del prospecto a GA4.
- [ ] En GTM: etiqueta de Google (GA4) en todas las páginas, evento GA4 `generate_lead`, eventos
      de clics, Conversion Linker y conversión de Ads con `generate_lead`.
- [ ] En GA4: `generate_lead` como evento clave, retención de datos a 14 meses, filtro de tráfico
      interno, dimensión personalizada `service`, vinculación con Ads y con Search Console.
- [ ] En Ads: **una sola** fuente principal de conversión (la etiqueta de GTM o la importación de
      GA4, no las dos).
- [ ] Aviso de privacidad que mencione analítica y publicidad, enlazado en el pie y en el
      formulario. Consent Mode v2 solo si hay remarketing o tráfico de Europa (decisión del
      cliente o su abogado); dejar el código preparado.
- [ ] Probar con Vista previa de GTM (Tag Assistant) y con DebugView/Tiempo real de GA4 antes de
      publicar la versión del contenedor.

### 6.6 Accesibilidad básica

- [ ] `alt` en todas las imágenes; las decorativas, con `alt=""`.
- [ ] Contraste suficiente (4.5:1 en texto normal). El amarillo de la marca sobre blanco no lo
      cumple; sobre negro sí.
- [ ] Carrusel con botón de pausa, que se pueda manejar con teclado y que no avance si el usuario
      tiene activado «reducir movimiento».
- [ ] Foco visible en enlaces, botones y campos; se puede navegar todo con Tab.
- [ ] Formulario con `<label>` en cada campo, errores en texto (no solo en color) y mensaje de
      éxito que se anuncie.
- [ ] «Ver ubicación» con nombre único para lector de pantalla: `aria-label="Ver ubicación de
      Hansol en Google Maps"`.
- [ ] Botones y enlaces táctiles de al menos 44 × 44 px en celular.
- [ ] Enlace «Saltar al contenido» y estructura `<header>`, `<nav>`, `<main>` y `<footer>`.
- [ ] Probar en celular real (Android e iPhone) y con zoom al 200 %.

---

## 7. Plan de trabajo

### 7.1 Dónde y cómo se hace

**En el repo del sitio actual**, `https://github.com/danjohn007/IDIndutrialWeb` (el nombre lleva la
errata «Indutrial»). Clonado en `C:\Users\angel\Documents\GitHub\IDIndutrialWeb`.

| Rama | Último cambio | Qué es |
|---|---|---|
| `feature/integracion-iot` | 4-sep-2026, «cambios completos» | **La publicada** (es la única con «Acceso clientes» y la página de incendios del sitemap). 72 commits más que `main`; trae `crm/` e `IoT/`. **De aquí se parte.** |
| `CRM-IDindustial` | 7-ago-2026 | Ya está dentro de la anterior, salvo un commit de acentos en una línea de `index.php`. |
| `main` | 29-jul-2026 | Atrasada: sin CRM ni IoT. |

Los repos `ID-industrial_Clon` (vacío también en GitHub), `ID-Industrial-IoT_Clon_Web` (una copia
de la plataforma IoT) e `IDIndustrial` (un sistema de solicitudes de 2025) no son el sitio.

**Cómo está hecho:** PHP sin framework. Cada página es una carpeta con su `index.php`, que define
variables (`$title`, `$description`, `$canonicalUrl`, `$phone`, `$faqItems`…) e incluye
`includes/head.php`, `navbar.php` y `footer.php`. Estilos en `assets/css/styles.css` (más su
`.min`), scripts en `assets/js/main.js`. En el mismo repo viven:

- `crm/`: el CRM y el portal de clientes de Bitácora ID, con su base y sus rutas en `.htaccess`;
- `IoT/`: la plataforma IoT;
- `paquetes_cpanel/`: paquetes de subida, fuera de git.

**Se hace con esa misma estructura, no con Astro** (cambia lo que se proponía antes). Razones:

- el CRM y el IoT se suben junto con el sitio, en el mismo `public_html`;
- el formulario de cotización ya llega al CRM;
- los metatags y el JSON-LD ya salen en el HTML inicial, porque PHP los imprime en el servidor;
- no hay que aprender ni instalar nada nuevo.

**Lo que hay que cambiar en la base:**

1. `includes/head.php` hoy imprime el mismo `LocalBusiness` en **todas** las páginas. Esa es justo
   la corrección de Requisitos: `Organization` y `WebSite` solo en Inicio, y en cada página su
   propio `@graph` (§4). Se cambia para que cada página pase su `$jsonLd` y `head.php` solo lo
   imprima. El logo ya existe: `assets/img/logo-idindustrial.webp`.
2. El menú de `includes/navbar.php` pasa a las 9 secciones de §3.1, conservando «Acceso clientes».
3. Los datos de contacto (teléfonos, WhatsApp, correo y dirección) se repiten en cada página: se
   juntan en un solo archivo (por ejemplo, `includes/datos.php`) para cambiarlos en un lugar.
4. Un componente PHP para el banner de enlace interno (§3.4) y otro para las migas.
5. `sitemap.xml`, `robots.txt` y las 301 de §3.5 en el `.htaccess`, junto a las reglas que ya
   tiene. Sin tocar las de `crm/` ni las de `IoT/`.
6. GTM en `head.php` (y su `<noscript>` en `navbar.php`, justo después de `<body>`), y el evento
   `generate_lead` cuando el CRM confirma la cotización.

**Probar en local:** el README dice `php -S 127.0.0.1:8099 router.php`, pero el 8099 es de ID Gym y
Windows reserva del 8086 al 8185 después de reiniciar. Usar otro, por ejemplo
`php -S 127.0.0.1:8297 router.php`.

**Ya se sabe del servidor** (revisado el 14-dic-2026 desde fuera): HTTPS activo, sin GA ni GTM, y
`robots.txt` bloquea `/crm/`. Según `DEPLOY_PUBLIC_HTML.md`, el repo se sube completo a
`public_html` y `crm/config.php` solo existe en el servidor.

**Lo que falta saber** (§0.2, punto 1: lo tiene el cliente, no Luis):

- ¿Quién tiene el acceso al hosting (cPanel, FTP o SSH)? ¿Qué versión de PHP tiene?
- ¿Quién administra el **DNS**? Hace falta para verificar Search Console.
- ¿El correo vive en el mismo servidor? Al cambiar el sitio **no se deben tocar los registros MX**.
- ¿Search Console o Ads ya existen? ¿Quién es el dueño de esas cuentas?
- ¿Se puede crear un subdominio de pruebas (por ejemplo, `nueva.idindustrial.com.mx`)?

### 7.2 Pasos, en orden

| # | Paso | Depende de |
|---|---|---|
| 1 | Mandar al cliente las dudas que siguen abiertas (§8) y pedir los accesos (§0.2). | Luis |
| 2 | Inventario del sitio actual. **Hecho en parte** (§3.5): las URL del sitemap y la tabla de 301. Falta confirmar con Search Console qué páginas tienen visitas, y decidir Aire acondicionado. | Search Console: **cliente** |
| 3 | Cerrar el mapa del sitio. **Hecho** (§0 y §3.1), salvo el texto de Bitácora ID (se arma y se manda a aprobar) y si Data Center va en el menú. | — |
| 4 | Pasar el contenido de los PDF a archivos de texto (Markdown) por página, con las correcciones de Requisitos aplicadas y marcadas para que el cliente las apruebe. | Luis |
| 5 | Renombrar las 25 imágenes, generar sus tamaños y escribir los `alt` (§5). Pedir a Rodrigo las faltantes y las versiones sin texto. | **Rodrigo** |
| 6 | En una rama nueva desde `feature/integracion-iot`: los cambios de la base de §7.1 (JSON-LD por página, menú, datos de contacto en un archivo, banner y migas) y la primera página completa como modelo (propongo CCTV, la más larga). | Luis |
| 7 | Resto de páginas, Inicio con la sección de clientes, 404 y aviso de privacidad. | Texto del aviso: **cliente** |
| 8 | Formulario con los campos del PDF (sigue llegando al CRM), `dataLayer` y contenedor GTM de pruebas. | Accesos de GTM, GA4 y Ads: **cliente** |
| 9 | `sitemap.xml`, `robots.txt` y `.htaccess` con las 301 y la regla de `/` final. | Paso 2 |
| 10 | Revisión: Rich Results Test, Schema Validator, PageSpeed en celular, encabezados, enlaces rotos, accesibilidad y prueba del formulario. | Luis |
| 11 | Sitio de prueba en subdominio con `noindex` **y** contraseña, para que el cliente lo revise. | Subdominio: hosting |
| 12 | Lanzamiento: subir, quitar el `noindex` del sitio de prueba (error clásico), probar las 301, publicar la versión de GTM y verificar GA4 en Tiempo real. | Aprobación del **cliente** |
| 13 | Search Console (DNS, sitemap, inspección de cada URL), Bing (importar) y vinculaciones. | Acceso al DNS y cuentas: **cliente** |
| 14 | Seguimiento: semanal el primer mes, luego mensual (§6.4). Reporte corto al cliente. | Luis |

AMP queda **fuera del plan** (decidido, §0).

**Por dónde empezar** (lo que no espera a nadie): pasos 4, 5 y 6. Primero el paso 4 con CCTV,
Control de accesos y Contacto; luego la base en el repo con CCTV como página modelo. Los accesos
(paso 8 en adelante) se piden en paralelo.

---

## 8. Dudas para el cliente

Estado al 14-dic-2026. Las cerradas se quedan para que se vea qué se decidió.

### 8.1 Cerradas

1. **AMP:** no se hace.
2. **ID human:** su página es «Control de acceso y reloj checador», submenú de Control de accesos,
   y su botón lleva a `https://idhuman.online/sistema`. Hoy da 404 porque lo están pasando de un
   servidor temporal a ese; se revisa antes de publicar.
3. **Contacto:** se separa de Data Center (`/contacto/`).
4. **Quiénes somos:** es la página de DRO.
5. **«Acceso clientes»:** ya existe, lleva a `/crm/portal` (Bitácora ID) y se conserva.
6. **Datos de contacto:** dirección Av. Paseo de la Constitución 100, int. 3, Villas del Parque,
   76140 Santiago de Querétaro, Qro. Teléfonos: van los dos, 442 598 6318 (también WhatsApp) y
   442 219 8567.
7. **URL de Cableado:** se queda con `/industriales/`, porque ya existe.
8. **Analítica:** el sitio actual no tiene GA ni GTM.
9. **Aviso de privacidad:** ya existe y se pasa tal cual.
10. **Formulario:** sigue llegando al CRM, como hoy.
11. **Dónde se hace:** en el repo `IDIndutrialWeb`, desde `feature/integracion-iot`, con su
    estructura PHP (§7.1).

### 8.2 Abiertas (para mandar al cliente)

1. **Correo.** El PDF dice `ventas@idindustrial.com.mx`; el sitio de hoy usa `tecnologia@` en
   inicio y en el pie, y `contacto@` en las páginas de servicio y en los datos para Google. ¿Cuál
   va en cada lugar?
2. **Bitácora ID.** Nadie ha escrito su texto. Lo armamos con la sección que ya tiene la página de
   inicio actual (§3.2) y se lo mandamos para su visto bueno. ¿Hay app en App Store o Google Play?
3. **Aire acondicionado.** El sitio actual tiene
   `/instalacion-aire-acondicionado-industrial-queretaro/`, que no está en el menú nuevo. ¿Siguen
   vendiendo ese servicio (se conserva la página) o la mandamos a Data Center?
4. **Clientes.** ¿Lo confirman por escrito para publicar nombres y logos? Nombres correctos:
   - «Deadong HEMEX»;
   - «Global Daechang» o «Daechang»;
   - «Sit Mobel» o «Sitmobel»;
   - «Pollux» o «Pollux by Accenture».

   Faltan las ubicaciones de Woshing, WIESAUPLAST, Deadong HEMEX, DR-ENC, Michelin, PSSL y Samsung
   EA. En el documento de CCTV hay enlaces de Maps que no cuadran:
   - Pollux y Sitmobel tienen el mismo;
   - AB Mexco tiene dos distintos;
   - Aeropark Colón tiene el mismo que Kaizen.
5. **Afirmaciones.** ¿Hay respaldo para estas frases?
   - «estamos certificados» (Fire-Lite, HikFire, Hochiki);
   - «20+ años»;
   - «proveedores oficiales» de Panduit y LinkedPRO;
   - la experiencia en hospitales.

   Mientras no lo haya, se publican suavizadas.
6. **Normas del Word de inicio.** ¿Para qué es la lista de 5 NOM del final? ¿«ISO 45000» es ISO
   45001?
7. **Imágenes.** ¿Rodrigo puede mandar las versiones sin texto y las faltantes (§5)? ¿Puede quitar
   los logos de Bosch y Honeywell de los slides de CCTV?
8. **Bots de IA.** ¿Bloqueamos los bots de *entrenamiento* (GPTBot, ClaudeBot, Google-Extended)?
   Los de búsqueda se dejan abiertos para GEO.
9. **Ads.** ¿Harán remarketing?
10. **Accesos.** Hosting, DNS, Search Console, GA4, GTM y Google Ads, todo a nombre de una cuenta
    de la empresa. También: si se puede abrir un subdominio de pruebas y quién administra el
    correo.
11. **Redes.** La dirección de la página de Facebook (el sitio actual usa un enlace de
    «compartir»), LinkedIn y el perfil de Google Business.

---

## 9. Tarea aparte: Google Analytics en `domunhotel.com`

> Hecho el 29-dic-2026, con GA4 directo (sin Tag Manager). Visto en Tiempo real: visitas, clic en
> Reservar y clic en WhatsApp. El código no vive en este repo.

Pasos generales. Los accesos de cPanel no se escriben en el repo ni en este documento.

1. **Antes de tocar nada:** respaldo del sitio desde cPanel (Respaldo o Administrador de archivos →
   comprimir la carpeta). Ver con qué está hecho (si hay `wp-config.php` es WordPress) y si ya trae
   algún `gtag.js` o `GTM-` en el código (buscar en el código fuente del navegador). Si ya hay uno,
   **no** agregar otro.
2. **Cuentas** (con la cuenta de Google del hotel, no una personal): crear la propiedad GA4 (zona
   horaria de México, moneda MXN) y su flujo de datos web para `https://domunhotel.com`. Anotar el
   `G-XXXXXXX`. Crear un contenedor GTM web y anotar el `GTM-XXXXXXX`.
3. **Instalar GTM:**
   - **WordPress:** con un plugin de GTM o con el *hook* `wp_head`/`wp_body_open` del tema hijo.
     No editar el tema padre: se pierde al actualizar.
   - **HTML estático:** en el Administrador de archivos, pegar el `<script>` de GTM al inicio del
     `<head>` y el `<noscript>` justo después de `<body>` **en todas las páginas** (o en la
     plantilla o el *include* del encabezado, si existe).
4. **En GTM:** etiqueta «Etiqueta de Google» con el `G-XXXXXXX`, activador «Inicialización – Todas
   las páginas». Para un hotel conviene medir también: clic en «Reservar» o en el motor de reservas,
   clic en WhatsApp, clic en teléfono (`tel:`) y envío del formulario de contacto.
5. **Motor de reservas externo:** si la reserva se hace en otro dominio, configurar la medición
   entre dominios en GA4 (Administrar → Flujos de datos → Configurar etiqueta → Configurar tus
   dominios) o, si el motor lo permite, poner ahí el mismo GTM.
6. **Probar:** Vista previa en GTM (Tag Assistant) y Tiempo real en GA4. Si hay un plugin de caché o
   Cloudflare, purgar la caché antes de probar.
7. **Publicar** la versión del contenedor con un nombre claro («v1 – GA4 y clics de reserva»).
8. **Configurar GA4:** marcar como eventos clave los clics de reserva y de WhatsApp; retención de
   datos a 14 meses; excluir el tráfico interno del hotel; vincular con Search Console (y con Google
   Ads, si tienen).
9. Revisar que el aviso de privacidad del hotel mencione la analítica.
10. A las 24 o 48 horas, confirmar que llegan datos y mandarle al cliente una captura del reporte en
    Tiempo real.

# Plan de la web nueva: cómo se trabaja y en qué orden

Definido el 14-dic-2026. Qué piden, decisiones y dudas: [00-QUE-PIDEN.md](00-QUE-PIDEN.md). Este
archivo es para retomar el trabajo en una sesión nueva sin volver a investigar.

## 1. Reglas

- **Rama `web-nueva`**, creada desde `feature/integracion-iot` (la publicada, commit `5301022`).
  No tiene rama remota: al subirla, `git push -u origin web-nueva`. **Nunca** se hace push a
  `feature/integracion-iot` ni a `main` sin que Luis lo pida.
- **No se tocan** `crm/`, `IoT/`, `paquetes_cpanel/` ni las reglas de `crm/` e `IoT/` del
  `.htaccess`. El sitio nuevo cambia solo las páginas públicas, `includes/`, `assets/`,
  `sitemap.xml`, `robots.txt` y la parte pública del `.htaccess`.
- `docs/` no se publica: lo bloquea `docs/.htaccess`.
- Los textos son los de los PDF, **sin reescribirlos**. Solo se aplican las correcciones de
  Requisitos, y cada una se marca para que el cliente la apruebe.
- Un H1 por página; H2 y H3 por jerarquía, no por tamaño.
- Todas las URL terminan en `/`.
- El JSON-LD va en el HTML que imprime PHP, nunca inyectado con JavaScript.
- Español de México.
- Probar en local con `php -S 127.0.0.1:8297 router.php` desde la raíz. El 8099 del README es de ID
  Gym, y Windows reserva del 8086 al 8185.

## 2. Orden de trabajo

Cada paso cabe en una sesión y termina con un commit en `web-nueva`.

### Paso 1. Base compartida (sin cambiar todavía el contenido de las páginas)

1. **`includes/datos.php`, nuevo.** Teléfonos 442 598 6318 y 442 219 8567, WhatsApp `524425986318`,
   dirección Av. Paseo de la Constitución 100, int. 3, Villas del Parque, 76140 Santiago de
   Querétaro, Qro., horario, redes y correo. El correo queda pendiente de la duda 1 de §8.2: mientras,
   el que ya usa cada página. Las páginas y `footer.php` leen de aquí.
2. **`includes/head.php`.**
   - Quitar el `LocalBusiness` fijo.
   - Imprimir `$jsonLd`, un arreglo PHP que define cada página, con `json_encode`.
   - `Organization` y `WebSite` solo los arma Inicio (ejemplo en 00-QUE-PIDEN §4.2).
   - Quitar `meta keywords`: Google la ignora.
   - Dejar listo el lugar del GTM, apagado hasta tener el `GTM-XXXX`.
3. **`includes/navbar.php`.** El menú de 00-QUE-PIDEN §3.1, con Reloj checador como submenú de Control
   de accesos y el botón «Acceso clientes» a `crm/portal` sin cambios.
4. **`includes/banner.php` y `includes/migas.php`, nuevos.**
   - Banner de enlace interno: imagen, texto y enlace descriptivo (§3.4).
   - Migas visibles, más su `BreadcrumbList` en `$jsonLd`.
5. **Revisar** que Inicio y las 5 páginas actuales sigan abriendo igual en local y que `/crm/portal`
   no cambie.

**Hecho el 15-dic-2026.** Lo que hay que saber para seguir:

- **Menú.** Las 9 secciones con los nombres del cliente no caben en la barra de 1240 px. Quedó
  así: barra desde 1440 px de ancho (más ancha, 1400 px, y con letra un poco menor); abajo de
  1440, el menú de celular, que antes empezaba en 1120. En laptops de 1366 se ve el menú de
  celular. Si Luis lo quiere en barra ahí, la salida es acortar los nombres («Alarmas»,
  «Contraincendios», «Cableado»): es cambiar el texto del cliente, así que lo decide él.
- Cada sección del menú tiene su URL nueva y una `mientras` (la página de hoy o un ancla de Inicio)
  que se usa sola mientras la página nueva no exista. En el paso 5 se quitan las `mientras`.
- En el menú de celular, Reloj checador se ve siempre debajo de Control de accesos; en la barra,
  con la flecha.
- El pie ya lleva los dos teléfonos y la dirección. Su lista «Especializaciones» sigue con las URL
  de hoy: se cambia en el paso 3, conforme existan las páginas.
- Las páginas de hoy conservan su propio JSON-LD dentro del cuerpo (con un `Organization` de
  `@id` distinto y redes sin confirmar) hasta que se reemplacen. Su `$keywords` ya no se imprime.
- Componentes: `idindustrial_migas($migas, $basePath)` y `idindustrial_banner([...], $basePath)`;
  cómo se usan, en el comentario de arriba de cada archivo.

### Paso 2. Página modelo: CCTV

- Carpeta `instalacion-camaras-seguridad-queretaro/index.php`, con el texto del PDF de CCTV y sus
  correcciones (00-QUE-PIDEN §3.2).
- Lleva sus imágenes renombradas (§5), su JSON-LD (`WebPage`, `Service` y `BreadcrumbList`) y sus
  banners.
- La vieja `instalacion-camaras-seguridad-industrial-queretaro/` se borra y su 301 va en el
  `.htaccess`.
- Se revisa con el Rich Results Test (pegando el HTML) y con PageSpeed en local.
- **Esta página es el molde de las demás.** Antes de seguir, Luis la revisa.

**Hecha el 15-dic-2026; falta que Luis la revise.** Lo que hay que saber para el paso 3:

- Los cambios al texto del PDF, para que el cliente los apruebe, están en
  `docs/web-nueva/correcciones/cctv.md`. Cada página nueva lleva su archivo ahí.
- Imágenes: las 25 del cliente ya están en `assets/img/` con los nombres de §5, más sus versiones
  de 640, 1024 y 1440 px (las hizo Chrome; no hay GD con WebP ni ImageMagick). Los slides miden
  1920×800 y los banners 1920×500.
- Estructura de la página (el molde): portada con carrusel (`.portada`, usa el `[data-carousel]`
  de `main.js`), intro oscura con migas, H1, texto, botones y fecha (`.servicio-intro`), y el
  cuerpo claro con el índice a un lado (`.servicio-cuerpo`). El índice lo arma
  `idindustrial_indice()` con los H2 que tienen `id`; los H2 sin `id` (tarjetas) no entran.
- `includes/paginas.php` es el registro de secciones: URL nueva, `mientras` y nombre. Lo usan el
  menú, los banners e `idindustrial_enlace_cotizar()`. Al terminar una página, se le quita su
  `mientras`.
- `html` y `body` pasan a `overflow-x: clip` (donde el navegador lo soporta): con `hidden`, el
  índice no se quedaba fijo al bajar.
- La tabla de parques se lee como fichas en celular. Los botones flotantes de redes tapan parte del
  texto en celular; ya pasaba en las páginas de hoy.
- Falta: Rich Results Test (pegar el HTML) y PageSpeed. No hay Lighthouse en local sin instalar
  paquetes de npm; se corren en el servidor de pruebas o a mano.

### Paso 3. Resto de páginas

En este orden: Control de accesos → Reloj checador (ID human) → Alarmas → Sistemas contraincendios
→ Cableado (misma URL de hoy) → Quiénes somos/DRO → Data Center → Contacto → Bitácora ID → Inicio
(con la sección de clientes que ya existe) → 404. Las 301 de §3.5 se agregan conforme se reemplaza
cada página.

**Avance:**

- **Control de accesos, hecha el 15-dic-2026.** `control-de-acceso-empresarial-queretaro/`; la de
  hoy (`control-de-acceso-de-personal-queretaro/`) se borró y redirige. Cambios al texto:
  `docs/web-nueva/correcciones/control-de-accesos.md`. Las preguntas repetidas del final del PDF se
  fusionaron en la sección de su tema, como pregunta en negritas (Requisitos). Piezas nuevas del
  molde: `$cta('texto')` para las líneas «CTA:» del PDF, `.servicio-fichas` (antes
  `.servicio-clientes`; sirve para marcas y clientes), `.servicio-opciones` (lista de definiciones
  en tarjetas), `.servicio-lista-columnas` y `.servicio-intro__lista`.
- Reloj checador perdió su `mientras` (apuntaba a la página que ya redirige): no sale en el menú ni
  en banners hasta que exista. El menú ahora oculta las subpáginas sin ruta.
- **Reloj checador (ID human), hecha el 15-dic-2026.** `control-acceso-reloj-checador/`, con migas
  de 3 niveles (Inicio › Control de accesos › Reloj checador). Cambios al texto:
  `docs/web-nueva/correcciones/reloj-checador.md`. Sin portada mientras no lleguen sus slides
  (`.servicio-intro--sin-portada`). Piezas nuevas: antetítulo (`.eyebrow` dentro del artículo),
  `.servicio-etapas` y `.servicio-destacado`. `https://idhuman.online/sistema/` ya abre.
- **Alarmas incendio, hecha el 15-dic-2026.** `sistema-alarma-deteccion-incendios-queretaro/`.
  Cambios al texto: `docs/web-nueva/correcciones/alarmas-incendio.md`. En H2, H3 y botones dice
  «detección y alarma contra incendios» (§3.3). La página de hoy
  (`deteccion-y-mitigacion-de-incendios-industriales-queretaro/`) sigue: §3.5 la manda a Sistemas
  contraincendios, que es la que sigue. Piezas nuevas: `$ctaEnlace` (la línea «CTA:» como enlace
  de texto, `.servicio-cta-enlace`), `.servicio-intro__lema`, `.servicio-tipos`; `.tabla-parques`
  pasó a `.servicio-tabla` (también en CCTV) y `idindustrial_banner()` acepta `'ancla'`, que solo
  se usa si el banner lleva a la página nueva.
- **Sistemas contraincendios, hecha el 15-dic-2026.** `sistemas-contra-incendios-queretaro/`, la
  página general de incendios. Cambios al texto:
  `docs/web-nueva/correcciones/sistemas-contraincendios.md`. La de hoy
  (`deteccion-y-mitigacion-de-incendios-industriales-queretaro/`) se borró y redirige aquí; el pie,
  la tarjeta de Inicio y el sitemap ya apuntan a la nueva, y Alarmas y Sistemas contraincendios
  perdieron su `mientras`. Las normas enlazan a nfpa.org y al DOF (NOM-002, numeral 5.7, revisado).
  `$cta` y `$ctaEnlace` aceptan otro destino. Con 16 H2, el índice lateral usa su propio scroll.
- **Cableado, hecha el 15-dic-2026.** `industriales/cableado-estructurado-queretaro/`, la misma URL
  de hoy, reemplazada completa. Cambios al texto: `docs/web-nueva/correcciones/cableado.md`. Sin
  portada mientras no lleguen sus slides. Las fichas de clientes aceptan varios enlaces
  (`.servicio-fichas__enlaces`).
- **Quiénes somos/DRO, hecha el 15-dic-2026.** `dro-director-responsable-obra-queretaro/`; el menú
  ya lleva ahí. Cambios al texto: `docs/web-nueva/correcciones/quienes-somos-dro.md`. Sin portada.
  Sale «20+ años»; se queda «6 especialidades», que ya usa el sitio. `Person` para el DRO con lo que
  se ve. Pieza nueva: `.servicio-datos` (ficha de dato y valor).
- **Data Center, hecha el 15-dic-2026.** `design-build-data-center-queretaro/`, sin menú; ya está
  en el pie y salen los banners hacia ella de Cableado, Sistemas contraincendios y CCTV. Cambios al
  texto: `docs/web-nueva/correcciones/data-center.md`. Sin portada. El bloque de contacto del PDF
  queda para Contacto; aquí, un enlace. Los botones abren el formulario con «Otro» hasta que
  Contacto traiga la opción «Centro de Datos». Pieza nueva: H4 (preguntas dentro de un H3 y
  grupos de checklist en tarjetas `.servicio-tipos`).
- **Contacto, hecha el 15-dic-2026.** `contacto/`; el menú ya lleva ahí. Cambios al texto:
  `docs/web-nueva/correcciones/contacto.md`. Adelanta el paso 4: el formulario tiene los campos del
  PDF, lo procesa `includes/cotizacion.php` (manda al CRM como el de Inicio) y avisa
  `generate_lead` al `dataLayer`. Las plantillas de correo de Inicio se movieron ahí sin cambios
  (salida idéntica, comprobado). Los botones «Cotizar» de todas las páginas llevan a
  `/contacto/?servicio=…#solicitud`; las claves están en `idindustrial_cotizacion_servicios()`.
  Data Center ya abre con «Centro de Datos». `includes/datos.php` gana `mapa`. Al rehacer Inicio,
  su modal y su manejo del POST pueden irse: sus botones llevarían aquí. Ojo al probar en local: el
  envío se guarda en `crm/data/idindustrial_crm.sqlite` (ignorada por git); los correos no salen
  porque el SMTP está apagado.
- **Bitácora ID, hecha el 15-dic-2026** (la del 29-dic-2026 la sustituye, ver el final de esta
  sección). `bitacora-id/`; el menú y los banners de Alarmas y Sistemas
  contraincendios ya llevan ahí. No hay documento: se armó solo con textos que ya existen (Inicio de
  hoy, PDF de Detección y Mitigación, Word de inicio) y todo va a aprobación; el origen de cada
  sección está en `docs/web-nueva/correcciones/bitacora-id.md`. Sin portada. La sección de Bitácora
  de Inicio sigue hasta que se rehaga Inicio. Pieza nueva: `.servicio-etapas--rejilla`.
- **Inicio, hecha el 15-dic-2026.** `index.php`, con el Word de inicio y los H1 y H2 que propone
  00-QUE-PIDEN §3.2; de la página de hoy solo queda la sección de clientes (13 tarjetas, ancla
  `#clientes`). Cambios al texto: `docs/web-nueva/correcciones/inicio.md`. La portada usa un slide
  de CCTV, Control de accesos, Alarmas y Sistemas contraincendios hasta que haya imágenes de
  Inicio. Se quitaron el modal de cotización, su manejo del POST y la franja de clientes del CRM;
  `/?servicio=…` redirige (302) a `/contacto/?servicio=…#solicitud`, para la página de aire
  acondicionado y los enlaces viejos. La lista de 5 NOM del final del Word no se publicó (duda
  abierta). El código del modal en `main.js` ya no corre (no hay modal) y puede quitarse en el
  paso 5, junto con el `index.html` viejo.
- **404, hecha el 16-dic-2026.** `404.php` en la raíz, con código 404, `noindex` y sin canonical
  (`$indexable = false` en `head.php`); rutas desde la raíz porque sale a cualquier profundidad.
  Apache la sirve con `ErrorDocument 404 /404.php`; en local, `router.php` en lugar de su texto
  plano. Texto nuevo, para aprobar: `docs/web-nueva/correcciones/404.md`. **Con esto termina el
  paso 3.**

### Paso 4. Formulario y analítica

- El formulario de cotización sigue mandando al CRM (`crm_public_url('', [], 'cotizacion')`), con
  los campos del PDF de Contacto.
- Al confirmar el envío se dispara `generate_lead` en el `dataLayer`.
- GTM se prende cuando el cliente dé las cuentas.
- Avance (22-dic-2026): hecho. Contenedor `GTM-TPCSHB7Z` en `includes/datos.php`; dentro de GTM
  (versión 2, «GA4 y conversiones») la etiqueta de Google de la propiedad GA4 `G-T3Z9T30JQR`,
  `generate_lead` con el parámetro `servicio` y `click_phone`, `click_whatsapp` y `click_email`.
  En GA4: `generate_lead` como evento clave, retención de 14 meses, dimensión `Servicio` y vínculo
  con Search Console. Probado en vivo. Search Console: dominio verificado por TXT, sitemap enviado
  e indexación pedida para las 14 páginas (Términos, un día después por la cuota). Bing queda en
  espera de que el cliente lo pida. Las URL `.php` viejas responden 409 a Google por la protección
  de HostGator (no se arregla con código): se pidió a los dueños del hosting que lo vean con soporte.

### Paso 5. Cierre

- `sitemap.xml` con todas las URL nuevas.
- `robots.txt`, conservando `Disallow: /crm/`.
- Revisión de 00-QUE-PIDEN §6: encabezados, enlaces rotos, `alt`, celular y accesibilidad.
- Paquete para cPanel, como los de `paquetes_cpanel/`.
- Sitio de prueba con `noindex`.

**Avance (16-dic-2026):**

- **Revisión de 00-QUE-PIDEN §6 en local**, página por página del sitemap: un H1, sin saltos de
  encabezado, title y description únicos, canonical y `og:url` a sí misma, Open Graph, JSON-LD
  que parsea (Organization y WebSite solo en Inicio), migas y BreadcrumbList, fecha visible,
  enlaces internos a 200 sin redirección y con `/` final, anclas, `alt` y tamaños en imágenes,
  primera imagen con `fetchpriority`, externos con `noopener`, sin `iframe`. Todo pasa salvo:
  title de CCTV (66 caracteres, el del PDF; es aviso) y la página de aire acondicionado (title
  de 75 y sin fecha; su texto espera al cliente).
- **Aire acondicionado, Aviso y Términos** (páginas viejas): ganan migas visibles y su
  BreadcrumbList. En aire acondicionado, además, sus botones van directo a Contacto y su JSON-LD
  ya no repite Organization (cita `#org` de Inicio); el texto no se tocó.
- **Limpieza:** se borró el `index.html` viejo (copia estática del Inicio de antes, con su
  formulario); de `main.js` y su `.min` salen el modal de cotización, el campo de archivos y los
  contadores (nadie los usa ya; probado: carrusel, reveal, menú y teléfono de Contacto).
  `paginas.php` ya no tiene `mientras` y el botón de cotizar siempre va a Contacto (antes, sin
  Contacto, habría hecho un ciclo con la redirección de Inicio).
- **Accesibilidad:** en celular, el logo y los botones del dock social pasan a 44 px. Las migas
  (28 px de alto) y los enlaces del índice (31 px, a todo lo ancho) se dejan: pasan el mínimo de
  WCAG 2.2 (24 px). El carrusel no avanza solo, así que no necesita pausa; se maneja con flechas
  y teclado.
- **Sin cambio:** `robots.txt` ya permite todo menos `/crm/` y apunta al sitemap; los bots de
  búsqueda de IA no se bloquean y los de entrenamiento los decide el cliente. El sitemap tiene
  las 14 URL canónicas.
- **Falta:** paquete para cPanel (¿en `paquetes_cpanel/`, que no se toca?), sitio de prueba
  (necesita el hosting), Rich Results Test y PageSpeed (en línea), contraste y prueba en
  celular real, y las 301 y la 404 de Apache, que solo se prueban en el servidor.

**Avance (22-dic-2026): el estilo del sitio anterior.** El cliente pidió que lo visual sea igual
a lo publicado (puede cambiar el contenido, no cómo se presenta). Referencia: el respaldo del
servidor (`respaldo_antes_SEO_GEO.zip`: inicio, cableado y aire acondicionado del 19-oct-2026) y
la rama publicada. El texto de las páginas no cambia: solo envoltorios y CSS.

- **Portada:** el carrusel (o una foto del sitio anterior en las páginas sin slides) a todo lo
  ancho, con el velo oscuro y encima migas, H1, primer párrafo, botones y fecha. El resto de la
  intro pasa a una franja clara de presentación a dos columnas.
- **Cuerpo:** sin índice lateral (se borró `includes/indice.php`). Cada sección es una franja de
  lado a lado, oscura y clara alternadas, con el H2 a la izquierda (fijo al bajar) y el cuerpo a
  la derecha; listas en renglones con flecha; banners como tarjetas de servicio oscuras; tipos,
  etapas y fichas en tarjetas; la cotización en la franja amarilla del cierre. Todo en el bloque
  «Web nueva con el estilo del sitio anterior» al final de `styles.css` y su `.min`.
- **Inicio:** las cinco imágenes del carrusel publicado, la etiqueta y el panel «Soluciones llave
  en mano», la franja de indicadores (sin «20+ años» ni «6 especialidades»: QRO, MPC, 4.0 y DRO,
  que dice el Word) y las tarjetas de clientes arriba, como estaban.
- **Aire acondicionado:** vuelve la versión publicada el 19-oct (respaldo), con los mismos ajustes
  técnicos de antes (migas, cotizar a Contacto, JSON-LD con `#org`, sin BreadcrumbList propio).
- **`.htaccess`:** base, el del servidor (reglas de ZKTeco y Hikvision de `ID-Industrial/`,
  destinos absolutos, reglas de `iot/` como están allá y el bloque de cPanel con PHP 7.4) más lo de
  la web nueva: 404, las 301 con destino absoluto y el bloqueo de respaldos.
- **PHP 7.4:** el servidor corre 7.4 (bloque de cPanel). Revisado con el tokenizador: ninguna
  página pública usa sintaxis ni funciones de PHP 8 (`router.php` sí, pero solo es para local).

**Avance (28-dic-2026): imágenes faltantes, Contacto y correo.**

- **12 slides** (`Slides II Web ID industrial.docx`): portada con carrusel en Contacto/Data Center,
  Quiénes somos, Reloj checador y Cableado, con `includes/portada.php` (título en HTML sobre cada
  imagen). El cliente no dijo qué foto va con qué título: se acomodaron por lo que se ve.
- **Banners:** ya ninguno va sin imagen; se usan recortes de esas mismas fotos.
- **Contacto y Data Center** son una sola página, como en el PDF; `/contacto/` redirige (301).
- **Correo:** ventas@ en todo el sitio.
- Los controles del carrusel ya no quedan debajo de los botones flotantes, en todas las portadas.
- **Falta:** a dónde enlaza cada slide de portada («linkbuilding»; lo dirá el cliente), portada de
  Bitácora ID, el paquete para cPanel (incluye borrar `contacto/` del servidor), la 301 en vivo, y
  en Search Console volver a enviar el sitemap y pedir la indexación de Términos.

**Avance (28-dic-2026, segunda parte): banners entre páginas, teléfonos por página e imágenes nuevas.**

- Inicio se queda igual. En las otras nueve páginas ya no hay carrusel: la primera imagen es la
  portada y las demás van repartidas en el texto (`includes/portada.php`).
- **Banners entre páginas** (`includes/enlaces.php`): tres por página, repartidos, y cada uno lleva a
  otro servicio. **Para acomodar el orden que mande el cliente solo se edita
  `idindustrial_enlaces_orden()`**; caben hasta cuatro por página.

  | Página | Lleva a | Estado |
  |---|---|---|
  | Alarmas | Mitigación, CCTV, Control de accesos | Del cliente |
  | Mitigación | Bitácora ID, CCTV, Alarmas | Del cliente |
  | CCTV | Cableado, Control de accesos, Bitácora ID | Del cliente |
  | Control de accesos | Reloj checador, CCTV, Cableado | Del cliente |
  | Bitácora ID | Mitigación, Alarmas, CCTV | Del cliente |
  | Quiénes somos | Alarmas, Cableado, Mitigación | Del cliente |
  | Reloj checador | CCTV, Cableado, Quiénes somos (DRO) | Del cliente |
  | Cableado | Data Center, CCTV, Control de accesos | Confirmado el 29-dic-2026 |
  | Contacto / Data Center | Quiénes somos, Reloj checador, Bitácora ID | Confirmado el 29-dic-2026 |

- **Teléfonos por página** (`idindustrial_contacto()` en `includes/datos.php`): cambian el menú, el
  pie, los botones flotantes y los de WhatsApp. Los nombres son de uso interno y no se publican.

  | Página | Atiende | Número |
  |---|---|---|
  | Reloj checador | Andrés | 442 219 8567 |
  | Alarmas, Mitigación, CCTV, Bitácora ID, Contacto | Dan y Andrés | 442 598 6318 y 442 219 8567 |
  | Cableado, Control de accesos | Elías | 442 123 2732 |
  | Quiénes somos | DRO | 442 449 9749 |
  | Inicio y avisos legales | Generales | Los dos de siempre |

- **14 banners nuevos** (`assets/img/banner-*`) y la portada de Bitácora ID, hechos con fotos que ya
  estaban en el repo, en grises, con el logo, el nombre del servicio y trazos en amarillo. Para
  cambiarles un texto: `docs/web-nueva/imagenes/`, pasos 1 a 3.

**Publicado el 28-dic-2026** (paquete `PAQUETE_WEB_NUEVA_2026-12-28`, commit `f5c99ce`). Revisado en
vivo: 13 páginas, enlaces, imágenes, teléfonos, GTM y la 301 de `/contacto/`. Falta: solicitud de
prueba del formulario, y en Search Console volver a enviar el sitemap y pedir la indexación de
`/design-build-data-center-queretaro/` y `/terminos-y-condiciones/`.

**Correcciones del cliente, 28-dic-2026 (segunda tanda):**

- Reloj checador: se quitó la pregunta «¿Es obligatorio aunque tenga 1 o 2 trabajadores?».
- Aire acondicionado: se quitó la página, con 301 a `/design-build-data-center-queretaro/`, y sale
  del sitemap. En Inicio siguen «climatización» y las obras de HVAC: no pidieron quitarlas.
- Pie: sin «climatización», y los números abren WhatsApp. El botón flotante de teléfono y el
  teléfono de Contacto siguen llamando.
- Bitácora ID: sección «Descarga la app ID Industrial» con 3 láminas y las dos tiendas.
- Los cuatro números tienen WhatsApp (confirmado por Luis el 28-dic-2026).
- Paquete `PAQUETE_WEB_NUEVA_2026-12-28_B`, commit `7718494`.

**Pedido del 29-dic-2026:** contenido nuevo de Bitácora ID, página en inglés, más pantallas de la
app, logos de marcas y 5 imágenes más por página. Todo está en [02-PLAN-29-DIC.md](02-PLAN-29-DIC.md):
qué se hizo, cómo y qué falta que conteste el cliente. **Publicado el 29-dic-2026**
(paquete `PAQUETE_WEB_NUEVA_2026-12-29`, commit `8bc5196`) y revisado en vivo: 13 páginas idénticas
al repo, enlaces, imágenes y las 301. Falta enviar el sitemap y pedir la indexación de las dos URL
nuevas en Search Console.

El mismo día se publicó y revisó el paquete `PAQUETE_WEB_NUEVA_2026-12-29_B` (commit `9d5fff8`): en
CCTV, «STIQ» es STI y «ET International» es CT Internacional, con logo y enlace.

**«Nada de HVAC» (cliente, 29-dic-2026):** sale de Inicio (frase, título y las dos obras que solo eran
HVAC) y de Términos (paquete `_C`, publicado y revisado). De Data Center sale la línea «Integración con
HVAC…» (Luis la quitó a mano en cPanel; revisado); se queda el enfriamiento del propio centro de datos.

**AccessPro (29-dic-2026):** logo y enlace de la marca en Syscom. Paquete `_E`, publicado y revisado en
vivo. Con esto no queda nada por subir.

**Analítica (29-dic-2026):** el cliente dijo que faltaba Google Analytics; ya estaba. Comprobado en vivo:
las 13 páginas mandan una `page_view` a `G-T3Z9T30JQR`, y WhatsApp, teléfono y correo su evento. Las
páginas nuevas no necesitan nada más. Falta darle acceso al cliente en GA4.

## 3. Lo que no depende del cliente y lo que sí

**Se puede hacer ya:** pasos 1 y 2, y del paso 3 todo menos los huecos marcados.

**Espera al cliente** (00-QUE-PIDEN §0.2):

| Falta | Mientras tanto |
|---|---|
| Texto de Bitácora ID | Se arma con la sección del inicio actual |
| Aire acondicionado | La página se queda como está |
| Respaldo de afirmaciones | Se publican suavizadas |
| Imagen de Bitácora ID | Se usa una del sitio anterior |
| Accesos de hosting, DNS y Google | — |

## 4. Archivos que se van a tocar

| Archivo o carpeta | Cambio |
|---|---|
| `includes/head.php`, `navbar.php`, `footer.php` | Paso 1 |
| `includes/datos.php`, `banner.php`, `migas.php` | Nuevos |
| `index.php` | Inicio nuevo |
| Una carpeta por página (00-QUE-PIDEN §3.1) | Nuevas o reemplazadas |
| `assets/img/` | Imágenes renombradas (§5) |
| `assets/css/styles.css` y su `.min` | Estilos de banner, migas y página de servicio |
| `.htaccess` (solo la parte pública) | Las 301 |
| `sitemap.xml` y `robots.txt` | Paso 5 |

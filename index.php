<?php
// Inicio (01-PLAN, paso 3). Texto: «página de inicio ID industrial Nov 26.docx», sin reescribirlo;
// sus H1 y H2 no vienen en el Word y van los de 00-QUE-PIDEN §3.2. De la página de inicio de hoy solo
// se conserva la sección de clientes (las 13 tarjetas publicadas, con zona y ubicación). Cada cambio
// al texto lleva un comentario CORRECCIÓN y está en docs/web-nueva/correcciones/inicio.md.
// El formulario ya no vive aquí: los botones llevan a /contacto/ (includes/cotizacion.php).
// Organization y WebSite van solo en esta página; las demás los citan por @id (00-QUE-PIDEN §4.1).
$basePath = '';
$assetUrlBase = 'https://idindustrial.com.mx/';
$canonicalUrl = 'https://idindustrial.com.mx/';

require_once __DIR__ . '/includes/datos.php';
require_once __DIR__ . '/includes/paginas.php';
require_once __DIR__ . '/includes/banner.php';
require_once __DIR__ . '/includes/indice.php';
require_once __DIR__ . '/crm/lib/database.php';

if (crm_uses_legacy_php_url('index.php')) {
  header('Location: ' . crm_public_url('', $_GET), true, 301);
  exit;
}

// Los enlaces de hoy a «/?servicio=…#cotizacion» (la página de HVAC, marcadores, correos viejos)
// abrían aquí el formulario: ahora van al de Contacto con el mismo servicio.
if (isset($_GET['servicio']) && is_string($_GET['servicio'])) {
  header('Location: ' . idindustrial_enlace_cotizar('/', $_GET['servicio']), true, 302);
  exit;
}

// CORRECCIÓN: el Word no trae title ni description; van los de 00-QUE-PIDEN §3.2 (la description,
// nueva, para aprobar).
$title = 'ID Industrial | Infraestructura industrial en Querétaro';
$description = 'Ingeniería e instalación de infraestructura industrial en Querétaro: CCTV, cableado y fibra óptica, data centers, incendios, control de accesos y DRO.';

$jsonLd = [
  idindustrial_jsonld_organizacion(),
  idindustrial_jsonld_sitio(),
  [
    '@type' => 'WebPage',
    '@id' => $canonicalUrl . '#webpage',
    'url' => $canonicalUrl,
    'name' => $title,
    'description' => $description,
    'inLanguage' => 'es-MX',
    'isPartOf' => ['@id' => idindustrial_id_sitio()],
    'about' => ['@id' => idindustrial_id_org()],
  ],
];

// Inicio no tiene imágenes propias (00-QUE-PIDEN §5, «pedir a Rodrigo»). Mientras, la portada usa
// un slide de cada página de servicio, con su mismo alt.
$slides = [
  ['imagen' => 'assets/img/instalacion-cctv-industrial-queretaro.webp', 'alt' => 'Ingeniería e instalación de CCTV industrial: cámara domo con IA vigilando una zona industrial de noche'],
  ['imagen' => 'assets/img/control-acceso-naves-industriales.webp', 'alt' => 'Técnicos instalan CCTV y control de accesos para personal en una nave industrial'],
  ['imagen' => 'assets/img/alarma-contra-incendios-queretaro.webp', 'alt' => 'Tecnología de última generación: estación manual de alarma contra incendios'],
  ['imagen' => 'assets/img/sistema-contra-incendios-nave-industrial-queretaro.webp', 'alt' => 'Ingeniería e instalación de sistemas contra incendios: ingeniero revisa tuberías y válvulas en una nave industrial'],
];

// La sección de clientes de la página publicada hoy, tal cual (nombre, zona y ubicación en Maps).
$clientes = [
  ['Hansol', 'Parque Industrial Tres Naciones, SLP', 'https://maps.app.goo.gl/z8u1Am16wviwESuw8'],
  ['Woshing', 'Parque Industrial Tres Naciones, SLP', 'https://maps.app.goo.gl/aMsQYeMznmX9ZvsP8'],
  ['WIESAUPLAST', 'Parque Industrial Opción, San José Iturbide, Guanajuato', 'https://maps.app.goo.gl/piqTEt9fy9D7WjLN7'],
  ['AB Mexco', 'Parque Industrial Opción, San José Iturbide, Guanajuato', 'https://maps.app.goo.gl/bMpp6aH8AcwspDfv5'],
  ['AIQ', 'Aeropuerto Internacional de Querétaro · Colón', 'https://maps.app.goo.gl/pPnYYDDm6gqnrjMA8'],
  ['Deadong HEMEX', 'Dulces Nombres, Nuevo León', 'https://maps.app.goo.gl/sDkaM9Tk9ydbGNmh7'],
  ['DR-ENC', 'Parque Industrial Querétaro', 'https://maps.app.goo.gl/BAnQaZJTM63zoJ5y7'],
  ['Global Daechang', 'Zona de Industria Minera, Querétaro', 'https://maps.app.goo.gl/APWDCiB3qZSKs1PT7'],
  ['Harman', 'Parque Industrial Querétaro', 'https://maps.app.goo.gl/m3UrkbX935Sc3kP57'],
  ['Michelin', 'Fraccionamiento Industrial Benito Juárez', 'https://maps.app.goo.gl/kKzt7MPScshoLMEYA'],
  ['Pollux', 'VYNMSA Querétaro Industrial Park', 'https://maps.app.goo.gl/ZdvFDgQafnvC8RRQ9'],
  ['PSSL Seguridad', 'León, Guanajuato', 'https://maps.app.goo.gl/XW825M5Gb36x2Fy19'],
  ['Samsung EA', 'Parque Industrial Querétaro', 'https://maps.app.goo.gl/CWBbtHUuzG3d1qwC6'],
];

$enlaceContacto = $basePath . idindustrial_ruta('contacto') . '#solicitud';
$bannerSizes = '(max-width: 1100px) calc(100vw - 40px), 760px';

include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/navbar.php';
?>

<main id="inicio" class="servicio">
  <section class="portada" aria-label="Imágenes de proyectos de ID Industrial">
    <div class="container">
      <div class="portada__carrusel" data-carousel tabindex="0" aria-roledescription="carrusel" aria-label="Imágenes de proyectos de ID Industrial; usa las flechas del teclado para cambiar">
        <div class="portada__visor">
          <?php foreach ($slides as $i => $slide): ?>
            <?php
              $info = pathinfo($slide['imagen']);
              $srcset = [];
              foreach ([640, 1024, 1440] as $ancho) {
                $srcset[] = $basePath . $info['dirname'] . '/' . $info['filename'] . '-' . $ancho . '.webp ' . $ancho . 'w';
              }
              $srcset[] = $basePath . $slide['imagen'] . ' 1920w';
              $sizes = '(max-width: 1280px) calc(100vw - 40px), 1240px';
            ?>
            <figure class="portada__slide<?php echo $i === 0 ? ' is-active' : ''; ?>" data-carousel-slide aria-roledescription="imagen" aria-label="<?php echo ($i + 1) . ' de ' . count($slides); ?>"<?php echo $i === 0 ? '' : ' aria-hidden="true"'; ?>>
              <?php if ($i === 0): ?>
                <img src="<?php echo htmlspecialchars($basePath . $slide['imagen']); ?>" srcset="<?php echo htmlspecialchars(implode(', ', $srcset)); ?>" sizes="<?php echo $sizes; ?>" alt="<?php echo htmlspecialchars($slide['alt']); ?>" width="1920" height="800" fetchpriority="high" decoding="async">
              <?php else: ?>
                <img data-src="<?php echo htmlspecialchars($basePath . $slide['imagen']); ?>" data-srcset="<?php echo htmlspecialchars(implode(', ', $srcset)); ?>" sizes="<?php echo $sizes; ?>" alt="<?php echo htmlspecialchars($slide['alt']); ?>" width="1920" height="800" decoding="async">
              <?php endif; ?>
            </figure>
          <?php endforeach; ?>
        </div>
        <div class="portada__controles">
          <button class="portada__flecha" type="button" data-carousel-prev aria-label="Imagen anterior"><span aria-hidden="true">‹</span></button>
          <?php foreach ($slides as $i => $slide): ?>
            <button class="portada__punto<?php echo $i === 0 ? ' is-active' : ''; ?>" type="button" data-carousel-dot="<?php echo $i; ?>" aria-label="Ver imagen <?php echo $i + 1; ?>" aria-current="<?php echo $i === 0 ? 'true' : 'false'; ?>"></button>
          <?php endforeach; ?>
          <button class="portada__flecha" type="button" data-carousel-next aria-label="Imagen siguiente"><span aria-hidden="true">›</span></button>
        </div>
      </div>
    </div>
  </section>

  <section class="servicio-intro">
    <div class="container servicio-intro__contenido">
      <?php /* CORRECCIÓN: el Word no trae H1; va el de 00-QUE-PIDEN §3.2. */ ?>
      <h1>Ingeniería e instalación de infraestructura industrial en Querétaro</h1>
      <div class="servicio-intro__acciones">
        <a class="button button--primary" href="<?php echo htmlspecialchars($enlaceContacto); ?>">Solicitar visita técnica</a>
        <a class="button button--ghost" href="https://wa.me/<?php echo htmlspecialchars(idindustrial_datos()['whatsapp']); ?>?text=<?php echo rawurlencode('Hola ID Industrial, quiero información sobre un proyecto'); ?>" target="_blank" rel="noopener">Escribir por WhatsApp</a>
      </div>
    </div>
  </section>

<?php ob_start(); ?>
      <section aria-labelledby="cctv-cableado">
        <h2 id="cctv-cableado">CCTV, cableado estructurado y fibra óptica para empresas</h2>
        <?php /* CORRECCIÓN: «En ID industrial además» → «En ID Industrial, además»; «CCTV’s», «IDF’s» → sin apóstrofo; «wiFi» → «WiFi»; «y» antes del último elemento; «garantizarás una infalible comunicación» → «tendrás una comunicación confiable» (Requisitos, punto 7); sin los dos puntos de «app móvil: Bitácora ID». */ ?>
        <p>En ID Industrial, además de instalarte CCTV en naves industriales, hospitales, edificios y oficinas corporativas, centros y plazas comerciales, hoteles, escuelas y universidades, también instalamos cableado estructurado, fibra óptica, IDF, servidores, repetidores, nodos de red y antenas WiFi de punto a punto, con lo que tendrás una comunicación confiable y con nuestra app móvil Bitácora ID puedes recibir reportes de mantenimiento correctivo o preventivo tanto de tu red como de tus dispositivos.</p>
        <?php idindustrial_banner([
          'pagina' => 'cctv',
          'imagen' => 'assets/img/sistema-cctv-naves-industriales-queretaro.webp',
          'ancho' => 1920,
          'alto' => 500,
          'alt' => 'Instalamos CCTV en naves industriales: cámara de seguridad en el interior de una nave',
          'titulo' => 'CCTV industrial',
          'enlace' => 'Conoce nuestros sistemas CCTV para naves industriales',
          'sizes' => $bannerSizes,
        ], $basePath); ?>
        <?php idindustrial_banner([
          'pagina' => 'cableado',
          'titulo' => 'Cableado estructurado',
          'texto' => 'Voz y datos, fibra óptica, racks, sites y servidores.',
          'enlace' => 'Conoce nuestro servicio de cableado estructurado',
        ], $basePath); ?>
      </section>

      <section aria-labelledby="data-centers">
        <h2 id="data-centers">Data centers, sites y climatización</h2>
        <?php /* CORRECCIÓN: decía «Data Centers, Sites, Sistemas de refrigeración…, HVAC…», con mayúsculas de más y sin «y» antes del último elemento. */ ?>
        <p>Diseñamos, instalamos y ponemos en marcha data centers, sites, sistemas de refrigeración en procesos productivos y HVAC en oficinas de naves industriales.</p>
        <?php idindustrial_banner([
          'pagina' => 'data-center',
          'imagen' => 'assets/img/sistema-mitigacion-incendios-gases-subestacion-electrica.webp',
          'ancho' => 1920,
          'alto' => 500,
          'alt' => 'Mitigación de incendios por gases para data centers y subestaciones eléctricas: transformadores de una subestación',
          'titulo' => 'Design & Build de data centers en Querétaro',
          'enlace' => 'Conoce cómo diseñamos y construimos sites y centros de datos',
          'sizes' => $bannerSizes,
        ], $basePath); ?>
      </section>

      <section aria-labelledby="incendios">
        <h2 id="incendios">Detección y mitigación de incendios con tecnología 4.0</h2>
        <?php /* CORRECCIÓN (Requisitos, punto 7): se quita «¡Sin una mayor inversión!», promesa sin respaldo. */ ?>
        <p>Te instalamos sistemas de detección y mitigación de incendios con tecnología de plantas con manufactura 4.0.</p>
        <?php /* CORRECCIÓN: «iOS &amp; Android» → «iOS y Android»; faltaba el punto final. */ ?>
        <p>Lo anterior gracias a nuestra exclusiva Bitácora ID, una app para iOS y Android que envía alertas en tiempo real de zonas, sensores a las brigadas de seguridad e higiene, de emergencia interna, de respuesta de emergencias y brigadas de evaluación.</p>
        <?php /* CORRECCIÓN: coma tras «Asimismo» y «y» antes del último elemento. */ ?>
        <p>Asimismo, nuestra tecnología de detección de incendios 4.0 monitorea el funcionamiento de cada uno de los elementos del sistema de alarma contraincendios, gracias al principio de IIoT (<span lang="en">Industrial Internet of Things</span>), además de llevar un registro detallado de los servicios de mantenimiento preventivo y correctivo de los sensores, dispositivos, módulos, estaciones manuales, estrobos, bombas, actuadores y válvulas.</p>
        <?php /* CORRECCIÓN: «ISO 45000» → «ISO 45001» (la norma de seguridad y salud en el trabajo; para confirmar con el cliente); «NOM 002 STPS 2010, NOM 001-STPS 2008, OSHA» → formato de norma y «y»; «conócelos aquí» enlaza a la sección de clientes. */ ?>
        <p>Brindando visibilidad y trazabilidad del óptimo estado de la infraestructura encargada de prevenir o mitigar incendios, connatos de incendio o sospechas de un posible siniestro, con lo cual facilitamos los procedimientos de obtener o renovar el VoBo de protección civil en tu Estado, la aprobación de normas ISO 45001, NOM-002-STPS-2010, NOM-001-STPS-2008 y OSHA gracias a nuestra exclusiva app, ya implementada con nuestros principales clientes, <a href="#clientes">conócelos aquí</a>.</p>
        <?php idindustrial_banner([
          'pagina' => 'alarmas',
          'imagen' => 'assets/img/sistema-alarma-contra-incendios-planta-industrial.webp',
          'ancho' => 1920,
          'alto' => 500,
          'alt' => 'Detectar a tiempo es proteger vidas: panel de alarma contra incendios en un pasillo de servicio',
          'titulo' => 'Alarmas contra incendios',
          'enlace' => 'Conoce nuestros sistemas de detección y alarma contra incendios',
          'sizes' => $bannerSizes,
        ], $basePath); ?>
        <?php idindustrial_banner([
          'pagina' => 'contraincendios',
          'imagen' => 'assets/img/ingenieria-proteccion-contra-incendios-queretaro.webp',
          'ancho' => 1920,
          'alto' => 500,
          'alt' => 'Ingeniería de mitigación de incendios para naves industriales: ingeniero frente a tablero de control',
          'titulo' => 'Ingeniería de mitigación de incendios',
          'enlace' => 'Conoce nuestros sistemas contra incendios y de mitigación',
          'sizes' => $bannerSizes,
        ], $basePath); ?>
      </section>

      <section aria-labelledby="bitacora-id">
        <?php /* CORRECCIÓN: el Word dice «Con Bitácora ID recibe:»; va «recibes», de tú como el resto. CORRECCIÓN (Requisitos, punto 7): la lista va suavizada igual que en /bitacora-id/ (docs/web-nueva/correcciones/bitacora-id.md, filas 4 a 9). */ ?>
        <h2 id="bitacora-id">Con Bitácora ID recibes</h2>
        <ul>
          <li>Monitoreo en tiempo real, de acuerdo con los equipos, conectividad e integración de cada proyecto.</li>
          <li>Reportes, gráficas y tendencias de manera mensual.</li>
          <li>ROI, visibilidad y trazabilidad de los recursos financieros destinados a la infraestructura de TIC, seguridad (alarma y mitigación de incendio), control de accesos y CCTV.</li>
          <li>Apoyo para el cumplimiento de auditorías.</li>
          <li>Respaldo documental para el VoBo de protección civil estatal.</li>
          <li>Apoyo para reducir la carga del personal en el monitoreo y mantenimiento preventivo de tu infraestructura en seguridad y TIC.</li>
          <li>Una bitácora digital que te apoya en tus procesos de calidad, certificaciones, gestión, mantenimiento y seguridad.</li>
        </ul>
        <?php idindustrial_banner([
          'pagina' => 'bitacora',
          'imagen' => 'assets/img/bitacora-id-app-mantenimiento-industrial.webp',
          'ancho' => 1920,
          'alto' => 500,
          'alt' => 'Conoce Bitácora ID y cómo te apoya en el mantenimiento: estructuras de una subestación eléctrica',
          'titulo' => 'Bitácora ID',
          'texto' => 'Incidentes, falsas alarmas y mantenimiento de tus sistemas, en tu celular.',
          'enlace' => 'Conoce Bitácora ID, la app de seguimiento de incidentes y mantenimiento',
          'sizes' => $bannerSizes,
        ], $basePath); ?>
      </section>

      <section aria-labelledby="accesos-jornada">
        <h2 id="accesos-jornada">Control de accesos y registro electrónico de la jornada laboral</h2>
        <?php /* CORRECCIÓN: «Harwareless» → «hardwareless». */ ?>
        <p>Te apoyamos con el registro electrónico de la jornada laboral de tu personal con la instalación de controles de acceso o el <span lang="en">upgrade</span> de los actuales controles de accesos, bajo el principio de <span lang="en">hardwareless</span>, donde a través de la tecnología de nuestra app <span lang="en">web services</span>, aprovechamos la infraestructura instalada y te apoyamos a cumplir con la nueva reforma a la Ley Federal del Trabajo (LFT), publicada el 1 de mayo de 2026, que adiciona la fracción XXXIV al artículo 132, obligando a las empresas a registrar la jornada laboral de cada trabajador, incluyendo hora de entrada y salida, disminuyendo la inversión financiera en dispositivos electrónicos que te ayuden a cumplir con la nueva disposición.</p>
        <?php /* CORRECCIÓN: «Hikvision &amp; ZKteko» → «Hikvision y ZKTeco»; faltaba el punto final. */ ?>
        <p>Si no cuentas con controles de acceso, podemos apoyarte a cotizarlos, instalarlos y configurarlos de las marcas Hikvision y ZKTeco.</p>
        <?php /* CORRECCIÓN: «whatsapp» → «WhatsApp». */ ?>
        <p>También contamos con software de gestión de nómina, personal y robots de WhatsApp que te pueden generar importantes ahorros en la gestión de tu equipo de colaboradores, gracias a la automatización de las tareas repetitivas del departamento de recursos humanos, ideal para empresas con más de 50 colaboradores en nómina.</p>
        <?php idindustrial_banner([
          'pagina' => 'control-accesos',
          'imagen' => 'assets/img/control-acceso-tarjeta-rfid-nave-industrial.webp',
          'ancho' => 1920,
          'alto' => 500,
          'alt' => 'Control de acceso para naves industriales: lector de tarjeta RFID y pluma vehicular en el acceso',
          'titulo' => 'Control de acceso para naves industriales',
          'enlace' => 'Conoce nuestros sistemas de control de acceso biométrico',
          'sizes' => $bannerSizes,
        ], $basePath); ?>
        <?php idindustrial_banner([
          'pagina' => 'reloj-checador',
          'titulo' => 'Control de acceso y reloj checador',
          'enlace' => 'Conoce el reloj checador y el registro electrónico de la jornada',
        ], $basePath); ?>
      </section>

      <section aria-labelledby="obra-civil">
        <h2 id="obra-civil">Obra civil industrial con DRO y corresponsables</h2>
        <?php /* CORRECCIÓN: «DRO’s», «CSE’s», «CIME’s» → sin apóstrofo; se quita «certificados» (afirmación sin respaldo, CLAUDE.md y 01-PLAN §3). */ ?>
        <p>Si necesitas contratistas confiables en obra civil industrial, contamos con DRO (Directores responsables de obra), CSE (Corresponsables de seguridad estructural), CIME (Corresponsables de instalaciones mecánicas y eléctricas), CSHI (Corresponsable en seguridad hidráulica e instalaciones) o una solvente cuadrilla que puede apoyarte en la obra civil que requieras tanto en oficinas corporativas como en edificios, hospitales, naves industriales, centros y plazas comerciales, hoteles, etc.</p>
        <?php idindustrial_banner([
          'pagina' => 'quienes-somos',
          'titulo' => 'Quiénes somos y DRO',
          'enlace' => 'Conoce nuestros servicios de DRO y obra civil industrial',
        ], $basePath); ?>
      </section>

      <section id="clientes" aria-labelledby="clientes-titulo">
        <?php /* La sección de la página publicada hoy, con su título y su texto. */ ?>
        <h2 id="clientes-titulo">Empresas que confían en nuestras soluciones técnicas industriales</h2>
        <p>Conoce algunas de las empresas que forman parte de nuestras referencias industriales.</p>
        <ul class="servicio-fichas">
          <?php foreach ($clientes as [$cliente, $zona, $mapa]): ?>
            <li>
              <p class="servicio-fichas__nombre"><?php echo htmlspecialchars($cliente); ?></p>
              <p><?php echo htmlspecialchars($zona); ?></p>
              <p class="servicio-fichas__enlaces"><a href="<?php echo htmlspecialchars($mapa); ?>" target="_blank" rel="noopener" aria-label="<?php echo htmlspecialchars('Ver ubicación de ' . $cliente . ' en Google Maps'); ?>">Ver ubicación</a></p>
            </li>
          <?php endforeach; ?>
        </ul>
      </section>

      <section aria-labelledby="hablemos" class="servicio-cotiza">
        <?php /* El Word no trae cierre: va el bloque «Hablemos de tu proyecto» del PDF de Contacto. */ ?>
        <h2 id="hablemos">Hablemos de tu proyecto</h2>
        <p>Cada planta, nave industrial, oficina o edificio corporativo tiene condiciones distintas. Por eso, antes de cotizar, preferimos escuchar tu necesidad: una falla en CCTV, la ampliación de tu red de fibra óptica, la instalación de servidores, controles de acceso o la integración completa de infraestructura para un centro comercial.</p>
        <p class="servicio-cta"><a class="button button--primary" href="<?php echo htmlspecialchars($enlaceContacto); ?>">Solicitar visita técnica</a></p>
      </section>
<?php $articulo = ob_get_clean(); ?>

  <div class="servicio-cuerpo">
    <div class="container servicio-cuerpo__rejilla">
      <aside class="servicio-cuerpo__lado">
        <?php idindustrial_indice($articulo); ?>
      </aside>
      <article class="servicio-articulo">
<?php echo $articulo; ?>
      </article>
    </div>
  </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

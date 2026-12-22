<?php
// Sistemas contraincendios (01-PLAN, paso 3). Molde: sistema-alarma-deteccion-incendios-queretaro/.
// Texto: «SEO & GEO Sistemas mitigación de incendios Querétaro Nov 2026.pdf», sin reescribirlo. Cada
// cambio al texto lleva un comentario CORRECCIÓN y está en
// docs/web-nueva/correcciones/sistemas-contraincendios.md.
// Es la página general de «sistemas contra incendios» (00-QUE-PIDEN §3.3) y enlaza a Alarmas. Las
// líneas «Imagen:» y «Nombre SEO:» del PDF son encargos de foto: no llegaron (ver el doc).
$basePath = '../';
$assetUrlBase = 'https://idindustrial.com.mx/';
$canonicalUrl = 'https://idindustrial.com.mx/sistemas-contra-incendios-queretaro/';

// CORRECCIÓN (Requisitos): title con la marca y description con punto final.
$title = 'Sistemas contra incendios en Querétaro | ID Industrial';
$description = 'Ingeniería e instalación de sistemas contra incendios para naves industriales, hospitales, data centers y corporativos en Querétaro.';
$actualizado = ['2026-12-15', '15 de diciembre de 2026'];

require_once __DIR__ . '/../includes/datos.php';
require_once __DIR__ . '/../includes/paginas.php';
require_once __DIR__ . '/../includes/banner.php';

$migas = [
  ['nombre' => 'Inicio', 'ruta' => ''],
  ['nombre' => 'Sistemas contra incendios'],
];

// Portada: imágenes 10, 11 y 12 de 00-QUE-PIDEN §5, con el texto quemado. La 3 es de oficina, no
// de data center como pedía el PDF (§5).
$slides = [
  ['imagen' => 'assets/img/sistema-contra-incendios-nave-industrial-queretaro.webp', 'alt' => 'Ingeniería e instalación de sistemas contra incendios: ingeniero revisa tuberías y válvulas en una nave industrial'],
  ['imagen' => 'assets/img/bomba-hidrantes-rociadores-contra-incendio-industrial.webp', 'alt' => 'Ingeniería hidráulica, rociadores, hidrantes y sistemas de bombeo: rociador contra incendio en descarga'],
  ['imagen' => 'assets/img/sistema-contra-incendios-oficinas-corporativas-queretaro.webp', 'alt' => 'Protección especializada para oficinas corporativas: gabinete de hidrante y extintor junto a salas de juntas'],
];

// Fuentes oficiales de las normas que cita el PDF (Requisitos: enlazarlas). Revisadas el
// 15-dic-2026: abren. El numeral 5.7 de la NOM-002 pide los dos simulacros al año en riesgo alto.
$nom002 = 'https://dof.gob.mx/nota_detalle.php?codigo=5170410&fecha=09/12/2010';
$nfpa = static fn(string $n): string => 'https://www.nfpa.org/codes-and-standards/nfpa-' . $n . '-standard-development/' . $n;
$externo = static function (string $url, string $texto): string {
  return '<a href="' . htmlspecialchars($url) . '" target="_blank" rel="noopener">' . htmlspecialchars($texto) . '</a>';
};

// «Mitigación de incendios» en el formulario de Contacto; «Detección de incendios» es Alarmas.
$enlaceCotizar = idindustrial_enlace_cotizar($basePath, 'mitigacion');
// Botón para las llamadas principales; enlace de texto para las que son una frase.
$cta = static function (string $texto, ?string $enlace = null) use ($enlaceCotizar): void {
  echo '<p class="servicio-cta"><a class="button button--primary" href="' . htmlspecialchars($enlace ?? $enlaceCotizar) . '">' . htmlspecialchars($texto) . '</a></p>';
};
$ctaEnlace = static function (string $texto, ?string $enlace = null) use ($enlaceCotizar): void {
  echo '<p class="servicio-cta-enlace"><a href="' . htmlspecialchars($enlace ?? $enlaceCotizar) . '">' . htmlspecialchars($texto) . '</a></p>';
};
$imagenPrincipal = idindustrial_datos()['url'] . $slides[0]['imagen'];

// Las ciudades de la sección del Bajío, también para areaServed.
$localidades = [
  ['Sistemas contra incendios en Querétaro y El Marqués', 'Atención de solicitudes para naves industriales, plantas productivas, edificios corporativos, almacenes y proyectos en construcción.'],
  ['Proyectos en Parque Industrial Querétaro', 'Evaluación de instalaciones que requieren sistemas de rociadores, hidrantes, bombeo, detección o mitigación especializada.'],
  ['Instalación en Colón, Querétaro', 'Proyectos industriales y empresariales que requieren infraestructura de protección contra incendios, de acuerdo con las condiciones del inmueble.'],
  ['Sistemas contra incendios en San Juan del Río', 'Atención de solicitudes para instalaciones industriales, almacenes y edificios corporativos.'],
  ['Proyectos industriales en Celaya y Salamanca', 'Evaluación de requerimientos de protección contra incendios para plantas productivas, centros logísticos y proyectos de expansión.'],
  ['Instalaciones en San José Iturbide y San Miguel de Allende', 'Revisión de proyectos empresariales y corporativos cuya ubicación y alcance permitan programar la atención técnica.'],
];
$ciudades = ['Querétaro', 'El Marqués', 'Colón', 'San Juan del Río', 'Celaya', 'Salamanca', 'San José Iturbide', 'San Miguel de Allende'];

$jsonLd = [
  [
    '@type' => 'WebPage',
    '@id' => $canonicalUrl . '#webpage',
    'url' => $canonicalUrl,
    'name' => $title,
    'description' => $description,
    'inLanguage' => 'es-MX',
    'isPartOf' => ['@id' => idindustrial_id_sitio()],
    'breadcrumb' => ['@id' => $canonicalUrl . '#breadcrumb'],
    'mainEntity' => ['@id' => $canonicalUrl . '#service'],
    'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $imagenPrincipal, 'width' => 1920, 'height' => 800],
    'dateModified' => $actualizado[0],
  ],
  [
    '@type' => 'Service',
    '@id' => $canonicalUrl . '#service',
    'name' => 'Ingeniería e instalación de sistemas contra incendios',
    'serviceType' => 'Sistemas de protección y mitigación contra incendios',
    'description' => $description,
    'provider' => ['@id' => idindustrial_id_org()],
    'areaServed' => array_map(static fn(string $ciudad): array => ['@type' => 'City', 'name' => $ciudad], $ciudades),
    'hasOfferCatalog' => [
      '@type' => 'OfferCatalog',
      'name' => 'Sistemas contra incendios',
      'itemListElement' => array_map(
        static fn(string $servicio): array => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $servicio]],
        [
          'Sistemas de rociadores automáticos y ESFR',
          'Hidrantes contra incendio y redes hidráulicas',
          'Bombas contra incendio',
          'Mitigación de incendios mediante agentes gaseosos',
        ]
      ),
    ],
  ],
];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="inicio" class="servicio">
  <section class="portada" aria-label="Imágenes de sistemas contra incendios">
    <div class="container">
      <div class="portada__carrusel" data-carousel tabindex="0" aria-roledescription="carrusel" aria-label="Imágenes de sistemas contra incendios; usa las flechas del teclado para cambiar">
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
      <?php idindustrial_migas($migas, $basePath); ?>
      <h1>Sistemas contra incendios en Querétaro</h1>
      <p>En ID Industrial desarrollamos proyectos de ingeniería e instalación de sistemas de protección y mitigación contra incendios para instalaciones industriales, parques industriales, hospitales, data centers, oficinas corporativas, edificios, universidades, centros de investigación, almacenes y bodegas.</p>
      <div class="servicio-intro__acciones">
        <a class="button button--primary" href="<?php echo htmlspecialchars($enlaceCotizar); ?>">Cotizar proyecto industrial</a>
        <a class="button button--ghost" href="https://wa.me/<?php echo htmlspecialchars(idindustrial_datos()['whatsapp']); ?>?text=<?php echo rawurlencode('Hola ID Industrial, quiero cotizar un sistema contra incendios'); ?>" target="_blank" rel="noopener">Escribir por WhatsApp</a>
      </div>
      <p class="servicio-fecha">Actualizado el <time datetime="<?php echo $actualizado[0]; ?>"><?php echo $actualizado[1]; ?></time></p>
    </div>
  </section>

  <div class="servicio-presentacion">
    <div class="container servicio-presentacion__rejilla">
      <div class="servicio-presentacion__texto">
        <p>Nuestra participación comprende la evaluación de los requerimientos del inmueble, selección de soluciones, instalación mediante cuadrillas experimentadas y documentación técnica de los trabajos realizados.</p>
      </div>
      <div class="servicio-presentacion__lado">
        <p>Atendemos proyectos desde Querétaro, Qro., con capacidad para evaluar solicitudes en zonas industriales del Bajío ubicadas aproximadamente a 100 km de nuestra base, sujeto a las condiciones y alcance de cada proyecto.</p>
        <p>Trabajamos con responsables de Seguridad Industrial, EHS, mantenimiento, ingeniería, compras y project managers que necesitan coordinar instalaciones técnicas, contratistas y entregables para la recepción de sus proyectos.</p>
        <p><strong>¿Estás desarrollando o ampliando una instalación industrial?</strong> Solicita una propuesta técnica y económica para evaluar los requerimientos de protección contra incendios de tu inmueble.</p>
      </div>
    </div>
  </div>

<?php ob_start(); ?>
      <section aria-labelledby="ingenieria">
        <div class="banda__titulo">
        <h2 id="ingenieria">Ingeniería e instalación de sistemas de protección contra incendios</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Un sistema contra incendios debe responder a las características constructivas del inmueble, su actividad, los materiales presentes, la ocupación y los riesgos que necesitan controlarse.</p>
        <p>Por ello, antes de definir equipos y cantidades es necesario conocer la configuración de la instalación y los criterios técnicos que debe cumplir el proyecto.</p>
        <p>En ID Industrial podemos participar en proyectos que contemplen:</p>
        <ul class="servicio-lista-columnas">
          <li>Sistemas de rociadores automáticos.</li>
          <li>Diseño de sistemas ESFR.</li>
          <li>Redes de hidrantes contra incendio.</li>
          <li>Sistemas de bombeo.</li>
          <li>Tuberías, válvulas y accesorios.</li>
          <li>Sistemas de detección y alarma.</li>
          <li>Sistemas de mitigación mediante agentes gaseosos.</li>
          <li>Instalación, pruebas y puesta en marcha, de acuerdo con el alcance contratado.</li>
          <li>Actualización de planos y memorias técnicas.</li>
        </ul>
        <?php idindustrial_banner([
          'pagina' => 'alarmas',
          'imagen' => 'assets/img/sistema-alarma-contra-incendios-planta-industrial.webp',
          'ancho' => 1920,
          'alto' => 500,
          'alt' => 'Detectar a tiempo es proteger vidas: panel de alarma contra incendios en un pasillo de servicio',
          'titulo' => 'Detección y alarma contra incendios',
          'texto' => 'Paneles, detectores de humo y temperatura, dispositivos de notificación y PhotoBeams.',
          'enlace' => 'Conoce nuestros sistemas de detección y alarma contra incendios',
          'sizes' => '(max-width: 1100px) calc(100vw - 40px), 760px',
        ], $basePath); ?>
        <h3>¿El diseño de un sistema contra incendios se basa en un cálculo hidráulico?</h3>
        <p>En los sistemas hidráulicos de protección contra incendios, el cálculo hidráulico permite determinar si la red puede proporcionar el caudal y la presión requeridos en los puntos de diseño.</p>
        <p>Para realizarlo se consideran las características de los rociadores o hidrantes, diámetros y longitudes de tubería, accesorios, elevaciones, pérdidas por fricción, presión disponible y condiciones del abastecimiento de agua.</p>
        <p>La ingeniería debe corresponder al riesgo y a las especificaciones técnicas aplicables al proyecto. No es recomendable seleccionar bombas, tuberías o rociadores únicamente por superficie o por disponibilidad comercial.</p>
        <h3>¿Qué normas se consideran para diseñar un sistema contra incendios?</h3>
        <p>La normativa se determina según el inmueble, el riesgo, las especificaciones del cliente, las disposiciones aplicables y los requerimientos del asegurador.</p>
        <p>Entre las referencias técnicas que pueden intervenir se encuentran:</p>
        <?php /* CORRECCIÓN (Requisitos): las normas se citaban sin enlace; ahora cada una lleva a su fuente oficial. El texto no cambia. */ ?>
        <ul>
          <li><?php echo $externo($nfpa('13'), 'NFPA 13'); ?>: instalación de sistemas de rociadores.</li>
          <li><?php echo $externo($nfpa('20'), 'NFPA 20'); ?>: instalación de bombas estacionarias para protección contra incendios.</li>
          <li><?php echo $externo($nfpa('14'), 'NFPA 14'); ?>: sistemas de tuberías verticales y mangueras.</li>
          <li><?php echo $externo($nfpa('25'), 'NFPA 25'); ?>: inspección, prueba y mantenimiento de sistemas hidráulicos de protección contra incendios.</li>
          <li><?php echo $externo($nom002, 'NOM-002-STPS-2010'); ?>: condiciones de seguridad, prevención y protección contra incendios en los centros de trabajo.</li>
          <li>FM Global: criterios técnicos de prevención de pérdidas cuando el proyecto o asegurador los establece.</li>
        </ul>
        <p>La selección de normas debe documentarse en la ingeniería del proyecto. La referencia a NFPA o FM Global no implica por sí misma una certificación del instalador por esas organizaciones.</p>
        <p><strong>Solicita una revisión de ingeniería y normativa para tu instalación.</strong></p>
        <?php $cta('Agendar evaluación técnica'); ?>
        </div>
      </section>

      <section aria-labelledby="rociadores">
        <div class="banda__titulo">
        <h2 id="rociadores">Sistemas de rociadores contra incendio para naves industriales</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Los rociadores automáticos son componentes de protección que deben seleccionarse conforme a las condiciones de riesgo y al diseño hidráulico de la instalación.</p>
        <p>En una nave industrial, la selección debe considerar la actividad productiva, mercancías, altura de almacenamiento, racks, geometría del inmueble y condiciones de abastecimiento de agua.</p>
        <p>ID Industrial evalúa los requerimientos de cada proyecto para definir la solución de rociadores que corresponda a sus especificaciones.</p>
        <h3>Diseño e instalación de sistemas ESFR en Querétaro</h3>
        <p>Los sistemas ESFR (Early Suppression Fast Response) se utilizan en aplicaciones específicas de almacenamiento y protección industrial. Su selección depende de las características de la mercancía, altura de almacenamiento, configuración de racks, altura de cubierta y especificaciones del rociador.</p>
        <p>Antes de definir un sistema ESFR se requiere revisar:</p>
        <ul class="servicio-lista-columnas">
          <li>Clasificación y características de los productos almacenados.</li>
          <li>Altura y configuración del almacenamiento.</li>
          <li>Tipo de racks y espacios libres.</li>
          <li>Altura y geometría de la cubierta.</li>
          <li>Características del rociador seleccionado.</li>
          <li>Demanda hidráulica.</li>
          <li>Capacidad de la cisterna y abastecimiento.</li>
          <li>Condiciones de presión y caudal.</li>
          <li>Criterios de diseño aplicables.</li>
        </ul>
        <p><strong>¿Necesitas un diseño de sistema ESFR para una nave industrial en Querétaro?</strong> Comparte los planos y las características del almacenamiento para evaluar los requerimientos técnicos del proyecto.</p>
        <h3>¿Cómo verificar que los rociadores instalados son los especificados en la ingeniería?</h3>
        <p>La revisión debe comparar los equipos colocados con los planos, especificaciones y documentos del proyecto.</p>
        <p>Es importante verificar el tipo de rociador, factor K cuando corresponda, temperatura nominal, orientación, distribución, espaciamiento y compatibilidad con la aplicación.</p>
        <p>También deben revisarse las características de la red y los resultados de las pruebas correspondientes. Una inspección visual aislada no sustituye la revisión técnica de la instalación.</p>
        <p><strong>Cotiza el diseño o instalación de rociadores para tu nave industrial.</strong></p>
        <?php $cta('Solicitar cotización de rociadores'); ?>
        </div>
      </section>

      <section aria-labelledby="hidrantes">
        <div class="banda__titulo">
        <h2 id="hidrantes">Instalación de hidrantes contra incendio y redes hidráulicas</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Los sistemas de hidrantes permiten disponer de puntos de conexión para la respuesta ante incendios, de acuerdo con el diseño y las condiciones de operación del inmueble.</p>
        <p>La ingeniería debe contemplar la ubicación de los puntos de conexión, características de mangueras y gabinetes cuando correspondan, diámetros de tubería, presión, caudal y abastecimiento.</p>
        <p>Desarrollamos propuestas para proyectos industriales y corporativos que requieren infraestructura hidráulica de protección contra incendios.</p>
        <h3>Empresa de instalación de rociadores e hidrantes en Querétaro</h3>
        <p>ID Industrial recibe solicitudes para proyectos de redes de hidrantes y rociadores en plantas productivas, almacenes, edificios corporativos y naves industriales.</p>
        <p>La propuesta se define después de revisar las condiciones de la instalación, los planos disponibles y los requerimientos de ingeniería.</p>
        </div>
      </section>

      <section aria-labelledby="bombas">
        <div class="banda__titulo">
        <h2 id="bombas">Bombas contra incendio y cuartos de equipos</h2>
        </div>
        <div class="banda__cuerpo">
        <p>La bomba contra incendio debe seleccionarse de acuerdo con la demanda hidráulica del sistema y las condiciones del abastecimiento de agua.</p>
        <p>En la ingeniería se revisan el caudal, presión, curva de operación, configuración de equipos, controlador, accesorios y condiciones de instalación.</p>
        <p>La NFPA 20 es una referencia técnica para la instalación de bombas estacionarias destinadas a protección contra incendios.</p>
        <h3>¿Dónde debe instalarse la línea de sensado de presión de una bomba contra incendio?</h3>
        <p>La ubicación y configuración de la línea de sensado deben verificarse contra los planos de ingeniería, las instrucciones del fabricante del controlador y de la bomba, así como los criterios técnicos aplicables.</p>
        <p>No debe determinarse su ubicación mediante una regla genérica para todos los equipos. Es necesario revisar el modelo instalado, la configuración hidráulica y las especificaciones del fabricante.</p>
        </div>
      </section>

      <section aria-labelledby="agentes-gaseosos">
        <div class="banda__titulo">
        <h2 id="agentes-gaseosos">Sistemas de mitigación de incendios mediante agentes gaseosos</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Algunas instalaciones tecnológicas requieren soluciones de supresión especializadas para proteger equipos y áreas críticas.</p>
        <p>Los data centers, sites, cuartos de servidores y determinadas instalaciones eléctricas pueden requerir una estrategia de mitigación distinta a la de un sistema convencional de rociadores.</p>
        <p>ID Industrial cuenta con experiencia en sistemas de mitigación de incendios a base de gases en el proyecto realizado para Samsung EA.</p>
        <p>La selección del agente, la concentración de diseño, las condiciones del recinto, la descarga, la seguridad de los ocupantes y los procedimientos de emergencia deben definirse mediante ingeniería específica.</p>
        <p><strong>¿Tu data center necesita cotizar un sistema contra incendios especializado?</strong> Podemos revisar las características del espacio, la infraestructura existente y los requerimientos técnicos para evaluar una propuesta.</p>
        <?php $cta('Solicitar cotización para sistema de mitigación por gases'); ?>
        <?php /* Sale solo cuando exista la página de Data Center (paginas.php no le da 'mientras'). */ ?>
        <?php idindustrial_banner([
          'pagina' => 'data-center',
          'imagen' => 'assets/img/sistema-mitigacion-incendios-gases-subestacion-electrica.webp',
          'ancho' => 1920,
          'alto' => 500,
          'alt' => 'Mitigación de incendios por gases para data centers y subestaciones eléctricas: transformadores de una subestación',
          'titulo' => 'Design & Build de data centers',
          'texto' => 'Mitigación por gases para data centers y subestaciones eléctricas.',
          'enlace' => 'Conoce cómo diseñamos y construimos data centers',
          'sizes' => '(max-width: 1100px) calc(100vw - 40px), 760px',
        ], $basePath); ?>
        </div>
      </section>

      <section aria-labelledby="oficinas">
        <div class="banda__titulo">
        <h2 id="oficinas">Protección contra incendios para oficinas corporativas en Querétaro</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Los edificios corporativos requieren soluciones coordinadas con su distribución arquitectónica, ocupación, instalaciones eléctricas, áreas comunes y cuartos técnicos.</p>
        <p>Una propuesta puede contemplar rociadores, hidrantes, detección, alarma, bombeo y adecuaciones de infraestructura, de acuerdo con el alcance del inmueble.</p>
        <h3>¿Qué incluye la cotización de un sistema contra incendios para oficinas corporativas?</h3>
        <p>La propuesta técnico-económica puede integrar levantamiento, ingeniería, selección de dispositivos, tuberías, rociadores, hidrantes, equipos de bombeo, detección, instalación y documentación.</p>
        <p>El precio depende del número de niveles, superficie, ocupación, distribución, infraestructura existente y requerimientos de protección.</p>
        <?php $cta('Cotizar sistema contra incendios para oficinas'); ?>
        </div>
      </section>

      <section aria-labelledby="hospitales">
        <div class="banda__titulo">
        <h2 id="hospitales">Sistemas contra incendios para hospitales y centros médicos</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Los hospitales requieren proyectos que consideren la diversidad de áreas, ocupación, continuidad operativa, pacientes, personal y equipos especializados.</p>
        <p>La solución debe responder a las condiciones de cada zona y a los requerimientos técnicos y regulatorios correspondientes.</p>
        <?php /* CORRECCIÓN (Requisitos): decía «ID Industrial cuenta con experiencia en instalaciones para hospitales y edificios…», sin un proyecto de hospital que la respalde. */ ?>
        <p>ID Industrial desarrolla propuestas para hospitales y edificios, además de proyectos industriales y corporativos.</p>
        </div>
      </section>

      <section aria-labelledby="universidades">
        <div class="banda__titulo">
        <h2 id="universidades">Protección contra incendios para universidades y centros de investigación</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Los edificios académicos y laboratorios pueden presentar riesgos distintos según sus actividades, equipos, materiales y ocupación.</p>
        <p>La ingeniería debe considerar aulas, laboratorios, áreas administrativas, almacenes y espacios técnicos para determinar los sistemas adecuados.</p>
        </div>
      </section>

      <section aria-labelledby="almacenes">
        <div class="banda__titulo">
        <h2 id="almacenes">Sistemas de protección para almacenes y centros de distribución</h2>
        </div>
        <div class="banda__cuerpo">
        <p>En los almacenes, la altura de almacenamiento, los materiales, los empaques y la configuración de racks influyen en el diseño del sistema.</p>
        <p>La solución puede contemplar rociadores convencionales o ESFR cuando las condiciones técnicas lo permitan, además de redes hidráulicas y sistemas de detección.</p>
        </div>
      </section>

      <section aria-labelledby="costo">
        <div class="banda__titulo">
        <h2 id="costo">¿Cuánto cuesta un sistema contra incendios para una nave industrial en Querétaro?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>El costo de un sistema contra incendios depende de las dimensiones y características del inmueble, el riesgo, la mercancía almacenada, la infraestructura disponible y el alcance de ingeniería e instalación.</p>
        <p>Una cotización puede incluir, según las necesidades del proyecto:</p>
        <ul class="servicio-lista-columnas">
          <li>Levantamiento y revisión de planos.</li>
          <li>Ingeniería y diseño.</li>
          <li>Cálculo hidráulico.</li>
          <li>Red de tuberías y accesorios.</li>
          <li>Rociadores automáticos.</li>
          <li>Sistema ESFR, cuando aplique.</li>
          <li>Hidrantes y gabinetes.</li>
          <li>Bomba contra incendio.</li>
          <li>Cisterna o adecuación del abastecimiento.</li>
          <li>Detección y alarma.</li>
          <li>Sistemas especiales de mitigación.</li>
          <li>Instalación y montaje.</li>
          <li>Pruebas y puesta en marcha.</li>
          <li>Actualización de planos.</li>
          <li>Memorias técnicas.</li>
          <li>Documentación de los trabajos realizados.</li>
        </ul>
        <h3>¿Cuánto cuesta un sistema contra incendios y qué incluye la cotización?</h3>
        <p>El precio depende del riesgo, superficie, altura, almacenamiento, demanda hidráulica y tecnología requerida. La cotización puede incluir ingeniería, cálculo hidráulico, bomba, cisterna, rociadores, hidrantes, detección, instalación, pruebas y documentación, según el alcance contratado. Para determinar el costo se requiere revisar los planos y las condiciones reales del inmueble.</p>
        <h3>¿Se puede calcular el precio únicamente con los metros cuadrados?</h3>
        <p>No. La superficie es un dato inicial, pero no determina por sí sola el costo de un sistema contra incendios.</p>
        <p>También deben revisarse la altura, ocupación, mercancías, riesgo, geometría, distribución de áreas, demanda hidráulica y condiciones de abastecimiento.</p>
        <p>Dos instalaciones con la misma superficie pueden requerir soluciones completamente diferentes.</p>
        <h3>¿La cotización incluye obra civil, pruebas y puesta en marcha?</h3>
        <p>Depende del alcance acordado. La propuesta debe identificar si contempla excavaciones, bases, adecuaciones de cuartos de bombas, pasos en muros, trabajos de tubería enterrada, instalación electromecánica, pruebas y puesta en marcha.</p>
        <p>Para evitar diferencias durante la ejecución, estos conceptos deben quedar especificados desde la etapa comercial.</p>
        <h3>¿Qué información necesita ID Industrial para preparar una propuesta?</h3>
        <p>Para evaluar un proyecto recomendamos compartir:</p>
        <ul class="servicio-lista-columnas">
          <li>Ubicación del inmueble.</li>
          <li>Tipo de instalación y actividad.</li>
          <li>Planos arquitectónicos disponibles.</li>
          <li>Superficie y altura aproximadas.</li>
          <li>Características del almacenamiento.</li>
          <li>Clasificación de riesgo, si está disponible.</li>
          <li>Sistema requerido o especificación del cliente.</li>
          <li>Infraestructura hidráulica existente.</li>
          <li>Capacidad de cisterna, si se conoce.</li>
          <li>Requerimientos de NFPA, FM Global o aseguradora.</li>
          <li>Alcance de instalación y documentación solicitada.</li>
        </ul>
        <?php $ctaEnlace('Comparte los planos de tu proyecto y solicita una propuesta técnica y económica'); ?>
        </div>
      </section>

      <section aria-labelledby="nom-002">
        <div class="banda__titulo">
        <h2 id="nom-002">NOM-002-STPS-2010 y prevención de incendios en centros de trabajo</h2>
        </div>
        <div class="banda__cuerpo">
        <?php /* CORRECCIÓN (Requisitos): la norma lleva enlace al DOF. El texto no cambia; los dos simulacros al año en riesgo alto se revisaron contra el numeral 5.7. */ ?>
        <p>La <?php echo $externo($nom002, 'NOM-002-STPS-2010'); ?> establece condiciones de seguridad para la prevención y protección contra incendios en los centros de trabajo.</p>
        <p>Incluye disposiciones relacionadas con clasificación del riesgo, medidas preventivas, equipos de protección, planes de atención a emergencias, capacitación y simulacros.</p>
        <p>La clasificación de riesgo alto debe revisarse con base en los criterios establecidos por la norma y las características reales del centro de trabajo.</p>
        <h3>¿Cuántas veces al año deben realizarse simulacros en centros de trabajo con riesgo alto?</h3>
        <p>La NOM-002-STPS-2010 contempla para centros de trabajo clasificados con riesgo de incendio alto la realización de simulacros al menos dos veces al año. Su planeación debe considerar los escenarios de emergencia, las características del inmueble, la participación del personal y el registro de resultados, además de cualquier disposición adicional aplicable.</p>
        <h3>¿Qué procedimiento deben seguir trabajadores y visitantes ante un incendio?</h3>
        <p>El procedimiento de evacuación o repliegue debe estar definido en el plan de atención a emergencias del centro de trabajo.</p>
        <p>De manera general, debe contemplar:</p>
        <ol>
          <li>Identificación y notificación del evento.</li>
          <li>Activación de alarmas y comunicación interna.</li>
          <li>Aplicación del procedimiento de evacuación o repliegue.</li>
          <li>Desplazamiento por rutas establecidas.</li>
          <li>Apoyo a visitantes y personas que requieran asistencia.</li>
          <li>Concentración en puntos de reunión o zonas seguras definidas.</li>
          <li>Verificación de personal y reporte de personas faltantes.</li>
          <li>Comunicación con servicios de emergencia.</li>
          <li>Retorno únicamente cuando exista autorización.</li>
        </ol>
        <p>La decisión de evacuar o replegarse debe corresponder al escenario, al plan del inmueble y a las instrucciones de los responsables y autoridades.</p>
        <h3>¿Cuáles son las responsabilidades de una brigada contra incendio?</h3>
        <p>Las funciones deben estar definidas en el plan de emergencia y corresponder a la capacitación de cada integrante.</p>
        <p>Entre las responsabilidades habituales se encuentran identificar condiciones de riesgo, comunicar emergencias, apoyar evacuaciones, conocer los equipos disponibles, participar en simulacros, registrar incidentes y colaborar con los servicios de emergencia.</p>
        <p>La brigada debe intervenir únicamente dentro de sus capacidades y condiciones seguras. No debe exponerse al combate de un incendio que supere su preparación o los recursos disponibles.</p>
        <h3>¿Cómo capacitar a una brigada para utilizar hidrantes y gabinetes contra incendio?</h3>
        <p>La capacitación debe considerar los equipos instalados, las conexiones, mangueras, válvulas, presiones, procedimientos internos y riesgos de operación.</p>
        <p>El personal debe conocer cuándo utilizar un hidrante, cómo activar el procedimiento correspondiente y en qué circunstancias debe priorizarse la evacuación y la intervención de servicios especializados.</p>
        <p>La instalación del sistema y la capacitación de brigadas son actividades distintas. Si se requiere capacitación con constancia, deben definirse el proveedor, instructor, contenido y alcance de esa contratación.</p>
        </div>
      </section>

      <section aria-labelledby="mantenimiento">
        <div class="banda__titulo">
        <h2 id="mantenimiento">Inspección y mantenimiento de sistemas contra incendios</h2>
        </div>
        <div class="banda__cuerpo">
        <p>La confiabilidad de una instalación requiere actividades de inspección, pruebas y mantenimiento de acuerdo con los componentes instalados, especificaciones del fabricante y normas aplicables.</p>
        <p>En una instalación pueden requerirse revisiones de bombas, controladores, válvulas, tuberías, rociadores, hidrantes, dispositivos de alarma y sistemas de mitigación.</p>
        <p>La NFPA 25 es una referencia para inspección, prueba y mantenimiento de sistemas hidráulicos de protección contra incendios, cuando sea el criterio aplicable al proyecto.</p>
        <h3>¿Cada cuánto deben probarse las bombas y los rociadores?</h3>
        <p>No existe una periodicidad única para todos los componentes. Las frecuencias y procedimientos dependen del tipo de equipo, las disposiciones aplicables, las recomendaciones del fabricante y los criterios de mantenimiento adoptados para el inmueble.</p>
        <p>Las bombas, válvulas, rociadores, hidrantes y dispositivos de alarma requieren procedimientos diferenciados. La programación debe documentarse en el plan de mantenimiento correspondiente.</p>
        <h3>¿Quién entrega la bitácora para auditorías de protección contra incendios?</h3>
        <p>La documentación debe registrar las inspecciones, pruebas, mantenimientos, incidentes y acciones correctivas que correspondan al sistema.</p>
        <p>ID Industrial contempla, de acuerdo con el alcance contratado, la actualización de planos, entrega de memorias técnicas y documentación de los trabajos ejecutados.</p>
        <p>Para el seguimiento operativo, Bitácora ID permite organizar información de incidentes, falsas alarmas, activaciones reales y mantenimiento preventivo y correctivo, conforme a los equipos y funcionalidades implementados.</p>
        <h3>Planos actualizados y memorias técnicas del proyecto ejecutado</h3>
        <p>Para los responsables de ingeniería, compras, Seguridad Industrial y mantenimiento, la documentación de cierre facilita la recepción y el seguimiento de la instalación.</p>
        <p>Los entregables que pueden contemplarse son:</p>
        <ul>
          <li>Actualización de planos del sistema instalado.</li>
          <li>Elaboración y entrega de memorias técnicas.</li>
          <li>Documentación de los trabajos realizados.</li>
          <li>Información de los equipos instalados.</li>
          <li>Registros de pruebas y actividades incluidas en el alcance.</li>
          <li>Seguimiento de mantenimiento mediante Bitácora ID, cuando corresponda.</li>
        </ul>
        <?php $ctaEnlace('Solicita una revisión técnica y documental de tu sistema'); ?>
        </div>
      </section>

      <section aria-labelledby="bitacora-id">
        <div class="banda__titulo">
        <h2 id="bitacora-id">Trazabilidad de incidentes, falsas alarmas y mantenimiento mediante Bitácora ID</h2>
        </div>
        <div class="banda__cuerpo">
        <p>La operación de un sistema contra incendios requiere conocer sus eventos, actividades de mantenimiento y condiciones de funcionamiento.</p>
        <p>Bitácora ID es una aplicación para iOS y Android desarrollada para facilitar el seguimiento de información relacionada con los sistemas instalados y apoyar a responsables de seguridad y brigadas de emergencia.</p>
        <h3>¿Qué información permite consultar Bitácora ID?</h3>
        <ul>
          <li>Registro y consulta de incidentes.</li>
          <li>Historial de falsas alarmas y activaciones reales.</li>
          <li>Bitácora de mantenimiento preventivo y correctivo.</li>
          <li>Respaldo documental de actividades.</li>
          <li>Notificaciones de emergencias a responsables y brigadas configuradas.</li>
          <li>Visibilidad de elementos instalados mediante IIoT, de acuerdo con los equipos, conectividad e integración disponibles.</li>
        </ul>
        <p>La disponibilidad de información en tiempo real depende de los dispositivos instalados, interfaces, conectividad y configuración de cada proyecto.</p>
        <h3>Bitácora ID como apoyo para responsables de Seguridad Industrial</h3>
        <p>La aplicación está orientada a responsables de Seguridad e Higiene, EHS, brigadas de emergencia, brigadas de evacuación y personal de mantenimiento que necesita dar seguimiento a los eventos relacionados con los sistemas contra incendios.</p>
        <p>La organización de registros y actividades puede apoyar la preparación documental para procesos de revisión y gestión ante Protección Civil.</p>
        <p>Bitácora ID no sustituye dictámenes, inspecciones, pruebas, certificaciones ni decisiones de la autoridad competente. Tampoco garantiza por sí sola la obtención de un Vo.Bo.</p>
        <?php $ctaEnlace('Solicita una demostración de Bitácora ID', idindustrial_enlace_cotizar($basePath, 'bitacora')); ?>
        <?php idindustrial_banner([
          'pagina' => 'bitacora',
          'imagen' => 'assets/img/bitacora-id-app-mantenimiento-industrial.webp',
          'ancho' => 1920,
          'alto' => 500,
          'alt' => 'Conoce Bitácora ID y cómo te apoya en el mantenimiento: estructuras de una subestación eléctrica',
          'titulo' => 'Bitácora ID',
          'texto' => 'Incidentes, falsas alarmas y mantenimiento de tus sistemas, en tu celular.',
          'enlace' => 'Conoce Bitácora ID, la app de seguimiento de incidentes y mantenimiento',
          'sizes' => '(max-width: 1100px) calc(100vw - 40px), 760px',
        ], $basePath); ?>
        </div>
      </section>

      <section aria-labelledby="experiencia">
        <div class="banda__titulo">
        <h2 id="experiencia">Experiencia técnica en instalaciones para empresas y organizaciones</h2>
        </div>
        <div class="banda__cuerpo">
        <p>La capacidad de ejecución de ID Industrial se refleja en proyectos que abarcan infraestructura tecnológica, sistemas de seguridad, instalaciones especializadas y soluciones de ingeniería.</p>
        <p>Esta experiencia permite comprender la coordinación que requieren las instalaciones industriales y corporativas, donde participan áreas de ingeniería, construcción, mantenimiento, compras, TIC y Seguridad Industrial.</p>
        <div class="servicio-tipos">
          <section>
            <h3>Samsung EA</h3>
            <ul>
              <li>Sistema de alarmas contra incendios.</li>
              <li>Sistema de mitigación de incendios a base de gases.</li>
            </ul>
          </section>
          <section>
            <h3>Daechang</h3>
            <ul>
              <li>Sistema de alarmas contra incendios.</li>
              <li>CCTV.</li>
              <li>Cableado estructurado.</li>
              <li>Servidores.</li>
              <li>Diseño, equipamiento e instalación de site.</li>
              <li>Póliza de mantenimiento de equipo de cómputo.</li>
            </ul>
          </section>
          <section>
            <h3>Hansol Technics</h3>
            <ul>
              <li>Sistema de alarma contra incendios.</li>
              <li>CCTV industrial.</li>
              <li>Equipo de ambientación industrial.</li>
            </ul>
          </section>
        </div>
        <h3>Cuadrillas responsables y con experiencia</h3>
        <p>La ejecución de instalaciones industriales requiere personal que conozca las condiciones de trabajo en planta, la coordinación con otras especialidades y los procedimientos de seguridad del inmueble.</p>
        <p>ID Industrial cuenta con cuadrillas responsables y experimentadas para ejecutar los trabajos de acuerdo con el alcance y las condiciones del proyecto.</p>
        <h3>Documentación técnica de los trabajos realizados</h3>
        <p>Además de la instalación, ID Industrial contempla la actualización de planos y entrega de memorias técnicas conforme al alcance contratado.</p>
        <p>Esto permite que el cliente cuente con información del sistema ejecutado para su operación, mantenimiento y procesos de revisión.</p>
        </div>
      </section>

      <section aria-labelledby="bajio">
        <div class="banda__titulo">
        <h2 id="bajio">Instalación de sistemas contra incendios en parques industriales del Bajío</h2>
        </div>
        <div class="banda__cuerpo">
        <p>La base operativa de ID Industrial se encuentra en Querétaro, Qro. Desde esta ubicación se evalúan proyectos industriales y corporativos en un radio aproximado de 100 km, sujeto a la ubicación y condiciones de ejecución.</p>
        <?php /* CORRECCIÓN (Requisitos): seis H3 de una línea cada uno; se juntan en una lista con el mismo texto. */ ?>
        <dl class="servicio-opciones">
          <?php foreach ($localidades as [$lugar, $texto]): ?>
            <div>
              <dt><?php echo htmlspecialchars($lugar); ?></dt>
              <dd><?php echo htmlspecialchars($texto); ?></dd>
            </div>
          <?php endforeach; ?>
        </dl>
        <p>La atención de cada localidad se confirma según la ubicación precisa, características del inmueble, alcance de ingeniería y condiciones de ejecución.</p>
        <?php $ctaEnlace('Consulta la cobertura para tu proyecto industrial'); ?>
        </div>
      </section>

      <section aria-labelledby="cotizacion" class="servicio-cotiza">
        <div class="banda__titulo">
        <h2 id="cotizacion">Cotiza tu sistema contra incendios en Querétaro y el Bajío</h2>
        </div>
        <div class="banda__cuerpo">
        <p>¿Estás construyendo una nave industrial, ampliando una planta productiva o desarrollando un edificio corporativo, hospital o data center?</p>
        <p>En ID Industrial podemos evaluar los requerimientos de protección y mitigación contra incendios de tu instalación y preparar una propuesta técnica y económica conforme al alcance del proyecto.</p>
        <p>Nuestra propuesta integra experiencia en instalaciones industriales y corporativas, cuadrillas con experiencia, documentación técnica y Bitácora ID para el seguimiento operativo de los sistemas compatibles.</p>
        <?php $cta('Cotizar proyecto industrial'); ?>
        </div>
      </section>
<?php $articulo = ob_get_clean(); ?>

  <div class="servicio-cuerpo">
    <article class="servicio-articulo servicio-bandas">
<?php echo $articulo; ?>
    </article>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

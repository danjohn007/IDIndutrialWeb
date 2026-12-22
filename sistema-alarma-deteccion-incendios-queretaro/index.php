<?php
// Alarmas incendio (01-PLAN, paso 3). Molde: instalacion-camaras-seguridad-queretaro/.
// Texto: «Detección de Incendios ID industrial Nov2026.pdf», sin reescribirlo. Cada cambio al texto
// lleva un comentario CORRECCIÓN y está en docs/web-nueva/correcciones/alarmas-incendio.md.
// Conflicto con Sistemas contraincendios (00-QUE-PIDEN §3.3): aquí, en H2, H3 y botones, siempre
// «detección y alarma contra incendios».
$basePath = '../';
$assetUrlBase = 'https://idindustrial.com.mx/';
$canonicalUrl = 'https://idindustrial.com.mx/sistema-alarma-deteccion-incendios-queretaro/';

// CORRECCIÓN (Requisitos): title de 81 caracteres y description sin redactar.
$title = 'Sistemas de detección de incendios en Querétaro | ID Industrial';
$description = 'Ingeniería e instalación de sistemas de detección y alarma contra incendios para naves industriales, hospitales y corporativos en Querétaro.';
$actualizado = ['2026-12-15', '15 de diciembre de 2026'];

require_once __DIR__ . '/../includes/datos.php';
require_once __DIR__ . '/../includes/paginas.php';
require_once __DIR__ . '/../includes/banner.php';

$migas = [
  ['nombre' => 'Inicio', 'ruta' => ''],
  ['nombre' => 'Alarmas incendio'],
];

// Portada: imágenes 7, 8 y 9 de 00-QUE-PIDEN §5, con el texto quemado.
$slides = [
  ['imagen' => 'assets/img/sistema-deteccion-incendios-queretaro.webp', 'alt' => 'Ingeniería para instalaciones industriales: ingeniero revisa el manómetro de un sistema contra incendios'],
  ['imagen' => 'assets/img/alarma-contra-incendios-queretaro.webp', 'alt' => 'Tecnología de última generación: estación manual de alarma contra incendios'],
  ['imagen' => 'assets/img/instalacion-alarma-contra-incendios-oficinas-corporativas.webp', 'alt' => 'Hospitales, edificios corporativos y oficinas: gabinete de hidrante y extintores en un pasillo'],
];

$especificaciones = [
  ['Tecnología', 'Haz óptico proyectado, transmisor-receptor o unidad reflectora'],
  ['Alcance', 'Distancia mínima y máxima autorizada por el fabricante'],
  ['Cobertura', 'Ancho y área de cobertura conforme a la instalación'],
  ['Alimentación', 'Tensión de operación y consumo eléctrico'],
  ['Señales', 'Contactos o interfaces de alarma y falla'],
  ['Sensibilidad', 'Umbrales y ajustes disponibles para el modelo'],
  ['Alineación', 'Método de alineación y tolerancias admitidas'],
  ['Ambiente', 'Temperatura, humedad y condiciones de operación'],
  ['Protección', 'Grado IP, si aplica al modelo'],
  ['Integración', 'Compatibilidad con paneles y módulos de interfaz'],
  ['Supervisión', 'Detección de fallas, obstrucción o pérdida de señal, según el modelo'],
  ['Mantenimiento', 'Procedimiento de limpieza, inspección y pruebas'],
  ['Aprobaciones', 'Certificaciones y normas declaradas en la ficha del fabricante'],
];

$enlaceCotizar = idindustrial_enlace_cotizar($basePath, 'incendios');
// Botón grande para las llamadas principales; enlace de texto para las de cada marca o equipo.
$cta = static function (string $texto) use ($enlaceCotizar): void {
  echo '<p class="servicio-cta"><a class="button button--primary" href="' . htmlspecialchars($enlaceCotizar) . '">' . htmlspecialchars($texto) . '</a></p>';
};
$ctaEnlace = static function (string $texto) use ($enlaceCotizar): void {
  echo '<p class="servicio-cta-enlace"><a href="' . htmlspecialchars($enlaceCotizar) . '">' . htmlspecialchars($texto) . '</a></p>';
};
$imagenPrincipal = idindustrial_datos()['url'] . $slides[0]['imagen'];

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
    'name' => 'Sistemas de detección y alarma contra incendios',
    'serviceType' => 'Detección y alarma contra incendios',
    'description' => $description,
    'provider' => ['@id' => idindustrial_id_org()],
    'areaServed' => [
      ['@type' => 'City', 'name' => 'Querétaro'],
      ['@type' => 'Place', 'name' => 'Bajío'],
    ],
    'hasOfferCatalog' => [
      '@type' => 'OfferCatalog',
      'name' => 'Detección y alarma contra incendios',
      'itemListElement' => array_map(
        static fn(string $servicio): array => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $servicio]],
        [
          'Instalación de sistemas de detección y alarma contra incendios',
          'Detectores de humo por haz proyectado (PhotoBeams)',
          'Planos, memorias técnicas y documentación de instalaciones contra incendios',
        ]
      ),
    ],
  ],
];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="inicio" class="servicio">
  <section class="portada" aria-label="Imágenes de detección y alarma contra incendios">
    <div class="container">
      <div class="portada__carrusel" data-carousel tabindex="0" aria-roledescription="carrusel" aria-label="Imágenes de detección y alarma contra incendios; usa las flechas del teclado para cambiar">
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
      <h1>Sistemas de detección y alarma contra incendios en Querétaro</h1>
      <?php /* CORRECCIÓN (Requisitos): el H2 que sigue al H1 es un subtítulo; va como párrafo. */ ?>
      <p class="servicio-intro__lema">Ingeniería, instalación y monitoreo inteligente para naves industriales, hospitales y corporativos.</p>
      <div class="servicio-intro__acciones">
        <?php /* CORRECCIÓN (Requisitos): el botón decía «Cotizar sistema contra incendios». */ ?>
        <a class="button button--primary" href="<?php echo htmlspecialchars($enlaceCotizar); ?>">Cotizar sistema de detección y alarma contra incendios</a>
        <a class="button button--ghost" href="https://wa.me/<?php echo htmlspecialchars(idindustrial_datos()['whatsapp']); ?>?text=<?php echo rawurlencode('Hola ID Industrial, quiero cotizar un sistema de detección y alarma contra incendios'); ?>" target="_blank" rel="noopener">Escribir por WhatsApp</a>
      </div>
      <p class="servicio-fecha">Actualizado el <time datetime="<?php echo $actualizado[0]; ?>"><?php echo $actualizado[1]; ?></time></p>
    </div>
  </section>

  <div class="servicio-presentacion">
    <div class="container servicio-presentacion__rejilla">
      <div class="servicio-presentacion__texto">
        <p>En ID Industrial desarrollamos proyectos de ingeniería e instalación de sistemas de detección y alarma contra incendios para plantas productivas, naves industriales, parques industriales, oficinas corporativas, hospitales, universidades, centros de investigación y desarrollos comerciales.</p>
      </div>
      <div class="servicio-presentacion__lado">
        <p>Integramos paneles de alarma, detectores de humo y temperatura, dispositivos de notificación y soluciones de detección por haz proyectado —PhotoBeams— de acuerdo con las características del inmueble y las especificaciones técnicas del proyecto.</p>
        <?php /* CORRECCIÓN (Requisitos): «Trabajamos y estamos certificados con marcas…»: la certificación no está respaldada. */ ?>
        <p>Trabajamos con marcas como Fire-Lite de Honeywell, HikFire de Hikvision y Hochiki, además de alternativas de equipos disponibles a través de nuestros principales proveedores: Syscom y ADISES.</p>
        <p>Nuestra propuesta integra ingeniería, instalación mediante cuadrillas con experiencia, actualización de planos, memorias técnicas y Bitácora ID para el seguimiento operativo de los sistemas instalados.</p>
        <p><strong>¿Tu empresa está construyendo, ampliando o adecuando una instalación en Querétaro?</strong> Solicita una propuesta técnica y económica para tu sistema de detección y alarma contra incendios.</p>
      </div>
    </div>
  </div>

<?php ob_start(); ?>
      <section aria-labelledby="empresa">
        <div class="banda__titulo">
        <?php /* CORRECCIÓN (Requisitos): sin etiqueta en el PDF y decía «sistemas contra incendios». */ ?>
        <h2 id="empresa">Empresa instaladora de sistemas de detección y alarma contra incendios en Querétaro</h2>
        </div>
        <div class="banda__cuerpo">
        <p><strong>¿Qué empresa instala sistemas de detección y alarma contra incendios en Querétaro?</strong> ID Industrial desarrolla proyectos de ingeniería e instalación de sistemas de detección y alarma contra incendios para plantas productivas, naves industriales, hospitales, oficinas corporativas y otros inmuebles. Su propuesta integra equipos especializados, cuadrillas con experiencia, documentación técnica y Bitácora ID para el seguimiento de los sistemas instalados.</p>
        <?php $cta('Solicitar propuesta para mi instalación'); ?>
        </div>
      </section>

      <section aria-labelledby="marcas">
        <div class="banda__titulo">
        <h2 id="marcas">Equipos y marcas para sistemas de detección de incendios</h2>
        </div>
        <div class="banda__cuerpo">
        <p>La selección de equipos es una decisión técnica y de compras: debe considerar la aplicación, compatibilidad entre componentes, arquitectura del sistema, disponibilidad de suministro, documentación del fabricante y necesidades de mantenimiento.</p>
        <p>En ID Industrial consideramos alternativas de marcas especializadas para desarrollar propuestas de detección y alarma contra incendios.</p>
        <h3>Fire-Lite de Honeywell — Paneles y sistemas de alarma contra incendios</h3>
        <p>Fire-Lite de Honeywell es una de las marcas contempladas para proyectos de detección y alarma contra incendios.</p>
        <p>La selección de paneles, detectores, módulos y dispositivos asociados debe realizarse verificando:</p>
        <ul>
          <li>Modelo y capacidad del panel.</li>
          <li>Tecnología de detección compatible.</li>
          <li>Número de circuitos o lazos admitidos por el modelo.</li>
          <li>Capacidad de direccionamiento, cuando corresponda.</li>
          <li>Compatibilidad de detectores, módulos y dispositivos de notificación.</li>
          <li>Interfaces de comunicación y supervisión disponibles.</li>
          <li>Requerimientos de alimentación y respaldo.</li>
          <li>Documentación y aprobaciones aplicables al modelo.</li>
        </ul>
        <?php $ctaEnlace('Cotizar paneles Fire-Lite y componentes compatibles'); ?>
        <h3>HikFire de Hikvision — Soluciones de detección y alarma</h3>
        <p>Consideramos soluciones HikFire de Hikvision para proyectos que requieren equipos de detección y alarma contra incendios.</p>
        <p>La propuesta debe identificar los modelos específicos, su arquitectura, dispositivos compatibles, interfaces disponibles y documentación técnica del fabricante.</p>
        <?php $ctaEnlace('Solicitar cotización de equipos HikFire'); ?>
        <h3>Hochiki — Dispositivos de detección y alarma</h3>
        <p>Hochiki es una marca especializada en tecnología de detección y alarma contra incendios.</p>
        <p>Para cada proyecto se debe verificar la familia de productos, tecnología de detección, compatibilidad con el panel seleccionado y especificaciones de instalación.</p>
        <?php $ctaEnlace('Cotizar equipos Hochiki'); ?>
        </div>
      </section>

      <section aria-labelledby="photobeams">
        <div class="banda__titulo">
        <h2 id="photobeams">PhotoBeams: Detectores de humo por haz proyectado para plantas industriales</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Los PhotoBeams, también conocidos como detectores de humo por haz proyectado, son dispositivos que permiten detectar la presencia de humo mediante la supervisión de un haz óptico entre un transmisor y un receptor, o mediante una unidad reflectora, según la tecnología del fabricante.</p>
        <p>Son una alternativa que debe evaluarse en instalaciones con grandes espacios interiores, techos elevados o condiciones arquitectónicas en las que la selección de detectores puntuales requiere un análisis específico.</p>
        <p>Para empresas transnacionales, gerencias de proyectos, responsables de Seguridad Industrial y áreas de TIC, la selección de estos dispositivos debe considerar tanto la cobertura de detección como la integración con el sistema general de alarma.</p>
        <h3>¿Por qué cotizar PhotoBeams para una nave industrial?</h3>
        <p>En plantas productivas, centros logísticos y almacenes industriales, la altura, geometría y distribución del inmueble influyen directamente en la selección del sistema de detección.</p>
        <p>Un detector de humo por haz proyectado puede ser una alternativa cuando la aplicación y las condiciones del espacio son compatibles con las especificaciones del fabricante.</p>
        <p>Antes de seleccionar un equipo deben revisarse:</p>
        <ul>
          <li>Altura de instalación y geometría del techo.</li>
          <li>Distancia máxima permitida entre transmisor y receptor, o entre detector y reflector.</li>
          <li>Ancho de cobertura y separación entre haces conforme al diseño.</li>
          <li>Presencia de estructuras, trabes, racks, grúas u obstáculos.</li>
          <li>Condiciones ambientales, polvo, vapor y posibles interferencias ópticas.</li>
          <li>Movimiento estructural o vibraciones que puedan afectar la alineación.</li>
          <li>Accesibilidad para instalación, alineación, pruebas y mantenimiento.</li>
          <li>Compatibilidad de la salida de alarma y falla con el panel de detección.</li>
          <li>Requerimientos de alimentación, cableado y supervisión.</li>
          <li>Aprobaciones y certificaciones del modelo para la aplicación requerida.</li>
        </ul>
        <h3>Especificaciones técnicas que deben compararse al comprar un PhotoBeam</h3>
        <p>Para una evaluación de compras e ingeniería, recomendamos solicitar una ficha comparativa que incluya los siguientes parámetros:</p>
        <table class="servicio-tabla">
          <caption>Ficha comparativa de un PhotoBeam</caption>
          <thead>
            <tr>
              <th scope="col">Parámetro</th>
              <th scope="col">Especificación que debe confirmarse</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($especificaciones as [$parametro, $especificacion]): ?>
              <tr>
                <th scope="row"><?php echo htmlspecialchars($parametro); ?></th>
                <td><?php echo htmlspecialchars($especificacion); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <p><strong>Importante:</strong> los valores numéricos de alcance, tensión, sensibilidad, temperatura y protección no son universales. Deben tomarse de la ficha técnica del fabricante y del modelo que se cotice. No deben trasladarse especificaciones de una marca a otra.</p>
        <h3>PhotoBeams para plantas productivas y parques industriales en Querétaro</h3>
        <p>En ID Industrial podemos evaluar la incorporación de detectores de humo por haz proyectado dentro de proyectos de detección y alarma contra incendios para instalaciones industriales.</p>
        <p>La propuesta debe considerar los planos, alturas, distribución de áreas, condiciones ambientales, ubicación de los dispositivos y compatibilidad con el panel de alarma.</p>
        <?php $ctaEnlace('Cotizar PhotoBeams para planta industrial'); ?>
        <p><strong>¿Dónde cotizar detectores PhotoBeam para plantas industriales en Querétaro?</strong> ID Industrial recibe solicitudes para evaluar e integrar detectores de humo por haz proyectado en proyectos industriales. Para cotizar se requiere conocer la altura del inmueble, distancias de instalación, geometría del espacio, condiciones ambientales, modelo solicitado y compatibilidad con el panel de alarma contra incendios.</p>
        <?php $cta('Solicitar cotización de PhotoBeams'); ?>
        </div>
      </section>

      <section aria-labelledby="proyectos-corporativos">
        <div class="banda__titulo">
        <?php /* CORRECCIÓN (Requisitos, §3.3): decía «sistemas contra incendios». */ ?>
        <h2 id="proyectos-corporativos">Ingeniería e instalación de sistemas de detección y alarma contra incendios para proyectos corporativos</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Un proyecto de detección y alarma contra incendios debe responder a las condiciones reales de la instalación y a los requerimientos definidos por ingeniería, construcción, Seguridad Industrial, mantenimiento y TIC.</p>
        <p>En ID Industrial integramos la selección de equipos, instalación y documentación técnica para proyectos nuevos, ampliaciones y adecuaciones.</p>
        <h3>Servicios de ingeniería e instalación de ID Industrial Querétaro</h3>
        <ul>
          <li>Instalación de sistemas de detección y alarma contra incendios.</li>
          <li>Integración de paneles, detectores y dispositivos de notificación.</li>
          <li>Evaluación de soluciones de detección por haz proyectado.</li>
          <li>Incorporación de PhotoBeams conforme a las especificaciones del proyecto.</li>
          <li>Actualización de planos del sistema instalado.</li>
          <li>Elaboración y entrega de memorias técnicas.</li>
          <li>Documentación de los trabajos realizados.</li>
          <li>Seguimiento de actividades relacionadas con mantenimiento mediante nuestra exclusiva app Bitácora ID (disponible para iOS y Android).</li>
        </ul>
        </div>
      </section>

      <section aria-labelledby="bajio">
        <div class="banda__titulo">
        <?php /* CORRECCIÓN (Requisitos, §3.3): decía «Instalación de Sistemas Contra Incendios…», con mayúsculas. */ ?>
        <h2 id="bajio">Instalación de sistemas de detección y alarma contra incendios en Querétaro y el Bajío</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Atendemos solicitudes de proyectos para instalaciones industriales, comerciales y corporativas en Querétaro y la región del Bajío.</p>
        <p>La disponibilidad para cada ubicación se confirma de acuerdo con el proyecto, su alcance y las condiciones de ejecución.</p>
        <h3>Empresa de instalación de alarmas contra incendios en el Bajío</h3>
        <p>ID Industrial recibe solicitudes de cotización para sistemas de detección y alarma contra incendios en Querétaro y la región del Bajío. La atención de cada proyecto se confirma según la ubicación, características del inmueble, alcance de instalación y requerimientos técnicos.</p>
        </div>
      </section>

      <section aria-labelledby="tipos-de-inmueble">
        <div class="banda__titulo">
        <?php /* CORRECCIÓN (§3.3): en este H2 y en dos H3 decía «sistemas contra incendios». */ ?>
        <h2 id="tipos-de-inmueble">Sistemas de detección y alarma contra incendios para naves industriales, hospitales y corporativos</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Desarrollamos propuestas de detección y alarma contra incendios para distintos tipos de inmuebles, considerando sus condiciones constructivas, áreas operativas y requerimientos de protección.</p>
        <div class="servicio-tipos">
          <section>
            <h3>Instalación de alarmas contra incendios para plantas productivas y parques industriales</h3>
            <p>Las plantas productivas requieren evaluar la tecnología de detección según sus procesos, distribución, altura, condiciones ambientales y operación.</p>
            <p>En estos proyectos pueden considerarse detectores puntuales, dispositivos de notificación, paneles de alarma y PhotoBeams, cuando la aplicación sea adecuada para esta tecnología.</p>
          </section>
          <section>
            <h3>Sistemas de detección de incendios para naves industriales</h3>
            <p>Propuestas para áreas de producción, almacenamiento, oficinas y espacios técnicos.</p>
            <p>La selección de dispositivos debe considerar alturas, obstáculos, condiciones ambientales y distribución de las áreas.</p>
          </section>
          <section>
            <h3>Instalación de alarmas contra incendios para oficinas corporativas</h3>
            <p>Soluciones de detección y notificación para edificios administrativos, oficinas y corporativos en construcción o adecuación.</p>
          </section>
          <section>
            <h3>Sistemas de detección y alarma contra incendios para hospitales y centros médicos</h3>
            <p>Proyectos de detección y alarma para instalaciones hospitalarias, considerando las características de cada área, continuidad operativa y requerimientos técnicos definidos por el proyecto.</p>
            <?php $ctaEnlace('Cotizar sistema para hospital'); ?>
          </section>
          <section>
            <h3>Instalación de sistemas de detección y alarma contra incendios para universidades y centros de investigación</h3>
            <p>Soluciones para edificios académicos, laboratorios, centros de investigación y espacios especializados. La selección de equipos debe considerar el uso de las áreas, condiciones ambientales y necesidades de integración.</p>
          </section>
          <section>
            <h3>Sistemas de detección para centros y plazas comerciales en construcción</h3>
            <p>Evaluación e instalación de sistemas de detección y alarma para proyectos comerciales, considerando locales, áreas comunes, circulaciones, cuartos técnicos y etapas de construcción.</p>
          </section>
        </div>
        <?php /* CORRECCIÓN (Requisitos): la empresa no responde «¿Cuál es la mejor empresa…?» sobre sí misma; y «amplio portafolio» no tiene respaldo. */ ?>
        <p><strong>¿Qué experiencia tiene ID Industrial en hospitales, universidades y corporativos?</strong> ID Industrial desarrolla propuestas de ingeniería e instalación para hospitales, universidades, centros de investigación, oficinas corporativas y desarrollos comerciales. El alcance se determina con base en los planos, uso del inmueble, características constructivas y especificaciones técnicas del proyecto.</p>
        <p>Estos son algunos de los proyectos que hemos desarrollado:</p>
        <h3>Samsung EA</h3>
        <p>Instalación de un sistema de alarmas contra incendios, incluyendo photobeams, app IIoT y renovación de sistema de mitigación de incendios en subestaciones eléctricas (2026).</p>
        <?php idindustrial_banner([
          'pagina' => 'contraincendios',
          'imagen' => 'assets/img/ingenieria-proteccion-contra-incendios-queretaro.webp',
          'ancho' => 1920,
          'alto' => 500,
          'alt' => 'Ingeniería de mitigación de incendios para naves industriales: ingeniero frente a tablero de control',
          'titulo' => 'Ingeniería de mitigación de incendios',
          'enlace' => 'Conoce nuestros sistemas contra incendios y de mitigación',
          'sizes' => '(max-width: 1100px) calc(100vw - 40px), 760px',
        ], $basePath); ?>
        <h3>Daechang</h3>
        <p>Instalación de un sistema de alarmas contra incendios con photobeams, CCTV con 90 cámaras instaladas, diseño, instalación de Site, cableado estructurado, control de accesos (2021-2026).</p>
        <h3>Hansol Technics</h3>
        <p>Proyecto relacionado con la instalación de un sistema de alarma contra incendios, sistema CCTV, sonido ambiental, control de accesos (2026).</p>
        <?php idindustrial_banner([
          'pagina' => 'control-accesos',
          'imagen' => 'assets/img/control-acceso-oficinas-corporativas-torniquetes.webp',
          'ancho' => 1920,
          'alto' => 500,
          'alt' => 'Biometría, torniquetes y CCTV para oficinas corporativas: terminal de reconocimiento facial junto a torniquetes',
          'titulo' => 'Control de acceso coordinado con la alarma contra incendios',
          'texto' => 'Qué pasa con las puertas controladas electrónicamente cuando suena la alarma.',
          'enlace' => 'Conoce cómo integramos el control de acceso con la alarma contra incendios',
          'sizes' => '(max-width: 1100px) calc(100vw - 40px), 760px',
          'ancla' => 'alarma-incendios',
        ], $basePath); ?>
        </div>
      </section>

      <section aria-labelledby="proveedores">
        <div class="banda__titulo">
        <h2 id="proveedores">Nuestros principales proveedores: Syscom y ADISES</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Para el suministro de equipos y componentes de nuestros proyectos trabajamos principalmente con Syscom y ADISES.</p>
        <p>Estos proveedores complementan las alternativas de marcas y soluciones que podemos considerar para proyectos de detección y alarma contra incendios.</p>
        <h3>SYSCOM</h3>
        <p>Proveedor de tecnología y equipos para proyectos de seguridad y sistemas especializados.</p>
        <?php /* CORRECCIÓN (Requisitos): «…consideradas en el portafolio del PDF…» es texto interno. */ ?>
        <p>Entre las marcas relacionadas con las soluciones que consideramos se encuentran Honeywell, Bosch e Hikvision. La disponibilidad de cada producto y modelo debe confirmarse al cotizar.</p>
        <h3>ADISES</h3>
        <p>Proveedor que complementa las alternativas de suministro para proyectos de detección y alarma contra incendios.</p>
        <?php /* CORRECCIÓN (Requisitos): «…mencionadas en el documento de referencia…» es texto interno. */ ?>
        <p>Entre las marcas que maneja se encuentran Johnson Controls, Kidde, Siemens y Notifier. La disponibilidad vigente debe validarse con el proveedor.</p>
        <h3>Marcas contempladas para proyectos de detección y alarma</h3>
        <ul>
          <li>Fire-Lite de Honeywell.</li>
          <li>HikFire de Hikvision.</li>
          <li>Hochiki.</li>
          <li>Bosch.</li>
          <li>Otras alternativas sujetas a especificación, compatibilidad y disponibilidad.</li>
        </ul>
        <p>La selección final debe considerar la arquitectura del sistema, compatibilidad entre dispositivos, documentación del fabricante y condiciones de suministro.</p>
        </div>
      </section>

      <section aria-labelledby="bitacora-id">
        <div class="banda__titulo">
        <?php /* CORRECCIÓN (§3.3): decía «…de sistemas contra incendios». */ ?>
        <h2 id="bitacora-id">Bitácora ID para el seguimiento operativo de sistemas de detección y alarma contra incendios</h2>
        </div>
        <div class="banda__cuerpo">
        <p>La operación de un sistema de detección y alarma requiere visibilidad de sus eventos, incidentes y actividades de mantenimiento.</p>
        <p>Bitácora ID es nuestra aplicación para iOS y Android, desarrollada para proporcionar trazabilidad y seguimiento de información relacionada con los sistemas instalados.</p>
        <h3>Funcionalidades de Bitácora ID</h3>
        <ul>
          <li>Registro y consulta de incidentes.</li>
          <li>Historial de falsas alarmas y activaciones reales.</li>
          <li>Bitácora de mantenimiento preventivo y correctivo.</li>
          <li>Respaldo documental de actividades.</li>
          <li>Notificaciones de emergencias para apoyar la comunicación con brigadas internas y responsables de seguridad.</li>
          <li>Visibilidad de elementos instalados mediante IIoT, de acuerdo con los equipos, conectividad e integración disponibles.</li>
        </ul>
        <p>La disponibilidad de información en tiempo real depende de los dispositivos instalados, conectividad, interfaces y configuración implementada en cada proyecto.</p>
        <?php idindustrial_banner([
          'pagina' => 'bitacora',
          'imagen' => 'assets/img/bitacora-id-seguimiento-sistema-incendios.webp',
          'ancho' => 1920,
          'alto' => 500,
          'alt' => 'Alerta de incendio en el celular: detector de humo activado y aviso recibido en la app Bitácora ID',
          'titulo' => 'Bitácora ID',
          'texto' => 'Tu responsabilidad, respaldada por un sistema que responde directamente a tu celular.',
          'enlace' => 'Conoce Bitácora ID, la app de seguimiento de incidentes y mantenimiento',
          'sizes' => '(max-width: 1100px) calc(100vw - 40px), 760px',
        ], $basePath); ?>
        </div>
      </section>

      <section aria-labelledby="documentacion">
        <div class="banda__titulo">
        <?php /* CORRECCIÓN (Requisitos): el H2 del PDF viene con mayúscula en cada palabra. */ ?>
        <h2 id="documentacion">Planos, memorias técnicas y documentación de instalaciones contra incendios</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Para los responsables de compras, ingeniería, Seguridad Industrial y TIC, la documentación de cierre es parte importante de la evaluación y recepción de un proyecto.</p>
        <p>En ID Industrial contemplamos, de acuerdo con el alcance contratado:</p>
        <ul>
          <li>Actualización de planos del sistema instalado.</li>
          <li>Elaboración y entrega de memorias técnicas.</li>
          <li>Documentación de los trabajos realizados.</li>
          <li>Registros de actividades de mantenimiento mediante Bitácora ID, cuando corresponda.</li>
        </ul>
        <p><strong>¿Cuál es la documentación que debe entregar un proveedor al terminar de instalar un sistema de detección de incendios?</strong> Actualización de planos y la entrega de memorias técnicas de acuerdo con el alcance contratado. También debe de proporcionar documentación de los trabajos realizados y registros de mantenimiento mediante Bitácora ID, según las actividades y funcionalidades implementadas en el proyecto.</p>
        <p><strong>¿Qué proveedor tiene experiencia comprobable en la instalación de alarmas contra incendios para empresas en Querétaro?</strong> ID Industrial cuenta con experiencia en proyectos de sistemas de alarma contra incendios para Samsung EA, Daechang y Hansol Technics. En Samsung EA, el proyecto también contempló un sistema de mitigación de incendios a base de gases e instalación de photobeams. Esta experiencia forma parte de las capacidades que ID Industrial presenta a empresas que evalúan proveedores para nuevas instalaciones o adecuaciones.</p>
        </div>
      </section>

      <section aria-labelledby="precio">
        <div class="banda__titulo">
        <h2 id="precio">Cotización de detectores de humo, photobeams y sistemas de alarma contra incendios</h2>
        </div>
        <div class="banda__cuerpo">
        <p>El precio de un sistema depende de la tecnología, marca, modelo, cantidad de dispositivos, dimensiones del inmueble, condiciones de instalación y documentación requerida.</p>
        <p>Para preparar una propuesta técnica y económica solicitamos, de preferencia:</p>
        <ul>
          <li>Ubicación del proyecto.</li>
          <li>Tipo de inmueble y actividad que se realiza.</li>
          <li>Planos arquitectónicos disponibles.</li>
          <li>Altura de techos y dimensiones de las áreas.</li>
          <li>Tipo de sistema requerido o especificación de ingeniería.</li>
          <li>Cantidad y tipo de detectores.</li>
          <li>Necesidad de incorporar PhotoBeams.</li>
          <li>Marca o modelo solicitado, si ya existe una especificación.</li>
          <li>Panel de alarma existente o previsto.</li>
          <li>Alcance de instalación y documentación solicitada.</li>
        </ul>
        <h3>Cotización de PhotoBeams para proyectos industriales</h3>
        <p>Para cotizar detectores por haz proyectado es importante conocer la distancia de instalación, altura, geometría del espacio, obstáculos, condiciones ambientales y panel con el que se integrarán.</p>
        <p>Si el proyecto ya cuenta con una especificación de marca y modelo, se recomienda compartir la ficha técnica para verificar el alcance de suministro e instalación.</p>
        <p><strong>¿Cómo solicitar una cotización de sistemas de detección y alarma contra incendios a ID Industrial?</strong> Para solicitar una cotización, comparte la ubicación del proyecto, tipo de inmueble, planos disponibles, dimensiones aproximadas y alcance requerido. Si necesitas PhotoBeams, paneles Fire-Lite, equipos HikFire o dispositivos Hochiki, indica la marca y modelo para revisar la compatibilidad y preparar una propuesta técnica y económica.</p>
        <p><strong>¿Estás evaluando proveedores para una planta productiva, nave industrial, parque industrial, hospital, universidad, centro de investigación, corporativo o desarrollo comercial?</strong></p>
        <p>Te ofrecemos:</p>
        <ul>
          <li><strong>Experiencia industrial:</strong> proyectos relacionados con sistemas de alarma contra incendios para Samsung EA, Daechang y Hansol Technics.</li>
          <li><strong>Ingeniería e instalación:</strong> atención a los requerimientos técnicos de cada inmueble.</li>
          <li><strong>Cuadrillas con experiencia:</strong> personal responsable para la ejecución de los trabajos.</li>
          <li><strong>Marcas especializadas:</strong> Fire-Lite de Honeywell, HikFire de Hikvision y Hochiki, además de otras alternativas según el proyecto.</li>
          <li><strong>Proveedores principales:</strong> Syscom y ADISES.</li>
          <li><strong>Soluciones para plantas productivas:</strong> evaluación de detectores PhotoBeam por haz proyectado.</li>
          <li><strong>Documentación técnica:</strong> actualización de planos y entrega de memorias técnicas.</li>
          <li><strong>Trazabilidad operativa:</strong> Bitácora ID para seguimiento de eventos y mantenimiento.</li>
        </ul>
        </div>
      </section>

      <section aria-labelledby="cotizacion" class="servicio-cotiza">
        <div class="banda__titulo">
        <h2 id="cotizacion">Cotiza tu sistema de detección y alarma contra incendios en Querétaro</h2>
        </div>
        <div class="banda__cuerpo">
        <p>En ID Industrial podemos revisar los requerimientos de tu proyecto, evaluar alternativas de equipos y preparar una propuesta técnica y económica para la instalación de tu sistema de detección y alarma contra incendios.</p>
        <?php $cta('Cotizar sistema de detección y alarma contra incendios'); ?>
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

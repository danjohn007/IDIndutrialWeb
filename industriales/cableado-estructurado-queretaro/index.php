<?php
// Cableado estructurado (01-PLAN, paso 3). Misma URL de hoy (00-QUE-PIDEN §0). Molde:
// sistemas-contra-incendios-queretaro/. Texto: «SEO & GEO Cableado estructurado Querétaro Nov
// 2026.pdf», sin reescribirlo. Cada cambio al texto lleva un comentario CORRECCIÓN y está en
// docs/web-nueva/correcciones/cableado.md.
$basePath = '../../';
$assetUrlBase = 'https://idindustrial.com.mx/';
$canonicalUrl = 'https://idindustrial.com.mx/industriales/cableado-estructurado-queretaro/';
$paginaActual = 'cableado'; // clave de paginas.php: con ella salen sus teléfonos y sus banners

// CORRECCIÓN (00-QUE-PIDEN §3.2): el title del PDF no trae la marca y dice «IDF's». A la
// description le faltaba la «y» antes del último elemento.
$title = 'Cableado estructurado en Querétaro | ID Industrial';
$description = 'Instalación de cableado estructurado, fibra óptica, racks, sites, servidores y CCTV para naves industriales, hospitales y corporativos en Querétaro.';
$actualizado = ['2026-12-29', '29 de diciembre de 2026'];

require_once __DIR__ . '/../../includes/datos.php';
require_once __DIR__ . '/../../includes/paginas.php';
require_once __DIR__ . '/../../includes/banner.php';
require_once __DIR__ . '/../../includes/ilustracion.php';
require_once __DIR__ . '/../../includes/enlaces.php';
require_once __DIR__ . '/../../includes/portada.php';
require_once __DIR__ . '/../../includes/marcas.php';

// Imágenes propias (la primera es la portada): los 3 slides del cliente (28-dic-2026), con los títulos de «Slides II Web ID
// industrial.docx». CORRECCIÓN: los títulos en mayúsculas van en minúsculas.
$slides = [
  ['imagen' => 'assets/img/instalacion-cableado-voz-datos-empresas.webp', 'titulo' => 'Infraestructura de voz y datos', 'alt' => 'Técnico con guantes conecta cables de red en un panel de parcheo'],
  ['imagen' => 'assets/img/instalacion-fibra-optica-edificios-industriales.webp', 'titulo' => 'Venta e instalación de racks, servidores, sites, minisplits', 'alt' => 'Técnico instala equipo en un rack dentro de un site con minisplit'],
  ['imagen' => 'assets/img/instalacion-site-data-center-empresarial.webp', 'titulo' => 'Data centers y cuartos de servidores', 'alt' => 'Técnico con tableta recorre un pasillo de racks en un centro de datos'],
];

$migas = [
  ['nombre' => 'Inicio', 'ruta' => ''],
  ['nombre' => 'Cableado estructurado'],
];

// Ligas del PDF, revisadas el 15-dic-2026: todas abren. La de LinkedPRO venía partida en dos
// renglones; unida, funciona.
$syscom = 'https://www.syscom.mx/';
$charofil = 'https://charofil.mx/';
$panduit = 'https://www.panduit.com/latam/es/products.html';
$linkedpro = 'https://www.syscom.mx/products?marcas%5B0%5D=LINKEDPRO&marcas%5B1%5D=LINKEDPRO+BY+EPCOM';
$externo = static function (string $url, string $texto): string {
  return '<a href="' . htmlspecialchars($url) . '" target="_blank" rel="noopener">' . htmlspecialchars($texto) . '</a>';
};

// CORRECCIÓN: los nombres venían en mayúsculas; «SIT MOBEL» se escribe «Sitmobel», como en CCTV y
// Control de accesos.
$clientes = [
  ['Pollux by Accenture', [['https://pollux.com.br/sobre/?lang=es', 'Sitio de Pollux']], ['Cableado estructurado.', 'CCTV.', 'Control de accesos.']],
  ['Sitmobel & Conva', [['https://sitmobel.com.mx/', 'Sitio de Sitmobel'], ['https://conva.com.mx/', 'Sitio de Conva']], ['Cableado estructurado.', 'CCTV.', 'Servidores.', 'Póliza de mantenimiento de equipo de cómputo.', 'Control de accesos.']],
  ['Daechang', [['https://www.edaechang.com/en/company_contactus.php?case=5#contactus', 'Sitio de Daechang']], ['Cableado estructurado.', 'CCTV.', 'Servidores.', 'Póliza de mantenimiento de equipo de cómputo.', 'Sistema de alarmas contra incendios.', 'Diseño, equipamiento e instalación de site.', 'Control de accesos.']],
  ['AB Mexco', [['https://maps.app.goo.gl/117XASTXkRZeht6z9', 'Ubicación de AB Mexco']], ['Cableado estructurado.', 'CCTV industrial.', 'Equipo de ambientación industrial.', 'Diseño, equipamiento e instalación de site.', 'Control de accesos.']],
  ['PSSL', [['https://www.pssl.com.mx/', 'Sitio de PSSL']], ['Cableado estructurado.']],
];

$enlaceCotizar = idindustrial_enlace_cotizar($basePath, 'cableado');
$enlaceFibra = idindustrial_enlace_cotizar($basePath, 'fibra');
// Botón para las llamadas principales; enlace de texto para las líneas «CTA:» de cada sección.
$cta = static function (string $texto, ?string $enlace = null) use ($enlaceCotizar): void {
  echo '<p class="servicio-cta"><a class="button button--primary" href="' . htmlspecialchars($enlace ?? $enlaceCotizar) . '">' . htmlspecialchars($texto) . '</a></p>';
};
$ctaEnlace = static function (string $texto, ?string $enlace = null) use ($enlaceCotizar): void {
  echo '<p class="servicio-cta-enlace"><a href="' . htmlspecialchars($enlace ?? $enlaceCotizar) . '">' . htmlspecialchars($texto) . '</a></p>';
};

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
    'dateModified' => $actualizado[0],
  ],
  [
    '@type' => 'Service',
    '@id' => $canonicalUrl . '#service',
    'name' => 'Instalación de cableado estructurado',
    'serviceType' => 'Cableado estructurado, fibra óptica y sites',
    'description' => $description,
    'provider' => ['@id' => idindustrial_id_org()],
    'areaServed' => ['@type' => 'City', 'name' => 'Querétaro'],
    'hasOfferCatalog' => [
      '@type' => 'OfferCatalog',
      'name' => 'Cableado estructurado',
      'itemListElement' => array_map(
        static fn(string $servicio): array => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $servicio]],
        [
          'Cableado estructurado de voz y datos',
          'Instalación de fibra óptica',
          'Venta e instalación de racks, sites y servidores',
          'Diseño de sites',
        ]
      ),
    ],
  ],
];

include __DIR__ . '/../../includes/head.php';
include __DIR__ . '/../../includes/navbar.php';
?>

<main id="inicio" class="servicio">
  <?php idindustrial_portada($slides[0], $basePath); ?>

  <section class="servicio-intro">
    <div class="container servicio-intro__contenido">
      <?php idindustrial_migas($migas, $basePath); ?>
      <?php /* CORRECCIÓN (Requisitos): el H1 venía en mayúsculas. */ ?>
      <h1>Cableado estructurado en Querétaro</h1>
      <p>En ID Industrial desarrollamos proyectos de infraestructura tecnológica para empresas que requieren instalaciones profesionales de cableado estructurado, fibra óptica, voz y datos, CCTV, racks, sites y servidores.</p>
      <div class="servicio-intro__acciones">
        <a class="button button--primary" href="<?php echo htmlspecialchars($enlaceCotizar); ?>">Solicita una cotización para tu proyecto industrial o corporativo</a>
        <a class="button button--ghost" href="https://wa.me/<?php echo htmlspecialchars(idindustrial_contacto($paginaActual)['whatsapp']); ?>?text=<?php echo rawurlencode('Hola ID Industrial, quiero cotizar cableado estructurado'); ?>" target="_blank" rel="noopener">Escribir por WhatsApp</a>
      </div>
      <p class="servicio-fecha">Actualizado el <time datetime="<?php echo $actualizado[0]; ?>"><?php echo $actualizado[1]; ?></time></p>
    </div>
  </section>

  <div class="servicio-presentacion">
    <div class="container servicio-presentacion__rejilla">
      <div class="servicio-presentacion__texto">
        <p>Nuestra experiencia está orientada a entornos industriales y corporativos donde la conectividad forma parte de la operación: plantas de manufactura, naves industriales, hospitales, clínicas, universidades, centros de investigación, edificios corporativos y oficinas administrativas dentro de plantas industriales.</p>
        <p>No abordamos el cableado como una instalación aislada de puntos de red. Consideramos su relación con la infraestructura del inmueble, los cuartos de comunicaciones, las rutas de canalización, la conectividad entre áreas, los sistemas de videovigilancia y las necesidades de crecimiento de la organización.</p>
      </div>
      <div class="servicio-presentacion__lado">
        <div class="servicio-presentacion__tarjeta">
          <p>Nuestro alcance puede contemplar:</p>
          <ul class="servicio-intro__lista">
          <li>Diseño e instalación de cableado estructurado de voz y datos.</li>
          <li>Instalación de cableado Cat5e, Cat6 y Cat6A, de acuerdo con las especificaciones del proyecto.</li>
          <li>Instalación de fibra óptica y enlaces entre edificios.</li>
          <li>Canalización y sistemas de soporte para cableado.</li>
          <li>Venta e instalación de racks y gabinetes.</li>
          <li>Diseño, equipamiento e instalación de sites.</li>
          <li>Infraestructura de red para CCTV.</li>
          <li>Cableado para puntos de acceso inalámbricos.</li>
          <li>Infraestructura para servidores y cuartos de comunicaciones.</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

<?php ob_start(); ?>
      <section aria-labelledby="voz-datos">
        <div class="banda__titulo">
        <h2 id="voz-datos">Instalación de cableado estructurado de voz y datos para empresas</h2>
        <?php idindustrial_ilustracion('panel-parcheo-cables-red', 'Panel de parcheo con cables de red blancos y amarillos', 'titulo', $basePath); ?>
        </div>
        <div class="banda__cuerpo">
        <p>Desarrollamos instalaciones de cableado estructurado para conectar estaciones de trabajo, equipos de comunicación, impresoras, cámaras IP, puntos de acceso inalámbricos, servidores y dispositivos de red.</p>
        <p>La infraestructura se define de acuerdo con las necesidades operativas y tecnológicas de cada inmueble.</p>
        <p>Alcances que pueden integrarse al proyecto:</p>
        <ul class="servicio-lista-columnas">
          <li>Cableado estructurado Cat5e, Cat6 y Cat6A.</li>
          <li>Cableado de cobre para voz y datos.</li>
          <li>Instalación de fibra óptica.</li>
          <li>Puntos de red para oficinas y áreas operativas.</li>
          <li>Patch panels y organizadores.</li>
          <li>Racks y gabinetes de comunicaciones.</li>
          <li>Canalización y charolas portacables.</li>
          <li>Identificación y etiquetado de puntos.</li>
          <li>Infraestructura de red para CCTV.</li>
          <li>Cuartos de comunicaciones y sites.</li>
          <li>Cableado para puntos de acceso WiFi.</li>
        </ul>
        <h3>Infraestructura de cableado para CCTV y sistemas de red</h3>
        <p>La instalación de CCTV IP requiere una infraestructura de comunicaciones dimensionada para el tráfico de video, la alimentación de los dispositivos cuando se utiliza PoE, la distribución de switches y la conexión con los equipos de grabación o plataformas de administración.</p>
        <p>El diseño debe considerar cantidad de cámaras, resolución, tasa de cuadros, bitrate, distancias, topología, capacidad de los enlaces y crecimiento previsto.</p>
        <?php $ctaEnlace('Solicita una propuesta de cableado estructurado y CCTV para tu instalación'); ?>
        <?php idindustrial_banner([
          'en' => $paginaActual,
          'pagina' => 'cctv',
          'imagen' => 'assets/img/sistema-cctv-naves-industriales-queretaro.webp',
          'ancho' => 1920,
          'alto' => 500,
          'alt' => 'Instalamos CCTV en naves industriales: cámara de seguridad en el interior de una nave',
          'titulo' => 'CCTV industrial',
          'texto' => 'Cámaras, grabación y monitoreo sobre la misma infraestructura de red.',
          'enlace' => 'Conoce nuestros sistemas de CCTV para naves industriales',
          'sizes' => '(max-width: 1100px) calc(100vw - 40px), 760px',
        ], $basePath); ?>
        </div>
      </section>

      <section aria-labelledby="fibra-optica">
        <div class="banda__titulo">
        <h2 id="fibra-optica">Instalación de fibra óptica para naves industriales y edificios corporativos</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Diseñamos y ejecutamos infraestructura de fibra óptica para conectar cuartos de comunicaciones, edificios, plantas, campus y áreas operativas.</p>
        <p>La fibra óptica es un componente estratégico del backbone de red, particularmente cuando se requieren enlaces de mayor capacidad, distancias superiores a las admitidas por el cableado de cobre o separación de segmentos de infraestructura.</p>
        <p>Los proyectos pueden contemplar:</p>
        <ul class="servicio-lista-columnas">
          <li>Enlaces de fibra óptica entre edificios.</li>
          <li>Backbone de comunicaciones.</li>
          <li>Interconexión de racks y cuartos de telecomunicaciones.</li>
          <li>Enlaces para campus universitarios.</li>
          <li>Infraestructura para plantas industriales.</li>
          <li>Canalizaciones y registros.</li>
          <li>Terminación y organización de fibras.</li>
          <li>Fusión y pruebas, según alcance contratado.</li>
        </ul>
        <h3>Selección de fibra óptica para enlaces empresariales</h3>
        <?php idindustrial_ilustracion('fibra-optica-conectores-industrial', 'Conectores de fibra óptica en un equipo de red', 'lado', $basePath); ?>
        <p>La selección entre fibra monomodo y multimodo depende de distancia, velocidad, transceptores, presupuesto óptico, arquitectura de red y condiciones de instalación.</p>
        <p>Para enlaces entre edificios y recorridos exteriores se suele evaluar fibra monomodo con construcción apropiada para instalación exterior y canalización subterránea. Para enlaces internos de menor distancia puede evaluarse fibra multimodo, según los equipos y velocidades requeridas.</p>
        <?php $ctaEnlace('Solicita un levantamiento para tus enlaces de fibra óptica', $enlaceFibra); ?>
        </div>
      </section>

      <section aria-labelledby="racks-sites">
        <div class="banda__titulo">
        <h2 id="racks-sites">Venta e instalación de racks, sites y servidores</h2>
        </div>
        <div class="banda__cuerpo">
        <p>La infraestructura de un site requiere una planeación que considere distribución de equipos, conectividad, cableado, energía, ventilación, accesibilidad y crecimiento.</p>
        <p>ID Industrial participa en proyectos de diseño, equipamiento e instalación de sites, además de infraestructura de cableado estructurado y servidores conforme al alcance contratado.</p>
        <p>Componentes que pueden integrarse:</p>
        <ul class="servicio-lista-columnas">
          <li>Racks y gabinetes.</li>
          <li>Patch panels.</li>
          <li>Organizadores horizontales y verticales.</li>
          <li>Cableado estructurado.</li>
          <li>Fibra óptica.</li>
          <li>Switches y equipos de red.</li>
          <li>Servidores, de acuerdo con el proyecto.</li>
          <li>Infraestructura para CCTV.</li>
          <li>Cuartos de comunicaciones.</li>
          <li>Canalización y distribución de cableado.</li>
        </ul>
        <h3>Infraestructura de site para plantas industriales y corporativos</h3>
        <p>El diseño debe considerar cantidad de equipos, unidades de rack, distribución de energía, disipación térmica, accesos, conectividad, redundancia requerida y capacidad de crecimiento.</p>
        <?php $ctaEnlace('Cotiza el diseño, equipamiento e instalación de tu site'); ?>
        <?php /* Sale solo cuando exista la página de Data Center (paginas.php no le da 'mientras'). */ ?>
        <?php idindustrial_banner([
          'en' => $paginaActual,
          'pagina' => 'data-center',
          'imagen' => 'assets/img/data-center-racks-servidores-queretaro.webp',
          'ancho' => 1552,
          'alto' => 404,
          'alt' => 'Técnico con tableta en un pasillo de racks de un centro de datos',
          'titulo' => 'Design & Build de data centers',
          'texto' => 'Sites, cuartos de servidores, energía y climatización.',
          'enlace' => 'Conoce cómo diseñamos y construimos data centers',
          'sizes' => '(max-width: 1100px) calc(100vw - 40px), 760px',
        ], $basePath); ?>
        </div>
        <?php idindustrial_foto($slides[1], $basePath); ?>
      </section>

      <?php idindustrial_enlace($paginaActual, 1, $basePath); ?>

      <section aria-labelledby="naves-industriales">
        <div class="banda__titulo">
        <h2 id="naves-industriales">Cableado estructurado para naves industriales y plantas de manufactura</h2>
        <?php idindustrial_ilustracion('fibra-optica-planta-automatizada', 'Fibra óptica en primer plano y un brazo robótico al fondo de una planta', 'titulo', $basePath); ?>
        </div>
        <div class="banda__cuerpo">
        <p>La infraestructura de comunicaciones de una planta industrial debe responder a las condiciones físicas y operativas del inmueble.</p>
        <p>Los proyectos pueden integrar cableado de voz y datos para:</p>
        <ul class="servicio-lista-columnas">
          <li>Oficinas administrativas.</li>
          <li>Áreas de producción.</li>
          <li>Laboratorios.</li>
          <li>Almacenes.</li>
          <li>Cuartos de control.</li>
          <li>Sites.</li>
          <li>CCTV.</li>
          <li>Puntos de acceso WiFi.</li>
          <li>Áreas de embarque y recepción.</li>
          <li>Enlaces entre edificios.</li>
        </ul>
        <p>La ingeniería debe considerar distancias, canalizaciones, interferencia electromagnética, condiciones ambientales, rutas de cableado, separación de servicios y crecimiento de la operación.</p>
        <?php idindustrial_banner([
          'en' => $paginaActual,
          'pagina' => 'control-accesos',
          'imagen' => 'assets/img/control-acceso-tarjeta-rfid-nave-industrial.webp',
          'ancho' => 1920,
          'alto' => 500,
          'alt' => 'Control de acceso para naves industriales: lector de tarjeta RFID y pluma vehicular en el acceso',
          'titulo' => 'Control de acceso para naves industriales',
          'texto' => 'Lectores, torniquetes y plumas conectados a la red de la planta.',
          'enlace' => 'Conoce nuestros sistemas de control de acceso empresarial',
          'sizes' => '(max-width: 1100px) calc(100vw - 40px), 760px',
        ], $basePath); ?>
        </div>
      </section>

      <section aria-labelledby="almacenes">
        <div class="banda__titulo">
        <h2 id="almacenes">Infraestructura de red para almacenes industriales y operación logística</h2>
        </div>
        <div class="banda__cuerpo">
        <h3>¿Cómo tener WiFi continuo para los escáneres de los montacargas en una bodega?</h3>
        <p>Se requiere un diseño inalámbrico basado en las rutas reales de operación, cobertura, roaming y densidad de dispositivos.</p>
        <p>El levantamiento debe considerar altura de racks, materiales, interferencias, estructura metálica, ubicación de mercancía, velocidad de desplazamiento, cantidad de escáneres y aplicaciones utilizadas.</p>
        <p>La selección y ubicación de puntos de acceso debe validarse mediante un estudio de cobertura y pruebas de recorrido con los dispositivos reales de operación.</p>
        <?php $ctaEnlace('Solicita una evaluación de conectividad WiFi para tu almacén'); ?>
        </div>
      </section>

      <section aria-labelledby="hospitales">
        <div class="banda__titulo">
        <h2 id="hospitales">Cableado estructurado para hospitales y clínicas</h2>
        </div>
        <div class="banda__cuerpo">
        <p>La infraestructura de red de un hospital requiere coordinación con las áreas de TI, ingeniería hospitalaria, instalaciones y operación.</p>
        <p>Los proyectos pueden contemplar:</p>
        <ul class="servicio-lista-columnas">
          <li>Cableado de red para consultorios.</li>
          <li>Áreas administrativas.</li>
          <li>Recepción y admisión.</li>
          <li>Laboratorios.</li>
          <li>Estaciones de trabajo.</li>
          <li>Cuartos de comunicaciones.</li>
          <li>Infraestructura de CCTV.</li>
          <li>Enlaces de fibra óptica.</li>
          <li>Puntos de acceso inalámbricos.</li>
          <li>Racks y sites.</li>
        </ul>
        <p>La distribución debe responder a los requerimientos de conectividad, seguridad, disponibilidad y operación definidos por el área responsable de TI.</p>
        </div>
      </section>

      <section aria-labelledby="hospitales-nuevos">
        <div class="banda__titulo">
        <h2 id="hospitales-nuevos">Infraestructura de red para hospitales nuevos y proyectos de construcción</h2>
        </div>
        <div class="banda__cuerpo">
        <h3>¿Qué debe solicitarse al consultor de TI para un hospital nuevo?</h3>
        <p>El alcance de infraestructura debe definir planos de puntos de red, backbone de fibra óptica, racks, sites, cuartos de comunicaciones, cobertura WiFi, distribución de servicios, conectividad de sistemas y capacidad de crecimiento.</p>
        <p>También debe establecer categorías de cable, cantidades, rutas, canalizaciones, pruebas, identificación y documentación de entrega. La coordinación con ingeniería hospitalaria y las áreas de TI debe realizarse desde la etapa de proyecto ejecutivo.</p>
        <?php $ctaEnlace('Solicita un levantamiento de infraestructura para tu hospital o clínica'); ?>
        </div>
      </section>

      <?php idindustrial_enlace($paginaActual, 2, $basePath); ?>

      <section aria-labelledby="universidades">
        <div class="banda__titulo">
        <h2 id="universidades">Cableado estructurado para universidades y centros de investigación</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Los campus universitarios y centros de investigación requieren infraestructura capaz de conectar edificios, laboratorios, aulas, bibliotecas, oficinas y centros de cómputo.</p>
        <p>El alcance puede incluir:</p>
        <ul class="servicio-lista-columnas">
          <li>Cableado Cat6 y Cat6A.</li>
          <li>Backbone de fibra óptica.</li>
          <li>Enlaces entre edificios.</li>
          <li>Racks de distribución.</li>
          <li>Sites por edificio.</li>
          <li>Puntos de acceso WiFi.</li>
          <li>Infraestructura para laboratorios.</li>
          <li>Cableado para CCTV.</li>
        </ul>
        <p>La arquitectura debe considerar la densidad de usuarios, distribución de edificios, aplicaciones y crecimiento de la institución.</p>
        </div>
      </section>

      <section aria-labelledby="edificios-escolares">
        <div class="banda__titulo">
        <h2 id="edificios-escolares">Cableado estructurado para edificios escolares y campus universitarios</h2>
        </div>
        <div class="banda__cuerpo">
        <h3>¿Cat6, Cat6A o Cat7 para un edificio escolar nuevo?</h3>
        <p>La selección debe responder a las velocidades objetivo, distancias, equipos, aplicaciones, presupuesto y vida útil de la infraestructura.</p>
        <p>Cat6 puede cubrir numerosas aplicaciones de conectividad empresarial. Cat6A permite diseñar enlaces de cobre para 10 Gigabit Ethernet hasta 100 metros, bajo las condiciones y componentes correspondientes.</p>
        <p>Cat7 pertenece a una clasificación definida en normas ISO/IEC y no debe especificarse automáticamente como sustituto de Cat6A. Es necesario validar compatibilidad de conectores, componentes, equipos y estándar de diseño antes de incorporarlo a un proyecto.</p>
        </div>
      </section>

      <section aria-labelledby="enlaces-fibra">
        <div class="banda__titulo">
        <h2 id="enlaces-fibra">Canalización y enlaces de fibra óptica entre edificios</h2>
        </div>
        <div class="banda__cuerpo">
        <h3>¿Qué fibra óptica se utiliza enterrada entre dos edificios de un campus?</h3>
        <p>Para un enlace exterior entre edificios se evalúa habitualmente fibra monomodo con construcción apropiada para instalación exterior y canalización subterránea.</p>
        <p>La especificación debe considerar cantidad de fibras, distancia, velocidad, transceptores, protección contra humedad, ductos, registros, radio de curvatura y condiciones del terreno.</p>
        <p>La selección final debe corresponder al presupuesto óptico y a la arquitectura de red definida para el campus.</p>
        <h3>CHAROFIL: canalización y soporte para instalaciones</h3>
        <?php /* CORRECCIÓN: la dirección escrita entre paréntesis («CHAROFIL (https://charofil.mx)») pasa a ser el enlace del nombre. */ ?>
        <p><?php echo $externo($charofil, 'CHAROFIL'); ?> es una referencia de proveeduría para sistemas de charolas y canalización de instalaciones.</p>
        <p>En proyectos industriales y corporativos, la canalización permite organizar y soportar recorridos de cableado de comunicaciones, de acuerdo con las condiciones de instalación y especificaciones de ingeniería.</p>
        <p>Aplicaciones:</p>
        <ul>
          <li>Charolas portacables.</li>
          <li>Rutas de cableado.</li>
          <li>Distribución de infraestructura de comunicaciones.</li>
          <li>Soporte de cableado en naves industriales.</li>
          <li>Canalización en edificios y áreas técnicas.</li>
        </ul>
        <h3>¿Qué tamaño de tubería conduit se necesita para un enlace de fibra entre edificios?</h3>
        <p>El diámetro debe calcularse de acuerdo con el número de cables, diámetro exterior, porcentaje de ocupación, longitud, curvas, tensión máxima de jalado y radio de curvatura permitido por el fabricante.</p>
        <p>También deben considerarse registros, accesibilidad para mantenimiento y capacidad de crecimiento. No existe un diámetro universal aplicable a todos los enlaces.</p>
        </div>
      </section>

      <section aria-labelledby="componentes">
        <div class="banda__titulo">
        <h2 id="componentes">Componentes de canalización, cableado estructurado y conectividad empresarial</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Para una instalación de cableado estructurado, la selección de materiales debe responder al diseño, las condiciones del inmueble, la categoría requerida, la capacidad de crecimiento y los estándares establecidos para el proyecto.</p>
        <?php /* CORRECCIÓN (00-QUE-PIDEN §3.2): decía «En la información de proveeduría compartida por ID Industrial destacan SYSCOM (https://www.syscom.mx), CHAROFIL y Panduit…»: es redacción interna. */ ?>
        <p>Trabajamos con <?php echo $externo($syscom, 'SYSCOM'); ?>, <?php echo $externo($charofil, 'CHAROFIL'); ?> y <?php echo $externo($panduit, 'Panduit'); ?>, además de <?php echo $externo($linkedpro, 'LinkedPRO'); ?> y otros proveedores de infraestructura.</p>
        <?php idindustrial_marcas(['syscom', 'charofil', 'panduit', 'linkedpro'], $basePath); ?>
        </div>
      </section>

      <?php idindustrial_enlace($paginaActual, 3, $basePath); ?>

      <section aria-labelledby="oficinas-corporativas">
        <div class="banda__titulo">
        <h2 id="oficinas-corporativas">Cableado estructurado para edificios y oficinas corporativas</h2>
        <?php idindustrial_ilustracion('tecnico-organiza-cables-rack', 'Técnico ordena los cables de un rack', 'titulo', $basePath); ?>
        </div>
        <div class="banda__cuerpo">
        <p>Instalamos infraestructura de voz y datos para edificios corporativos, oficinas administrativas y espacios empresariales.</p>
        <p>Los trabajos pueden contemplar puntos de red por estación, cableado para telefonía IP, racks de distribución, patch panels, fibra óptica entre pisos, cuartos de comunicaciones, infraestructura WiFi y cableado para CCTV.</p>
        <?php $ctaEnlace('Cotiza la infraestructura de red de tu nuevo edificio corporativo'); ?>
        </div>
      </section>

      <section aria-labelledby="oficinas-plantas">
        <div class="banda__titulo">
        <h2 id="oficinas-plantas">Infraestructura de red para oficinas administrativas en plantas industriales</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Las oficinas administrativas dentro de una planta necesitan conectividad para estaciones de trabajo, telefonía, impresoras, videoconferencias, servidores y dispositivos de red.</p>
        <p>La infraestructura debe coordinarse con el site principal y las áreas operativas, considerando distribución física, segmentación de red y necesidades de expansión.</p>
        </div>
      </section>

      <section aria-labelledby="centros-comerciales">
        <div class="banda__titulo">
        <h2 id="centros-comerciales">Cableado estructurado para centros comerciales y plazas en construcción</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Los centros comerciales requieren infraestructura de comunicaciones para locales, oficinas administrativas, CCTV, puntos de venta, servicios, cuartos de comunicaciones y enlaces entre áreas.</p>
        <p>La ejecución desde la etapa de obra permite coordinar canalizaciones, rutas de cableado, distribución de racks, puntos de red y backbone de fibra óptica. También realizamos la migración de infraestructura tecnológica, mantenimiento a cuartos de servidores, minisplits, racks.</p>
        </div>
      </section>

      <section aria-labelledby="arquitectura">
        <div class="banda__titulo">
        <h2 id="arquitectura">Diseño de arquitectura de red para edificios nuevos y plantas industriales</h2>
        </div>
        <div class="banda__cuerpo">
        <h3>¿Qué se necesita para mover el cuarto de servidores dentro del mismo edificio?</h3>
        <p>Una migración requiere inventario de equipos, identificación de conexiones, dependencias de red, energía, climatización, racks, enlaces de fibra y cobre, respaldos y ventanas de mantenimiento.</p>
        <p>Antes de ejecutar el movimiento deben documentarse los servicios críticos, los tiempos de interrupción aceptables, las rutas de conexión y las pruebas necesarias para validar la operación posterior.</p>
        <p>La reubicación debe planearse como un proyecto de infraestructura, no como un simple traslado de gabinetes y servidores.</p>
        </div>
      </section>

      <?php idindustrial_enlace($paginaActual, 4, $basePath); ?>

      <section aria-labelledby="ingenieria-redes">
        <div class="banda__titulo">
        <?php /* CORRECCIÓN (00-QUE-PIDEN §3.2): las dos líneas venían en mayúsculas y sin etiqueta; la primera es antetítulo y la segunda, H2. */ ?>
        <p class="eyebrow">Soluciones técnicas para proyectos de alta complejidad</p>
        <h2 id="ingenieria-redes">Ingeniería de redes, fibra óptica y conectividad industrial</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Una red empresarial no debe dimensionarse únicamente por la cantidad de salidas de datos. La arquitectura debe responder a la distribución del inmueble, las aplicaciones, el número de usuarios, los equipos conectados, la topología y el crecimiento esperado.</p>
        <p>En función del proyecto, se evalúan:</p>
        <ul class="servicio-lista-columnas">
          <li>Cableado horizontal.</li>
          <li>Backbone de fibra óptica.</li>
          <li>Cuartos de telecomunicaciones por zona o nivel.</li>
          <li>Racks de distribución.</li>
          <li>Switches de acceso y distribución.</li>
          <li>Enlaces redundantes.</li>
          <li>Canalizaciones.</li>
          <li>Infraestructura para CCTV.</li>
          <li>Puntos de acceso inalámbricos.</li>
          <li>Segmentación lógica de servicios.</li>
        </ul>
        <h3>¿Cómo diseñar una red de un edificio nuevo con redundancia de fibra óptica?</h3>
        <p>El diseño debe definir una arquitectura de backbone con enlaces redundantes, rutas físicas diferenciadas cuando sea posible, equipos de distribución compatibles y mecanismos de recuperación ante fallas.</p>
        <?php idindustrial_ilustracion('rack-cableado-amarillo-site', 'Racks de un site con el cableado amarillo peinado', 'lado-izquierda', $basePath); ?>
        <p>La redundancia lógica no garantiza continuidad si los enlaces comparten la misma canalización o punto físico de falla. Por ello, el diseño debe considerar recorridos, registros, cuartos de comunicaciones, capacidad de los enlaces y tiempos de recuperación requeridos.</p>
        <h3>¿Todos los puntos de red deben llegar al cuarto de servidores o conviene instalar un switch por zona con fibra?</h3>
        <p>Depende de las dimensiones del inmueble, distancias, cantidad de puntos y arquitectura de red. En edificios industriales y corporativos puede utilizarse una arquitectura jerárquica con cuartos de telecomunicaciones por zona o nivel, conectados mediante fibra óptica al cuarto principal.</p>
        <p>Esta distribución permite organizar el cableado horizontal, controlar las distancias de cobre y facilitar la administración de la infraestructura. La ubicación de los cuartos debe considerar energía, climatización, seguridad y mantenimiento.</p>
        </div>
      </section>

      <section aria-labelledby="diseno-sites">
        <div class="banda__titulo">
        <h2 id="diseno-sites">Diseño de sites para edificios corporativos y plantas industriales</h2>
        </div>
        <div class="banda__cuerpo">
        <h3>¿Cómo diseñar el site y la red para 110 puestos de trabajo?</h3>
        <p>El dimensionamiento debe partir del número de usuarios y dispositivos, servicios de red, impresoras, telefonía, WiFi, CCTV, servidores y crecimiento esperado.</p>
        <p>La ingeniería debe establecer cantidad de puntos, racks, patch panels, switches, puertos PoE cuando se requieran, enlaces de fibra, backbone, energía, climatización, espacio de crecimiento y segmentación de red.</p>
        <p>La cantidad de puertos no debe calcularse únicamente multiplicando los 110 puestos por una salida: es necesario identificar los dispositivos y servicios reales de cada estación.</p>
        <h3>Panduit y LinkedPRO: componentes de infraestructura</h3>
        <?php /* CORRECCIÓN (00-QUE-PIDEN §3.2): decía «Panduit (…) & LinkedPRO (…) proveedores oficiales de ID Industrial.»: la frase no tenía verbo y «oficiales» necesita respaldo. Las direcciones pasan a ser los enlaces de los nombres. */ ?>
        <p><?php echo $externo($panduit, 'Panduit'); ?> y <?php echo $externo($linkedpro, 'LinkedPRO'); ?> son proveedores de ID Industrial.</p>
        <p>Su consideración o implementación en un proyecto depende de la categoría, compatibilidad, disponibilidad y especificación de los componentes requeridos.</p>
        <h3>¿Cómo elaborar una licitación RFP para contratar el diseño y cableado de una red?</h3>
        <p>Una RFP debe establecer las condiciones del inmueble, planos, cantidades estimadas, aplicaciones, número de usuarios, puntos de red, backbone, categorías requeridas, canalizaciones, racks, pruebas, documentación y criterios de aceptación.</p>
        <p>La propuesta de cada integrador debe permitir comparar alcance, materiales, ingeniería, instalación, pruebas, entregables, garantías, exclusiones, cronograma y condiciones comerciales.</p>
        <h3>¿Cómo especificar el cableado de una oficina nueva con dos VLAN?</h3>
        <p>Las VLAN se configuran en los equipos activos de red; no son una característica del cableado físico. La infraestructura debe soportar la distribución de los puntos y equipos que pertenecerán a cada segmento.</p>
        <p>La especificación debe identificar puntos por área, VLAN de datos, voz o dispositivos cuando corresponda, puertos de acceso, enlaces troncales, switches, direccionamiento y políticas de seguridad. La segmentación debe definirse con el responsable de TI del cliente.</p>
        <h3>SYSCOM: proveeduría para infraestructura tecnológica</h3>
        <p><?php echo $externo($syscom, 'SYSCOM'); ?> forma parte del canal de proveeduría considerado para soluciones de infraestructura tecnológica y componentes de comunicaciones.</p>
        <p>En función del proyecto y de la disponibilidad de catálogo, se pueden evaluar componentes para:</p>
        <ul>
          <li>Cableado estructurado.</li>
          <li>Conectividad y comunicaciones.</li>
          <li>Infraestructura para CCTV.</li>
          <li>Equipos de red.</li>
          <li>Componentes para instalaciones empresariales.</li>
        </ul>
        <?php /* CORRECCIÓN: la dirección suelta al final del párrafo («…de cada proyecto. https://www.syscom.mx/») pasa a ser el enlace del nombre, arriba. */ ?>
        <p>La selección de marcas, modelos y referencias se establece en la propuesta técnica de cada proyecto.</p>
        </div>
        <?php idindustrial_foto($slides[2], $basePath); ?>
      </section>

      <section aria-labelledby="costo">
        <div class="banda__titulo">
        <?php /* CORRECCIÓN: el H2 decía «…fibra óptica, sites, data centers Querétaro», sin «y» ni «en». */ ?>
        <h2 id="costo">Cotización de cableado estructurado, fibra óptica, sites y data centers en Querétaro</h2>
        </div>
        <div class="banda__cuerpo">
        <p>El costo de una instalación depende de las dimensiones del inmueble, cantidad de puntos, categoría de cable, longitud de recorridos, fibra óptica, canalización, racks, equipos y condiciones de ejecución.</p>
        <p>Para integrar una propuesta técnica y económica se requiere conocer:</p>
        <ul class="servicio-lista-columnas">
          <li>Ubicación y tipo de inmueble.</li>
          <li>Planos arquitectónicos y de instalaciones.</li>
          <li>Cantidad estimada de puntos de red.</li>
          <li>Categoría de cable requerida.</li>
          <li>Distancias y recorridos.</li>
          <li>Cantidad de racks y gabinetes.</li>
          <li>Necesidad de fibra óptica.</li>
          <li>Número de edificios, niveles o áreas.</li>
          <li>Infraestructura existente.</li>
          <li>Requerimientos de CCTV y WiFi.</li>
          <li>Equipamiento de site y servidores.</li>
          <li>Condiciones de obra y fechas de ejecución.</li>
        </ul>
        <h3>Alcances que deben quedar definidos en la cotización</h3>
        <ol class="servicio-lista-columnas">
          <li>Levantamiento y alcance de ingeniería.</li>
          <li>Cantidades de puntos y cableado.</li>
          <li>Categorías y materiales especificados.</li>
          <li>Canalización, charolas y soportes.</li>
          <li>Fibra óptica y accesorios.</li>
          <li>Racks, gabinetes y patch panels.</li>
          <li>Instalación y terminaciones.</li>
          <li>Pruebas y resultados, cuando correspondan al alcance.</li>
          <li>Identificación y etiquetado.</li>
          <li>Planos y memorias técnicas.</li>
          <li>Cronograma de ejecución.</li>
          <li>Garantías, exclusiones y condiciones comerciales.</li>
        </ol>
        <?php $cta('Solicita una cotización formal de cableado estructurado para tu proyecto'); ?>
        </div>
      </section>

      <section aria-labelledby="experiencia">
        <div class="banda__titulo">
        <?php /* CORRECCIÓN (00-QUE-PIDEN §3.2): venía sin etiqueta. */ ?>
        <h2 id="experiencia">Experiencia demostrable en infraestructura tecnológica para empresas</h2>
        </div>
        <div class="banda__cuerpo">
        <p>ID Industrial cuenta con experiencia en proyectos donde el cableado estructurado forma parte de una infraestructura tecnológica más amplia.</p>
        <p>Nuestra participación en instalaciones empresariales contempla trabajos de cableado, CCTV, servidores, sites y sistemas complementarios, de acuerdo con el alcance de cada proyecto.</p>
        <h3>Empresas donde ID Industrial ha instalado cableado estructurado</h3>
        <ul class="servicio-fichas">
          <?php foreach ($clientes as [$cliente, $enlaces, $servicios]): ?>
            <li>
              <p class="servicio-fichas__nombre"><?php echo htmlspecialchars($cliente); ?></p>
              <ul>
                <?php foreach ($servicios as $servicio): ?>
                  <li><?php echo htmlspecialchars($servicio); ?></li>
                <?php endforeach; ?>
              </ul>
              <p class="servicio-fichas__enlaces">
                <?php foreach ($enlaces as [$url, $texto]): ?>
                  <a href="<?php echo htmlspecialchars($url); ?>" target="_blank" rel="noopener"><?php echo htmlspecialchars($texto); ?></a>
                <?php endforeach; ?>
              </p>
            </li>
          <?php endforeach; ?>
        </ul>
        <h3>Solvencia técnica en instalaciones industriales y corporativas</h3>
        <?php /* CORRECCIÓN (Requisitos, igual que en Sistemas contraincendios): decía «…en naves industriales, edificios, hospitales, oficinas corporativas y centros de investigación»; ningún proyecto respalda hospitales ni centros de investigación. */ ?>
        <p>Contamos con experiencia en instalación de sistemas contra incendios en naves industriales, edificios y oficinas corporativas. Esta experiencia aporta conocimiento de coordinación de obra, infraestructura y condiciones de instalación en inmuebles empresariales.</p>
        <h3>Cuadrillas responsables y con experiencia</h3>
        <p>La ejecución de proyectos de infraestructura requiere coordinación, orden y conocimiento de las condiciones físicas del inmueble.</p>
        <p>ID Industrial cuenta con cuadrillas responsables y con experiencia en instalaciones empresariales e industriales.</p>
        <h3>Actualización de planos y entrega de memorias técnicas</h3>
        <p>De acuerdo con el alcance contratado, contemplamos actualización de planos y entrega de memorias técnicas del proyecto ejecutado.</p>
        <p>Estos documentos permiten identificar la infraestructura instalada y proporcionan información para futuras ampliaciones, mantenimiento y administración de las instalaciones.</p>
        <?php $ctaEnlace('Solicita referencias de proyectos y una propuesta técnica para tu empresa'); ?>
        </div>
      </section>

      <section aria-labelledby="cotizacion" class="servicio-cotiza">
        <div class="banda__titulo">
        <h2 id="cotizacion">¿Estás construyendo una planta industrial, un hospital o un edificio corporativo?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>La infraestructura de comunicaciones debe coordinarse desde la etapa de diseño y construcción para evitar modificaciones posteriores, recorridos improvisados y limitaciones de crecimiento.</p>
        <p>En ID Industrial desarrollamos proyectos de:</p>
        <ul class="servicio-lista-columnas">
          <li>Cableado estructurado de voz y datos.</li>
          <li>Instalación de fibra óptica.</li>
          <li>Infraestructura de red para CCTV.</li>
          <li>Racks y gabinetes.</li>
          <li>Sites y cuartos de servidores.</li>
          <li>Venta de equipo de cómputo y laptops.</li>
          <li>Cableado para puntos de acceso WiFi.</li>
          <li>Infraestructura de comunicaciones para naves industriales.</li>
          <li>Cableado para hospitales, universidades y corporativos.</li>
        </ul>
        <?php $cta('Solicita una cotización para tu proyecto industrial o corporativo'); ?>
        </div>
      </section>
<?php $articulo = ob_get_clean(); ?>

  <div class="servicio-cuerpo">
    <article class="servicio-articulo servicio-bandas">
<?php echo $articulo; ?>
    </article>
  </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

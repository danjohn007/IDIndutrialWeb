<?php
// CCTV industrial: página modelo de la web nueva (docs/web-nueva/01-PLAN.md, paso 2).
// Texto: «SEO & GEO Instalación de cámaras de seguridad Querétaro Nov 2026.pdf», sin reescribirlo.
// Cada cambio al texto del PDF lleva un comentario CORRECCIÓN y está en
// docs/web-nueva/correcciones/cctv.md, para que el cliente lo apruebe.
$basePath = '../';
$assetUrlBase = 'https://idindustrial.com.mx/';
$canonicalUrl = 'https://idindustrial.com.mx/instalacion-camaras-seguridad-queretaro/';

$title = 'Instalación de cámaras de seguridad en Querétaro | CCTV Industrial';
$description = 'Instalación de cámaras de seguridad y sistemas CCTV para naves industriales, corporativos y parques industriales en Querétaro.';
$actualizado = ['2026-12-15', '15 de diciembre de 2026'];

require_once __DIR__ . '/../includes/datos.php';
require_once __DIR__ . '/../includes/paginas.php';
require_once __DIR__ . '/../includes/banner.php';

$migas = [
  ['nombre' => 'Inicio', 'ruta' => ''],
  ['nombre' => 'CCTV industrial'],
];

// Portada: los 3 slides del PDF. El texto va quemado en la imagen: mientras Rodrigo manda
// versiones sin texto, el alt lo repite (00-QUE-PIDEN §5).
$slides = [
  ['imagen' => 'assets/img/instalacion-cctv-industrial-queretaro.webp', 'alt' => 'Ingeniería e instalación de CCTV industrial: cámara domo con IA vigilando una zona industrial de noche'],
  ['imagen' => 'assets/img/camaras-seguridad-con-ia.webp', 'alt' => 'Videovigilancia inteligente e industria 4.0: técnico revisa en tableta la analítica de las cámaras de una planta'],
  ['imagen' => 'assets/img/instalacion-camaras-seguridad-parque-industrial-queretaro.webp', 'alt' => 'Seguridad y trazabilidad para cadenas de suministro: centro de monitoreo CCTV de una planta industrial'],
];

// CORRECCIÓN (Requisitos): los 16 H3 de parques, con casi el mismo párrafo, van en una tabla.
// CORRECCIÓN: Bernardo Quintana y Kaizen llevan búsqueda de Maps: su enlace del PDF abre otro lugar
// (Parque Industrial FINSA y Aeropark).
$parques = [
  ['CCTV industrial en Parque Industrial Querétaro', 'https://www.google.com/maps/search/?api=1&query=Parque%20Industrial%20Quer%C3%A9taro%20%28PIQ%29%2C%20El%20Marqu%C3%A9s%2C%20Quer%C3%A9taro%2C%20M%C3%A9xico', 'Instalación de cámaras de seguridad para empresas, plantas productivas, almacenes y naves industriales ubicadas en Parque Industrial Querétaro.'],
  ['Instalación de cámaras de seguridad en Parque Industrial FINSA Querétaro I y II', 'https://maps.app.goo.gl/R7K4hPjZmfyvsey38', 'Soluciones CCTV para empresas que requieren supervisión de instalaciones, áreas operativas, almacenes y accesos en Parque Industrial FINSA Querétaro I y II.'],
  ['Sistemas CCTV en Parque Industrial Benito Juárez', 'https://maps.app.goo.gl/fKHXxu8yiCjj2YE7A', 'Servicios de videovigilancia empresarial para oficinas, naves industriales y plantas manufactureras ubicadas en Parque Industrial Benito Juárez.'],
  ['Cámaras de seguridad para empresas en Parque Industrial Bernardo Quintana', 'https://www.google.com/maps/search/?api=1&query=Parque%20Industrial%20Bernardo%20Quintana%2C%20El%20Marqu%C3%A9s%2C%20Quer%C3%A9taro', 'Instalación de sistemas de cámaras de seguridad para supervisar áreas productivas, accesos, perímetros, almacenes y operaciones empresariales en Parque Industrial Bernardo Quintana.'],
  ['Sistemas de videovigilancia en Parque Industrial Jurica', 'https://maps.app.goo.gl/1kTjhpYYGRfgVMjg6', 'Cámaras de seguridad para instalaciones empresariales, oficinas y espacios industriales en Parque Industrial Jurica.'],
  ['CCTV para empresas en Parque Tecnológico Innovación Querétaro', 'https://www.google.com/maps/search/?api=1&query=Parque%20Tecnol%C3%B3gico%20Innovaci%C3%B3n%20Quer%C3%A9taro%2C%20El%20Marqu%C3%A9s%2C%20Quer%C3%A9taro%2C%20M%C3%A9xico', 'Soluciones de videovigilancia e infraestructura tecnológica para empresas y espacios de innovación en Parque Tecnológico Innovación Querétaro.'],
  ['Instalación de cámaras en Parque Industrial Terra Park', 'https://maps.app.goo.gl/9FKgJJX8vcshHbFV7', 'Sistemas CCTV para naves industriales, accesos, almacenes y áreas operativas en Parque Industrial Terra Park.'],
  ['Cámaras de seguridad en Parque Industrial Novotech Aeropuerto I', 'https://www.google.com/maps/search/?api=1&query=Parque%20Industrial%20Novotech%20Aeropuerto%20I%2C%20Col%C3%B3n%2C%20Quer%C3%A9taro%2C%20M%C3%A9xico', 'Instalación de videovigilancia para empresas que requieren proteger sus instalaciones y supervisar áreas de operación en Parque Industrial Novotech Aeropuerto I.'],
  ['Instalación CCTV en Aerotech Industrial Park', 'https://www.google.com/maps/search/?api=1&query=Aerotech%20Industrial%20Park%2C%20Col%C3%B3n%2C%20Quer%C3%A9taro%2C%20M%C3%A9xico', 'Soluciones de videovigilancia para empresas y proyectos industriales ubicados en Aerotech Industrial Park.'],
  ['Sistemas de cámaras de seguridad en Aeropark Colón', 'https://maps.app.goo.gl/62WFeeMN3V3e4xBf8', 'Proyectos CCTV para instalaciones empresariales, industriales y de manufactura en Aeropark Colón.'],
  ['Videovigilancia industrial en Parque Industrial Kaizen', 'https://www.google.com/maps/search/?api=1&query=Parque%20Industrial%20Kaizen%2C%20Col%C3%B3n%2C%20Quer%C3%A9taro', 'Instalación de cámaras para supervisar accesos, procesos, almacenes y áreas críticas en Parque Industrial Kaizen.'],
  ['Sistemas CCTV en Parque Industrial Vesta Park Colón', 'https://maps.app.goo.gl/y4he7nBXzfY8cNHF6', 'Soluciones de videovigilancia para empresas y naves industriales en Parque Industrial Vesta Park Colón.'],
  ['Instalación de cámaras de seguridad en Agropark 4', 'https://maps.app.goo.gl/Y9dxud2QAkAHNXsA6', 'Sistemas de cámaras para instalaciones empresariales y operaciones que requieren supervisión de accesos, áreas de trabajo y almacenamiento en Agropark 4.'],
  ['Cámaras de seguridad en Parque Industrial Novotech Aeropuerto', 'https://maps.app.goo.gl/GdZ5N9a83zf7GAf88', 'Soluciones CCTV para empresas que buscan supervisar sus instalaciones y áreas operativas en Parque Industrial Novotech Aeropuerto.'],
  ['Instalación CCTV en Parque Industrial Aeroespacial Querétaro', 'https://maps.app.goo.gl/cX14Q77fJfak3sPU9', 'Sistemas de videovigilancia para instalaciones empresariales y operaciones industriales en Parque Industrial Aeroespacial Querétaro.'],
];

// CORRECCIÓN: Sitmobel & Conva va sin enlace: el del PDF es el mismo de Pollux y abre Pollux.
$clientes = [
  ['AIQ', 'https://maps.app.goo.gl/MRJPH4i9VQcx7gmb9', ['Desarrollo de aplicación móvil.', 'CCTV.', 'Cableado estructurado.', 'Servidores.', 'Póliza de mantenimiento de equipo de cómputo.']],
  ['Pollux by Accenture', 'https://maps.app.goo.gl/d4XAtx71eZ4B79DcA', ['CCTV.', 'Cableado estructurado.']],
  ['Sitmobel & Conva', null, ['CCTV.', 'Cableado estructurado.', 'Servidores.', 'Póliza de mantenimiento de equipo de cómputo.']],
  ['Daechang', 'https://maps.app.goo.gl/qhgP6KjdkQZ75hhu9', ['CCTV.', 'Cableado estructurado.', 'Servidores.', 'Póliza de mantenimiento de equipo de cómputo.', 'Sistema de alarmas contra incendios.', 'Diseño, equipamiento e instalación de site.']],
  ['Hansol Technics', 'https://maps.app.goo.gl/RawD2LuSzYmaGu3E7', ['Sistema de alarma contra incendios.', 'CCTV industrial.', 'Equipo de ambientación industrial.']],
  ['Woshing', null, ['CCTV industrial.']],
  ['AB Mexco', 'https://maps.app.goo.gl/rwk8uuoKLEmjzZhm7', ['CCTV industrial.', 'Equipo de ambientación industrial.', 'Cableado estructurado.', 'Diseño, equipamiento e instalación de site.']],
  ['Harman Querétaro', 'https://maps.app.goo.gl/vE2T7zoXZyxFCEXc9', ['CCTV.']],
];

$proveedores = [
  'Distribución y tecnología:' => [
    ['ADISES', 'https://adises.com.mx/'],
    ['SYSCOM', 'https://www.syscom.mx/'],
    ['Hikvision', 'https://www.hikvision.com/mx/'],
    ['Ubiquiti', 'https://mx.store.ui.com/mx/es'],
  ],
  'Canalización, cableado e infraestructura:' => [
    ['CHAROFIL', 'https://charofil.mx'],
    ['STIQ', null],
    ['ET International', 'https://www.etglobal.com/'],
    ['Panduit', 'https://panduit.com.mx/'],
    ['ERREKA', 'https://erreka.mx/'],
    ['Milwaukee', 'https://www.milwaukeetool.mx/'],
    ['LinkedPro', 'https://www.syscom.mx/products?query=linkedpro'],
  ],
];

$enlaceCotizar = idindustrial_enlace_cotizar($basePath, 'cctv');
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
    'name' => 'Instalación de cámaras de seguridad y sistemas CCTV',
    'serviceType' => 'CCTV industrial y videovigilancia',
    'description' => $description,
    'provider' => ['@id' => idindustrial_id_org()],
    // Lo que la página dice que atiende: Querétaro (radio de 100 km) y las ciudades que nombra.
    'areaServed' => array_map(
      static fn(string $ciudad): array => ['@type' => 'City', 'name' => $ciudad],
      ['Querétaro', 'El Marqués', 'Colón', 'Celaya', 'San José Iturbide', 'San Miguel de Allende', 'Salamanca']
    ),
    // Solo servicios que tienen su H2 en la página.
    'hasOfferCatalog' => [
      '@type' => 'OfferCatalog',
      'name' => 'CCTV industrial',
      'itemListElement' => array_map(
        static fn(string $servicio): array => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $servicio]],
        [
          'Instalación de cámaras de seguridad para plantas industriales y manufactureras',
          'Sistema CCTV para naves industriales y centros de distribución',
          'Instalación de cámaras de seguridad en parques industriales de Querétaro',
          'Instalación de cámaras de seguridad cableadas para empresas',
          'Cámaras de seguridad inalámbricas para empresas',
        ]
      ),
    ],
  ],
];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="inicio" class="servicio">
  <section class="portada" aria-label="Imágenes de CCTV industrial">
    <div class="container">
      <div class="portada__carrusel" data-carousel tabindex="0" aria-roledescription="carrusel" aria-label="Imágenes de CCTV industrial; usa las flechas del teclado para cambiar">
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
      <?php /* CORRECCIÓN (Requisitos): el H1 del PDF no trae «en». */ ?>
      <h1>Instalación de cámaras de seguridad en Querétaro</h1>
      <p>En ID Industrial diseñamos, suministramos e instalamos sistemas de cámaras de seguridad y videovigilancia CCTV para empresas, plantas productivas, naves industriales, edificios, hospitales, oficinas corporativas y parques industriales.</p>
      <div class="servicio-intro__acciones">
        <a class="button button--primary" href="<?php echo htmlspecialchars($enlaceCotizar); ?>">Solicitar cotización de CCTV</a>
        <a class="button button--ghost" href="https://wa.me/<?php echo htmlspecialchars(idindustrial_datos()['whatsapp']); ?>?text=<?php echo rawurlencode('Hola ID Industrial, quiero cotizar un sistema CCTV'); ?>" target="_blank" rel="noopener">Escribir por WhatsApp</a>
      </div>
      <p class="servicio-fecha">Actualizado el <time datetime="<?php echo $actualizado[0]; ?>"><?php echo $actualizado[1]; ?></time></p>
    </div>
  </section>

  <div class="servicio-presentacion">
    <div class="container servicio-presentacion__rejilla">
      <div class="servicio-presentacion__texto">
        <p>Nuestra base de operaciones se encuentra en Querétaro, Qro., con capacidad para atender proyectos en un radio aproximado de 100 km, sujeto a las condiciones y alcance de cada servicio.</p>
      </div>
      <div class="servicio-presentacion__lado">
        <p>Nos especializamos en proyectos empresariales e industriales que requieren planeación técnica, infraestructura de comunicaciones, canalización, cableado estructurado, instalación profesional y conocimiento de entornos productivos.</p>
        <p>Trabajamos con soluciones de marcas como Hikvision y Ubiquiti, seleccionadas de acuerdo con las necesidades del proyecto, la arquitectura del sistema y los objetivos de cada empresa.</p>
        <p>Contamos con experiencia en proyectos de CCTV industrial, cableado estructurado, servidores, infraestructura tecnológica y sistemas complementarios. Esto nos permite comprender que una instalación de videovigilancia no debe evaluarse únicamente por la cantidad de cámaras, sino por su contribución a la seguridad, continuidad y eficiencia de la operación.</p>
      </div>
    </div>
  </div>

<?php ob_start(); ?>
      <section aria-labelledby="empresa">
        <div class="banda__titulo">
        <h2 id="empresa">¿Qué empresa instala cámaras de seguridad industriales en Querétaro?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>ID Industrial diseña e instala sistemas CCTV para naves industriales, plantas de manufactura, oficinas corporativas, hospitales y parques industriales en Querétaro y el Bajío. Su experiencia incluye proyectos de videovigilancia, cableado estructurado, servidores e infraestructura tecnológica para empresas como AIQ, Pollux by Accenture, Daechang y Harman Querétaro.</p>
        <h3>Arquitectura CCTV, NVR, VMS y conectividad PoE</h3>
        <p>Una instalación profesional no termina con el montaje de las cámaras. También requiere definir cómo se transmitirán, administrarán, almacenarán y consultarán las imágenes. Según los requerimientos del proyecto, la arquitectura puede contemplar:</p>
        <ul>
          <li>Cámaras IP y switches PoE.</li>
          <li>NVR para grabación y administración de video.</li>
          <li>Plataformas VMS para gestión centralizada.</li>
          <li>Compatibilidad ONVIF cuando corresponda y esté validada entre los equipos.</li>
          <li>Segmentación de red y controles de acceso.</li>
          <li>Acceso remoto seguro.</li>
          <li>Almacenamiento dimensionado según cámaras, resolución, tasa de grabación y días de retención.</li>
          <li>Integración con sistemas de control de acceso y otras plataformas.</li>
        </ul>
        <p>Entre las plataformas que pueden evaluarse, según compatibilidad, licenciamiento y alcance, se encuentran HikCentral, Milestone XProtect y NX Witness. La selección debe realizarse con base en la arquitectura tecnológica del cliente y los equipos instalados.</p>
        </div>
      </section>

      <section aria-labelledby="vms">
        <div class="banda__titulo">
        <h2 id="vms">¿Qué es un VMS y cuál me conviene: HikCentral, Milestone o NX Witness?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Un VMS (Video Management System) es una plataforma que permite administrar cámaras, grabadores, usuarios, permisos, grabaciones, eventos y visualización de video desde una interfaz centralizada.</p>
        <p>La selección depende de la cantidad de cámaras, sedes, marcas, integraciones y necesidades de operación.</p>
        <h3>HikCentral</h3>
        <p>Puede evaluarse cuando el proyecto utiliza principalmente tecnología Hikvision y se busca administrar cámaras, grabadores y funciones compatibles dentro de su ecosistema.</p>
        <h3>Milestone XProtect</h3>
        <p>Puede evaluarse en proyectos que requieren una plataforma VMS con arquitectura e integraciones para entornos de diferentes fabricantes. Deben revisarse la edición, licencias, compatibilidad y dispositivos soportados.</p>
        <h3>NX Witness</h3>
        <p>Puede evaluarse en proyectos que requieren administración centralizada de video y una arquitectura flexible. La compatibilidad y las funciones disponibles deben validarse para los modelos y versiones seleccionados.</p>
        <h3>¿Cuál VMS conviene para una empresa con varias plantas industriales?</h3>
        <p>Para una empresa con varias plantas, la selección debe priorizar administración multisede, compatibilidad con cámaras y grabadores, permisos por usuario, gestión de eventos, escalabilidad y arquitectura de almacenamiento.</p>
        <p>Si el entorno es principalmente Hikvision, HikCentral puede ser una alternativa para evaluar. Si existen múltiples fabricantes y necesidades de integración, conviene comparar Milestone XProtect y NX Witness. La decisión final requiere una matriz de compatibilidad y una prueba técnica.</p>
        </div>
      </section>

      <section aria-labelledby="ancho-de-banda">
        <div class="banda__titulo">
        <h2 id="ancho-de-banda">¿Cuánto ancho de banda y almacenamiento necesita un sistema CCTV industrial con inteligencia artificial?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>El ancho de banda y almacenamiento dependen del número de cámaras, resolución, compresión, tasa de cuadros, bitrate, grabación continua o por evento, días de retención y cantidad de usuarios que consultan video.</p>
        <p>La inteligencia artificial no implica automáticamente un mayor consumo de almacenamiento. El impacto depende de la resolución, bitrate, grabación y arquitectura de procesamiento.</p>
        </div>
      </section>

      <section aria-labelledby="evaluar">
        <div class="banda__titulo">
        <h2 id="evaluar">¿Qué debe evaluar una empresa antes de contratar un sistema CCTV industrial?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Debe evaluar la cobertura de áreas críticas, las condiciones de iluminación, la infraestructura de red, el almacenamiento de video, la escalabilidad, la conectividad, la ciberseguridad y las posibilidades de integración con otros sistemas. También debe considerar la experiencia del integrador y su capacidad para documentar e instalar infraestructura en entornos industriales.</p>
        </div>
      </section>

      <section aria-labelledby="marcas">
        <div class="banda__titulo">
        <h2 id="marcas">Cámaras de seguridad profesionales para entornos industriales</h2>
        </div>
        <div class="banda__cuerpo">
        <p>En ID Industrial seleccionamos tecnología de videovigilancia de acuerdo con los objetivos operativos, técnicos y presupuestales de cada proyecto. Marcas de referencia:</p>
        <ul>
          <li><strong>Hikvision:</strong> soluciones de videovigilancia para diferentes aplicaciones empresariales e industriales.</li>
          <li><strong>Ubiquiti:</strong> infraestructura y soluciones de conectividad y videovigilancia para proyectos que requieren una arquitectura tecnológica integrada.</li>
        </ul>
        <p>La selección de equipos depende de las características del inmueble, las áreas que deben supervisarse, las condiciones ambientales, la infraestructura disponible y los requerimientos de operación.</p>
        <h3>Cámaras con inteligencia artificial integrada</h3>
        <p>La industria está evolucionando hacia sistemas de seguridad capaces de generar información útil para la operación. Por ello, incorporamos en nuestros proyectos cámaras de última generación con capacidades de inteligencia artificial integrada, de acuerdo con el modelo y la solución seleccionada. Estas tecnologías pueden formar parte de arquitecturas que busquen:</p>
        <ul>
          <li>Identificar eventos y condiciones relevantes para la operación.</li>
          <li>Generar información visual para supervisión y análisis.</li>
          <li>Integrar videovigilancia con infraestructura tecnológica.</li>
          <li>Desarrollar proyectos de IIoT.</li>
          <li>Construir arquitecturas de supervisión relacionadas con sistemas SCADA.</li>
          <li>Impulsar iniciativas de manufactura 4.0.</li>
        </ul>
        <p>Una consideración importante: las cámaras con IA y las arquitecturas de integración avanzada representan una inversión financiera considerable. Su selección debe responder a un caso de uso, un objetivo operativo y una estrategia de crecimiento; no solamente a la incorporación de tecnología por tendencia.</p>
        <p>La integración con SCADA, IIoT u otros sistemas depende de la compatibilidad de equipos, protocolos, software, arquitectura de red y alcance de ingeniería contratado.</p>
        </div>
      </section>

      <section aria-labelledby="costo-ia">
        <div class="banda__titulo">
        <h2 id="costo-ia">¿Cuánto cuesta instalar cámaras de seguridad industriales con inteligencia artificial?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>El costo depende de la cantidad y tipo de cámaras, sus capacidades de analítica, la infraestructura de red, el almacenamiento, la canalización, el cableado y las integraciones requeridas. Los sistemas industriales con IA suelen representar una inversión mayor que una instalación CCTV convencional, por lo que requieren un levantamiento técnico y una propuesta de ingeniería.</p>
        <p>Un sistema CCTV puede formar parte de una estrategia de integración con SCADA e IIoT para aportar información visual a procesos de supervisión y análisis. El alcance debe definirse mediante ingeniería y validación técnica; la instalación de cámaras por sí sola no constituye una implementación completa de SCADA o IIoT.</p>
        </div>
      </section>

      <section aria-labelledby="nave-8000">
        <div class="banda__titulo">
        <h2 id="nave-8000">¿Cuántas cámaras se necesitan para una nave industrial de 8,000 m² en El Marqués, Querétaro y cuánto cuesta el proyecto?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>La cantidad de cámaras con IA para una nave industrial de 8,000 m² depende de su distribución, perímetro, altura, iluminación, procesos productivos, andenes, almacenes, accesos y nivel de detalle requerido. No existe una cantidad estándar de cámaras por metro cuadrado que garantice una cobertura adecuada.</p>
        <?php /* CORRECCIÓN (Requisitos): errata «levantammiento». */ ?>
        <p>Para determinar el número de equipos se necesita realizar un levantamiento y desarrollar un plano de cobertura que identifique:</p>
        <ul>
          <li>Perímetro exterior y accesos vehiculares.</li>
          <li>Casetas de vigilancia y accesos peatonales.</li>
          <li>Andenes de carga y descarga.</li>
          <li>Patios de maniobras y estacionamientos.</li>
          <li>Almacenes de materia prima.</li>
          <li>Áreas de producto terminado.</li>
          <li>Líneas y procesos de producción.</li>
          <li>Áreas restringidas y puntos críticos.</li>
          <li>Zonas donde se requiere analítica de video con IA.</li>
        </ul>
        <p>También debe definirse si se requieren cámaras fijas, cámaras PTZ, cámaras 4K, reconocimiento de placas, detección de intrusión o analítica de comportamiento.</p>
        <p>El precio depende de la cantidad y modelos de cámaras, NVR o servidores, licencias VMS, almacenamiento, cableado, canalización, infraestructura de red, configuración e integración. Los sistemas industriales con IA representan una inversión superior a una instalación CCTV convencional, por lo que recomendamos cotizar con base en ingeniería y no en un precio genérico por cámara.</p>
        <p><strong>Para cotizar tu nave en El Marqués:</strong> ID Industrial puede evaluar los planos, realizar un levantamiento técnico y preparar una propuesta con alcance, equipos, infraestructura y costos desglosados.</p>
        </div>
      </section>

      <section aria-labelledby="camaras-existentes">
        <div class="banda__titulo">
        <h2 id="camaras-existentes">¿Tengo 40 cámaras Hikvision sin inteligencia artificial? ¿Puedo agregar analítica sin cambiar las cámaras?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>En algunos casos sí. Es posible incorporar analítica de video a un sistema existente sin reemplazar todas las cámaras, pero depende del modelo, firmware, resolución, compatibilidad y capacidad de procesamiento del sistema actual.</p>
        <p>Existen tres escenarios:</p>
        <ol class="servicio-escenarios">
          <li><strong>Analítica integrada en las cámaras existentes</strong> Algunos modelos Hikvision incorporan funciones de analítica que pueden estar disponibles mediante configuración o actualización compatible. Es necesario revisar el modelo exacto y sus especificaciones.</li>
          <li><strong>Analítica mediante NVR o servidor</strong> Algunos grabadores y servidores pueden procesar funciones de analítica utilizando los flujos de video de cámaras existentes. La compatibilidad depende del equipo, número de canales, capacidad de procesamiento y funciones disponibles.</li>
          <li><strong>Analítica mediante plataforma VMS o software especializado</strong> También puede evaluarse una plataforma de gestión de video o analítica que procese imágenes provenientes de cámaras existentes. Deben verificarse compatibilidad, licenciamiento, calidad de imagen y capacidad de procesamiento.</li>
        </ol>
        <p><strong>¿Es necesario cambiar las 40 cámaras?</strong> No necesariamente. Primero hay que elaborar un inventario de modelos, firmware, NVR, resolución y topología de red. Después se determina qué cámaras pueden conservarse, cuáles necesitan actualización y dónde conviene incorporar equipos con IA.</p>
        <p>ID Industrial puede evaluar la infraestructura existente y proponer una estrategia de modernización gradual para proteger la inversión realizada.</p>
        </div>
      </section>

      <section aria-labelledby="integrador-queretaro">
        <div class="banda__titulo">
        <h2 id="integrador-queretaro">Empresas de cámaras de seguridad en Querétaro con experiencia en infraestructura industrial</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Contratar un sistema de videovigilancia para una planta industrial requiere mucho más que comprar cámaras y colocarlas en puntos estratégicos. Se necesita un integrador que comprenda la operación, la infraestructura y las condiciones de trabajo de una instalación empresarial.</p>
        <h3>Experiencia en instalaciones industriales y corporativas</h3>
        <p>Contamos con experiencia en proyectos para plantas industriales, empresas manufactureras, oficinas corporativas y otros inmuebles de operación especializada.</p>
        <h3>Cuadrillas profesionales y experimentadas</h3>
        <p>La calidad de un sistema CCTV también depende de su instalación. Trabajamos con cuadrillas experimentadas y responsables, enfocadas en ejecutar proyectos de infraestructura tecnológica en entornos empresariales.</p>
        <h3>Integración de infraestructura tecnológica</h3>
        <p>Nuestra experiencia no se limita a las cámaras. Participamos en proyectos que involucran cableado estructurado, servidores, infraestructura de comunicaciones, sistemas de seguridad y equipamiento de sites, de acuerdo con el alcance contratado.</p>
        <?php idindustrial_banner([
          'pagina' => 'cableado',
          'imagen' => 'assets/img/cableado-estructurado-rack-queretaro.webp',
          'ancho' => 1552,
          'alto' => 404,
          'alt' => 'Técnico conecta cables de red en un panel de parcheo',
          'titulo' => 'Cableado estructurado en Querétaro',
          'enlace' => 'Conoce nuestro servicio de cableado estructurado y fibra óptica',
          'sizes' => '(max-width: 1100px) calc(100vw - 40px), 760px',
        ], $basePath); ?>
        <h3>Ingeniería y documentación del proyecto</h3>
        <p>Podemos contemplar la actualización de planos y la entrega de memorias técnicas conforme al alcance contratado. Esto contribuye a mantener información útil para la administración, mantenimiento y futuras ampliaciones de la infraestructura.</p>
        <h3>Tecnología preparada para proyectos de mayor alcance</h3>
        <p>Evaluamos soluciones que permitan evolucionar desde un sistema de videovigilancia hacia proyectos de integración tecnológica, inteligencia artificial, IIoT y manufactura 4.0, cuando los objetivos y la infraestructura del cliente lo justifican.</p>
        <h3>Atención a cadenas de suministro y empresas trasnacionales</h3>
        <p>Comprendemos que la seguridad de una planta industrial también tiene implicaciones comerciales. La protección de materias primas, procesos, almacenes y embarques puede ser un factor relevante para mantener la confianza de clientes, corporativos y socios de la cadena de suministro.</p>
        </div>
      </section>

      <section aria-labelledby="integrador-vs-instalador">
        <div class="banda__titulo">
        <h2 id="integrador-vs-instalador">¿Qué diferencia a un integrador CCTV industrial de un instalador convencional?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Un integrador CCTV industrial considera la operación completa: infraestructura de red, canalización, cableado, servidores, almacenamiento, cobertura de áreas críticas, uso de grúas articuladas y Genies, documentación y posibilidades de integración. Un instalador convencional puede limitarse al montaje de cámaras. En proyectos industriales, la experiencia técnica y la capacidad de ejecutar infraestructura son factores decisivos.</p>
        </div>
      </section>

      <section aria-labelledby="tier">
        <div class="banda__titulo">
        <h2 id="tier">¿Cómo puede un sistema CCTV ayudar a una empresa que trabaja con clientes Tier 1 y Tier 2?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Un sistema CCTV correctamente diseñado puede fortalecer la supervisión de procesos, la protección de materias primas, el control visual de almacenes y la documentación de operaciones de embarque. Cuando el cliente lo requiere y la arquitectura lo permite, también puede habilitar el intercambio de información visual en tiempo real. Esto puede contribuir a fortalecer la confianza de clientes y socios comerciales, sin sustituir auditorías, certificaciones ni otros requisitos de cumplimiento.</p>
        </div>
      </section>

      <section aria-labelledby="competitividad">
        <div class="banda__titulo">
        <h2 id="competitividad">La seguridad industrial también forma parte de tu competitividad comercial</h2>
        </div>
        <div class="banda__cuerpo">
        <p>En las cadenas de suministro actuales, la seguridad de una planta no es un asunto aislado. Puede influir en la continuidad de los procesos, la protección de inventarios, la confianza entre empresas y la capacidad de responder a los requerimientos de clientes corporativos.</p>
        <p>Para empresas que forman parte de cadenas de suministro automotrices, electrónicas, aeroespaciales, manufactureras y de otros sectores industriales, contar con infraestructura de videovigilancia puede aportar valor más allá de la prevención de incidentes. Un sistema CCTV industrial puede ayudar a supervisar visualmente:</p>
        <ul>
          <li>Recepción y almacenamiento de materias primas.</li>
          <li>Procesos productivos y áreas operativas.</li>
          <li>Almacenes de producto terminado.</li>
          <li>Patios de maniobras y zonas de carga.</li>
          <li>Embarques y despacho de mercancías.</li>
          <li>Accesos y perímetros de instalaciones.</li>
          <li>Áreas críticas para la continuidad operativa.</li>
        </ul>
        <h3>Información en tiempo real para tus clientes finales</h3>
        <p>Cuando el proyecto lo demanda, la arquitectura tecnológica lo permite y se establecen los permisos correspondientes, un sistema CCTV puede habilitar el acceso o envío de información visual en tiempo real a clientes finales, corporativos o responsables autorizados.</p>
        <p>Esto puede ser especialmente relevante para empresas que buscan fortalecer sus procesos de supervisión, trazabilidad visual y comunicación con sus clientes.</p>
        <p><strong>¿Tu cliente necesita visibilidad de tu operación?</strong> La infraestructura adecuada puede ayudarte a construir una solución que responda a ese requerimiento.</p>
        <h3>De proveedor industrial a socio estratégico de tus clientes</h3>
        <p>Si eres una empresa que busca obtener o fortalecer relaciones comerciales con compañías Tier 1 o Tier 2, contar con infraestructura tecnológica adecuada puede contribuir a demostrar una operación más organizada y visible.</p>
        <p>Y si eres una MiPyme que busca profesionalizar sus procesos, la videovigilancia puede ser parte de una estrategia gradual para proteger activos, documentar operaciones y mejorar la supervisión.</p>
        <p>Un sistema CCTV bien planeado puede contribuir a:</p>
        <ul>
          <li>Proteger materias primas y producto terminado.</li>
          <li>Supervisar procesos y áreas críticas.</li>
          <li>Mejorar la visibilidad de las operaciones de almacén.</li>
          <li>Documentar visualmente actividades de embarque.</li>
          <li>Facilitar la revisión de incidentes.</li>
          <li>Optimizar el uso de recursos humanos y operativos.</li>
          <li>Fortalecer la confianza de clientes y socios comerciales.</li>
        </ul>
        <p>La tecnología no sustituye los procedimientos de calidad, seguridad o cumplimiento de cada empresa. Sin embargo, puede convertirse en una herramienta de apoyo para ejecutarlos y documentarlos mejor.</p>
        </div>
      </section>

      <section aria-labelledby="cadena-de-suministro">
        <div class="banda__titulo">
        <h2 id="cadena-de-suministro">¿Por qué una empresa manufacturera necesita CCTV para fortalecer su cadena de suministro?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Porque permite supervisar áreas críticas como recepción de materias primas, producción, almacenes y embarques. Además, cuando la infraestructura lo permite, puede compartir información visual con clientes y corporativos autorizados. Esto contribuye a la visibilidad operativa, la protección de activos y la confianza entre los participantes de la cadena de suministro.</p>
        </div>
      </section>

      <section aria-labelledby="corporativo-en-construccion">
        <div class="banda__titulo">
        <h2 id="corporativo-en-construccion">¿Qué sistema de videovigilancia con IA recomiendan para un corporativo en construcción con control de acceso y monitoreo remoto?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Para un corporativo en construcción recomendamos diseñar una arquitectura de seguridad desde la etapa de obra, considerando CCTV IP, analítica de video, infraestructura de red, almacenamiento, control de acceso y administración centralizada.</p>
        <p>La solución debe definirse mediante un proyecto de ingeniería que contemple:</p>
        <ul>
          <li>Cámaras IP para accesos, perímetro y áreas comunes.</li>
          <li>Cámaras con IA para detección de eventos específicos.</li>
          <li>Cámaras PTZ para áreas de cobertura amplia, cuando se justifique.</li>
          <li>NVR o servidores de grabación.</li>
          <li>Plataforma VMS para administración de video.</li>
          <li>Control de acceso integrado o coordinado con CCTV.</li>
          <li>Switches PoE y cableado estructurado.</li>
          <li>Canalización y registros considerados desde obra.</li>
          <li>Almacenamiento dimensionado según la retención requerida.</li>
          <li>Acceso remoto para usuarios autorizados.</li>
          <li>Segmentación de red y medidas de ciberseguridad.</li>
          <li>Posibilidad de administrar diferentes edificios o ubicaciones desde una plataforma central.</li>
        </ul>
        <p>La selección de Hikvision, Ubiquiti u otras tecnologías debe depender de la arquitectura, el nivel de integración, el presupuesto y los requerimientos del corporativo.</p>
        <p><strong>¿Por qué instalar CCTV desde obra?</strong> Porque permite coordinar canalizaciones, cableado, cuartos de comunicaciones, alimentación, ubicación de cámaras y puntos de acceso antes de concluir la construcción. Esto puede reducir modificaciones posteriores y facilitar la integración con otros sistemas.</p>
        <p>ID Industrial puede participar en el diseño e instalación de la infraestructura CCTV y de comunicaciones conforme al alcance contratado.</p>
        <?php idindustrial_banner([
          'pagina' => 'control-accesos',
          'imagen' => 'assets/img/control-acceso-tarjeta-rfid-nave-industrial.webp',
          'ancho' => 1920,
          'alto' => 500,
          'alt' => 'Control de acceso para naves industriales: lector de tarjeta RFID y pluma vehicular en el acceso',
          'titulo' => 'Control de acceso para naves industriales',
          'enlace' => 'Conoce nuestros sistemas de control de acceso biométrico',
          'sizes' => '(max-width: 1100px) calc(100vw - 40px), 760px',
        ], $basePath); ?>
        </div>
      </section>

      <section aria-labelledby="intrusion">
        <div class="banda__titulo">
        <h2 id="intrusion">¿Una cámara con inteligencia artificial puede detectar intrusiones en el perímetro industrial?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Sí, siempre que el modelo incorpore una función de analítica compatible con detección de intrusión y esté configurado correctamente. Esta función permite definir áreas virtuales o reglas para identificar eventos dentro de zonas protegidas.</p>
        <p>Para obtener resultados confiables deben evaluarse:</p>
        <ul>
          <li>Distancia entre cámara y zona de detección.</li>
          <li>Altura y ángulo de montaje.</li>
          <li>Iluminación diurna y nocturna.</li>
          <li>Obstáculos y vegetación.</li>
          <li>Condiciones ambientales.</li>
          <li>Resolución y capacidad de procesamiento.</li>
          <li>Configuración de reglas y zonas de exclusión.</li>
        </ul>
        <p>La detección de intrusión no es una característica universal de todas las cámaras IP. Debe verificarse en la ficha técnica del modelo y realizar pruebas en las condiciones reales de operación.</p>
        </div>
      </section>

      <section aria-labelledby="cruce-de-linea">
        <div class="banda__titulo">
        <h2 id="cruce-de-linea">¿Las cámaras con IA detectan cruce de línea y merodeo?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Sí, determinados modelos y plataformas incorporan analíticas de cruce de línea y merodeo, también conocido como <span lang="en">loitering detection</span>.</p>
        <p><strong>Cruce de línea:</strong> identifica el paso de personas o vehículos a través de una línea virtual definida en la imagen, según las capacidades del equipo.</p>
        <p><strong>Merodeo:</strong> permite generar eventos cuando una persona permanece dentro de una zona durante un periodo configurado, si el equipo soporta esta función.</p>
        <p>Estas herramientas pueden ser útiles para supervisar perímetros, accesos restringidos, almacenes y áreas de operación.</p>
        <p>La precisión depende del modelo, firmware, condiciones de iluminación, posición de montaje, configuración y posibles interferencias visuales. Antes de especificar una función en la cotización debe verificarse que el equipo seleccionado la soporte.</p>
        </div>
      </section>

      <section aria-labelledby="placas">
        <div class="banda__titulo">
        <h2 id="placas">¿Un sistema CCTV industrial puede leer las placas de camiones en andenes y casetas?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Sí, mediante cámaras y soluciones especializadas de reconocimiento automático de placas, conocidas como LPR o ANPR.</p>
        <p>Para leer placas de camiones en casetas y andenes se necesita seleccionar una cámara adecuada para la distancia, ángulo, velocidad de circulación, iluminación, tipo de placa y condiciones de operación.</p>
        <p>El proyecto debe considerar:</p>
        <ul>
          <li>Carril y punto de captura.</li>
          <li>Distancia y ángulo de lectura.</li>
          <li>Velocidad de los vehículos.</li>
          <li>Iluminación diurna y nocturna.</li>
          <li>Ubicación de la cámara.</li>
          <li>Calidad de imagen y configuración.</li>
          <li>Plataforma de reconocimiento y almacenamiento de eventos.</li>
          <li>Integración con control de acceso, si se requiere.</li>
        </ul>
        <p>Una cámara convencional de videovigilancia no garantiza reconocimiento confiable de placas. Se debe especificar una solución LPR/ANPR compatible y validar su desempeño en las condiciones reales del sitio.</p>
        </div>
      </section>

      <section aria-labelledby="compartir-imagenes">
        <div class="banda__titulo">
        <h2 id="compartir-imagenes">¿Es posible compartir imágenes de CCTV con clientes o corporativos?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Sí, cuando el sistema, la conectividad y los permisos de acceso lo permiten. Es posible diseñar una solución para que usuarios autorizados consulten información visual en tiempo real o bajo condiciones definidas. Para ello deben considerarse la seguridad de la red, los controles de acceso, la privacidad y las políticas de información de la empresa.</p>
        </div>
      </section>

      <div class="servicio-tipos">
        <section>
          <h2>Instalación de cámaras de seguridad para plantas industriales y manufactureras</h2>
          <p>Sistemas de videovigilancia para supervisar áreas de producción, accesos, zonas de almacenamiento, líneas de operación y espacios críticos para la continuidad de la planta.</p>
        </section>
        <section>
          <h2>Sistema CCTV para naves industriales y centros de distribución</h2>
          <p>Soluciones para perímetros, andenes, patios de maniobras, almacenes, recepción de mercancías y embarques.</p>
        </section>
        <section>
          <h2>Circuito de cámaras de seguridad para oficinas corporativas y edificios empresariales</h2>
          <p>Sistemas CCTV para accesos, estacionamientos, áreas comunes, zonas de circulación y espacios administrativos.</p>
        </section>
        <section>
          <h2>Cámaras de seguridad para hospitales y centros de salud</h2>
          <p>Infraestructura de videovigilancia para áreas comunes, accesos, pasillos, estacionamientos y espacios definidos por las políticas de seguridad del inmueble.</p>
        </section>
        <section>
          <h2>Instalación de cámaras de vigilancia para universidades y centros de investigación</h2>
          <p>Soluciones para edificios, accesos, laboratorios, estacionamientos y zonas de circulación, considerando los lineamientos de privacidad correspondientes.</p>
        </section>
        <section>
          <h2>Sistemas de cámaras para centros comerciales y espacios de uso empresarial</h2>
          <p>Sistemas de cámaras de vigilancia para áreas comunes, accesos, estacionamientos, zonas de servicio y espacios de operación.</p>
        </section>
      </div>

      <section aria-labelledby="nave-industrial">
        <div class="banda__titulo">
        <h2 id="nave-industrial">¿Qué sistema de cámaras de seguridad necesita una nave industrial?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Una nave industrial requiere un sistema CCTV definido a partir de sus dimensiones, distribución, iluminación, procesos, accesos, almacenes y zonas de riesgo. La solución puede combinar cámaras fijas, equipos especializados, infraestructura de red, almacenamiento y monitoreo, según el levantamiento técnico y los objetivos de seguridad.</p>
        </div>
      </section>

      <section aria-labelledby="parques-industriales">
        <div class="banda__titulo">
        <h2 id="parques-industriales">Instalación de cámaras de seguridad en parques industriales de Querétaro</h2>
        </div>
        <div class="banda__cuerpo">
        <p><strong>Base de operaciones: Querétaro, Qro.</strong> Desde Querétaro, ID Industrial cuenta con capacidad para atender proyectos de CCTV empresarial e industrial en un radio aproximado de 100 km, sujeto a la ubicación, alcance y condiciones de cada proyecto.</p>
        <p>La ubicación de los parques industriales representa una oportunidad para atender empresas manufactureras, proveedores de la industria automotriz, electrónica, aeroespacial y otros sectores que requieren infraestructura de videovigilancia profesional.</p>
        <table class="servicio-tabla">
          <caption>Parques industriales de Querétaro que atendemos</caption>
          <thead>
            <tr>
              <th scope="col">Parque industrial</th>
              <th scope="col">Qué atendemos</th>
              <th scope="col">Ubicación</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($parques as [$nombre, $mapa, $texto]): ?>
              <tr>
                <th scope="row"><?php echo htmlspecialchars($nombre); ?></th>
                <td><?php echo htmlspecialchars($texto); ?></td>
                <td class="servicio-tabla__accion"><a href="<?php echo htmlspecialchars($mapa); ?>" target="_blank" rel="noopener" aria-label="Ver en Google Maps: <?php echo htmlspecialchars($nombre); ?>">Ver en Google Maps</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <p>Además de los parques industriales de Querétaro, la capacidad de atención de ID Industrial contempla proyectos en ciudades cercanas del Bajío, sujeto a la ubicación y alcance del servicio.</p>
        <ul>
          <li><strong>Celaya, Guanajuato:</strong> corredores industriales y empresas de manufactura.</li>
          <li><strong>San José Iturbide, Guanajuato:</strong> parques industriales y empresas proveedoras.</li>
          <li><strong>San Miguel de Allende (SMA), Guanajuato:</strong> instalaciones empresariales e industriales de la región.</li>
          <li><strong>Salamanca, Guanajuato:</strong> zonas industriales y manufactureras.</li>
        </ul>
        </div>
      </section>

      <section aria-labelledby="cableadas">
        <div class="banda__titulo">
        <h2 id="cableadas">Instalación de cámaras de seguridad cableadas para empresas</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Los sistemas CCTV cableados son una alternativa para instalaciones que requieren infraestructura física de comunicaciones, alimentación y transmisión de datos conforme a la arquitectura del proyecto. Su diseño debe considerar rutas de canalización, distancias, condiciones ambientales, disponibilidad de red y posibilidades de crecimiento.</p>
        </div>
      </section>

      <section aria-labelledby="inalambricas">
        <div class="banda__titulo">
        <h2 id="inalambricas">Cámaras de seguridad inalámbricas en Querétaro para empresas</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Las cámaras inalámbricas pueden ser adecuadas para determinados escenarios, siempre que las condiciones de conectividad, alimentación, cobertura y seguridad de red sean compatibles con el proyecto. No todos los entornos industriales son adecuados para una solución inalámbrica. Por eso, antes de seleccionar equipos es importante realizar una evaluación técnica.</p>
        <h3>Cables para cámaras de seguridad y canalización profesional</h3>
        <p>La infraestructura física es un componente esencial de la instalación. De acuerdo con el alcance del proyecto, se pueden contemplar cables para cámaras de seguridad, canalización, soportes, rutas de instalación, cableado estructurado y elementos complementarios.</p>
        </div>
      </section>

      <section aria-labelledby="inalambricas-nave">
        <div class="banda__titulo">
        <h2 id="inalambricas-nave">¿Conviene instalar cámaras de seguridad inalámbricas en una nave industrial?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Depende de las condiciones de la nave, la cobertura de red, la alimentación eléctrica, las interferencias, las distancias y los requerimientos de continuidad. En muchos proyectos industriales es conveniente evaluar una solución cableada o una arquitectura mixta. La decisión debe tomarse después de un levantamiento técnico.</p>
        </div>
      </section>

      <section aria-labelledby="proveedores">
        <div class="banda__titulo">
        <h2 id="proveedores">Tecnología y materiales para instalaciones profesionales de CCTV</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Para desarrollar proyectos de videovigilancia e infraestructura tecnológica, ID Industrial presenta una red de proveedores y marcas de referencia para el suministro de equipos y materiales, de acuerdo con los requerimientos de cada proyecto.</p>
        <div class="servicio-proveedores">
          <?php foreach ($proveedores as $grupo => $marcas): ?>
            <div>
              <p><strong><?php echo htmlspecialchars($grupo); ?></strong></p>
              <ul>
                <?php foreach ($marcas as [$marca, $sitio]): ?>
                  <li><?php if ($sitio): ?><a href="<?php echo htmlspecialchars($sitio); ?>" target="_blank" rel="noopener"><?php echo htmlspecialchars($marca); ?></a><?php else: ?><?php echo htmlspecialchars($marca); ?><?php endif; ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endforeach; ?>
        </div>
        <p>La selección de materiales y equipos se realiza de acuerdo con las especificaciones, disponibilidad y alcance de cada proyecto. La inclusión de estas marcas y proveedores no implica que todos los productos estén disponibles para cada instalación; los equipos y materiales específicos se confirman durante la cotización.</p>
        </div>
      </section>

      <section aria-labelledby="experiencia">
        <div class="banda__titulo">
        <h2 id="experiencia">Experiencia que respalda nuestra capacidad de ejecución</h2>
        </div>
        <div class="banda__cuerpo">
        <p>La experiencia de ID Industrial incluye proyectos de videovigilancia e infraestructura tecnológica para empresas de diferentes sectores. Entre los proyectos realizados se encuentran:</p>
        <ul class="servicio-fichas">
          <?php foreach ($clientes as [$cliente, $mapa, $servicios]): ?>
            <li>
              <p class="servicio-fichas__nombre"><?php echo htmlspecialchars($cliente); ?></p>
              <ul>
                <?php foreach ($servicios as $servicio): ?>
                  <li><?php echo htmlspecialchars($servicio); ?></li>
                <?php endforeach; ?>
              </ul>
              <?php if ($mapa): ?>
                <a href="<?php echo htmlspecialchars($mapa); ?>" target="_blank" rel="noopener" aria-label="Ver ubicación de <?php echo htmlspecialchars($cliente); ?> en Google Maps">Ver ubicación</a>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
        <p>Esta experiencia permite mostrar la participación de ID Industrial en proyectos que requieren videovigilancia, infraestructura de comunicaciones y equipamiento tecnológico.</p>
        </div>
      </section>

      <section aria-labelledby="multisede">
        <div class="banda__titulo">
        <h2 id="multisede">¿Puedo monitorear varias plantas industriales desde un solo centro de control?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Sí. Es posible diseñar una arquitectura de videovigilancia multisede para consultar y administrar cámaras de diferentes plantas desde un centro de control, siempre que exista conectividad, compatibilidad y una plataforma adecuada.</p>
        <p>El diseño puede incluir:</p>
        <ul>
          <li>Un VMS centralizado.</li>
          <li>Grabación local en cada planta.</li>
          <li>Acceso remoto a cámaras y grabadores.</li>
          <li>Usuarios y permisos por ubicación.</li>
          <li>Administración central de eventos.</li>
          <li>Conectividad segura entre sedes.</li>
          <li>Políticas de almacenamiento y retención por instalación.</li>
          <li>Segmentación y protección de las redes.</li>
        </ul>
        <p>Una arquitectura distribuida puede permitir que cada planta conserve la grabación local mientras el centro de control consulta video y eventos autorizados.</p>
        <p>Para empresas con varias instalaciones es importante dimensionar el ancho de banda entre sedes y evitar que la transmisión continua de todas las cámaras sature los enlaces de comunicación.</p>
        </div>
      </section>

      <section aria-labelledby="nave-nueva">
        <div class="banda__titulo">
        <h2 id="nave-nueva">¿Qué cámara con inteligencia artificial me conviene para una nave industrial nueva?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>La cámara adecuada depende de lo que necesitas supervisar. No se recomienda elegir un modelo únicamente por resolución o precio. Para una nave industrial nueva pueden evaluarse diferentes categorías:</p>
        <ul>
          <li><strong>Cámaras IP fijas:</strong> para accesos, pasillos, áreas de producción y puntos específicos.</li>
          <li><strong>Cámaras tipo bullet:</strong> para determinadas aplicaciones exteriores y supervisión perimetral.</li>
          <li><strong>Cámaras domo:</strong> para interiores y áreas donde se requiera un formato discreto y protegido.</li>
          <li><strong>Cámaras PTZ:</strong> para supervisar áreas amplias mediante movimiento, inclinación y acercamiento.</li>
          <li><strong>Cámaras con analítica IA:</strong> para aplicaciones específicas como detección de intrusión, cruce de línea o clasificación de eventos, según el modelo.</li>
          <li><strong>Cámaras LPR/ANPR:</strong> para reconocimiento de placas en accesos vehiculares y casetas.</li>
        </ul>
        <p>La propuesta debe incluir la selección de lentes, resolución, iluminación, protección ambiental, analítica, conectividad, almacenamiento y compatibilidad con el VMS.</p>
        <p>Para una nave nueva, ID Industrial recomienda realizar el levantamiento y diseño de cobertura antes de cerrar la selección de equipos.</p>
        </div>
      </section>

      <section aria-labelledby="desde-obra">
        <div class="banda__titulo">
        <h2 id="desde-obra">¿Se puede instalar CCTV con inteligencia artificial desde la etapa de obra?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Sí. Instalar CCTV desde obra es una de las mejores oportunidades para diseñar correctamente la infraestructura de videovigilancia de una nueva planta o corporativo.</p>
        <p>La planeación temprana permite coordinar:</p>
        <ul>
          <li>Canalizaciones y trayectorias de cableado.</li>
          <li>Registros y puntos de conexión.</li>
          <li>Cableado estructurado y fibra óptica, cuando se requiera.</li>
          <li>Switches y alimentación PoE.</li>
          <li>Cuartos de comunicaciones y racks.</li>
          <li>Ubicación y altura de cámaras.</li>
          <li>Espacios para NVR, servidores y almacenamiento.</li>
          <li>Integración con control de acceso y sistemas de seguridad.</li>
          <li>Conectividad para monitoreo remoto.</li>
          <li>Crecimiento futuro de la instalación.</li>
        </ul>
        <p>En proyectos de <span lang="en">nearshoring</span> y <span lang="en">softlanding</span>, esta coordinación ayuda a incorporar la infraestructura CCTV dentro de la planeación general de la obra.</p>
        <p>ID Industrial puede participar en proyectos de instalación y adecuación de infraestructura tecnológica conforme al alcance contratado.</p>
        <?php idindustrial_banner([
          'pagina' => 'data-center',
          'imagen' => 'assets/img/data-center-racks-servidores-queretaro.webp',
          'ancho' => 1552,
          'alto' => 404,
          'alt' => 'Técnico con tableta en un pasillo de racks de un centro de datos',
          'titulo' => 'Design & Build de data centers en Querétaro',
          'enlace' => 'Conoce cómo diseñamos y construimos sites y centros de datos',
          'sizes' => '(max-width: 1100px) calc(100vw - 40px), 760px',
        ], $basePath); ?>
        </div>
      </section>

      <section aria-labelledby="precio">
        <div class="banda__titulo">
        <h2 id="precio">¿Cuánto cuesta instalar cámaras de seguridad en Querétaro?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>El precio de un proyecto CCTV depende de las características de la instalación y de la tecnología seleccionada. Entre los principales factores que determinan la inversión se encuentran:</p>
        <ul>
          <li>Cantidad de cámaras y características técnicas.</li>
          <li>Resolución y capacidades de analítica o inteligencia artificial.</li>
          <li>Tipo de instalación: interior, exterior o ambiente industrial.</li>
          <li>Infraestructura de red y cableado.</li>
          <li>Canalización y materiales.</li>
          <li>Servidores y almacenamiento de video.</li>
          <li>Configuración, puesta en operación e integración.</li>
          <li>Condiciones físicas y dimensiones del inmueble.</li>
          <li>Requerimientos de acceso remoto o consulta de información.</li>
        </ul>
        <p>En proyectos industriales, la inversión debe evaluarse considerando la cobertura, confiabilidad, escalabilidad y utilidad operativa del sistema, no únicamente el precio unitario de las cámaras.</p>
        </div>
      </section>

      <section aria-labelledby="cotizacion-cctv" class="servicio-cotiza">
        <div class="banda__titulo">
        <h2 id="cotizacion-cctv">Cotización de cámaras de seguridad para empresas en Querétaro y parques industriales</h2>
        </div>
        <div class="banda__cuerpo">
        <p>En ID Industrial podemos evaluar los requerimientos de tu instalación para desarrollar una propuesta de acuerdo con el alcance del proyecto. Solicita una cotización para:</p>
        <ul>
          <li>Instalación de cámaras de seguridad en Querétaro.</li>
          <li>Venta e instalación de cámaras de seguridad para empresas.</li>
          <li>Sistemas CCTV para naves industriales.</li>
          <li>Videovigilancia para parques industriales.</li>
          <li>Sistemas de cámaras para oficinas corporativas.</li>
          <li>CCTV con cámaras de última generación e IA.</li>
          <li>Infraestructura de canalización y cableado para videovigilancia.</li>
        </ul>
        <h3>¿Cómo solicitar una cotización de cámaras de seguridad para una empresa?</h3>
        <p>Para cotizar un sistema CCTV empresarial se recomienda proporcionar la ubicación del inmueble, tipo de instalación, planos disponibles, áreas que requieren vigilancia, cantidad aproximada de cámaras y necesidades de almacenamiento o acceso remoto. Con esta información se puede programar una evaluación y definir el alcance técnico y económico.</p>
        <p><a class="button button--primary" href="<?php echo htmlspecialchars($enlaceCotizar); ?>">Solicitar cotización de CCTV</a></p>
        </div>
      </section>

      <section aria-labelledby="manufactura">
        <div class="banda__titulo">
        <h2 id="manufactura">Sistema de videovigilancia empresa manufactura</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Un sistema de videovigilancia profesional puede contribuir a mejorar la supervisión y protección de instalaciones empresariales.</p>
        <ul>
          <li><strong>Protección de activos:</strong> permite supervisar materias primas, maquinaria, inventarios y producto terminado.</li>
          <li><strong>Visibilidad de procesos:</strong> facilita la revisión visual de áreas productivas y operativas.</li>
          <li><strong>Supervisión de almacenes y embarques:</strong> ayuda a documentar actividades de recepción, almacenamiento y despacho.</li>
          <li><strong>Apoyo a la cadena de suministro:</strong> puede aportar información visual para clientes y responsables autorizados cuando la arquitectura lo permite.</li>
          <li><strong>Análisis de información:</strong> las cámaras con IA integrada pueden ofrecer funciones de analítica que apoyen objetivos específicos de operación.</li>
          <li><strong>Escalabilidad:</strong> una arquitectura correctamente planeada puede facilitar futuras ampliaciones e integraciones.</li>
          <li><strong>Infraestructura tecnológica:</strong> la integración con cableado, servidores y redes permite desarrollar soluciones que respondan a necesidades empresariales más amplias.</li>
          <li><strong>Mantenimiento y documentación:</strong> los planos y memorias técnicas contemplados en el alcance contratado facilitan la administración posterior del sistema.</li>
        </ul>
        <h3>¿Cómo calcular el almacenamiento de 32 cámaras CCTV?</h3>
        <p>Como referencia de dimensionamiento, puede utilizarse esta fórmula aproximada:</p>
        <p class="servicio-formula">Almacenamiento diario en GB = bitrate en Mbps × 10.8 × número de cámaras</p>
        <p>Ejemplo ilustrativo para 32 cámaras que transmiten a un promedio constante de 4 Mbps:</p>
        <ul>
          <li>32 cámaras.</li>
          <li>4 Mbps por cámara.</li>
          <li>Grabación continua durante 24 horas.</li>
          <li>Consumo aproximado: 1,382 GB diarios, equivalente a 1.38 TB diarios.</li>
          <li>Para 15 días: aproximadamente 20.7 TB.</li>
          <li>Para 30 días: aproximadamente 41.5 TB.</li>
        </ul>
        <p>Estas cifras son estimaciones de datos de video sin considerar márgenes operativos, redundancia, RAID, sistema de archivos, metadatos, sobreaprovisionamiento ni variaciones del bitrate. La capacidad física del almacenamiento debe dimensionarse con esos factores adicionales.</p>
        <h3>¿Cómo se calcula el ancho de banda de las cámaras IP?</h3>
        <p>Para una estimación inicial se suman los bitrates de las cámaras que transmiten simultáneamente.</p>
        <p>Por ejemplo, 32 cámaras a 4 Mbps representan aproximadamente 128 Mbps de tráfico de video agregado, sin considerar sobrecargas, tráfico adicional, consultas simultáneas o transmisiones secundarias.</p>
        <p>La red debe dimensionarse considerando:</p>
        <ul>
          <li>Tráfico de todas las cámaras.</li>
          <li>Capacidad de switches y enlaces.</li>
          <li>Grabación local o centralizada.</li>
          <li>Visualización simultánea por operadores.</li>
          <li>Transmisión entre diferentes plantas.</li>
          <li>Acceso remoto.</li>
          <li>Redundancia y crecimiento futuro.</li>
        </ul>
        <p>En proyectos multisede es importante evaluar la transmisión de video hacia el centro de control. Una arquitectura con grabación local y consulta remota bajo demanda puede reducir la demanda de ancho de banda entre plantas.</p>
        <h3>¿Qué retención de video conviene para una planta industrial?</h3>
        <p>Un periodo de 15 a 30 días puede utilizarse como referencia inicial de dimensionamiento, pero el plazo debe definirse con Seguridad Industrial, TIC, auditoría y las políticas internas de la empresa.</p>
        <p>La retención depende de la finalidad de la videovigilancia, los requerimientos del cliente, las condiciones contractuales y la capacidad de almacenamiento. No debe establecerse un periodo universal sin revisar las obligaciones y necesidades de cada organización.</p>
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

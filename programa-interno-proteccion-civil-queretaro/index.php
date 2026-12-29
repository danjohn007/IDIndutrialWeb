<?php
// Bitácora ID. Desde el 29-dic-2026 lleva el contenido del PDF «SEO & GEO Bitácora ID programa
// interno de protección civil»; antes vivía en /bitacora-id/, que redirige aquí (.htaccess).
// Cada cambio al texto lleva un comentario CORRECCIÓN y está en docs/web-nueva/correcciones/bitacora-id.md.
$basePath = '../';
$assetUrlBase = 'https://idindustrial.com.mx/';
// CORRECCIÓN: el PDF trae la URL con .html; todas las del sitio terminan en /.
$canonicalUrl = 'https://idindustrial.com.mx/programa-interno-proteccion-civil-queretaro/';
$paginaActual = 'bitacora'; // clave de paginas.php: con ella salen sus teléfonos y sus banners

// CORRECCIÓN: el metatítulo venía con punto final.
$title = 'Bitácora ID: La app que organiza tu programa interno de Protección Civil en Querétaro';
$description = 'Controla mantenimientos, alertas y evidencias de tu programa interno de Protección Civil con Bitácora ID. Solicita una demostración en Querétaro.';
$actualizado = ['2026-12-29', '29 de diciembre de 2026'];

require_once __DIR__ . '/../includes/datos.php';
require_once __DIR__ . '/../includes/paginas.php';
require_once __DIR__ . '/../includes/banner.php';
require_once __DIR__ . '/../includes/enlaces.php';
require_once __DIR__ . '/../includes/portada.php';
require_once __DIR__ . '/../includes/ilustracion.php';

$migas = [
  ['nombre' => 'Inicio', 'ruta' => ''],
  ['nombre' => 'Bitácora ID'],
];

$enlaceCotizar = idindustrial_enlace_cotizar($basePath, 'bitacora');
$cta = static function (string $texto) use ($enlaceCotizar): void {
  echo '<p class="servicio-cta"><a class="button button--primary" href="' . htmlspecialchars($enlaceCotizar) . '">' . htmlspecialchars($texto) . '</a></p>';
};
$enlaceDemo = 'https://wa.me/' . idindustrial_contacto($paginaActual)['whatsapp'] . '?text=' . rawurlencode('Hola ID Industrial, quiero una demostración de Bitácora ID');
$enlacePortal = $basePath . 'crm/portal';
$datosApp = idindustrial_datos()['app'];

$jsonLd = [
  [
    '@type' => 'WebPage',
    '@id' => $canonicalUrl . '#webpage',
    'url' => $canonicalUrl,
    'name' => $title,
    'description' => $description,
    'inLanguage' => 'es-MX',
    'isPartOf' => ['@id' => idindustrial_id_sitio()],
    'about' => ['@id' => $canonicalUrl . '#bitacora-id'],
    'mainEntity' => ['@id' => $canonicalUrl . '#service'],
    'breadcrumb' => ['@id' => $canonicalUrl . '#breadcrumb'],
    'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $assetUrlBase . 'assets/img/bitacora-id-soporte-mantenimiento-industrial.webp', 'width' => 1920, 'height' => 800],
    'dateModified' => $actualizado[0],
  ],
  [
    '@type' => 'SoftwareApplication',
    '@id' => $canonicalUrl . '#bitacora-id',
    'name' => 'Bitácora ID',
    'applicationCategory' => 'BusinessApplication',
    'operatingSystem' => 'iOS, Android',
    'description' => 'Aplicación para monitoreo de dispositivos compatibles, alertas, seguimiento de mantenimiento y gestión de evidencias de infraestructura.',
    'downloadUrl' => array_values($datosApp),
    'publisher' => ['@id' => idindustrial_id_org()],
  ],
  [
    '@type' => 'Service',
    '@id' => $canonicalUrl . '#service',
    'name' => 'Implementación y soporte de Bitácora ID',
    'serviceType' => [
      'Monitoreo de infraestructura',
      'Gestión de mantenimiento preventivo y correctivo',
      'Integración tecnológica de sistemas de seguridad',
      'Gestión documental de infraestructura',
    ],
    'provider' => ['@id' => idindustrial_id_org()],
    'areaServed' => [
      ['@type' => 'City', 'name' => 'Querétaro'],
      ['@type' => 'Place', 'name' => 'Bajío'],
    ],
    'mainEntityOfPage' => ['@id' => $canonicalUrl . '#webpage'],
  ],
];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="inicio" class="servicio">
  <?php /* Slide 1 del PDF. Los otros dos van en el texto: solo Inicio lleva carrusel (cliente, 28-dic-2026). */ ?>
  <div class="portada portada--foto portada--fija portada--titulos">
    <?php $foto = $basePath . 'assets/img/bitacora-id-soporte-mantenimiento-industrial'; ?>
    <img src="<?php echo htmlspecialchars($foto); ?>.webp" srcset="<?php echo htmlspecialchars("$foto-640.webp 640w, $foto-1024.webp 1024w, $foto-1440.webp 1440w, $foto.webp 1920w"); ?>" sizes="100vw" alt="Supervisor con casco y chaleco consulta una tableta dentro de una nave industrial" width="1920" height="800" fetchpriority="high" decoding="async">
    <p class="portada__titulo">Monitoreo inteligente</p>
  </div>

  <section class="servicio-intro">
    <div class="container servicio-intro__contenido">
      <?php idindustrial_migas($migas, $basePath); ?>
      <h1>Bitácora ID: monitoreo, mantenimiento y control de tu programa interno de Protección Civil en Querétaro</h1>
      <p>Consulta temperatura, humedad, tendencias y estados de los dispositivos integrados.</p>
      <div class="servicio-intro__acciones">
        <a class="button button--primary" href="#que-es">Conocer Bitácora ID</a>
        <?php /* CORRECCIÓN: «Pide un demostración vía Whatsapp» → «Pide una demostración vía WhatsApp». */ ?>
        <a class="button button--ghost" href="<?php echo htmlspecialchars($enlaceDemo); ?>" target="_blank" rel="noopener">Pide una demostración vía WhatsApp</a>
      </div>
      <p class="servicio-fecha">Actualizado el <time datetime="<?php echo $actualizado[0]; ?>"><?php echo $actualizado[1]; ?></time></p>
    </div>
  </section>

  <div class="servicio-presentacion">
    <div class="container servicio-presentacion__rejilla">
      <div class="servicio-presentacion__texto">
        <p>¿Tu empresa puede demostrar cuándo se revisaron sus sistemas de seguridad, quién realizó el mantenimiento y cuánto se ha invertido en conservarlos?</p>
      </div>
      <div class="servicio-presentacion__lado">
        <p>Con Bitácora ID, la aplicación de ID Industrial disponible para iOS y Android, puedes monitorear el estado de tu infraestructura, recibir alertas, registrar mantenimientos preventivos y correctivos y conservar evidencias para gestionar tu programa interno de Protección Civil.</p>
        <p>Aprovecha tus instalaciones actuales, identifica necesidades de mantenimiento y organiza la información que necesitas para tomar decisiones, atender auditorías y respaldar tus procesos de protección civil.</p>
        <p>ID Industrial es una firma mexicana de ingeniería e integración tecnológica con base en Querétaro y presencia comercial en el Bajío. Desarrolla e implementa soluciones de CCTV, control de accesos, cableado estructurado, fibra óptica, servidores, sites, sistemas de detección y mitigación de incendios, además de aplicaciones y software.</p>
        <p>Su aplicación Bitácora ID permite gestionar información relacionada con la infraestructura instalada, monitorear variables y estados de dispositivos compatibles, recibir alertas y documentar actividades de mantenimiento preventivo y correctivo.</p>
        <?php /* CORRECCIÓN: faltaban la coma antes de «así como» y el punto final. */ ?>
        <p>La plataforma está dirigida a empresas industriales, oficinas, edificios corporativos, centros comerciales, hospitales, escuelas, universidades y centros de investigación que necesitan mejorar la administración de sus recursos de seguridad, mantenimiento y protección civil, así como facilitar el trabajo de sus brigadas internas de protección civil y seguridad e higiene.</p>
        <p>ID Industrial complementa la plataforma con servicios de evaluación, levantamiento, integración, instalación y mantenimiento técnico, de acuerdo con las necesidades de cada inmueble.</p>
      </div>
    </div>
  </div>

<?php ob_start(); ?>
      <section aria-labelledby="que-es">
        <div class="banda__titulo">
        <h2 id="que-es">¿Qué es Bitácora ID y cómo ayuda a tu empresa?</h2>
        <?php idindustrial_telefonos([['datos-por-equipo', 'Pantalla «Por equipo» de la app: temperatura, humedad, humo o gas y flama de un sensor en línea, con su historial de 24 horas']], 'titulo', $basePath); ?>
        </div>
        <div class="banda__cuerpo">
        <p>Bitácora ID es una plataforma digital que comunica el estado de la infraestructura instalada en tu centro de trabajo y permite dar seguimiento a las actividades necesarias para mantenerla en condiciones de operación.</p>
        <?php /* CORRECCIÓN: «iOS & Android» → «iOS y Android»; faltaba el punto final. */ ?>
        <p>Descárgala hoy mismo, disponible para iOS y Android.</p>
        <div class="app-tiendas">
          <?php foreach ($datosApp as $tienda => $url): ?>
            <a class="button button--primary" href="<?php echo htmlspecialchars($url); ?>" target="_blank" rel="noopener noreferrer">Descargar en <?php echo htmlspecialchars($tienda); ?></a>
          <?php endforeach; ?>
        </div>
        <p>Mediante la integración de sensores, sistemas de alarma de detección de incendios, CCTV y otros dispositivos compatibles, puedes centralizar información sobre el funcionamiento de tus instalaciones y recibir notificaciones de los eventos o condiciones que hayas configurado.</p>
        <p>No necesitas comenzar reemplazando todos tus equipos. Primero podemos evaluar tu infraestructura existente, identificar qué elementos son compatibles y definir qué integraciones o actualizaciones requiere tu proyecto.</p>
        <h3>Una plataforma para administrar la infraestructura de tu inmueble</h3>
        <p>Bitácora ID puede ayudarte a dar seguimiento a:</p>
        <ul>
          <li>Temperatura y humedad en áreas monitoreadas.</li>
          <li>Estados y alertas de sensores compatibles.</li>
          <li>Eventos de sistemas de detección de incendios.</li>
          <li>Información de CCTV y controles de acceso cuando la integración técnica lo permita.</li>
          <li>Mantenimientos preventivos y correctivos.</li>
          <li>Vida útil y necesidades de reemplazo de dispositivos.</li>
          <li>Equipos críticos como UPS, baterías, maquinaria y sistemas eléctricos, cuando exista instrumentación o registro compatible.</li>
          <li>Evidencias, facturas, proveedores y responsables de mantenimiento.</li>
        </ul>
        <p>No se trata solamente de recibir alertas: se trata de conservar un historial que permita entender qué ocurrió, cuándo ocurrió y qué acciones se realizaron.</p>
        <h3>Información en tiempo real para tomar mejores decisiones</h3>
        <?php idindustrial_telefonos([
          ['dispositivos', 'Pantalla «Dispositivos» de la app: un sensor con su temperatura, su humedad y el nivel de humo y gas contra su umbral'],
          ['historial-encendidos', 'Pantalla «Historial» de la app: cuándo se encendió y se apagó un equipo, y qué rutina lo hizo'],
        ], 'cuerpo', $basePath); ?>
        <h4>Monitoreo de temperatura y humedad</h4>
        <p>Visualiza lecturas, tendencias y cambios de las variables monitoreadas desde la aplicación.</p>
        <h4>Detección y alertas</h4>
        <p>Consulta estados y recibe notificaciones de los dispositivos y eventos que se encuentren integrados.</p>
        </div>
      </section>

      <?php /* Banner 1 del PDF: diseño y construcción de centros de datos. */ idindustrial_enlace($paginaActual, 1, $basePath); ?>

      <section aria-labelledby="ahorra">
        <div class="banda__titulo">
        <h2 id="ahorra">Ahorra en mantenimiento y aprovecha la infraestructura que ya tienes</h2>
        <?php idindustrial_telefonos([['conectar-equipo', 'Pantalla «Nuevo dispositivo» de la app: lista de equipos que se pueden conectar, como sensores ESP32, Shelly, Hikvision, ZKTeco y cámaras de otra marca']], 'titulo', $basePath); ?>
        </div>
        <div class="banda__cuerpo">
        <p>La renovación de instalaciones no siempre requiere comenzar desde cero.</p>
        <p>Antes de invertir en nuevos dispositivos, ID Industrial puede realizar un levantamiento técnico para conocer el estado de tus equipos, identificar las condiciones de la infraestructura y determinar qué elementos pueden aprovecharse.</p>
        <p>Con esta información puedes establecer prioridades de inversión, programar mantenimientos y documentar los recursos destinados a conservar tus instalaciones.</p>
        <h3>¿Cómo puedes optimizar tus recursos?</h3>
        <ol>
          <li>Identifica los equipos y sistemas que ya tienes instalados.</li>
          <li>Registra sus condiciones de operación y necesidades de mantenimiento.</li>
          <li>Determina qué dispositivos pueden integrarse a Bitácora ID.</li>
          <li>Establece prioridades de mantenimiento preventivo y correctivo.</li>
          <li>Documenta trabajos, proveedores, facturas y evidencias.</li>
          <li>Consulta reportes y tendencias para tomar decisiones de inversión.</li>
        </ol>
        <?php /* CORRECCIÓN: se quita la etiqueta «Propuesta de valor:», que es texto interno; «Qro.,» → «Querétaro». */ ?>
        <p>Gracias a las nuevas tecnologías puedes ahorrar costos en la renovación de tu VoBo de Protección Civil en Querétaro y dar visibilidad y trazabilidad a los recursos financieros orientados al mantenimiento correctivo y preventivo de tus instalaciones.</p>
        <p>El ahorro dependerá del estado de la infraestructura, los requisitos de la autoridad competente y las adecuaciones que efectivamente necesite cada inmueble. Bitácora ID no sustituye los dictámenes ni garantiza la aprobación de trámites.</p>
        <?php $cta('Contáctanos'); ?>
        </div>
      </section>

      <section aria-labelledby="programa-interno">
        <div class="banda__titulo">
        <h2 id="programa-interno">Programa interno de Protección Civil en Querétaro: organiza, documenta y da seguimiento</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Un programa interno de Protección Civil requiere más que documentos archivados. Necesita organización, responsables, procedimientos, capacitación, mantenimiento y evidencia de las actividades realizadas.</p>
        <p>Bitácora ID funciona como herramienta de apoyo para gestionar información y dar seguimiento a las actividades relacionadas con el programa interno de protección civil de tu empresa.</p>
        <?php /* CORRECCIÓN: «La ley general» → «La Ley General», nombre de la ley. */ ?>
        <p>La Ley General de Protección Civil y su reglamento contemplan la organización de las unidades internas, prevención, auxilio, contingencias, recuperación y continuidad de operaciones.</p>
        <h3>Plan Operativo: prevención y auxilio</h3>
        <p>Facilita el registro y seguimiento de actividades como:</p>
        <ul>
          <li>Revisiones de equipos de seguridad.</li>
          <li>Mantenimiento de sistemas contra incendio.</li>
          <li>Inspecciones de CCTV y controles de acceso.</li>
          <li>Registro de simulacros y actividades de capacitación.</li>
          <li>Identificación de incidentes y falsas alarmas.</li>
          <li>Seguimiento de responsables y acciones correctivas.</li>
        </ul>
        <h3>Plan de Contingencia: respuesta a emergencias</h3>
        <p>Centraliza información que puede apoyar a la Unidad Interna de Protección Civil durante la atención de incidentes:</p>
        <ul>
          <li>Alertas de dispositivos y sensores integrados.</li>
          <li>Identificación de zonas involucradas.</li>
          <li>Registro de eventos y activaciones.</li>
          <li>Evidencias de atención.</li>
          <li>Seguimiento de acciones realizadas por las brigadas.</li>
        </ul>
        <h3>Plan de continuidad: recuperación y operación</h3>
        <p>Conserva información que ayuda a evaluar las condiciones de la infraestructura después de un incidente:</p>
        <ul>
          <li>Historial de fallas y eventos.</li>
          <li>Equipos que requieren reparación o reemplazo.</li>
          <li>Mantenimientos pendientes.</li>
          <li>Evidencias de intervenciones.</li>
          <li>Seguimiento de proveedores.</li>
          <li>Información para priorizar la recuperación operativa.</li>
        </ul>
        <p>Bitácora ID es una herramienta de apoyo documental y tecnológico. No sustituye al responsable del programa interno, a la unidad interna de Protección Civil, a los procedimientos de emergencia ni a los servicios de respuesta.</p>
        <?php $cta('Solicitar una evaluación para mi programa interno'); ?>
        <?php /* Slide 2 del PDF. */ ?>
        <div class="lamina">
          <p class="lamina__titulo">Detecta. Alerta. Actúa.</p>
          <p>Recibe alertas de los sensores y sistemas de detección integrados con tu plataforma.</p>
          <a class="button button--primary" href="<?php echo htmlspecialchars($enlaceDemo); ?>" target="_blank" rel="noopener">Solicitar una demostración</a>
        </div>
        </div>
        <?php idindustrial_foto(['imagen' => 'assets/img/bitacora-id-alertas-planta-industrial.webp', 'alt' => 'Planta industrial de noche con cámaras y pantallas de monitoreo'], $basePath); ?>
      </section>

      <section aria-labelledby="visto-bueno">
        <div class="banda__titulo">
        <h2 id="visto-bueno">Visto bueno de Protección Civil en Querétaro: conserva evidencias y facilita el seguimiento documental</h2>
        <?php idindustrial_ilustracion('bitacora-id-gestion-documental-inspeccion', 'Hoja de inspección de seguridad de ID Industrial frente a la tubería roja de un sistema contra incendios', 'titulo', $basePath); ?>
        </div>
        <div class="banda__cuerpo">
        <p>La obtención o renovación del visto bueno de Protección Civil en Querétaro puede requerir diferentes documentos, inspecciones, dictámenes y evidencias, según el inmueble, su actividad y la regulación aplicable.</p>
        <p>Con Bitácora ID puedes organizar el historial de mantenimiento de tus instalaciones y conservar información para apoyar la preparación de expedientes y auditorías.</p>
        <h3>Documentación que puedes registrar</h3>
        <ul>
          <li>Dictámenes eléctricos.</li>
          <li>Dictámenes estructurales.</li>
          <li>Dictámenes de instalaciones de gas.</li>
          <li>Evidencias de mantenimiento preventivo y correctivo.</li>
          <li>Facturas y órdenes de servicio.</li>
          <li>Datos de proveedores y cuadrillas responsables.</li>
          <li>Fotografías y videos de los trabajos realizados.</li>
          <li>Historial de inspecciones y revisiones.</li>
          <li>Registros de incidentes y acciones correctivas.</li>
        </ul>
        <h3>¿Cómo ayuda a preparar tu dictamen de Protección Civil?</h3>
        <p>La plataforma permite consultar y organizar evidencias relacionadas con la infraestructura de seguridad y mantenimiento. Esto puede facilitar la identificación de pendientes y la disponibilidad de documentos durante una revisión.</p>
        <p>ID Industrial puede evaluar los sistemas técnicos y realizar los trabajos de ingeniería que correspondan a su alcance profesional.</p>
        <p>La emisión de dictámenes, autorizaciones y vistos buenos corresponde a los profesionales facultados y autoridades competentes, según el tipo de documento y la jurisdicción.</p>
        <?php $cta('Agendar una revisión documental y técnica'); ?>
        <?php /* Slide 3 del PDF. */ ?>
        <div class="lamina">
          <p class="lamina__titulo">Gestión documental</p>
          <p>Menos incertidumbre. Más control.</p>
          <a class="button button--primary" href="<?php echo htmlspecialchars($enlaceCotizar); ?>">Solicitar levantamiento</a>
        </div>
        </div>
      </section>

      <?php /* Banner 2 del PDF: «Conoce el Ojo de Dios». */ idindustrial_enlace($paginaActual, 2, $basePath); ?>

      <section aria-labelledby="seguro-empresarial">
        <div class="banda__titulo">
        <h2 id="seguro-empresarial">Bitácora ID y el seguro empresarial: información para documentar incidentes</h2>
        <?php idindustrial_telefonos([['central-de-incendio', 'Pantalla de una central de incendio en la app: sirena, estación manual, detector de calor y detector de humo, los cuatro en estado normal']], 'titulo', $basePath); ?>
        </div>
        <div class="banda__cuerpo">
        <?php /* CORRECCIÓN: «reclamación seguro», «reclamo seguro» y «ajustador seguros» son palabras clave de búsqueda; en el texto llevan «de». */ ?>
        <p>Cuando ocurre un siniestro, la empresa necesita reconstruir lo sucedido, identificar los daños, conservar evidencias y reunir información para realizar la reclamación de seguro ante su compañía aseguradora.</p>
        <p>Bitácora ID permite conservar registros de mantenimiento, eventos, incidencias y evidencias de la infraestructura que pueden resultar útiles para documentar antecedentes y condiciones de operación.</p>
        <h3>¿Qué información puedes tener disponible?</h3>
        <ul>
          <li>Historial de mantenimiento de los equipos involucrados.</li>
          <li>Evidencias de inspecciones anteriores.</li>
          <li>Facturas y registros de intervenciones.</li>
          <li>Identificación de dispositivos y zonas.</li>
          <li>Historial de alertas y eventos registrados.</li>
          <li>Evidencias fotográficas y audiovisuales disponibles.</li>
          <li>Datos de proveedores y responsables de mantenimiento.</li>
        </ul>
        <h3>Documentación y reclamación ante la aseguradora</h3>
        <p>La Ley sobre el Contrato de Seguro, en su artículo 66, establece como regla general un plazo máximo de cinco días para dar aviso por escrito del siniestro a la aseguradora, salvo disposición en contrario o lo estipulado en el contrato. Este plazo corresponde al aviso, no a la entrega completa de toda la documentación de la reclamación.</p>
        <p>Por ello, contar con información organizada puede ser importante cuando necesites atender una reclamación de seguro.</p>
        <p>En el proceso pueden intervenir diferentes especialistas:</p>
        <ul>
          <li><span><strong>Perito valuador:</strong> profesional que realiza una valuación conforme al objeto de su intervención.</span></li>
          <li><span><strong>Perito ajustador:</strong> interviene en la evaluación y documentación de los daños dentro del procedimiento de ajuste.</span></li>
          <li><span><strong>Ajustador de seguros:</strong> participa en la revisión del siniestro y la determinación de sus circunstancias conforme a la póliza.</span></li>
        </ul>
        <?php /* CORRECCIÓN: «Reclamación seguro» venía en la lista de especialistas y es un procedimiento: va como párrafo. */ ?>
        <p><strong>Reclamación de seguro:</strong> procedimiento mediante el cual el asegurado solicita las prestaciones que correspondan conforme a su contrato.</p>
        <p>Si necesitas realizar un reclamo de seguro, la documentación y los plazos aplicables deberán revisarse con tu aseguradora y los profesionales correspondientes.</p>
        <p><strong>ID Industrial aporta información técnica y registros de infraestructura dentro del alcance de sus servicios. No actúa como aseguradora, ajustador de seguros ni perito valuador, ni garantiza la procedencia de una reclamación.</strong></p>
        <?php $cta('Solicitar diagnóstico y organización de evidencias'); ?>
        </div>
      </section>

      <section aria-labelledby="ojo-de-dios">
        <div class="banda__titulo">
        <h2 id="ojo-de-dios">Ojo de Dios: integra tu CCTV, sensores y sistemas de seguridad</h2>
        <?php idindustrial_ilustracion('monitoreo-centralizado-ojo-de-dios', 'Ilustración de un centro de monitoreo: video, accesos, alertas y reportes en una misma pantalla', 'titulo', $basePath); ?>
        </div>
        <div class="banda__cuerpo">
        <?php /* CORRECCIÓN: se quita el renglón «Concepto comercial de integración», que es una nota interna. */ ?>
        <h3>Una visión centralizada de los eventos de tu infraestructura</h3>
        <p>Si el CCTV instalado en tu empresa permite la integración técnica con Bitácora ID, podemos evaluar la implementación de Ojo de Dios: una solución de visualización y monitoreo que relaciona información de los sistemas conectados para facilitar el seguimiento de eventos.</p>
        <p>La integración puede considerar:</p>
        <ul>
          <li>Sensores de sistemas de alarma contra incendios.</li>
          <li>Controles de acceso.</li>
          <li>Zonas cubiertas por CCTV.</li>
          <li>Eventos y alertas configurados.</li>
          <li>Información disponible de los dispositivos conectados.</li>
        </ul>
        <p>La disponibilidad de cada función dependerá de la marca, modelo, protocolos, permisos y compatibilidad de los equipos existentes.</p>
        <?php idindustrial_telefonos([
          ['conectar-hikvision', 'Pantalla de la app que busca los equipos Hikvision de la red para conectarlos'],
          ['bitacora-de-accesos', 'Pantalla «Bitácora de accesos» de la app: entradas por huella y por rostro, con fecha y hora; los nombres y las fotos van tapados'],
        ], 'cuerpo', $basePath); ?>
        <h3>¿Qué puedes consultar?</h3>
        <ul>
          <li>Eventos registrados en los sistemas integrados.</li>
          <li>Alertas de zonas y dispositivos.</li>
          <li>Información de sensores compatibles.</li>
          <li>Evidencias disponibles de CCTV.</li>
          <li>Historial de mantenimiento.</li>
          <li>Tendencias y métricas de operación.</li>
        </ul>
        <p>Solicita una demostración para conocer las posibilidades de integración de tu infraestructura.</p>
        <p class="servicio-cta"><a class="button button--primary" href="<?php echo htmlspecialchars($enlaceDemo); ?>" target="_blank" rel="noopener">Solicitar demo de Ojo de Dios</a></p>
        <?php idindustrial_banner([
          'en' => $paginaActual,
          'pagina' => 'cctv',
          'imagen' => 'assets/img/sistema-cctv-naves-industriales-queretaro.webp',
          'ancho' => 1920,
          'alto' => 500,
          'alt' => 'Instalamos CCTV en naves industriales: cámara de seguridad en el interior de una nave',
          'titulo' => 'CCTV industrial',
          'enlace' => 'Conoce nuestros sistemas CCTV para naves industriales',
          'sizes' => '(max-width: 1100px) calc(100vw - 40px), 760px',
        ], $basePath); ?>
        </div>
      </section>

      <section aria-labelledby="mantenimiento">
        <div class="banda__titulo">
        <h2 id="mantenimiento">Mantenimiento preventivo y correctivo de sistemas de seguridad</h2>
        <?php idindustrial_ilustracion('mantenimiento-tablero-electrico-queretaro', 'Técnico revisa las conexiones de un tablero eléctrico', 'titulo', $basePath); ?>
        </div>
        <div class="banda__cuerpo">
        <p>Una instalación puede funcionar correctamente durante años y presentar fallas cuando menos lo esperas. Por eso, el mantenimiento debe ser una actividad programada, documentada y verificable.</p>
        <p>Con Bitácora ID puedes establecer un historial de las intervenciones realizadas por el personal de tu empresa o por proveedores externos.</p>
        <h3>Mantenimiento de sistemas contra incendio</h3>
        <p>ID Industrial cuenta con experiencia en instalación de sistemas de alarma contra incendios y sistemas de mitigación de incendios.</p>
        <p>Podemos evaluar el estado de los sistemas existentes y, conforme al alcance contratado, realizar trabajos de mantenimiento preventivo y correctivo.</p>
        <p>El seguimiento puede comprender:</p>
        <ul>
          <li>Paneles de detección.</li>
          <li>Sensores y dispositivos.</li>
          <li>Módulos y estaciones manuales.</li>
          <li>Sirenas y estrobos.</li>
          <li>Bombas, actuadores y válvulas.</li>
          <li>Registros de pruebas e intervenciones.</li>
        </ul>
        <h3>Mantenimiento de infraestructura crítica</h3>
        <p>También puedes organizar el historial de mantenimiento de:</p>
        <ul>
          <li>Sistemas CCTV.</li>
          <li>Controles de acceso.</li>
          <li>Infraestructura de redes y cableado.</li>
          <li>Fibra óptica.</li>
          <li>Servidores y sites.</li>
          <li>UPS y baterías.</li>
          <li>Sistemas de climatización.</li>
          <li>Dispositivos y equipos instrumentados.</li>
        </ul>
        <?php $cta('Cotizar mantenimiento preventivo y correctivo'); ?>
        </div>
      </section>

      <section aria-labelledby="por-que">
        <div class="banda__titulo">
        <h2 id="por-que">¿Por qué contratar a ID Industrial?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>No necesitas contratar a varios proveedores sin coordinación ni reemplazar toda tu infraestructura para comenzar a mejorar su gestión.</p>
        <p>ID Industrial combina experiencia en ingeniería e integración tecnológica con una plataforma que permite documentar el seguimiento de los sistemas instalados.</p>
        <h3>Diferenciadores comprobables</h3>
        <ol class="servicio-etapas">
          <li>
            <h4>1. Aprovechamiento de infraestructura existente</h4>
            <p>Antes de proponer nuevas instalaciones, podemos evaluar los equipos y sistemas disponibles para identificar posibilidades de integración.</p>
          </li>
          <li>
            <h4>2. Integración de diferentes especialidades</h4>
            <p>CCTV, control de accesos, redes, fibra óptica, sistemas contra incendio y otras tecnologías pueden coordinarse de acuerdo con la compatibilidad y el alcance del proyecto.</p>
          </li>
          <li>
            <h4>3. Evidencia documental</h4>
            <p>Los registros de mantenimiento, facturas, responsables y evidencias permiten conservar un historial consultable.</p>
          </li>
          <li>
            <h4>4. Servicios individuales o proyectos integrales</h4>
            <p>Puedes contratar una evaluación, una instalación, un mantenimiento o una integración específica, sin necesidad de comprometerte con un proyecto completo.</p>
          </li>
          <li>
            <h4>5. Experiencia documentada</h4>
            <p>ID Industrial cuenta con antecedentes de proyectos tecnológicos para empresas como AIQ, Pollux by Accenture, Sit Mobel &amp; Conva, Daechang, Hansol Technics, Woshing, AB Mexco, Michelin y Harman Querétaro.</p>
          </li>
          <li>
            <h4>6. Atención técnica en Querétaro y el Bajío</h4>
            <p>La empresa tiene base en Querétaro y presencia comercial en la región.</p>
          </li>
        </ol>
        </div>
      </section>

      <?php /* Banner 3 del PDF: instalación de alarmas contraincendios. */ idindustrial_enlace($paginaActual, 3, $basePath); ?>

      <section aria-labelledby="para-que-empresas">
        <div class="banda__titulo">
        <h2 id="para-que-empresas">¿Para qué empresas está diseñado Bitácora ID?</h2>
        </div>
        <div class="banda__cuerpo">
        <div class="servicio-tipos">
          <section>
            <?php /* CORRECCIÓN: «tier2 o tier1» → «Tier 2 o Tier 1», como en CCTV y Control de accesos. */ ?>
            <h3>Empresas medianas Tier 2 o Tier 1</h3>
            <p>Una mediana empresa puede comenzar registrando sus sistemas de seguridad, mantenimientos, equipos y necesidades de revisión.</p>
            <p>No necesita implementar toda la infraestructura de una planta industrial para obtener utilidad de una herramienta de seguimiento.</p>
          </section>
          <section>
            <h3>Naves industriales y parques industriales</h3>
            <p>Para responsables de seguridad industrial, EHS, mantenimiento y protección civil que necesitan controlar instalaciones, documentar intervenciones y consultar el historial de sus sistemas.</p>
          </section>
          <section>
            <h3>Centros comerciales, plazas y malls</h3>
            <p>Para administradores que necesitan organizar información de CCTV, alarmas, controles de acceso, instalaciones y mantenimiento de áreas comunes.</p>
          </section>
          <section>
            <h3>Oficinas y edificios corporativos</h3>
            <p>Para responsables de mantenimiento, administración y seguridad patrimonial que requieren visibilidad de la infraestructura y sus intervenciones.</p>
          </section>
          <section>
            <h3>Escuelas, universidades y centros de investigación</h3>
            <p>Para organizar el mantenimiento y seguimiento de instalaciones, dispositivos y sistemas de seguridad en inmuebles con diferentes áreas y responsables.</p>
          </section>
          <section>
            <h3>Hospitales</h3>
            <p>Para dar seguimiento documental a sistemas críticos, instalaciones, equipos y actividades de mantenimiento, de acuerdo con las necesidades del inmueble.</p>
          </section>
        </div>
        </div>
      </section>

      <section aria-labelledby="niveles">
        <div class="banda__titulo">
        <h2 id="niveles">Una herramienta de gestión para cada nivel de responsabilidad</h2>
        </div>
        <div class="banda__cuerpo">
        <div class="servicio-tipos">
          <section>
            <h3>Coordinador de Protección Civil y Seguridad Industrial</h3>
            <p>Consulta alertas, evidencias y actividades de mantenimiento que apoyan la gestión del programa interno.</p>
          </section>
          <section>
            <h3>Jefe de Seguridad y Medio Ambiente (EHS)</h3>
            <p>Organiza el seguimiento de incidentes, sistemas de seguridad y actividades preventivas.</p>
          </section>
          <section>
            <h3>Gerente de Seguridad Patrimonial</h3>
            <p>Integra información de CCTV, accesos y eventos de las áreas conectadas.</p>
          </section>
          <section>
            <h3>Administración de empresas y gestión de riesgos</h3>
            <p>Obtiene información organizada sobre intervenciones, facturas, proveedores y recursos destinados al mantenimiento.</p>
          </section>
          <section>
            <h3>Coordinador de Seguros y Fianzas</h3>
            <p>Consulta registros técnicos y antecedentes disponibles que pueden apoyar la documentación de incidentes y procesos de reclamación.</p>
          </section>
          <section>
            <h3>Gerente de mantenimiento industrial</h3>
            <p>Da seguimiento a equipos, mantenimiento preventivo, correctivo y necesidades de inversión.</p>
          </section>
        </div>
        </div>
      </section>

      <?php idindustrial_enlace($paginaActual, 4, $basePath); ?>

      <section aria-labelledby="implementacion">
        <div class="banda__titulo">
        <h2 id="implementacion">De la evaluación técnica a la implementación de Bitácora ID</h2>
        <?php idindustrial_telefonos([['guia-paso-a-paso', 'Pantalla «Paso a paso» de la app: guía de tres pasos para conectar un equipo Hikvision']], 'titulo', $basePath); ?>
        </div>
        <div class="banda__cuerpo">
        <p>No todos los inmuebles requieren la misma solución. Por eso, proponemos iniciar con un alcance definido.</p>
        <ol class="servicio-etapas">
          <li>
            <h3>1. Levantamiento de infraestructura</h3>
            <p>Identificamos los equipos, sistemas, instalaciones y necesidades de mantenimiento existentes.</p>
          </li>
          <li>
            <h3>2. Evaluación de compatibilidad</h3>
            <p>Revisamos qué elementos pueden conectarse con Bitácora ID y cuáles requieren adecuaciones.</p>
          </li>
          <li>
            <h3>3. Propuesta técnica y económica</h3>
            <p>Definimos los servicios, materiales, trabajos y alcances necesarios. Puedes solicitar una cotización puntual.</p>
          </li>
          <li>
            <h3>4. Implementación</h3>
            <p>Realizamos la instalación, configuración o integración contratada.</p>
          </li>
          <li>
            <h3>5. Seguimiento y documentación</h3>
            <p>Organizamos los registros y evidencias correspondientes al alcance implementado.</p>
          </li>
        </ol>
        <p>Puedes comenzar con un solo servicio, una visita técnica o una evaluación de tu infraestructura.</p>
        <?php $cta('Solicitar cotización puntual'); ?>
        </div>
      </section>

      <section aria-labelledby="preguntas">
        <div class="banda__titulo">
        <?php /* CORRECCIÓN: las 11 preguntas van sin número y como H3. Sin FAQPage (Requisitos). */ ?>
        <h2 id="preguntas">Preguntas frecuentes sobre Bitácora ID y el Programa Interno de Protección Civil</h2>
        </div>
        <div class="banda__cuerpo">
        <h3>¿Qué es Bitácora ID y para qué sirve en una empresa?</h3>
        <p>Bitácora ID es una aplicación de ID Industrial que permite monitorear información de dispositivos compatibles, recibir alertas, registrar mantenimientos preventivos y correctivos y conservar evidencias de la infraestructura de seguridad y operación de una empresa. <a href="<?php echo htmlspecialchars($enlaceDemo); ?>" target="_blank" rel="noopener">Solicita una demostración aquí</a>.</p>
        <h3>¿Cómo ayuda Bitácora ID a mi Programa Interno de Protección Civil?</h3>
        <p>Facilita el seguimiento de actividades preventivas, inspecciones, mantenimientos, incidentes, simulacros y evidencias relacionadas con el programa interno de protección civil. Es una herramienta complementaria para la gestión de la Unidad Interna de Protección Civil. Disponible para iOS y Android.</p>
        <h3>¿Bitácora ID ayuda a obtener o renovar el visto bueno de Protección Civil?</h3>
        <p>Permite organizar y consultar registros de mantenimiento, dictámenes, facturas, fotografías y evidencias técnicas que pueden apoyar la preparación documental para el visto bueno de Protección Civil. La autorización depende de la revisión de la autoridad competente y del cumplimiento de los requisitos aplicables.</p>
        <h3>¿Necesito cambiar mis equipos para utilizar Bitácora ID?</h3>
        <p>No necesariamente. ID Industrial puede realizar un levantamiento para revisar la infraestructura instalada y determinar qué dispositivos y sistemas pueden integrarse. La compatibilidad dependerá de las características técnicas de cada equipo.</p>
        <h3>¿Puedo monitorear temperatura, humedad, humo, gases y fuego desde mi celular?</h3>
        <p>Puedes consultar las variables y alertas correspondientes a los dispositivos que estén instalados, configurados e integrados con la plataforma. La disponibilidad de cada variable depende de los sensores y sistemas compatibles. <a href="#ojo-de-dios">Conoce el Ojo de Dios</a>.</p>
        <h3>¿Bitácora ID permite llevar un registro de mantenimiento de sistemas contra incendio?</h3>
        <p>Sí. Permite organizar información y evidencias de mantenimiento de los sistemas y dispositivos integrados o registrados, incluyendo sensores, paneles, estaciones manuales, sirenas, estrobos, bombas, actuadores y válvulas.</p>
        <h3>¿Puedo integrar mi CCTV y control de accesos con Bitácora ID?</h3>
        <p>Es posible evaluar la integración de CCTV, controles de acceso y otros dispositivos. ID Industrial debe revisar marcas, modelos, protocolos de comunicación, infraestructura y permisos para determinar el alcance técnicamente viable.</p>
        <h3>¿Cómo ayuda Bitácora ID en una reclamación de seguro empresarial?</h3>
        <p>Permite conservar antecedentes de mantenimiento, registros de eventos, facturas y evidencias que pueden apoyar la documentación de un siniestro. Estos antecedentes pueden ser útiles durante la revisión del perito valuador o perito ajustador, pero no sustituyen los requisitos de la aseguradora ni determinan la procedencia de un reclamo de seguro.</p>
        <h3>¿Qué sucede si mi empresa no cuenta con un programa de mantenimiento preventivo?</h3>
        <p>ID Industrial puede evaluar la infraestructura existente y proponer un alcance de revisión y mantenimiento. Con Bitácora ID puedes organizar las actividades, responsables, fechas y evidencias para establecer un seguimiento preventivo.</p>
        <h3>¿Bitácora ID está disponible para MIPYMES o solamente para grandes industrias?</h3>
        <p>Está orientada también a MIPYMES. Puedes comenzar con una evaluación puntual, integrar dispositivos compatibles y ampliar el alcance conforme a las necesidades y recursos de tu empresa.</p>
        <h3>¿Qué servicios puedo contratar con ID Industrial además de Bitácora ID?</h3>
        <p>Puedes solicitar evaluación, levantamiento, instalación, integración y mantenimiento de CCTV, control de accesos, cableado estructurado, fibra óptica, servidores, sites y sistemas de detección y mitigación de incendios, de acuerdo con el alcance técnico requerido.</p>
        </div>
      </section>

      <?php /* No viene en el PDF: se conserva de la página anterior, porque es la entrada al portal. */ ?>
      <section aria-labelledby="ya-eres-cliente" class="servicio-cotiza">
        <div class="banda__titulo">
        <h2 id="ya-eres-cliente">¿Ya eres cliente?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Si ya recibiste tus credenciales, entra para consultar proyectos, mantenimientos, solicitudes y cotizaciones.</p>
        <p class="servicio-cta"><a class="button button--primary" href="<?php echo htmlspecialchars($enlacePortal); ?>">Entrar al portal de clientes</a></p>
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

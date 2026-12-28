<?php
// Bitácora ID (01-PLAN, paso 3). No hay documento del cliente (00-QUE-PIDEN §0): la página se arma
// con textos que ya existen, sin redactar nuevos, y se manda a aprobar. Fuentes:
// - la sección «Bitácora ID» de la página de inicio de hoy (index.php, $bitacoraItems y
//   $bitacoraStatuses);
// - las secciones de Bitácora ID de los PDF de Detección (Alarmas incendio) y de Mitigación
//   (Sistemas contraincendios), ya publicadas en esas páginas;
// - la lista «Con Bitácora ID recibe» del Word de inicio, suavizada (Requisitos, punto 7).
// Cada cambio lleva un comentario CORRECCIÓN y está en docs/web-nueva/correcciones/bitacora-id.md.
$basePath = '../';
$assetUrlBase = 'https://idindustrial.com.mx/';
$canonicalUrl = 'https://idindustrial.com.mx/bitacora-id/';
$paginaActual = 'bitacora'; // clave de paginas.php: con ella salen sus teléfonos y sus banners

// Sin documento, no hay title ni description del cliente: van propuestos, para aprobar.
$title = 'Bitácora ID: soporte técnico y mantenimiento | ID Industrial';
$description = 'Bitácora ID: soporte técnico después de la entrega. Reportes técnicos, seguimiento de solicitudes e historial de mantenimiento de tus sistemas en un solo lugar.';
$actualizado = ['2026-12-28', '28 de diciembre de 2026'];

require_once __DIR__ . '/../includes/datos.php';
require_once __DIR__ . '/../includes/paginas.php';
require_once __DIR__ . '/../includes/banner.php';
require_once __DIR__ . '/../includes/enlaces.php';

$migas = [
  ['nombre' => 'Inicio', 'ruta' => ''],
  ['nombre' => 'Bitácora ID'],
];

$enlaceSoporte = idindustrial_enlace_cotizar($basePath, 'bitacora');
$enlacePortal = $basePath . 'crm/portal';
$bannerSizes = '(max-width: 1100px) calc(100vw - 40px), 760px';
$datosApp = idindustrial_datos()['app'];
// Láminas de la ficha de la tienda. No se usan las que enseñan equipos sin conexión ni nombres de personas.
$pantallas = [
  ['app-id-industrial-sensores-tiempo-real', 'Pantalla Datos por equipo de la app ID Industrial: temperatura, humedad, gas y flama de un sensor en tiempo real'],
  ['app-id-industrial-equipos-integraciones', 'Pantalla Dispositivos de la app ID Industrial: sensores ESP32, Shelly, Hikvision y ZKTeco en un solo lugar'],
  ['app-id-industrial-rondas-vigilancia', 'Pantalla Recorrido de la app ID Industrial: ronda de vigilancia en curso con su mapa'],
];

$jsonLd = [
  [
    '@type' => 'WebPage',
    '@id' => $canonicalUrl . '#webpage',
    'url' => $canonicalUrl,
    'name' => $title,
    'description' => $description,
    'inLanguage' => 'es-MX',
    'isPartOf' => ['@id' => idindustrial_id_sitio()],
    'about' => ['@id' => $canonicalUrl . '#service'],
    'breadcrumb' => ['@id' => $canonicalUrl . '#breadcrumb'],
    'dateModified' => $actualizado[0],
  ],
  [
    '@type' => 'Service',
    '@id' => $canonicalUrl . '#service',
    'name' => 'Bitácora ID',
    'serviceType' => 'Soporte técnico y mantenimiento posterior a la entrega',
    'description' => $description,
    'provider' => ['@id' => idindustrial_id_org()],
    'areaServed' => ['@type' => 'City', 'name' => 'Querétaro'],
  ],
];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="inicio" class="servicio">
  <div class="portada portada--foto">
    <?php $foto = $basePath . 'assets/img/bitacora-id-soporte-mantenimiento-industrial'; ?>
    <img src="<?php echo htmlspecialchars($foto); ?>.webp" srcset="<?php echo htmlspecialchars("$foto-640.webp 640w, $foto-1024.webp 1024w, $foto-1440.webp 1440w, $foto.webp 1920w"); ?>" sizes="100vw" alt="Supervisor con casco y chaleco consulta una tableta dentro de una nave industrial" width="1920" height="800" fetchpriority="high" decoding="async">
  </div>

  <section class="servicio-intro servicio-intro--sin-portada">
    <div class="container servicio-intro__contenido">
      <?php idindustrial_migas($migas, $basePath); ?>
      <p class="eyebrow">Soporte posterior a entrega</p>
      <h1>Bitácora ID: soporte técnico y mantenimiento después de la entrega</h1>
      <div class="servicio-intro__acciones">
        <a class="button button--primary" href="<?php echo htmlspecialchars($enlaceSoporte); ?>">Solicitar acceso al soporte</a>
        <a class="button button--ghost" href="<?php echo htmlspecialchars($enlacePortal); ?>">Ya soy cliente</a>
      </div>
      <p class="servicio-fecha">Actualizado el <time datetime="<?php echo $actualizado[0]; ?>"><?php echo $actualizado[1]; ?></time></p>
    </div>
  </section>

<?php ob_start(); ?>
      <section aria-labelledby="que-es">
        <div class="banda__titulo">
        <h2 id="que-es">Qué es Bitácora ID</h2>
        </div>
        <div class="banda__cuerpo">
        <?php /* De Inicio: el H2 de hoy («Cada proyecto puede continuar…») pasa a ser el primer párrafo. */ ?>
        <p>Cada proyecto puede continuar con soporte técnico mediante Bitácora ID. Al cierre o entrega de un proyecto, podemos habilitar un acceso de soporte para que tu equipo reporte necesidades técnicas, consulte avances y conserve el historial operativo en un solo lugar.</p>
        <?php /* Del PDF de Detección (Alarmas incendio). */ ?>
        <p>Bitácora ID es nuestra aplicación para iOS y Android, desarrollada para proporcionar trazabilidad y seguimiento de información relacionada con los sistemas instalados.</p>
        </div>
      </section>

      <?php /* CORRECCIÓN (cliente, 28-dic-2026): pantallas de la app y enlaces a las tiendas. El párrafo y las
              láminas son los de la ficha de ID Industrial en App Store y Google Play. */ ?>
      <section aria-labelledby="descarga-app">
        <div class="banda__titulo">
        <h2 id="descarga-app">Descarga la app ID Industrial</h2>
        </div>
        <div class="banda__cuerpo">
        <p>ID Industrial es la aplicación para monitorear en tiempo real la seguridad de tu planta, bodega u oficina: sensores de humo, gas, flama, temperatura y humedad, cámaras, centrales de incendio y control de acceso, todo desde un solo lugar.</p>
        <div class="app-tiendas">
          <?php foreach ($datosApp as $tienda => $url): ?>
            <a class="button button--primary" href="<?php echo htmlspecialchars($url); ?>" target="_blank" rel="noopener noreferrer">Descargar en <?php echo htmlspecialchars($tienda); ?></a>
          <?php endforeach; ?>
        </div>
        </div>
        <div class="app-pantallas" role="region" aria-label="Pantallas de la app ID Industrial" tabindex="0">
          <?php foreach ($pantallas as [$archivo, $alt]): $lamina = $basePath . 'assets/img/' . $archivo; ?>
            <img src="<?php echo htmlspecialchars($lamina); ?>.webp" srcset="<?php echo htmlspecialchars("$lamina-480.webp 480w, $lamina.webp 900w"); ?>" sizes="(max-width: 700px) 72vw, (max-width: 1250px) 30vw, 384px" alt="<?php echo htmlspecialchars($alt); ?>" width="900" height="1600" loading="lazy" decoding="async">
          <?php endforeach; ?>
        </div>
      </section>

      <section aria-labelledby="solicitudes">
        <div class="banda__titulo">
        <h2 id="solicitudes">Solicitudes, seguimiento e historial</h2>
        </div>
        <div class="banda__cuerpo">
        <div class="servicio-tipos">
          <section>
            <h3>Solicitudes y reportes</h3>
            <p>Tus equipos pueden levantar reportes técnicos con contexto, ubicación y prioridad desde el portal.</p>
          </section>
          <section>
            <h3>Seguimiento visible</h3>
            <p>Cada solicitud conserva estatus, respuesta del equipo, fecha objetivo y responsable de atención.</p>
          </section>
          <section>
            <h3>Historial del proyecto</h3>
            <p>La bitácora concentra evidencias, cotizaciones, mantenimiento y acuerdos posteriores a la entrega.</p>
          </section>
        </div>
        </div>
      </section>

      <?php idindustrial_enlace($paginaActual, 1, $basePath); ?>

      <section aria-labelledby="estados">
        <div class="banda__titulo">
        <h2 id="estados">Cómo se atiende una solicitud</h2>
        </div>
        <div class="banda__cuerpo">
        <ol class="servicio-etapas servicio-etapas--rejilla">
          <li>
            <h3>01. Recibida</h3>
            <p>Solicitud registrada.</p>
          </li>
          <li>
            <h3>02. En revisión</h3>
            <p>Alcance y prioridad.</p>
          </li>
          <li>
            <h3>03. Programada</h3>
            <p>Atención coordinada.</p>
          </li>
          <li>
            <h3>04. Resuelta</h3>
            <p>Cierre documentado.</p>
          </li>
        </ol>
        <p>Reportes, evidencias, cotizaciones y mantenimientos posteriores quedan documentados para consulta.</p>
        </div>
      </section>

      <section aria-labelledby="incendios">
        <div class="banda__titulo">
        <h2 id="incendios">Bitácora ID para sistemas contra incendios</h2>
        </div>
        <div class="banda__cuerpo">
        <?php /* Del PDF de Mitigación (Sistemas contraincendios). */ ?>
        <p>La operación de un sistema contra incendios requiere conocer sus eventos, actividades de mantenimiento y condiciones de funcionamiento.</p>
        <?php /* CORRECCIÓN: los PDF de Detección y de Mitigación traen casi la misma lista; va una sola. La notificación de emergencias usa la redacción de Mitigación. */ ?>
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
        <?php idindustrial_banner([
          'en' => $paginaActual,
          'pagina' => 'alarmas',
          'imagen' => 'assets/img/detector-humo-deteccion-incendios-nave-industrial.webp',
          'ancho' => 1920,
          'alto' => 500,
          'alt' => 'Que la alarma suene antes de que sea tarde: detector de humo en el techo de una nave industrial',
          'titulo' => 'Detección de incendios',
          'enlace' => 'Conoce nuestros sistemas de detección y alarma contra incendios',
          'sizes' => $bannerSizes,
        ], $basePath); ?>
        <?php idindustrial_banner([
          'en' => $paginaActual,
          'pagina' => 'contraincendios',
          'imagen' => 'assets/img/ingenieria-proteccion-contra-incendios-queretaro.webp',
          'ancho' => 1920,
          'alto' => 500,
          'alt' => 'Ingeniería de mitigación de incendios para naves industriales: ingeniero frente a tablero de control',
          'titulo' => 'Ingeniería de mitigación de incendios',
          'enlace' => 'Conoce nuestros sistemas contra incendios y de mitigación',
          'sizes' => $bannerSizes,
        ], $basePath); ?>
        </div>
      </section>

      <?php idindustrial_enlace($paginaActual, 2, $basePath); ?>

      <section aria-labelledby="que-recibes">
        <div class="banda__titulo">
        <?php /* Del Word de inicio, «Con Bitácora ID recibe:». CORRECCIÓN (Requisitos, punto 7): las promesas sin respaldo van suavizadas; cada una, en el doc de correcciones. */ ?>
        <h2 id="que-recibes">Qué recibes con Bitácora ID</h2>
        </div>
        <div class="banda__cuerpo">
        <ul>
          <li>Monitoreo en tiempo real, de acuerdo con los equipos, conectividad e integración de cada proyecto.</li>
          <li>Reportes, gráficas y tendencias de manera mensual.</li>
          <li>ROI, visibilidad y trazabilidad de los recursos financieros destinados a la infraestructura de TIC, seguridad (alarma y mitigación de incendio), control de accesos y CCTV.</li>
          <li>Apoyo para el cumplimiento de auditorías.</li>
          <li>Respaldo documental para el VoBo de protección civil estatal.</li>
          <li>Apoyo para reducir la carga del personal en el monitoreo y mantenimiento preventivo de tu infraestructura en seguridad y TIC.</li>
          <li>Una bitácora digital que te apoya en tus procesos de calidad, certificaciones, gestión, mantenimiento y seguridad.</li>
        </ul>
        </div>
      </section>

      <section aria-labelledby="no-sustituye">
        <div class="banda__titulo">
        <h2 id="no-sustituye">Lo que Bitácora ID no sustituye</h2>
        </div>
        <div class="banda__cuerpo">
        <?php /* Del PDF de Mitigación (Sistemas contraincendios). */ ?>
        <p>La organización de registros y actividades puede apoyar la preparación documental para procesos de revisión y gestión ante Protección Civil.</p>
        <p>Bitácora ID no sustituye dictámenes, inspecciones, pruebas, certificaciones ni decisiones de la autoridad competente. Tampoco garantiza por sí sola la obtención de un Vo.Bo.</p>
        </div>
      </section>

      <?php idindustrial_enlace($paginaActual, 3, $basePath); ?>

      <section aria-labelledby="ya-eres-cliente">
        <div class="banda__titulo">
        <h2 id="ya-eres-cliente">¿Ya eres cliente?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Si ya recibiste tus credenciales, entra para consultar proyectos, mantenimientos, solicitudes y cotizaciones.</p>
        <p class="servicio-cta"><a class="button button--primary" href="<?php echo htmlspecialchars($enlacePortal); ?>">Entrar al portal de clientes</a></p>
        </div>
      </section>

      <?php idindustrial_enlace($paginaActual, 4, $basePath); ?>

      <section aria-labelledby="solicita-acceso" class="servicio-cotiza">
        <div class="banda__titulo">
        <h2 id="solicita-acceso">Solicita acceso al soporte</h2>
        </div>
        <div class="banda__cuerpo">
        <p class="servicio-cta"><a class="button button--primary" href="<?php echo htmlspecialchars($enlaceSoporte); ?>">Solicitar acceso al soporte</a></p>
        <?php /* El CTA del PDF de Mitigación. */ ?>
        <p class="servicio-cta-enlace"><a href="<?php echo htmlspecialchars($enlaceSoporte); ?>">Solicita una demostración de Bitácora ID</a></p>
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

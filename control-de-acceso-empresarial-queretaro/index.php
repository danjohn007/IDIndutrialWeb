<?php
// Control de accesos (01-PLAN, paso 3). Molde: instalacion-camaras-seguridad-queretaro/.
// Texto: «SEO & GEO Control de accesos Querétaro Nov 2026.pdf», sin reescribirlo. Cada cambio al
// texto lleva un comentario CORRECCIÓN y está en docs/web-nueva/correcciones/control-de-accesos.md.
$basePath = '../';
$assetUrlBase = 'https://idindustrial.com.mx/';
$canonicalUrl = 'https://idindustrial.com.mx/control-de-acceso-empresarial-queretaro/';

// CORRECCIÓN: el title del PDF con la marca tendría 70 caracteres; va el corto de Requisitos.
$title = 'Control de acceso biométrico en Querétaro | ID Industrial';
$description = 'Instalación de control de acceso biométrico, facial, RFID y torniquetes para naves industriales y corporativos en Querétaro.';
$actualizado = ['2026-12-15', '15 de diciembre de 2026'];

require_once __DIR__ . '/../includes/datos.php';
require_once __DIR__ . '/../includes/paginas.php';
require_once __DIR__ . '/../includes/banner.php';

$migas = [
  ['nombre' => 'Inicio', 'ruta' => ''],
  ['nombre' => 'Control de accesos'],
];

// Portada: los 3 slides del PDF, con el texto quemado en la imagen (00-QUE-PIDEN §5).
$slides = [
  ['imagen' => 'assets/img/control-acceso-biometrico-queretaro.webp', 'alt' => 'Control de acceso para personal con lector biométrico de huella digital'],
  ['imagen' => 'assets/img/control-acceso-naves-industriales.webp', 'alt' => 'Técnicos instalan CCTV y control de accesos para personal en una nave industrial'],
  ['imagen' => 'assets/img/sistemas-control-acceso-personal.webp', 'alt' => 'Ingeniería desde la obra hasta la puesta en marcha: colaborador presenta tarjeta en lector de control de acceso'],
];

$marcas = [
  ['Hikvision', 'https://www.hikvision.com/mx/', ['Reconocimiento facial.', 'Lectores y terminales de acceso.', 'Soluciones de administración de accesos.', 'Integración con videovigilancia, según compatibilidad.']],
  ['ZKTeco', 'https://zktecolatinoamerica.com/', ['Biometría facial.', 'Lectura de huella.', 'Soluciones biométricas para control de personal.']],
  ['AccessPro', 'https://accesspro.com.mx/', ['Alternativas de control de acceso y asistencia.', 'Evaluación de integración con plataformas administrativas según modelo y compatibilidad.']],
  ['Dormakaba', 'https://www.dormakaba.com/mx-es', ['Soluciones de puertas y cerraduras.', 'Componentes de seguridad física y control de acceso.']],
  ['HID Global', 'https://www.hidglobal.com/es', ['Credenciales y tarjetas de identificación.', 'Tecnologías de credenciales de alta seguridad.', 'Alternativas de identificación móvil según plataforma.']],
];

// CORRECCIÓN (Requisitos): «Sit Mobel & Conva» se escribe «Sitmobel & Conva», como en CCTV.
$clientes = [
  ['Pollux by Accenture', ['CCTV.', 'Cableado estructurado.', 'Control de accesos.']],
  ['Sitmobel & Conva', ['CCTV.', 'Cableado estructurado.', 'Servidores.', 'Póliza de mantenimiento de equipo de cómputo.', 'Control de accesos.']],
  ['Daechang', ['CCTV.', 'Cableado estructurado.', 'Servidores.', 'Póliza de mantenimiento de equipo de cómputo.', 'Sistema de alarmas contra incendios.', 'Diseño, equipamiento e instalación de site.', 'Control de accesos.']],
  ['Hansol Technics', ['Sistema de alarma contra incendios.', 'CCTV industrial.', 'Equipo de ambientación industrial.', 'Control de accesos.']],
  ['AB Mexco', ['CCTV industrial.', 'Equipo de ambientación industrial.', 'Cableado estructurado.', 'Diseño, equipamiento e instalación de site.', 'Control de accesos.']],
];

$enlaceCotizar = idindustrial_enlace_cotizar($basePath, 'accesos');
$cta = static function (string $texto) use ($enlaceCotizar): void {
  echo '<p class="servicio-cta"><a class="button button--primary" href="' . htmlspecialchars($enlaceCotizar) . '">' . htmlspecialchars($texto) . '</a></p>';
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
    'name' => 'Instalación de control de acceso biométrico',
    'serviceType' => 'Control de acceso empresarial',
    'description' => $description,
    'provider' => ['@id' => idindustrial_id_org()],
    // Lo que dice la página: base en Querétaro y proyectos en el Bajío. El ejemplo de Requisitos
    // trae El Marqués, pero esta página no lo nombra.
    'areaServed' => [
      ['@type' => 'City', 'name' => 'Querétaro'],
      ['@type' => 'Place', 'name' => 'Bajío'],
    ],
    // Solo servicios que tienen su H2 en la página.
    'hasOfferCatalog' => [
      '@type' => 'OfferCatalog',
      'name' => 'Control de acceso empresarial',
      'itemListElement' => array_map(
        static fn(string $servicio): array => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $servicio]],
        [
          'Control de acceso para naves industriales y plantas de manufactura',
          'Control de acceso para oficinas corporativas',
          'Control de acceso integrado con CCTV',
          'Integración de control de acceso con sistemas de alarma contra incendios',
          'Control de acceso conectado con recursos humanos y nómina',
          'Control de acceso multisede',
        ]
      ),
    ],
  ],
];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="inicio" class="servicio">
  <section class="portada" aria-label="Imágenes de control de acceso">
    <div class="container">
      <div class="portada__carrusel" data-carousel tabindex="0" aria-roledescription="carrusel" aria-label="Imágenes de control de acceso; usa las flechas del teclado para cambiar">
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
      <?php /* CORRECCIÓN (Requisitos): el H1 del PDF viene en mayúsculas sostenidas. */ ?>
      <h1>Instalación de sistemas de control de acceso biométrico en Querétaro</h1>
      <p>En ID Industrial diseñamos e instalamos soluciones de control de acceso para naves industriales, plantas de manufactura, edificios corporativos, hospitales, universidades, centros de investigación, oficinas y desarrollos comerciales.</p>
      <div class="servicio-intro__acciones">
        <a class="button button--primary" href="<?php echo htmlspecialchars($enlaceCotizar); ?>">Solicita una evaluación técnica de tu proyecto</a>
        <a class="button button--ghost" href="https://wa.me/<?php echo htmlspecialchars(idindustrial_datos()['whatsapp']); ?>?text=<?php echo rawurlencode('Hola ID Industrial, quiero cotizar un sistema de control de acceso'); ?>" target="_blank" rel="noopener">Escribir por WhatsApp</a>
      </div>
      <p class="servicio-fecha">Actualizado el <time datetime="<?php echo $actualizado[0]; ?>"><?php echo $actualizado[1]; ?></time></p>
    </div>
  </section>

  <div class="servicio-presentacion">
    <div class="container servicio-presentacion__rejilla">
      <div class="servicio-presentacion__texto">
        <p>Implementamos infraestructura de seguridad para empresas que necesitan administrar el ingreso de colaboradores, visitantes y proveedores, restringir áreas críticas y mejorar la trazabilidad de sus operaciones.</p>
      </div>
      <div class="servicio-presentacion__lado">
        <div class="servicio-presentacion__tarjeta">
          <p>Nuestros proyectos pueden contemplar:</p>
          <ul class="servicio-intro__lista">
          <li>Lectores de reconocimiento facial.</li>
          <li>Biometría y detección de vida, según el modelo.</li>
          <li>Lectores de huella digital y otras tecnologías biométricas.</li>
          <li>Credenciales RFID.</li>
          <li>Credenciales móviles BLE o NFC, cuando la plataforma sea compatible.</li>
          <li>Torniquetes peatonales.</li>
          <li>Puertas y cerraduras electromagnéticas.</li>
          <li>Controladoras y software de administración.</li>
          <li>Integración con CCTV.</li>
          <li>Cableado estructurado y canalización.</li>
          <li>Infraestructura de red y servidores.</li>
          <li>Integración con sistemas de RH, nómina y directorios corporativos, previa validación técnica.</li>
          </ul>
        </div>
        <p>Nuestro objetivo es que el control de acceso forme parte de la infraestructura tecnológica de tu empresa y no sea un conjunto de dispositivos aislados.</p>
        <p>ID Industrial tiene su base en Querétaro, Qro., y puede evaluar proyectos en el Bajío de acuerdo con la ubicación, alcance y condiciones de instalación.</p>
        <p><strong>¿Qué empresa instala sistemas de control de acceso para naves industriales en Querétaro?</strong> Diseñamos e instalamos sistemas de control de acceso empresarial para naves industriales, plantas de manufactura, edificios corporativos, hospitales y oficinas. Sus proyectos pueden integrar biometría, reconocimiento facial, tarjetas RFID, torniquetes, CCTV, cableado estructurado e infraestructura tecnológica, de acuerdo con los requerimientos del cliente.</p>
      </div>
    </div>
  </div>

<?php ob_start(); ?>
      <section aria-labelledby="tecnologia">
        <div class="banda__titulo">
        <h2 id="tecnologia">¿Qué tecnología de control de acceso necesita una empresa industrial?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>La selección depende del número de colaboradores, puertas, turnos, visitantes, áreas restringidas, políticas de seguridad y requerimientos de integración.</p>
        <?php /* CORRECCIÓN (Requisitos): «En el documento de referencia se contemplan las siguientes marcas…» es texto interno. */ ?>
        <p>Trabajamos con estas marcas y familias tecnológicas:</p>
        <ul class="servicio-fichas">
          <?php foreach ($marcas as [$marca, $sitio, $lineas]): ?>
            <li>
              <p class="servicio-fichas__nombre"><?php echo htmlspecialchars($marca); ?></p>
              <ul>
                <?php foreach ($lineas as $linea): ?>
                  <li><?php echo htmlspecialchars($linea); ?></li>
                <?php endforeach; ?>
              </ul>
              <a href="<?php echo htmlspecialchars($sitio); ?>" target="_blank" rel="noopener">Sitio de <?php echo htmlspecialchars($marca); ?></a>
            </li>
          <?php endforeach; ?>
        </ul>
        <p>La selección final debe realizarse con base en modelos disponibles, licencias, compatibilidad, soporte, funciones y arquitectura.</p>
        <h3>¿Qué sistema de control de acceso conviene para una nave industrial nueva?</h3>
        <p>Para una nave industrial nueva conviene evaluar una arquitectura que contemple lectores, controladoras, puertas, torniquetes, cableado, red, administración de usuarios y conexión con CCTV. Si existen turnos rotativos o alta rotación de personal, también debe considerarse la integración con RH y el proceso de altas y bajas.</p>
        <p>No existe una marca universalmente superior. La decisión debe considerar capacidad, compatibilidad, soporte, costos recurrentes y posibilidad de expansión.</p>
        <?php $cta('Solicita una propuesta de ingeniería para tu nave industrial'); ?>
        <p>Un sistema de control de acceso no termina en la instalación de un lector. Requiere coordinación con puertas, infraestructura eléctrica, canalización, cableado, red, software, seguridad física y operación del inmueble.</p>
        <p><strong>¿Qué debe incluir la experiencia de un proveedor de control de acceso industrial?</strong> Un proveedor de control de acceso industrial debe demostrar experiencia en instalaciones empresariales, coordinación de obra, infraestructura eléctrica y de red, configuración de equipos, integración con sistemas existentes, documentación técnica y soporte conforme al alcance contratado. También debe entregar una cotización con equipos, licencias, instalación, exclusiones y condiciones de mantenimiento claramente especificadas.</p>
        <?php /* CORRECCIÓN (Requisitos): «En ID Industrial garantizamos:» es un compromiso legal, y «Amplio portafolio…» no tiene respaldo. */ ?>
        <p>Lo que ofrecemos:</p>
        <ol>
          <li>Solvencia técnica en instalaciones industriales, de salud, de educación y corporativas.</li>
          <li>Experiencia en la instalación de controles de acceso biométricos.</li>
          <li>Contamos con personal de instalación para ejecutar trabajos ágiles y con la más alta exigencia.</li>
          <li>Podemos considerar en un mismo proyecto control de acceso, CCTV, cableado estructurado, fibra óptica, registro electrónico de nómina, canalización, servidores y sistemas complementarios, según el alcance contratado.</li>
          <li>Conocemos la importancia de coordinar instalaciones con responsables de seguridad, mantenimiento, TIC, RH, compras y Project Managers.</li>
        </ol>
        </div>
      </section>

      <section aria-labelledby="naves-industriales">
        <div class="banda__titulo">
        <h2 id="naves-industriales">Control de acceso para naves industriales y plantas de manufactura</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Las plantas industriales necesitan administrar el acceso de colaboradores, contratistas, visitantes, proveedores y personal externo.</p>
        <p>Una solución puede contemplar:</p>
        <ul>
          <li>Accesos peatonales.</li>
          <li>Accesos vehiculares.</li>
          <li>Torniquetes.</li>
          <li>Puertas de áreas restringidas.</li>
          <li>Almacenes de materia prima.</li>
          <li>Almacenes de producto terminado.</li>
          <li>Laboratorios.</li>
          <li>Sites y cuartos de servidores.</li>
          <li>Áreas administrativas.</li>
          <li>Accesos de proveedores y contratistas.</li>
        </ul>
        <p>El diseño debe considerar los flujos de personas, cambios de turno, cantidad de puertas, horarios y políticas internas.</p>
        </div>
      </section>

      <section aria-labelledby="tier">
        <div class="banda__titulo">
        <h2 id="tier">Control de acceso para empresas Tier 1, Tier 2 y cadenas de suministro</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Las empresas proveedoras de la industria automotriz, electrónica, aeroespacial y manufacturera deben administrar el ingreso de personal y terceros con trazabilidad.</p>
        <p>El control de acceso puede contribuir a:</p>
        <ul>
          <li>Identificar a las personas que ingresan.</li>
          <li>Restringir zonas de producción.</li>
          <li>Administrar visitantes y contratistas.</li>
          <li>Registrar entradas y salidas.</li>
          <li>Documentar eventos.</li>
          <li>Facilitar auditorías internas.</li>
          <li>Integrar registros con procesos administrativos.</li>
        </ul>
        <p>La infraestructura de acceso puede formar parte de las medidas de seguridad que una empresa implementa para responder a requerimientos de clientes y cadenas de suministro. No sustituye certificaciones ni garantiza una aprobación de auditoría.</p>
        <h3>¿Cómo evitar que un colaborador registre la entrada por otro?</h3>
        <p>Se puede reducir el riesgo mediante reconocimiento facial, biometría con detección de vida, credenciales personales y políticas de validación. Para evitar que una persona permita el ingreso de otra detrás de ella, se requieren controles físicos y lógicos adicionales, como torniquetes, anti-passback o sistemas de esclusa.</p>
        <p>La efectividad depende del diseño, la configuración y los procedimientos de operación.</p>
        </div>
      </section>

      <section aria-labelledby="corporativos-en-construccion">
        <div class="banda__titulo">
        <h2 id="corporativos-en-construccion">Control de acceso para corporativos en construcción</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Integrar el control de acceso desde la etapa de obra permite planear canalizaciones, cableado, alimentación, ubicación de lectores, puertas, torniquetes, controladoras, cuartos de comunicaciones y conectividad.</p>
        <p>Esta planeación facilita la coordinación con arquitectura, instalaciones eléctricas, seguridad, CCTV y sistemas contra incendios.</p>
        <?php $cta('Agenda un levantamiento técnico para tu corporativo en construcción'); ?>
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
        </div>
      </section>

      <section aria-labelledby="oficinas-corporativas">
        <div class="banda__titulo">
        <h2 id="oficinas-corporativas">Control de acceso para oficinas corporativas</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Diseñamos soluciones para recepciones, accesos de colaboradores, salas de juntas, áreas administrativas, estacionamientos, archivos y espacios restringidos.</p>
        <p>La arquitectura puede incluir credenciales, biometría, puertas electrónicas, gestión de visitantes y reportes administrativos.</p>
        </div>
      </section>

      <div class="servicio-tipos">
        <section>
          <h2>Control de acceso para hospitales</h2>
          <p>Los hospitales requieren controlar el ingreso a zonas administrativas, almacenes, áreas técnicas, laboratorios y espacios restringidos.</p>
          <p>El diseño debe considerar la continuidad operativa, perfiles de acceso, protocolos de emergencia y protección de datos personales, especialmente cuando se utilizan tecnologías biométricas.</p>
        </section>
        <section>
          <h2>Control de acceso para universidades y centros de investigación</h2>
          <p>Las instituciones educativas y centros de investigación pueden requerir control diferenciado para alumnos, docentes, investigadores, proveedores y visitantes.</p>
          <p>La solución debe contemplar horarios, permisos, accesos por edificio, zonas restringidas y administración centralizada.</p>
        </section>
        <section>
          <h2>Control de acceso para centros y plazas comerciales</h2>
          <p>Los proyectos comerciales pueden integrar accesos de personal, áreas administrativas, cuartos técnicos, estacionamientos, almacenes y zonas de servicio.</p>
        </section>
      </div>

      <section aria-labelledby="tailgating">
        <div class="banda__titulo">
        <h2 id="tailgating">¿Cómo evitar el tailgating en una nave industrial con alta rotación de personal?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>El tailgating ocurre cuando una persona aprovecha la apertura de una puerta o torniquete para ingresar detrás de otra persona autorizada sin realizar su propia validación.</p>
        <p>Para reducir este riesgo se pueden combinar:</p>
        <ul>
          <li>Torniquetes de control individual.</li>
          <li>Lectores biométricos.</li>
          <li>Reconocimiento facial con detección de vida.</li>
          <li>Credenciales RFID personales.</li>
          <li>Sistemas anti-passback.</li>
          <li>Sensores de paso.</li>
          <li>Puertas de esclusa o mantrap.</li>
          <li>CCTV asociado a eventos.</li>
          <li>Alertas por intentos de acceso irregular.</li>
        </ul>
        <p>La arquitectura debe considerar el volumen de personas y la velocidad de ingreso en los cambios de turno.</p>
        <?php /* CORRECCIÓN (Requisitos): pregunta repetida al final del PDF; se fusiona aquí. */ ?>
        <p><strong>¿Qué sistema evita que otra persona entre detrás de un colaborador autorizado?</strong> Se pueden evaluar torniquetes anti seguimiento, sensores de paso y esclusas o mantraps. La solución depende del nivel de seguridad, flujo de personas y características físicas del acceso.</p>
        <h3>¿Qué es el anti-passback y cómo ayuda a controlar entradas y salidas?</h3>
        <p>El anti-passback es una función que impide utilizar una credencial para realizar entradas o salidas consecutivas que no correspondan con el estado registrado de esa persona.</p>
        <p>Por ejemplo, si una credencial registra una entrada, el sistema puede impedir que se utilice nuevamente para ingresar sin que antes exista una salida registrada.</p>
        <p>Esta función requiere una configuración adecuada y no evita por sí sola que una persona ingrese físicamente detrás de otra.</p>
        <h3>¿Un torniquete anti seguimiento evita que entren dos personas con una sola credencial?</h3>
        <p>Un torniquete diseñado para control individual puede reducir el riesgo de ingreso de dos personas con una sola autorización. La efectividad depende del diseño mecánico, sensores, configuración y tipo de usuario.</p>
        <p>En accesos de alta seguridad puede evaluarse una esclusa o mantrap que valide el ingreso de una persona a la vez.</p>
        <h3>¿El reconocimiento facial con detección de vida evita que un compañero registre por otra persona?</h3>
        <p>La detección de vida puede ayudar a identificar intentos de suplantación mediante fotografías, videos u otros medios de presentación, según la tecnología del dispositivo.</p>
        <p>No debe asumirse que todos los lectores faciales incluyen esta función ni que todos ofrecen el mismo nivel de protección. Se debe solicitar evidencia de la capacidad del modelo y realizar pruebas en las condiciones reales del sitio.</p>
        <p><strong>¿Qué sistema evita que una persona registre por otra en el cambio de turno?</strong> Una combinación de reconocimiento facial con detección de vida, credenciales individuales, torniquetes de control individual y anti-passback puede reducir la suplantación y el ingreso no autorizado. Para instalaciones de alta seguridad también pueden evaluarse esclusas o mantraps. El diseño debe dimensionarse para evitar filas y mantener la continuidad de los turnos.</p>
        </div>
      </section>

      <section aria-labelledby="cctv">
        <div class="banda__titulo">
        <h2 id="cctv">Control de acceso integrado con CCTV para empresas</h2>
        </div>
        <div class="banda__cuerpo">
        <p>La integración entre control de acceso y videovigilancia permite relacionar eventos de entrada y salida con evidencia visual.</p>
        <p>Una arquitectura correctamente diseñada puede facilitar:</p>
        <ul>
          <li>Consulta del video asociado a un evento.</li>
          <li>Revisión de accesos rechazados.</li>
          <li>Supervisión de puertas.</li>
          <li>Identificación de eventos fuera de horario.</li>
          <li>Registro de incidencias.</li>
          <li>Administración centralizada.</li>
          <li>Auditorías internas.</li>
        </ul>
        <?php /* CORRECCIÓN (Requisitos): pregunta repetida al final del PDF; se fusiona aquí. */ ?>
        <p><strong>¿Qué proveedor integra acceso y video en una sola plataforma?</strong> El proveedor debe demostrar compatibilidad entre controladoras, lectores, cámaras y VMS. Solicita una matriz de integración, protocolos soportados, API, licencias, eventos asociados a video y evidencia de pruebas. La integración puede ser nativa o realizarse mediante interfaces compatibles.</p>
        <?php idindustrial_banner([
          'pagina' => 'cctv',
          'imagen' => 'assets/img/sistema-cctv-naves-industriales-queretaro.webp',
          'ancho' => 1920,
          'alto' => 500,
          'alt' => 'Instalamos CCTV en naves industriales: cámara de seguridad en el interior de una nave',
          'titulo' => 'CCTV industrial en Querétaro',
          'enlace' => 'Conoce nuestra instalación de cámaras de seguridad para empresas',
          'sizes' => '(max-width: 1100px) calc(100vw - 40px), 760px',
        ], $basePath); ?>
        <h3>¿Qué debo solicitar para integrar control de acceso con CCTV?</h3>
        <p>Antes de contratar, solicita una matriz de compatibilidad que identifique:</p>
        <ul>
          <li>Marca y modelo de lectores y controladoras.</li>
          <li>Plataforma de administración de acceso.</li>
          <li>Marca y modelo de cámaras.</li>
          <li>Plataforma VMS.</li>
          <li>Integración nativa o mediante API.</li>
          <li>Eventos que se enviarán entre sistemas.</li>
          <li>Forma de asociar el video con cada evento.</li>
          <li>Requerimientos de licencias.</li>
          <li>Responsabilidad de configuración y pruebas.</li>
        </ul>
        <p><strong>ONVIF</strong> es un conjunto de perfiles y especificaciones de interoperabilidad para productos de seguridad física basados en IP. Su compatibilidad debe verificarse para el uso concreto; no garantiza por sí sola la integración completa de eventos de control de acceso con video.</p>
        <p><strong>OSDP</strong> es un protocolo de comunicación entre lectores y controladoras de acceso. Puede aportar comunicación supervisada y cifrada cuando los dispositivos y la configuración admiten las funciones correspondientes.</p>
        <p><strong>API</strong> permite que plataformas intercambien información. Se deben documentar endpoints, autenticación, permisos, eventos, límites, manejo de errores y soporte.</p>
        </div>
      </section>

      <section aria-labelledby="alarma-incendios">
        <div class="banda__titulo">
        <h2 id="alarma-incendios">Integración de control de acceso con sistemas de alarma contra incendios</h2>
        </div>
        <div class="banda__cuerpo">
        <p>El diseño debe contemplar qué sucede con las puertas cuando se activa una alarma de incendio.</p>
        <p>La respuesta depende del tipo de puerta, cerradura, sistema de alarma, estrategia de evacuación, normativa aplicable y diseño de seguridad humana.</p>
        <p>En determinados escenarios, las puertas deben liberar el paso para permitir la evacuación. No todas las puertas deben configurarse igual: algunas pueden requerir liberación automática, desbloqueo por señal supervisada o mecanismos específicos de salida.</p>
        <p>La ingeniería debe coordinar el control de acceso con el sistema de alarma contra incendios y los dispositivos de liberación correspondientes.</p>
        <p><strong>¿Qué pasa con las puertas controladas electrónicamente durante una alarma de incendio?</strong> La respuesta debe estar definida en el diseño de seguridad y evacuación. Según el tipo de puerta y cerradura, una señal de alarma puede activar la liberación para facilitar la salida. El proyecto debe especificar la lógica de operación, dispositivos de liberación, supervisión y pruebas coordinadas con el sistema contra incendios.</p>
        <p>No debe dejarse esta función a una configuración genérica del software.</p>
        <?php $cta('Solicita una evaluación de integración de acceso, CCTV y alarmas contra incendios'); ?>
        <?php idindustrial_banner([
          'pagina' => 'alarmas',
          'imagen' => 'assets/img/sistema-alarma-contra-incendios-planta-industrial.webp',
          'ancho' => 1920,
          'alto' => 500,
          'alt' => 'Detectar a tiempo es proteger vidas: panel de alarma contra incendios en un pasillo de servicio',
          'titulo' => 'Detección y alarma contra incendios',
          'enlace' => 'Conoce nuestros sistemas de detección y alarma contra incendios',
          'sizes' => '(max-width: 1100px) calc(100vw - 40px), 760px',
        ], $basePath); ?>
        </div>
      </section>

      <section aria-labelledby="recursos-humanos">
        <div class="banda__titulo">
        <h2 id="recursos-humanos">Control de acceso conectado con recursos humanos y nómina</h2>
        </div>
        <div class="banda__cuerpo">
        <p>En empresas con alta rotación, múltiples turnos y crecimiento de plantilla, el control de acceso debe considerar los procesos de alta, modificación y baja de colaboradores.</p>
        <p>La integración con plataformas de RH puede ayudar a reducir tareas manuales y mantener consistentes los permisos.</p>
        <p>Dependiendo de la plataforma y el alcance, se pueden evaluar:</p>
        <ul>
          <li>Alta de colaboradores.</li>
          <li>Asignación de identificadores.</li>
          <li>Cambios de puesto o departamento.</li>
          <li>Asignación de horarios.</li>
          <li>Gestión de permisos.</li>
          <li>Baja de usuarios.</li>
          <li>Sincronización de información.</li>
          <li>Reportes de asistencia.</li>
          <li>Historial de eventos.</li>
        </ul>
        <?php idindustrial_banner([
          'pagina' => 'reloj-checador',
          'imagen' => 'assets/img/reloj-checador-acceso-personal-queretaro.webp',
          'ancho' => 1552,
          'alto' => 404,
          'alt' => 'Colaboradores en fila registran su entrada en un reloj checador',
          'titulo' => 'Control de acceso y reloj checador',
          'enlace' => 'Conoce el reloj checador y el registro electrónico de la jornada',
          'sizes' => '(max-width: 1100px) calc(100vw - 40px), 760px',
        ], $basePath); ?>
        <h3>¿El control de acceso se puede integrar con el HRIS y la nómina de la matriz?</h3>
        <p>Sí, cuando el sistema de acceso y la plataforma corporativa disponen de mecanismos compatibles de integración, como API, conectores o intercambio estructurado de datos.</p>
        <p>Antes de implementarlo se deben identificar las plataformas, versiones, responsables, campos de información, reglas de sincronización y condiciones de seguridad.</p>
        <p>No debe asumirse que cualquier lector biométrico se conecta directamente con cualquier sistema de nómina.</p>
        <?php /* CORRECCIÓN (Requisitos): pregunta repetida al final del PDF; se fusiona aquí. */ ?>
        <p><strong>¿El proveedor puede integrar el control de acceso con HRIS y nómina antes del primer día de operación?</strong> Puede planearse como parte del proyecto si las plataformas son compatibles y los responsables de RH y TIC proporcionan accesos, documentación y reglas de negocio. La integración debe probarse antes del inicio de operación, incluyendo altas, bajas, permisos y sincronización.</p>
        <h3>¿Se puede integrar el control de acceso con Active Directory o Microsoft Entra ID?</h3>
        <p>Puede evaluarse cuando la plataforma de control de acceso dispone de conectores, API o mecanismos compatibles de autenticación y sincronización.</p>
        <p>La integración debe definir si se sincronizan identidades, grupos, permisos o eventos. También debe aclarar qué sistema será la fuente maestra de identidad.</p>
        <?php /* CORRECCIÓN (Requisitos): pregunta repetida al final del PDF; se fusiona aquí. */ ?>
        <p><strong>¿El sistema nuevo se integra con Active Directory, HRIS, VMS y la red existente?</strong> Puede integrarse si las plataformas, versiones, interfaces y políticas de seguridad son compatibles. Se recomienda un levantamiento de infraestructura y una matriz de integración antes de definir el alcance.</p>
        <h3>¿Qué debo exigir por escrito para una integración con HRIS y Active Directory?</h3>
        <p>Solicita que el proveedor documente:</p>
        <ol>
          <li>Identificador único del colaborador.</li>
          <li>Sistema que será la fuente maestra de identidad.</li>
          <li>Evento que activa un alta, cambio o baja.</li>
          <li>Tiempo máximo de sincronización y revocación.</li>
          <li>Manejo de usuarios duplicados.</li>
          <li>Tratamiento de errores de conexión.</li>
          <li>Registro de auditoría.</li>
          <li>Evidencia de pruebas.</li>
          <li>Responsable de cada sistema.</li>
          <li>Procedimiento de contingencia.</li>
        </ol>
        <p><strong>¿Cómo evitar que un exempleado conserve acceso después de su baja?</strong> El proceso debe conectar la baja del colaborador en RH con la revocación de sus credenciales y permisos de acceso. El proyecto debe definir un identificador único, evento de baja, tiempo máximo de revocación, registro de auditoría y pruebas de sincronización. La revocación debe validarse tanto en el sistema de acceso como en las credenciales físicas o móviles aplicables.</p>
        <?php $cta('Solicita una evaluación de integración con RH y sistemas corporativos'); ?>
        </div>
      </section>

      <section aria-labelledby="multisede">
        <div class="banda__titulo">
        <h2 id="multisede">Sistemas de control de acceso para empresas con varias plantas y sucursales</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Las empresas en expansión necesitan administrar diferentes ubicaciones sin perder visibilidad sobre los accesos.</p>
        <p>Una arquitectura multisede puede considerar:</p>
        <ul>
          <li>Administración centralizada.</li>
          <li>Permisos por planta.</li>
          <li>Perfiles por departamento.</li>
          <li>Usuarios con acceso a varias ubicaciones.</li>
          <li>Administración de visitantes.</li>
          <li>Reportes consolidados.</li>
          <li>Monitoreo de eventos.</li>
          <li>Gestión de altas y bajas.</li>
          <li>Accesos remotos para administradores autorizados.</li>
        </ul>
        <h3>¿Qué debo revisar antes de contratar un sistema de control de acceso multisede?</h3>
        <p>Solicita que la propuesta especifique:</p>
        <ul>
          <li>Licenciamiento por puerta, lector, usuario o sitio.</li>
          <li>Costo de agregar una puerta.</li>
          <li>Costo de incorporar una nueva sede.</li>
          <li>Capacidad máxima de personas.</li>
          <li>Capacidad de eventos y registros.</li>
          <li>Administración local, centralizada o en nube.</li>
          <li>Requerimientos de conectividad.</li>
          <li>Funcionamiento sin internet.</li>
          <li>Respaldos y recuperación.</li>
          <li>Actualizaciones y renovaciones.</li>
          <li>Soporte y mantenimiento.</li>
        </ul>
        <?php /* CORRECCIÓN (Requisitos): pregunta repetida al final del PDF; se fusiona aquí. */ ?>
        <p><strong>¿Qué debo pedir para un sistema de control de acceso multisede?</strong> Solicita el esquema de licenciamiento, costo por puerta, costo por sede, capacidad de usuarios y eventos, administración local o en nube, funcionamiento sin internet, soporte y condiciones de expansión.</p>
        <h3>¿La consola de control de acceso debe estar en la nube o en un servidor local?</h3>
        <p>Depende de la operación, conectividad, políticas de ciberseguridad y necesidades de administración.</p>
        <p>Una arquitectura local puede ofrecer control dentro de la red del cliente. Una solución en nube puede facilitar la administración de varias ubicaciones, siempre que se evalúen conectividad, disponibilidad, privacidad y costos recurrentes.</p>
        <p>También existen arquitecturas híbridas.</p>
        </div>
      </section>

      <section aria-labelledby="sin-internet">
        <div class="banda__titulo">
        <h2 id="sin-internet">¿El control de acceso sigue funcionando si se cae internet o el servidor?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Depende de la arquitectura. Algunas controladoras pueden almacenar credenciales y reglas localmente, por lo que continúan validando accesos durante una interrupción de comunicación con el servidor.</p>
        <p>Sin embargo, las funciones centralizadas, sincronización, reportes y administración remota pueden verse afectadas.</p>
        <p>Antes de contratar, solicita una prueba de funcionamiento sin internet y sin conexión con el servidor central.</p>
        <h3>¿Cómo proteger el sistema de control de acceso contra clonación de credenciales?</h3>
        <p>La protección depende de la tecnología de credenciales, lectores, controladoras y configuración.</p>
        <p>Se deben evaluar tarjetas con mecanismos criptográficos adecuados, comunicación segura entre lector y controladora, credenciales móviles protegidas, administración de llaves, control de usuarios y registro de eventos.</p>
        <p>No todas las tarjetas RFID ofrecen el mismo nivel de seguridad.</p>
        <h3>¿Qué medidas de ciberseguridad debe incluir una instalación de control de acceso?</h3>
        <p>La propuesta debe considerar:</p>
        <ul>
          <li>Segmentación de red.</li>
          <li>Control de privilegios.</li>
          <li>Contraseñas robustas.</li>
          <li>Actualizaciones de firmware.</li>
          <li>Comunicación cifrada cuando esté disponible.</li>
          <li>Registro de auditoría.</li>
          <li>Protección de interfaces de administración.</li>
          <li>Acceso remoto seguro.</li>
          <li>Respaldos de configuración.</li>
          <li>Políticas de usuarios y credenciales.</li>
        </ul>
        <p>La arquitectura debe revisarse con el área de TIC y ciberseguridad del cliente.</p>
        </div>
      </section>

      <section aria-labelledby="credenciales">
        <div class="banda__titulo">
        <h2 id="credenciales">¿Qué conviene más: tarjeta RFID, credencial móvil BLE/NFC o reconocimiento facial?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>No existe una única tecnología adecuada para todos los accesos.</p>
        <dl class="servicio-opciones">
          <div>
            <dt>Tarjeta RFID</dt>
            <dd>Puede ser conveniente cuando se requiere una credencial física fácil de asignar y reemplazar. El nivel de seguridad depende del tipo de tarjeta y protocolo.</dd>
          </div>
          <div>
            <dt>Credencial móvil BLE o NFC</dt>
            <dd>Puede facilitar la administración de credenciales mediante dispositivos móviles compatibles. Deben revisarse la compatibilidad del teléfono, plataforma, licenciamiento y mecanismos de protección.</dd>
          </div>
          <div>
            <dt>Reconocimiento facial</dt>
            <dd>Puede reducir la dependencia de credenciales físicas y facilitar la validación de identidad. Se debe evaluar detección de vida, iluminación, privacidad y desempeño en condiciones reales.</dd>
          </div>
          <div>
            <dt>Biometría de huella</dt>
            <dd>Puede funcionar en determinados entornos, pero debe considerarse el estado físico de los dedos, higiene, uso de guantes y condiciones ambientales.</dd>
          </div>
        </dl>
        <h3>¿Qué sucede si el colaborador utiliza casco, tiene poca luz o presenta daños en los dedos?</h3>
        <p>La selección del dispositivo debe considerar las condiciones reales de trabajo.</p>
        <p>En áreas industriales, los cascos, lentes, cubrebocas, iluminación, polvo, humedad y condiciones de los dedos pueden afectar la lectura biométrica.</p>
        <p>Es recomendable evaluar una alternativa de autenticación, como tarjeta RFID o credencial móvil, para usuarios que no puedan validarse mediante biometría.</p>
        <?php /* CORRECCIÓN (Requisitos): la pregunta repetida al final del PDF se fusiona aquí; su respuesta agrega una idea. */ ?>
        <p>Debe evaluarse el desempeño del dispositivo en las condiciones reales. Cuando la biometría no sea adecuada, puede contemplarse una credencial RFID o móvil como alternativa, siempre bajo las políticas de seguridad del cliente.</p>
        <h3>¿Qué capacidad de personas y eventos debe tener el sistema?</h3>
        <p>Debe dimensionarse de acuerdo con la plantilla actual, crecimiento esperado, visitantes, contratistas, número de puertas y volumen de transacciones.</p>
        <p>Solicita al proveedor las capacidades máximas documentadas de:</p>
        <ul>
          <li>Usuarios.</li>
          <li>Credenciales.</li>
          <li>Puertas.</li>
          <li>Controladoras.</li>
          <li>Eventos almacenados.</li>
          <li>Consultas simultáneas.</li>
          <li>Usuarios administradores.</li>
          <li>Integraciones.</li>
          <li>Historial de auditoría.</li>
        </ul>
        </div>
      </section>

      <section aria-labelledby="costo">
        <div class="banda__titulo">
        <h2 id="costo">¿Cuánto cuesta instalar un sistema de control de acceso empresarial en Querétaro?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>El costo depende del número de puertas, lectores, torniquetes, controladoras, tipo de credencial, software, licencias, cableado, canalización, infraestructura eléctrica, configuración e integración.</p>
        <p>Un proyecto con reconocimiento facial, detección de vida, torniquetes anti seguimiento, integración con CCTV y conexión con RH tiene requerimientos distintos a una instalación básica con tarjetas.</p>
        <p>Por ello, ID Industrial debe preparar la propuesta a partir de un levantamiento y alcance técnico.</p>
        <?php /* CORRECCIÓN (Requisitos): pregunta repetida al final del PDF; se fusiona aquí. */ ?>
        <p><strong>¿Cuál es el costo total de un proyecto de control de acceso?</strong> El costo total incluye equipos, lectores, controladoras, puertas, torniquetes, credenciales, licencias, instalación, cableado, configuración, integración, capacitación y mantenimiento. También deben contemplarse los costos de expansión y renovación de licencias.</p>
        <h3>¿Qué incluye la cotización de control de acceso para una nueva sucursal?</h3>
        <p>Una cotización formal puede contemplar, de acuerdo con el alcance:</p>
        <ol class="servicio-lista-columnas">
          <li>Levantamiento técnico.</li>
          <li>Ingeniería y diseño de accesos.</li>
          <li>Cantidad y ubicación de puertas.</li>
          <li>Lectores y credenciales.</li>
          <li>Controladoras.</li>
          <li>Torniquetes y puertas.</li>
          <li>Cerraduras y accesorios.</li>
          <li>Cableado y canalización.</li>
          <li>Infraestructura de red.</li>
          <li>Software y licencias.</li>
          <li>Configuración.</li>
          <li>Enrolamiento inicial de usuarios.</li>
          <li>Pruebas funcionales.</li>
          <li>Capacitación.</li>
          <li>Documentación técnica.</li>
          <li>Póliza de mantenimiento, si se contrata.</li>
          <li>Garantías y condiciones de soporte.</li>
          <li>Exclusiones y responsabilidades del cliente.</li>
        </ol>
        <?php /* CORRECCIÓN (Requisitos): pregunta repetida al final del PDF; se fusiona aquí. */ ?>
        <p><strong>¿Qué incluye la cotización de una instalación nueva de control de acceso?</strong> Debe detallar equipos, marcas, modelos, licencias, instalación, cableado, canalización, configuración, enrolamiento, capacitación, pruebas, documentación, garantías y mantenimiento, además de exclusiones y responsabilidades.</p>
        <h3>¿Qué cambia si agrego una puerta o una sede después?</h3>
        <p>El costo incremental depende de la capacidad disponible en controladoras, licencias, infraestructura, red, software y arquitectura.</p>
        <p>La propuesta debe indicar el costo de expansión por puerta y por sede, incluyendo equipos, licencias, instalación, configuración y soporte.</p>
        <h3>¿Qué debe incluir una cotización formal de un proveedor de control de acceso?</h3>
        <p>Debe incluir marcas, modelos, cantidades, licencias, actividades, instalación, configuración, enrolamiento, capacitación, pruebas, documentación, garantías, mantenimiento, tiempos, exclusiones y referencias de proyectos comparables.</p>
        <p>También debe especificar las condiciones de facturación con CFDI y los términos de soporte aplicables.</p>
        <?php $cta('Solicita una cotización formal para tu proyecto de control de acceso'); ?>
        </div>
      </section>

      <section aria-labelledby="soporte">
        <div class="banda__titulo">
        <h2 id="soporte">¿Qué soporte debe ofrecer una empresa de control de acceso en Querétaro?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Para una empresa industrial, una falla en un lector o controladora puede afectar los cambios de turno, accesos de proveedores y operación cotidiana.</p>
        <p>Antes de contratar, conviene solicitar:</p>
        <ul>
          <li>Ubicación y disponibilidad del soporte.</li>
          <li>Horarios de atención.</li>
          <li>Canales de reporte.</li>
          <li>Tiempo de respuesta comprometido.</li>
          <li>Tiempo estimado de solución.</li>
          <li>Disponibilidad de refacciones.</li>
          <li>Equipos de reemplazo.</li>
          <li>Procedimiento de contingencia.</li>
          <li>Póliza de mantenimiento.</li>
          <li>Condiciones de garantía.</li>
          <li>Facturación con CFDI.</li>
        </ul>
        <p>No es recomendable aceptar una promesa genérica de soporte inmediato. Los tiempos deben quedar por escrito y relacionarse con el tipo de incidencia y cobertura contratada.</p>
        <p><strong>¿Qué debe garantizar un proveedor de control de acceso cuando falla un lector?</strong> La propuesta debe especificar el canal de atención, tiempo de respuesta, procedimiento de diagnóstico, disponibilidad de repuestos, posibilidad de equipo sustituto y condiciones de garantía. También debe establecer un procedimiento temporal para mantener el acceso seguro durante la reparación.</p>
        </div>
      </section>

      <section aria-labelledby="experiencia">
        <div class="banda__titulo">
        <?php /* CORRECCIÓN: la lista de clientes no tiene encabezado en el PDF (00-QUE-PIDEN §3.2). */ ?>
        <h2 id="experiencia">Empresas donde hemos instalado control de accesos</h2>
        </div>
        <div class="banda__cuerpo">
        <p>ID Industrial ha participado en la instalación de controles de acceso en las siguientes empresas:</p>
        <ul class="servicio-fichas">
          <?php foreach ($clientes as [$cliente, $servicios]): ?>
            <li>
              <p class="servicio-fichas__nombre"><?php echo htmlspecialchars($cliente); ?></p>
              <ul>
                <?php foreach ($servicios as $servicio): ?>
                  <li><?php echo htmlspecialchars($servicio); ?></li>
                <?php endforeach; ?>
              </ul>
            </li>
          <?php endforeach; ?>
        </ul>
        <p>Estos proyectos muestran experiencia en distintos componentes de infraestructura y seguridad empresarial. Los alcances deben presentarse individualmente, sin atribuir a cada empresa servicios que no se realizaron en sus instalaciones.</p>
        <p>Para evaluar un proyecto nuevo se recomienda solicitar referencias de alcance comparable, documentación disponible y descripción de los trabajos realizados.</p>
        <?php $cta('Solicita una evaluación para ampliar tus instalaciones o abrir una nueva sucursal'); ?>
        </div>
      </section>

      <section aria-labelledby="llave-en-mano">
        <div class="banda__titulo">
        <h2 id="llave-en-mano">¿Qué proveedor entrega control de acceso llave en mano para oficinas corporativas en Querétaro?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>ID Industrial puede evaluar proyectos integrales de control de acceso e infraestructura tecnológica para oficinas y corporativos. El alcance llave en mano debe especificar ingeniería, suministro, instalación, configuración, pruebas, capacitación y documentación, con un responsable definido.</p>
        </div>
      </section>

      <section aria-labelledby="cotizacion" class="servicio-cotiza">
        <div class="banda__titulo">
        <?php /* CORRECCIÓN (Requisitos): el H2 del PDF viene en mayúsculas sostenidas. */ ?>
        <h2 id="cotizacion">¿Estás construyendo una planta, ampliando una sucursal o modernizando tus accesos?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>La seguridad de una empresa requiere más que lectores y tarjetas. Necesita una infraestructura que permita administrar identidades, restringir áreas, coordinar turnos, documentar eventos y mantener la continuidad operativa.</p>
        <p>En ID Industrial evaluamos proyectos de control de acceso empresarial para:</p>
        <ul class="servicio-lista-columnas">
          <li>Naves industriales.</li>
          <li>Plantas de manufactura.</li>
          <li>Corporativos en construcción.</li>
          <li>Oficinas empresariales.</li>
          <li>Hospitales.</li>
          <li>Universidades.</li>
          <li>Centros de investigación.</li>
          <li>Centros y plazas comerciales.</li>
          <li>Sucursales y empresas en expansión.</li>
        </ul>
        <p>Podemos evaluar la integración de control de acceso, CCTV, cableado estructurado, servidores y sistemas contra incendios, conforme a las necesidades y alcance de cada proyecto.</p>
        <?php $cta('Solicita una evaluación técnica y una cotización formal'); ?>
        <p>Para agilizar la propuesta, comparte:</p>
        <ul>
          <li>Ubicación del proyecto.</li>
          <li>Tipo de inmueble.</li>
          <li>Número aproximado de puertas.</li>
          <li>Número de colaboradores.</li>
          <li>Cantidad de turnos.</li>
          <li>Tipo de identificación requerido.</li>
          <li>Necesidades de integración con RH, nómina, CCTV o sistemas existentes.</li>
          <li>Fecha estimada de puesta en marcha.</li>
        </ul>
        <p class="servicio-firma"><strong>ID Industrial</strong><br>Ingeniería, instalación e infraestructura tecnológica para empresas.<br>Querétaro, Qro.</p>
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

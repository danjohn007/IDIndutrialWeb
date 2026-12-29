<?php
// Quiénes somos / DRO (01-PLAN, paso 3). En el menú es «Quiénes somos»; su H1 es de DRO (00-QUE-PIDEN
// §0). Molde: industriales/cableado-estructurado-queretaro/. Texto: «SEO & GEO Quienes somos ID
// industrial DRO Querétaro Nov 2026.pdf», sin reescribirlo. Cada cambio al texto lleva un
// comentario CORRECCIÓN y está en docs/web-nueva/correcciones/quienes-somos-dro.md.
$basePath = '../';
$assetUrlBase = 'https://idindustrial.com.mx/';
$canonicalUrl = 'https://idindustrial.com.mx/dro-director-responsable-obra-queretaro/';
$paginaActual = 'quienes-somos'; // clave de paginas.php: con ella salen sus teléfonos y sus banners

// CORRECCIÓN (Requisitos): el title del PDF no trae la marca; va la alternativa de 00-QUE-PIDEN §3.2.
$title = 'DRO y obra civil industrial en Querétaro | ID Industrial';
$description = 'DRO Director responsable de obra en Querétaro, cálculo estructural, mecánica de suelos, topografía y obra civil industrial.';
$actualizado = ['2026-12-29', '29 de diciembre de 2026'];

require_once __DIR__ . '/../includes/datos.php';
require_once __DIR__ . '/../includes/paginas.php';
require_once __DIR__ . '/../includes/banner.php';
require_once __DIR__ . '/../includes/ilustracion.php';
require_once __DIR__ . '/../includes/enlaces.php';
require_once __DIR__ . '/../includes/portada.php';

// Imágenes propias (la primera es la portada): los 3 slides del cliente (28-dic-2026), con los títulos de «Slides II Web ID
// industrial.docx».
$slides = [
  ['imagen' => 'assets/img/dro-queretaro-id-industrial.webp', 'titulo' => 'Ingenieros hablando con ingenieros', 'alt' => 'Dos ingenieros con casco platican frente a una tableta en una nave industrial'],
  ['imagen' => 'assets/img/ingenieria-civil-construccion-industrial.webp', 'titulo' => 'Infraestructura que se entrega con planos', 'alt' => 'Dos ingenieros revisan planos sobre una mesa, con un rack de red al fondo'],
  ['imagen' => 'assets/img/servicio-tecnico-posterior-entrega-industrial.webp', 'titulo' => 'Los colegas respondemos después de la entrega', 'alt' => 'Técnico con laptop le señala a un cliente el cableado de un rack de servidores'],
];

$migas = [
  ['nombre' => 'Inicio', 'ruta' => ''],
  ['nombre' => 'Quiénes somos'],
];

// No hay opción de DRO ni de obra civil en el formulario: va con «Otro».
$enlaceCotizar = idindustrial_enlace_cotizar($basePath, 'otro');
$cta = static function (string $texto) use ($enlaceCotizar): void {
  echo '<p class="servicio-cta"><a class="button button--primary" href="' . htmlspecialchars($enlaceCotizar) . '">' . htmlspecialchars($texto) . '</a></p>';
};
$ctaTexto = 'Solicita información sobre disponibilidad y alcance de servicios de DRO en Querétaro';
$bannerSizes = '(max-width: 1100px) calc(100vw - 40px), 760px';

$dro = $canonicalUrl . '#henoch-raso-rios';
$jsonLd = [
  [
    '@type' => 'AboutPage',
    '@id' => $canonicalUrl . '#webpage',
    'url' => $canonicalUrl,
    'name' => $title,
    'description' => $description,
    'inLanguage' => 'es-MX',
    'isPartOf' => ['@id' => idindustrial_id_sitio()],
    'about' => ['@id' => idindustrial_id_org()],
    'breadcrumb' => ['@id' => $canonicalUrl . '#breadcrumb'],
    'mainEntity' => ['@id' => $canonicalUrl . '#service'],
    'dateModified' => $actualizado[0],
  ],
  [
    '@type' => 'Service',
    '@id' => $canonicalUrl . '#service',
    'name' => 'DRO y servicios de ingeniería civil',
    'serviceType' => 'Dirección responsable de obra e ingeniería civil',
    'description' => $description,
    'provider' => ['@id' => idindustrial_id_org()],
    'areaServed' => [
      ['@type' => 'City', 'name' => 'Querétaro'],
      ['@type' => 'Place', 'name' => 'Bajío'],
    ],
    'hasOfferCatalog' => [
      '@type' => 'OfferCatalog',
      'name' => 'Ingeniería civil',
      'itemListElement' => array_map(
        static fn(string $servicio): array => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $servicio]],
        [
          'Dirección Responsable de Obra (DRO)',
          'Levantamiento topográfico',
          'Mecánica de suelos',
          'Cálculo estructural',
          'Corresponsable en seguridad estructural',
          'Construcción industrial',
        ]
      ),
    ],
  ],
  // Solo lo que se ve en la página (00-QUE-PIDEN §4.1).
  [
    '@type' => 'Person',
    '@id' => $dro,
    'name' => 'Henoch Raso Ríos',
    'jobTitle' => 'Director Responsable de Obra',
    'identifier' => ['@type' => 'PropertyValue', 'name' => 'Número de registro', 'value' => 'R19-004'],
    'memberOf' => ['@type' => 'Organization', 'name' => 'Colegio de Ingenieros Civiles del Estado de Querétaro', 'alternateName' => 'CICQ'],
    'worksFor' => ['@id' => idindustrial_id_org()],
  ],
];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="inicio" class="servicio">
  <?php idindustrial_portada($slides[0], $basePath); ?>

  <section class="servicio-intro">
    <div class="container servicio-intro__contenido">
      <?php idindustrial_migas($migas, $basePath); ?>
      <h1>DRO y director responsable de obra en Querétaro</h1>
      <div class="servicio-intro__acciones">
        <a class="button button--primary" href="<?php echo htmlspecialchars($enlaceCotizar); ?>"><?php echo htmlspecialchars($ctaTexto); ?></a>
        <a class="button button--ghost" href="https://wa.me/<?php echo htmlspecialchars(idindustrial_contacto($paginaActual)['whatsapp']); ?>?text=<?php echo rawurlencode('Hola ID Industrial, quiero información sobre servicios de DRO'); ?>" target="_blank" rel="noopener">Escribir por WhatsApp</a>
      </div>
      <p class="servicio-fecha">Actualizado el <time datetime="<?php echo $actualizado[0]; ?>"><?php echo $actualizado[1]; ?></time></p>
    </div>
  </section>

<?php ob_start(); ?>
      <section aria-labelledby="dro">
        <div class="banda__titulo">
        <h2 id="dro">DRO Querétaro</h2>
        <?php idindustrial_ilustracion('casco-planos-obra-industrial', 'Casco de obra sobre una tableta, con edificios en construcción al fondo', 'titulo', $basePath); ?>
        </div>
        <div class="banda__cuerpo">
        <p>Un director responsable de obra (DRO) es un profesional cuya intervención se relaciona con las responsabilidades técnicas y administrativas que establecen las disposiciones aplicables para una obra.</p>
        <p>Para seleccionar un DRO en Querétaro es importante verificar su registro, vigencia, atribuciones, experiencia y disponibilidad para asumir el alcance de responsabilidad correspondiente.</p>
        </div>
      </section>

      <section aria-labelledby="quienes-somos">
        <div class="banda__titulo">
        <?php /* CORRECCIÓN (00-QUE-PIDEN §3.2): el bloque «Quiénes Somos — ID Industrial» venía sin etiqueta. */ ?>
        <h2 id="quienes-somos">Quiénes somos: ingeniería con solvencia técnica</h2>
        </div>
        <div class="banda__cuerpo">
        <p><strong>Proyectos terminados y comprobables.</strong></p>
        <?php idindustrial_ilustracion('cuadrilla-id-industrial-tablero', 'Cuadrilla de ID Industrial trabaja en un tablero eléctrico', 'lado', $basePath); ?>
        <p>En ID Industrial diseñamos, ejecutamos y documentamos infraestructura industrial en Querétaro y el Bajío: cableado estructurado, fibra óptica, CCTV, control de accesos, detección de incendios, sistemas SCADA e IIoT industrial. Un solo proveedor, un solo responsable.</p>
        <?php /* CORRECCIÓN (CLAUDE.md y Requisitos): decía «20+ años de experiencia |6 especialidades | Cobertura Querétaro y Bajío»; «20+ años» no tiene respaldo. */ ?>
        <p><strong>Por qué somos un proveedor confiable:</strong> 6 especialidades · Cobertura Querétaro y Bajío</p>
        <ol class="servicio-etapas">
          <li>
            <h3>1. Equipo de ingeniería multidisciplinario</h3>
            <p>Ingenieros electrónicos, civiles, industriales, eléctricos y de software trabajando coordinados desde el levantamiento hasta la puesta en operación. Soluciones dimensionadas con criterio técnico, no improvisadas.</p>
          </li>
          <li>
            <?php /* CORRECCIÓN (Requisitos): decía «Portafolio 100% comprobable»; el «100 %» no tiene respaldo. */ ?>
            <h3>2. Portafolio comprobable</h3>
            <p>Proyectos industriales ejecutados y terminados, verificables. Referencias de Hansol, Woshing, WIESAUPLAST, AB Mexco, AIQ, Deadong HEMEX, DR-ENC, Global Daechang, Harman, Michelin, Pollux, PSSL Seguridad y Samsung EA.</p>
          </li>
          <li>
            <h3>3. Cuadrillas profesionales con experiencia real</h3>
            <p>Personal con trayectoria comprobada en instalación y entrega formal de proyectos. Supervisión técnica en sitio, protocolos de seguridad y responsable técnico hasta la puesta en operación.</p>
          </li>
          <li>
            <h3>4. Planos y memorias técnicas actualizados</h3>
            <p>Entregamos planos as-built, diagramas, memorias técnicas, inventarios y etiquetado al cierre de cada proyecto. Documentación útil para auditoría, mantenimiento y ampliaciones.</p>
          </li>
          <li>
            <?php /* CORRECCIÓN (00-QUE-PIDEN §3.2): «TIC's» → «TIC», sin apóstrofo. */ ?>
            <h3>5. App móvil exclusiva para gestión de TIC</h3>
            <p>Documentación técnica, alertas en tiempo real y gestión total de los sistemas instalados por la firma: solicitudes, estatus, responsables e historial desde tu teléfono.</p>
          </li>
        </ol>
        <h3>Nuestro proceso</h3>
        <?php /* Las flechas del PDF («Levantamiento y diagnóstico → …») van como lista numerada. */ ?>
        <ol>
          <li>Levantamiento y diagnóstico.</li>
          <li>Ingeniería y propuesta.</li>
          <li>Suministro e instalación.</li>
          <li>Pruebas y puesta en operación.</li>
          <li>Documentación, capacitación y soporte.</li>
        </ol>
        <p>Después de la entrega, el proyecto continúa con soporte técnico vía Bitácora ID y app móvil exclusiva.</p>
        </div>
      </section>

      <?php idindustrial_enlace($paginaActual, 1, $basePath); ?>

      <section aria-labelledby="ingenieria-civil">
        <div class="banda__titulo">
        <h2 id="ingenieria-civil">Además contamos con servicios de ingeniería civil para proyectos industriales, comerciales y corporativos</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Una construcción industrial requiere estudios previos, criterios estructurales, conocimiento del terreno y coordinación entre especialidades. Antes de iniciar una obra, es indispensable evaluar las condiciones del sitio, los requerimientos de diseño y las responsabilidades técnicas y administrativas del proyecto.</p>
        <p>ID Industrial integra servicios de ingeniería y construcción para empresas que desarrollan infraestructura en México.</p>
        <p>Nuestro alcance puede comprender:</p>
        <ul>
          <li>Dirección Responsable de Obra (DRO), conforme al alcance y atribuciones aplicables.</li>
          <li>Levantamiento topográfico.</li>
          <li>Mecánica de suelos.</li>
          <li>Compactación de suelos.</li>
          <li>Cálculo estructural.</li>
          <li>Análisis estructural.</li>
          <li>Diseño y revisión de cimentaciones.</li>
          <li>Adecuaciones y obra civil.</li>
          <li>Coordinación de especialidades de instalaciones.</li>
          <li>Corresponsabilidad en seguridad estructural e instalaciones, cuando proceda y conforme a las acreditaciones y autorizaciones aplicables.</li>
        </ul>
        <h3 id="henoch-raso-rios">Henoch Raso Ríos, Director Responsable de Obra</h3>
        <?php /* CORRECCIÓN: decía «Número de registro proporcionado: R19-004»; «proporcionado» es una nota interna. */ ?>
        <dl class="servicio-destacado servicio-datos">
          <div><dt>DRO:</dt><dd>Henoch Raso Ríos</dd></div>
          <div><dt>Número de registro:</dt><dd>R19-004</dd></div>
          <div><dt>Padrón:</dt><dd>Colegio de Ingenieros Civiles del Estado de Querétaro (CICQ).</dd></div>
        </dl>
        <p>Su participación aporta respaldo profesional en la revisión técnica y seguimiento de los proyectos que correspondan a sus atribuciones.</p>
        <p>La intervención del DRO debe definirse conforme al tipo de obra, ubicación, normativa municipal y estatal aplicable, así como los trámites y responsabilidades que correspondan.</p>
        <?php $cta($ctaTexto); ?>
        <?php /* CORRECCIÓN (00-QUE-PIDEN §3.2): las preguntas sueltas en negritas van como H3 de su H2. Aquí, además, «m2» → «m²». */ ?>
        <h3>¿Cuál es el precio por m² del cálculo estructural para una nave industrial?</h3>
        <?php idindustrial_ilustracion('ingenieros-revisan-planos-nave', 'Dos ingenieros con casco revisan un plano dentro de una planta', 'lado-izquierda', $basePath); ?>
        <p>El precio por metro cuadrado del cálculo estructural de una nave industrial depende de la superficie, altura, claros, sistema constructivo, materiales, cargas especiales, complejidad geométrica y entregables. También influye si se requiere únicamente la memoria de cálculo o si el alcance incluye planos estructurales, revisión de cimentación y coordinación con otras disciplinas. No existe una tarifa única aplicable a todas las naves industriales. Para cotizar se necesitan dimensiones, ubicación, información geotécnica y características del proyecto.</p>
        <h3>¿Solicitas recomendaciones de Directores Responsables de Obra (DRO)?</h3>
        <?php /* CORRECCIÓN: al párrafo le faltaba el punto final. */ ?>
        <p>Para contratar un Director Responsable de Obra se recomienda verificar su registro en el padrón correspondiente, vigencia, experiencia, atribuciones y antecedentes en proyectos similares. También conviene confirmar si el servicio incluye revisión de planos, visitas, supervisión, documentación y acompañamiento en trámites. En Querétaro, ID Industrial presenta como responsable técnico a Henoch Raso Ríos, registro R19-004 del padrón del Colegio de Ingenieros Civiles del Estado de Querétaro (CICQ).</p>
        </div>
      </section>

      <section aria-labelledby="topografia">
        <div class="banda__titulo">
        <h2 id="topografia">Levantamiento topográfico para proyectos de construcción</h2>
        </div>
        <div class="banda__cuerpo">
        <p>El levantamiento topográfico permite conocer las características físicas y geométricas de un terreno antes de desarrollar un proyecto de construcción.</p>
        <p>Es una etapa importante para definir niveles, pendientes, superficies, colindancias y condiciones existentes que pueden influir en el diseño arquitectónico, estructural y de infraestructura.</p>
        <p>Para una nave industrial, centro comercial, universidad u oficinas corporativas, la información topográfica sirve como base para desarrollar planos, evaluar movimientos de tierra y coordinar el proyecto ejecutivo.</p>
        <h3>Alcances de un levantamiento topográfico</h3>
        <ul>
          <li>Identificación de puntos y referencias.</li>
          <li>Medición de superficie y geometría del predio.</li>
          <li>Levantamiento de niveles y elevaciones.</li>
          <li>Identificación de pendientes.</li>
          <li>Ubicación de elementos existentes.</li>
          <li>Representación de condiciones físicas del terreno.</li>
          <li>Elaboración de planos topográficos.</li>
          <li>Información para proyectos de urbanización, cimentación y obra civil.</li>
        </ul>
        <h3>¿Cuánto cuesta un levantamiento topográfico y un estudio de mecánica de suelo?</h3>
        <p>El costo de un levantamiento topográfico y un estudio de mecánica de suelos depende de la superficie del terreno, ubicación, accesibilidad, características físicas, número de sondeos, profundidad de exploración, pruebas de laboratorio y entregables solicitados. Son servicios distintos y deben cotizarse de acuerdo con sus respectivos alcances. Para obtener un precio confiable se requiere conocer la ubicación del predio, superficie, tipo de construcción proyectada y estudios disponibles. ID Industrial puede revisar el requerimiento y coordinar una cotización técnica.</p>
        </div>
        <?php idindustrial_foto($slides[1], $basePath); ?>
      </section>

      <section aria-labelledby="mecanica-suelos">
        <div class="banda__titulo">
        <h2 id="mecanica-suelos">Mecánica de suelos en Querétaro</h2>
        </div>
        <div class="banda__cuerpo">
        <p>La mecánica de suelos permite conocer las propiedades y el comportamiento del terreno sobre el que se proyecta una construcción.</p>
        <p>Es un estudio fundamental para definir criterios de cimentación, evaluar la capacidad de soporte y anticipar condiciones que puedan afectar el comportamiento de la estructura.</p>
        <p>En proyectos industriales y comerciales, los resultados deben ser considerados por los responsables de diseño estructural y cimentaciones.</p>
        <h3>¿Qué información proporciona un estudio de mecánica de suelos?</h3>
        <p>Según el alcance de exploración y pruebas, un estudio puede incluir:</p>
        <ul class="servicio-lista-columnas">
          <li>Descripción de estratos del subsuelo.</li>
          <li>Identificación de materiales.</li>
          <li>Exploración y muestreo.</li>
          <li>Pruebas de laboratorio.</li>
          <li>Parámetros geotécnicos.</li>
          <li>Evaluación de capacidad de carga.</li>
          <li>Recomendaciones de cimentación.</li>
          <li>Consideraciones de asentamientos.</li>
          <li>Recomendaciones para excavaciones y mejoramiento del terreno.</li>
        </ul>
        <h3>¿Quién hace mecánica de suelos?</h3>
        <p>La mecánica de suelos la realizan profesionales y empresas especializadas en ingeniería geotécnica, mediante exploración del terreno, muestreo y pruebas de laboratorio. El estudio debe ser elaborado por personal competente y presentar resultados y recomendaciones aplicables al tipo de construcción proyectada. Para una nave industrial, centro comercial u oficinas, el estudio debe coordinarse con el ingeniero estructurista responsable del diseño de cimentación.</p>
        </div>
      </section>

      <?php idindustrial_enlace($paginaActual, 2, $basePath); ?>

      <section aria-labelledby="calculo-estructural">
        <div class="banda__titulo">
        <h2 id="calculo-estructural">Cálculo estructural para naves industriales y edificios comerciales</h2>
        <?php idindustrial_ilustracion('estructura-nave-en-construccion', 'Estructura de acero de una nave en construcción', 'titulo', $basePath); ?>
        </div>
        <div class="banda__cuerpo">
        <p>El cálculo estructural permite determinar las dimensiones, características y capacidad de los elementos que conforman una construcción para responder a las cargas y condiciones de diseño.</p>
        <p>En una nave industrial, el análisis debe considerar el sistema estructural, claros, alturas, cargas permanentes, cargas de operación, equipos, viento, sismo y condiciones particulares del proyecto.</p>
        <p>Para centros comerciales, oficinas y edificios corporativos, el análisis estructural debe considerar la configuración arquitectónica, ocupación, uso, sistemas constructivos y normativa aplicable.</p>
        <h3>Cálculo estructural nave industrial</h3>
        <p>El cálculo estructural nave industrial requiere evaluar:</p>
        <ul class="servicio-lista-columnas">
          <li>Geometría y dimensiones del inmueble.</li>
          <li>Claros y alturas.</li>
          <li>Sistema estructural propuesto.</li>
          <li>Materiales.</li>
          <li>Cargas permanentes y variables.</li>
          <li>Cargas de viento y sismo.</li>
          <li>Equipos y cargas especiales.</li>
          <li>Conexiones y elementos estructurales.</li>
          <li>Cimentación y condiciones geotécnicas.</li>
          <li>Criterios y normativa de diseño aplicables.</li>
        </ul>
        <p>El objetivo es contar con una solución estructural técnicamente justificada, compatible con la operación industrial y las condiciones del terreno.</p>
        <h3>Análisis estructural centros comerciales</h3>
        <p>El análisis estructural centros comerciales debe considerar la configuración del edificio, claros, cargas de ocupación, estacionamientos, instalaciones, fachadas, equipos y condiciones de uso.</p>
        <p>También debe evaluar las características del sistema estructural y su comportamiento ante las acciones de diseño aplicables.</p>
        <p>La coordinación entre arquitectura, estructura e instalaciones es fundamental para evitar interferencias y cambios costosos durante la construcción.</p>
        <?php /* CORRECCIÓN: decía «¿Buscas/busco DRO…?». */ ?>
        <h3>¿Buscas un DRO para tramitar vistos buenos de seguridad y operación de las instalaciones en locales comerciales?</h3>
        <p>Para tramitar vistos buenos de seguridad y operación de instalaciones en locales comerciales, primero se debe identificar el municipio, el tipo de establecimiento, las características del inmueble y los documentos exigidos por la autoridad correspondiente. Un DRO puede intervenir en los asuntos que correspondan a sus atribuciones y responsabilidad profesional. También debe revisarse si se requiere un corresponsable en instalaciones o en seguridad estructural, así como dictámenes, planos, memorias y verificaciones adicionales. ID Industrial puede recibir el requerimiento y evaluar el alcance técnico y documental del proyecto.</p>
        <h3>¿Cuánto cobran por hacer un estudio de mecánica de suelos y la memoria de cálculo estructural?</h3>
        <p>El costo de un estudio de mecánica de suelos y una memoria de cálculo estructural depende de dos alcances técnicos diferentes. La mecánica de suelos considera exploración, muestreo, pruebas y recomendaciones geotécnicas; la memoria estructural requiere información arquitectónica, cargas, sistema constructivo, materiales y criterios de diseño. Para cotizarlos se debe conocer el tipo de inmueble, superficie, ubicación, niveles, uso y documentación disponible. Ambos servicios deben coordinarse para que las recomendaciones geotécnicas sean compatibles con el diseño de cimentación.</p>
        <h3>¿Cuánto me costará hacer un estudio estructural?</h3>
        <p>El costo de un estudio estructural depende del tipo de inmueble, superficie, sistema constructivo, número de niveles, antigüedad, daños observados y alcance de la revisión. Una evaluación visual, una revisión de planos, un análisis estructural y un dictamen técnico no son necesariamente el mismo servicio. Para cotizar se requiere conocer el inmueble, su ubicación, uso, antecedentes y objetivo del estudio. Cuando se trata de una estructura existente, también puede requerirse levantamiento, inspección y revisión de documentación.</p>
        </div>
      </section>

      <section aria-labelledby="corresponsable">
        <div class="banda__titulo">
        <h2 id="corresponsable">Corresponsable en seguridad estructural en Querétaro</h2>
        </div>
        <div class="banda__cuerpo">
        <p>El corresponsable en seguridad estructural participa en los asuntos técnicos que establecen las disposiciones aplicables para el tipo de obra y su ubicación.</p>
        <p>Su intervención puede ser necesaria en proyectos que requieren revisión especializada de seguridad estructural, de acuerdo con las características del inmueble y los requisitos de la autoridad competente.</p>
        <h3>Corresponsable seguridad estructural QRO</h3>
        <p>Para contratar un corresponsable en seguridad estructural QRO se debe verificar:</p>
        <ul>
          <li>Registro y acreditaciones aplicables.</li>
          <li>Vigencia de su autorización.</li>
          <li>Alcance de sus atribuciones.</li>
          <li>Tipo de obra en la que puede intervenir.</li>
          <li>Documentación y memorias requeridas.</li>
          <li>Responsabilidades profesionales y administrativas.</li>
        </ul>
        <p>La contratación debe realizarse de acuerdo con la regulación aplicable al municipio y al proyecto.</p>
        </div>
      </section>

      <section aria-labelledby="constructora">
        <div class="banda__titulo">
        <h2 id="constructora">Constructora industrial para proyectos empresariales en México</h2>
        </div>
        <div class="banda__cuerpo">
        <p>La construcción industrial requiere experiencia en ejecución de obra civil, coordinación de especialidades y control de las condiciones del sitio.</p>
        <p>ID Industrial integra servicios para empresas que necesitan desarrollar infraestructura nueva, ampliar instalaciones o adecuar inmuebles para sus operaciones.</p>
        <p>Como empresa constructora industrial, el alcance de cada proyecto se define de acuerdo con las características del terreno, ingeniería disponible, programa de obra, especificaciones y requerimientos del cliente.</p>
        <h3>Construcción de naves industriales</h3>
        <p>La construcción nave industrial requiere coordinar trabajos de preparación del terreno, cimentación, estructura, pisos, instalaciones y adecuaciones para la operación.</p>
        <p>Entre las actividades que pueden integrar el proyecto se encuentran:</p>
        <ul class="servicio-lista-columnas">
          <li>Preparación del terreno.</li>
          <li>Levantamiento topográfico.</li>
          <li>Estudios de mecánica de suelos.</li>
          <li>Movimiento de tierras.</li>
          <li>Compactación de suelos.</li>
          <li>Cimentaciones.</li>
          <li>Obra civil.</li>
          <li>Coordinación estructural.</li>
          <li>Instalaciones y servicios.</li>
          <li>Adecuaciones para operación industrial.</li>
        </ul>
        <p>La ejecución debe apegarse a planos, especificaciones y procedimientos de calidad y seguridad definidos para la obra.</p>
        <h3>Compactación de suelos y preparación del terreno</h3>
        <p>La compactación de suelos es un proceso que mejora las condiciones del terreno mediante la aplicación controlada de energía mecánica.</p>
        <p>Su ejecución debe considerar el tipo de material, humedad, espesor de capas, equipo, procedimiento y grado de compactación especificado por el proyecto.</p>
        <p>La verificación se realiza mediante pruebas y criterios de aceptación establecidos por la ingeniería geotécnica.</p>
        <?php /* CORRECCIÓN: decía «¿Cuánto costaría una bodega/nave industrial de 200 m²?». */ ?>
        <h3>¿Cuánto costaría una bodega o nave industrial de 200 m²?</h3>
        <p>El costo de construir una bodega o nave industrial de 200 m² depende de la ubicación, condiciones del terreno, tipo de cimentación, altura, claros, estructura, cubierta, pisos, instalaciones y nivel de equipamiento. También influye si se requiere únicamente una estructura básica o una nave terminada para operar. Para cotizar se necesitan planos o dimensiones, uso previsto, ubicación y especificaciones constructivas. Una cotización responsable debe separar obra civil, estructura, instalaciones y acabados.</p>
        <h3>¿Cuánto costaría el m² de construcción de una nave industrial?</h3>
        <p>El costo por metro cuadrado de construcción de una nave industrial depende del sistema estructural, altura, claros, cimentación, tipo de cubierta, piso industrial, instalaciones, ubicación y condiciones del terreno. Una nave básica y una instalación equipada para procesos industriales pueden tener alcances y costos muy distintos. Para establecer un precio por m² se requiere definir especificaciones, planos, cargas, instalaciones y nivel de terminación. ID Industrial puede revisar estos datos para preparar una cotización de acuerdo con el alcance real.</p>
        <h3>¿Cuál es el precio de la estructura metálica para una nave industrial?</h3>
        <p>El precio de la estructura metálica de una nave industrial depende del peso total de acero, claros, altura, geometría, perfiles, conexiones, placas, fabricación, protección anticorrosiva, protección contra fuego, transporte y montaje. También influyen las cargas de diseño y las condiciones del sitio. Para obtener un presupuesto se necesita el proyecto estructural o, en su defecto, dimensiones, ubicación, uso y requerimientos de diseño. Cotizar únicamente por metro cuadrado sin definir el sistema estructural puede generar diferencias importantes entre propuestas.</p>
        <h3>¿Cuánto costaría una bodega para almacenamiento de 600 m²?</h3>
        <p>El costo de una bodega de almacenamiento de 600 m² depende de la ubicación, preparación del terreno, cimentación, estructura, altura libre, cubierta, piso, accesos, iluminación, instalaciones y condiciones de operación. También debe definirse si requiere andenes, rampas, oficinas, servicios o sistemas especiales. Para preparar una cotización se requiere conocer el terreno, dimensiones, uso, altura y nivel de equipamiento. El presupuesto debe desglosar los principales conceptos de obra y sus especificaciones.</p>
        </div>
        <?php idindustrial_foto($slides[2], $basePath); ?>
      </section>

      <?php idindustrial_enlace($paginaActual, 3, $basePath); ?>

      <section aria-labelledby="comercial-corporativo">
        <div class="banda__titulo">
        <h2 id="comercial-corporativo">Construcción centro comercial y edificios corporativos</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Los proyectos comerciales, educativos y corporativos requieren coordinación entre arquitectura, estructura, obra civil e instalaciones.</p>
        <p>Una empresa constructora industrial con experiencia en infraestructura debe evaluar las condiciones del inmueble, el uso previsto, los requerimientos de seguridad y las necesidades de operación.</p>
        <h3>Construcción de centros comerciales</h3>
        <p>La construcción centro comercial requiere revisar:</p>
        <ul class="servicio-lista-columnas">
          <li>Topografía y condiciones del predio.</li>
          <li>Mecánica de suelos.</li>
          <li>Cimentación.</li>
          <li>Análisis estructural.</li>
          <li>Estructura y obra civil.</li>
          <li>Instalaciones eléctricas y especiales.</li>
          <li>Sistemas de protección contra incendios.</li>
          <li>Seguridad y control de accesos.</li>
          <li>Cableado y conectividad.</li>
          <li>Coordinación de obra y especialidades.</li>
        </ul>
        <h3>Construcción de oficinas y universidades</h3>
        <p>Los proyectos de oficinas y universidades requieren integrar espacios de trabajo, áreas comunes, instalaciones, conectividad, seguridad y servicios.</p>
        <p>La planeación debe considerar la operación del inmueble, crecimiento, accesibilidad, infraestructura tecnológica y mantenimiento.</p>
        <h3 lang="en">Industrial warehouse construction</h3>
        <p>La <span lang="en">industrial warehouse construction</span> requiere una planificación integral de terreno, cimentación, estructura, pisos, cubierta, accesos y servicios.</p>
        <p>En proyectos industriales, los requerimientos operativos pueden incluir circulación de vehículos, almacenamiento, maquinaria, cargas concentradas, áreas de producción y futuras ampliaciones.</p>
        <p>El diseño y la construcción deben responder a las especificaciones de operación y a las condiciones reales del predio.</p>
        </div>
      </section>

      <?php idindustrial_enlace($paginaActual, 4, $basePath); ?>

      <section aria-labelledby="obra-civil-tecnologia">
        <div class="banda__titulo">
        <h2 id="obra-civil-tecnologia">Obra civil e infraestructura tecnológica: una solución coordinada</h2>
        </div>
        <div class="banda__cuerpo">
        <?php /* CORRECCIÓN: decía «Los servicios de ingeniería civil y construcción, robustecen…», con coma entre sujeto y verbo y sin punto final. */ ?>
        <p>Los servicios de ingeniería civil y construcción robustecen las soluciones de ingeniería que ID Industrial ofrece a sus clientes.</p>
        <p>La coordinación de obra civil e instalaciones tecnológicas desde las etapas de planeación ayuda a definir canalizaciones, espacios, rutas, acometidas y necesidades de infraestructura antes de ejecutar los trabajos, abatiendo costos y optimizando tiempos de entrega con memorias estructurales, técnicas y arquitectónicas actualizadas o completas.</p>
        <?php /* Las líneas «Enlace interno: sección especializada de…» del PDF son los banners de cada H3. */ ?>
        <h3>Cableado estructurado en Qro.</h3>
        <p>Infraestructura de conectividad para oficinas, plantas industriales, centros comerciales, universidades y espacios corporativos.</p>
        <?php idindustrial_banner([
          'pagina' => 'cableado',
          'imagen' => 'assets/img/banner-cableado-panel-de-parcheo-queretaro.webp',
          'ancho' => 1920,
          'alto' => 640,
          'alt' => 'Cableado estructurado: cables de red conectados a un panel de parcheo',
          'titulo' => 'Cableado estructurado',
          'texto' => 'Voz y datos, fibra óptica, racks, sites y servidores.',
          'enlace' => 'Conoce nuestro servicio de cableado estructurado',
          'sizes' => $bannerSizes,
        ], $basePath); ?>
        <h3>Sistemas de mitigación de incendios Qro.</h3>
        <p>Soluciones de protección contra incendios que deben seleccionarse de acuerdo con el riesgo, el inmueble y las especificaciones del proyecto.</p>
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
        <h3>Sistemas de alarma contra incendios en Qro.</h3>
        <p>Instalación e integración de sistemas de detección y alarma para inmuebles empresariales e industriales.</p>
        <?php idindustrial_banner([
          'pagina' => 'alarmas',
          'imagen' => 'assets/img/detector-humo-deteccion-incendios-nave-industrial.webp',
          'ancho' => 1920,
          'alto' => 500,
          'alt' => 'Que la alarma suene antes de que sea tarde: detector de humo en el techo de una nave industrial',
          'titulo' => 'Detección de incendios',
          'enlace' => 'Conoce nuestros sistemas de detección y alarma contra incendios',
          'sizes' => $bannerSizes,
        ], $basePath); ?>
        <h3>Control de accesos Qro.</h3>
        <p>Sistemas para administrar y supervisar el ingreso a instalaciones, edificios y áreas restringidas.</p>
        <?php idindustrial_banner([
          'pagina' => 'control-accesos',
          'imagen' => 'assets/img/control-acceso-reconocimiento-facial-empresas.webp',
          'ancho' => 1920,
          'alto' => 500,
          'alt' => 'El acceso de tu empresa bajo control: recepción con torniquetes y terminal de reconocimiento facial',
          'titulo' => 'Control de acceso empresarial',
          'enlace' => 'Conoce nuestros sistemas de control de acceso biométrico',
          'sizes' => $bannerSizes,
        ], $basePath); ?>
        <h3>Sistemas CCTV inteligentes en Qro.</h3>
        <p>Infraestructura de videovigilancia para supervisión y seguridad de instalaciones industriales, comerciales y corporativas.</p>
        <?php idindustrial_banner([
          'pagina' => 'cctv',
          'imagen' => 'assets/img/cctv-ia-parques-industriales-queretaro.webp',
          'ancho' => 1920,
          'alto' => 500,
          'alt' => 'Ingeniería CCTV e IA para parques y plantas industriales: cámara con analítica vigila el acceso de una planta',
          'titulo' => 'Ingeniería CCTV e IA',
          'enlace' => 'Conoce nuestros sistemas CCTV para plantas industriales',
          'sizes' => $bannerSizes,
        ], $basePath); ?>
        </div>
      </section>

      <section aria-labelledby="expansion" class="servicio-cotiza">
        <div class="banda__titulo">
        <h2 id="expansion">Ingeniería, construcción e integración para proyectos de expansión empresarial</h2>
        <?php idindustrial_ilustracion('nave-industrial-atardecer-queretaro', 'Andenes de una nave industrial al atardecer', 'titulo', $basePath); ?>
        </div>
        <div class="banda__cuerpo">
        <p>Cuando una empresa trasnacional amplía sus operaciones en México, necesita proveedores capaces de comprender los requerimientos técnicos y coordinar diferentes especialidades.</p>
        <p>ID Industrial integra servicios de ingeniería, obra civil e infraestructura tecnológica para proyectos empresariales (<span lang="en">Design &amp; Build</span>).</p>
        <p>Ventajas de una coordinación multidisciplinaria:</p>
        <ul>
          <li>Evaluación técnica del proyecto desde etapas iniciales.</li>
          <li>Coordinación entre topografía, mecánica de suelos y estructura.</li>
          <li>Planeación de cimentación y obra civil.</li>
          <li>Integración de infraestructura tecnológica.</li>
          <li>Coordinación de instalaciones de seguridad.</li>
          <li>Revisión de necesidades operativas del inmueble.</li>
          <li>Definición de alcances y entregables.</li>
          <li>Atención de proyectos en diferentes ubicaciones de México, sujeta a evaluación de alcance y logística.</li>
        </ul>
        <p>El objetivo es que el cliente tenga claridad sobre los servicios requeridos, las responsabilidades profesionales y los entregables antes de iniciar la ejecución.</p>
        <?php $cta($ctaTexto); ?>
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

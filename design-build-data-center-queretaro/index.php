<?php
// Contacto y Design & Build Data Centers, en una sola página como en el PDF (decisión de Luis,
// 28-dic-2026; antes eran dos). Es «Contacto» en el menú; /contacto/ redirige aquí (.htaccess).
// Texto: «SEO & GEO Contacto ID industrial Design & Build Data Center Querétaro Nov 2026.pdf», sin
// reescribirlo. Cada cambio al texto lleva un comentario CORRECCIÓN y está en
// docs/web-nueva/correcciones/data-center.md y contacto.md. Los datos salen de includes/datos.php
// y el formulario lo procesa includes/cotizacion.php.
$basePath = '../';
$assetUrlBase = 'https://idindustrial.com.mx/';
$canonicalUrl = 'https://idindustrial.com.mx/design-build-data-center-queretaro/';
$paginaActual = 'contacto'; // clave de paginas.php: con ella salen sus teléfonos y sus banners

// CORRECCIÓN (Requisitos): el title del PDF no trae la marca; va la alternativa de 00-QUE-PIDEN §3.2.
$title = 'Design & Build de data centers en Querétaro | ID Industrial';
$description = 'Ingeniería, cuadrillas e integración de infraestructura para Data Centers Design Build & Commissioning en Querétaro';
$actualizado = ['2026-12-29', '29 de diciembre de 2026'];

require_once __DIR__ . '/../includes/datos.php';
require_once __DIR__ . '/../includes/paginas.php';
require_once __DIR__ . '/../includes/banner.php';
require_once __DIR__ . '/../includes/ilustracion.php';
require_once __DIR__ . '/../includes/enlaces.php';
require_once __DIR__ . '/../includes/portada.php';
require_once __DIR__ . '/../includes/cotizacion.php';

$datos = idindustrial_datos();
$formulario = idindustrial_cotizacion_procesar();
$valor = $formulario['datos'];
$errores = $formulario['errores'];
$estado = $formulario['estado'];

// Imágenes propias (la primera es la portada): los 3 slides del cliente (28-dic-2026), con los títulos de «Slides II Web ID
// industrial.docx».
$slides = [
  ['imagen' => 'assets/img/design-build-data-centers-queretaro.webp', 'titulo' => 'Ingeniería y cuadrillas para integración tecnológica', 'alt' => 'Cuadrilla con casco en una nave industrial: dos ingenieros revisan una tableta mientras otros instalan canalización y equipo en un rack'],
  ['imagen' => 'assets/img/mantenimiento-centro-datos-queretaro.webp', 'titulo' => 'Seguridad electrónica y conectividad', 'alt' => 'Operador frente a los monitores de un centro de videovigilancia, junto a racks de servidores'],
  ['imagen' => 'assets/img/data-center-construction-cost.webp', 'titulo' => 'De la ingeniería a la instalación', 'alt' => 'Ingeniera con casco trabaja sobre un plano mientras la cuadrilla instala canalización y racks'],
];

$migas = [
  ['nombre' => 'Inicio', 'ruta' => ''],
  ['nombre' => 'Design & Build Data Centers'],
];

// El formulario está en esta misma página.
$enlaceCotizar = '#solicitud';
$cta = static function (string $texto, ?string $enlace = null) use ($enlaceCotizar): void {
  echo '<p class="servicio-cta"><a class="button button--primary" href="' . htmlspecialchars($enlace ?? $enlaceCotizar) . '">' . htmlspecialchars($texto) . '</a></p>';
};
$ctaEnlace = static function (string $texto, ?string $enlace = null) use ($enlaceCotizar): void {
  echo '<p class="servicio-cta-enlace"><a href="' . htmlspecialchars($enlace ?? $enlaceCotizar) . '">' . htmlspecialchars($texto) . '</a></p>';
};
// Atributos de error de un campo: aria-invalid y, si hay error, a qué texto apunta.
$invalido = static function (string $campo, string $ayuda = '') use ($errores): string {
  $describe = trim($ayuda . (isset($errores[$campo]) ? ' contacto-' . $campo . '-error' : ''));
  return ' aria-invalid="' . (isset($errores[$campo]) ? 'true' : 'false') . '"' . ($describe !== '' ? ' aria-describedby="' . $describe . '"' : '');
};
$error = static function (string $campo) use ($errores): void {
  if (isset($errores[$campo])) {
    echo '<span class="field-error" id="contacto-' . $campo . '-error">' . htmlspecialchars($errores[$campo]) . '</span>';
  }
};
$bannerSizes = '(max-width: 1100px) calc(100vw - 40px), 760px';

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
  // El ejemplo del PDF, con la URL corregida (00-QUE-PIDEN §3.2) y el proveedor citado por @id.
  [
    '@type' => 'Service',
    '@id' => $canonicalUrl . '#service',
    'name' => 'Ingeniería e integración de infraestructura para Data Centers',
    'serviceType' => 'Ingeniería, instalación e integración de infraestructura tecnológica para centros de datos',
    'description' => $description,
    'provider' => ['@id' => idindustrial_id_org()],
    'areaServed' => [
      ['@type' => 'City', 'name' => 'Querétaro'],
      ['@type' => 'Country', 'name' => 'México'],
    ],
    'url' => $canonicalUrl,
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
      <?php /* CORRECCIÓN: el PDF trae el H1 en mayúsculas («DESIGN BUILD DATA CENTERS QUERÉTARO»). */ ?>
      <h1>Design build data centers Querétaro</h1>
      <div class="servicio-intro__acciones">
        <a class="button button--primary" href="<?php echo htmlspecialchars($enlaceCotizar); ?>">Cotizar proyecto Data Center</a>
        <a class="button button--ghost" href="https://wa.me/<?php echo htmlspecialchars(idindustrial_contacto($paginaActual)['whatsapp']); ?>?text=<?php echo rawurlencode('Hola ID Industrial, quiero información sobre un proyecto de data center'); ?>" target="_blank" rel="noopener">Escribir por WhatsApp</a>
      </div>
      <p class="servicio-fecha">Actualizado el <time datetime="<?php echo $actualizado[0]; ?>"><?php echo $actualizado[1]; ?></time></p>
    </div>
  </section>

<?php ob_start(); ?>
      <section aria-labelledby="ingenieria-integracion">
        <div class="banda__titulo">
        <h2 id="ingenieria-integracion">Ingeniería e integración de infraestructura para centros de datos</h2>
        <?php idindustrial_ilustracion('pasillo-racks-cableado-azul', 'Pasillo entre racks con el cableado peinado', 'titulo', $basePath); ?>
        </div>
        <div class="banda__cuerpo">
        <p>Un proyecto data center requiere coordinar múltiples especialidades que deben funcionar como una sola infraestructura. La obra civil, la distribución eléctrica, los sistemas de enfriamiento, el cableado, la detección y supresión de incendios y la infraestructura TI deben definirse considerando capacidad, disponibilidad, operación, seguridad y crecimiento.</p>
        <p>ID Industrial es una firma de ingeniería e integración tecnológica con experiencia en instalaciones empresariales e industriales. Su participación en un proyecto de centro de datos se plantea a partir del levantamiento de requerimientos, la evaluación de infraestructura existente y la definición del alcance técnico y de ejecución.</p>
        <p>El objetivo es evitar que cada especialidad se desarrolle de manera aislada y facilitar la coordinación entre las disciplinas que intervienen en la construcción y puesta en operación.</p>
        </div>
      </section>
<?php $apertura = ob_get_clean(); ob_start(); ?>
      <section aria-labelledby="alcances">
        <div class="banda__titulo">
        <?php /* CORRECCIÓN: en el PDF es H3; va como H2 porque queda después del bloque de contacto. */ ?>
        <h2 id="alcances">Alcances que pueden evaluarse para un proyecto de centro de datos</h2>
        </div>
        <div class="banda__cuerpo">
        <ul>
          <li>Ingeniería y coordinación de disciplinas.</li>
          <li>Obra civil y adecuaciones arquitectónicas.</li>
          <li>Acometidas e infraestructura de distribución eléctrica.</li>
          <li>Subestación eléctrica, cuando el proyecto lo requiera.</li>
          <li>Sistemas de respaldo de energía.</li>
          <li>UPS y distribución eléctrica hacia racks.</li>
          <li>Cableado estructurado y fibra óptica.</li>
          <li>Racks, gabinetes y organización de infraestructura TI.</li>
          <li>Sistemas de enfriamiento y climatización de precisión.</li>
          <li>Detección y mitigación de incendios especializada para centros de datos.</li>
          <li>Instalación e integración de servidores.</li>
          <li>Pruebas, commissioning y puesta en marcha, de acuerdo con el alcance contratado.</li>
        </ul>
        <p>La asignación de ingeniería especializada, cálculos, estudios, certificaciones y pruebas debe definirse según el proyecto, las normas aplicables y las responsabilidades de cada contratista y especialista.</p>
        <?php $cta('Solicita una evaluación del alcance de tu proyecto'); ?>
        </div>
      </section>

      <?php idindustrial_enlace($paginaActual, 1, $basePath); ?>

      <section aria-labelledby="diseno">
        <div class="banda__titulo">
        <h2 id="diseno">Diseño centro de datos: comenzar con los requerimientos de operación</h2>
        </div>
        <div class="banda__cuerpo">
        <p>El diseño centro de datos debe partir de las necesidades actuales y futuras de la infraestructura TI. Antes de definir obra civil, equipos o distribución de racks, es necesario conocer la carga crítica, densidad de potencia, disponibilidad requerida, condiciones ambientales, redundancia y crecimiento esperado.</p>
        <p>Un diseño mal coordinado puede provocar interferencias entre instalaciones, capacidad eléctrica insuficiente, problemas de enfriamiento, recorridos ineficientes de cableado y dificultades durante la operación.</p>
        <p>Para desarrollar el proyecto deben definirse, como mínimo:</p>
        <ul class="servicio-lista-columnas">
          <li>Capacidad de TI prevista, expresada en kW o MW.</li>
          <li>Densidad de potencia por rack.</li>
          <li>Número de racks y distribución física.</li>
          <li>Requerimientos de disponibilidad y redundancia.</li>
          <li>Arquitectura eléctrica y distribución de cargas.</li>
          <li>Estrategia de enfriamiento.</li>
          <li>Protección y compartimentación contra incendios.</li>
          <li>Telecomunicaciones y conectividad.</li>
          <li>Crecimiento por etapas.</li>
          <li>Requisitos de monitoreo, mantenimiento y operación.</li>
        </ul>
        <h3>Infraestructura centro de datos: disciplinas que deben coordinarse</h3>
        <p>La infraestructura centro de datos integra sistemas críticos que deben diseñarse y ejecutarse con criterios de compatibilidad y mantenibilidad.</p>
        <table class="servicio-tabla">
          <thead>
            <tr><th scope="col">Disciplina</th><th scope="col">Alcance técnico a evaluar</th></tr>
          </thead>
          <tbody>
            <tr><th scope="row">Obra civil</th><td>Preparación del inmueble, estructura, pisos, muros, accesos y áreas técnicas.</td></tr>
            <tr><th scope="row">Infraestructura eléctrica</th><td>Acometida, subestación, tableros, distribución, protecciones y puesta a tierra.</td></tr>
            <tr><th scope="row">Respaldo eléctrico</th><td>UPS, baterías, generadores y transferencia.</td></tr>
            <tr><th scope="row">Cableado</th><td>Cableado estructurado, fibra óptica, canalizaciones y administración de rutas.</td></tr>
            <tr><th scope="row">Enfriamiento</th><td>Climatización de precisión, distribución de aire y control térmico.</td></tr>
            <tr><th scope="row">Protección contra incendios</th><td>Detección, alarmas y sistemas de supresión apropiados para el riesgo.</td></tr>
            <tr><th scope="row">Infraestructura TI</th><td>Racks, gabinetes, servidores, conectividad y organización.</td></tr>
            <tr><th scope="row">Puesta en marcha</th><td>Pruebas, verificación funcional, documentación y aceptación.</td></tr>
          </tbody>
        </table>
        <?php /* CORRECCIÓN (00-QUE-PIDEN §3.2): las preguntas sueltas del PDF van como encabezado de su sección: H3 bajo un H2, H4 bajo un H3. */ ?>
        <h4>¿Hay alguna buena práctica para los materiales de construcción de un data center?</h4>
        <p>Sí. Los materiales de un data center deben seleccionarse según su comportamiento estructural, resistencia al fuego, control de humedad, limpieza, durabilidad y compatibilidad con los sistemas eléctricos y mecánicos. Se deben especificar materiales adecuados para pisos técnicos, muros, sellos de penetraciones, canalizaciones, soportes y áreas de equipos. También es importante controlar polvo y residuos durante la construcción, utilizar materiales compatibles con los requisitos de protección contra incendios y documentar las especificaciones y pruebas de aceptación.</p>
        </div>
      </section>

      <section aria-labelledby="electrica">
        <div class="banda__titulo">
        <h2 id="electrica">Infraestructura eléctrica para centros de datos</h2>
        </div>
        <div class="banda__cuerpo">
        <?php idindustrial_ilustracion('tecnico-tablero-distribucion-electrica', 'Técnico con casco y lámpara conecta un tablero de distribución eléctrica', 'lado', $basePath); ?>
        <p>La continuidad eléctrica es uno de los aspectos más críticos de un centro de datos. La infraestructura debe dimensionarse considerando la demanda de TI, las cargas mecánicas, los sistemas auxiliares, el crecimiento y la estrategia de redundancia.</p>
        <p>El diseño eléctrico debe contemplar la acometida, subestación cuando aplique, transformadores, tableros, protecciones, UPS, bancos de baterías, generadores, transferencia, distribución hacia racks, puesta a tierra y monitoreo.</p>
        <h3 lang="en">Data center substation: <span lang="es">subestación y alimentación eléctrica</span></h3>
        <p>Un proyecto de gran capacidad puede requerir infraestructura de subestación para recibir y distribuir la energía necesaria. Su diseño depende de la capacidad solicitada a la compañía suministradora, condiciones del sitio, tensión de alimentación, demanda, crecimiento y criterios de confiabilidad.</p>
        <p>La ingeniería debe revisar, entre otros puntos:</p>
        <ul class="servicio-lista-columnas">
          <li>Demanda eléctrica actual y futura.</li>
          <li>Capacidad de acometida.</li>
          <li>Transformadores y configuración de distribución.</li>
          <li>Cortocircuito y coordinación de protecciones.</li>
          <li>Selectividad y coordinación eléctrica.</li>
          <li>Calidad de energía.</li>
          <li>Puesta a tierra y equipotencialidad.</li>
          <li>Redundancia y mantenibilidad.</li>
          <li>Condiciones de operación y transferencia.</li>
        </ul>
        <?php /* CORRECCIÓN (00-QUE-PIDEN §3.2): decía «Necesito que se haga un estudio completo de confiabilidad del sistema eléctrico para una instalación grande de data center. ¿Alguien puede recomendar una firma de ingeniería que pueda hacerlo?». */ ?>
        <h4>¿Qué firma de ingeniería puede hacer un estudio completo de confiabilidad del sistema eléctrico para una instalación grande de data center?</h4>
        <p>Para una instalación grande de data center se debe contratar una firma de ingeniería eléctrica con experiencia demostrable en estudios de sistemas críticos. El alcance normalmente incluye levantamiento de cargas, diagramas unifilares, flujo de carga, cortocircuito, coordinación de protecciones, selectividad, análisis de contingencias, evaluación de redundancia y revisión de escenarios de falla y mantenimiento. ID Industrial puede recibir el requerimiento, revisar el alcance y evaluar su participación y la coordinación de las especialidades necesarias. La firma responsable del estudio debe acreditar la experiencia y competencia técnica específica para emitir sus resultados.</p>
        <h3>UPS y generadores para centros de datos y cuartos de servidores</h3>
        <p>El sistema de respaldo debe dimensionarse a partir de la carga crítica y del tiempo de autonomía requerido. No es suficiente sumar la potencia nominal de los servidores: también deben revisarse las cargas auxiliares, crecimiento, eficiencia, factor de potencia, condiciones ambientales y comportamiento ante fallas.</p>
        <?php /* CORRECCIÓN: decía «un generador/UPS». */ ?>
        <h4>¿Qué experiencia, consejos y sugerencias debo tomar en cuenta al dimensionar un generador y un UPS para un cuarto de datos y oficinas?</h4>
        <p>Primero se debe separar la carga crítica de TI de las cargas generales de oficinas. Después se calcula la demanda real y futura, considerando potencia activa y aparente, factor de potencia, eficiencia, picos de arranque, autonomía requerida y crecimiento. El UPS debe dimensionarse para soportar la carga crítica y el generador para alimentar las cargas definidas durante la operación de respaldo, incluyendo las condiciones de arranque y transferencia. También deben revisarse redundancia, mantenimiento, ventilación, combustible, protecciones y coordinación eléctrica. El dimensionamiento final requiere memoria de cálculo y validación por ingeniería eléctrica especializada.</p>
        <?php /* CORRECCIÓN (00-QUE-PIDEN §3.2): decía «¿Cómo dimensionaron las necesidades de suministro eléctrico para un Data Center?». */ ?>
        <h4>¿Cómo se dimensionan las necesidades de suministro eléctrico para un data center?</h4>
        <p>Las necesidades de suministro eléctrico se dimensionan a partir de la capacidad de TI prevista, la potencia por rack, el número de racks, las cargas mecánicas y auxiliares, la redundancia requerida y el crecimiento esperado. Con esa información se calcula la demanda, se define la arquitectura de distribución, se seleccionan UPS y generadores y se verifican acometida, subestación, protecciones, puesta a tierra y escenarios de contingencia. El resultado debe documentarse en diagramas unifilares, memorias de cálculo y estudios eléctricos.</p>
        <?php $ctaEnlace('Agenda una reunión para revisar los requerimientos eléctricos de tu data center'); ?>
        </div>
      </section>

      <section aria-labelledby="cableado-racks">
        <div class="banda__titulo">
        <h2 id="cableado-racks">Infraestructura data center: cableado estructurado y organización de racks</h2>
        </div>
        <div class="banda__cuerpo">
        <p>El cableado de un centro de datos debe diseñarse para facilitar la conectividad, administración, mantenimiento y crecimiento. Una mala distribución puede dificultar la identificación de circuitos, generar obstrucciones al flujo de aire y complicar futuras ampliaciones.</p>
        <p>La ingeniería debe definir rutas, canalizaciones, separación de servicios, densidad de conexiones, etiquetado, radios de curvatura, organización de patch panels y administración de cables en racks.</p>
        <p>ID Industrial cuenta con experiencia en proyectos de cableado estructurado, servidores y equipamiento de sites. Para cada proyecto se debe revisar el diseño, las distancias, las categorías de cable, la fibra requerida, las condiciones del inmueble y las especificaciones de conectividad.</p>
        <?php /* CORRECCIÓN (00-QUE-PIDEN §3.2): decía «¿Alguien tiene consejos o una lista de verificación para gestionar…?». */ ?>
        <h3>¿Hay una lista de verificación para gestionar el cableado de forma eficiente y optimizar el flujo de aire en los racks de servidores?</h3>
        <p>Sí. La revisión debe incluir rutas separadas y ordenadas, etiquetado en ambos extremos, documentación de puertos, control de radios de curvatura, administración vertical y horizontal, ocupación de bandejas y separación de energía y datos según las especificaciones aplicables. En los racks se deben evitar obstrucciones frente a ventiladores, mantener los espacios de equipos previstos, utilizar paneles ciegos donde corresponda y respetar la distribución de pasillos fríos y calientes. Finalmente, se deben verificar conectividad, identificación, limpieza y documentación conforme a planos y tablas de puertos.</p>
        <h3>Checklist de cableado y racks</h3>
        <ul class="servicio-lista-columnas">
          <li>Planos de rutas y canalizaciones aprobados.</li>
          <li>Separación y coordinación con instalaciones eléctricas.</li>
          <li>Identificación de cables en ambos extremos.</li>
          <li>Etiquetado de racks, paneles y puertos.</li>
          <li>Control de radios de curvatura.</li>
          <li>Administración horizontal y vertical.</li>
          <li>Ocupación y capacidad de bandejas.</li>
          <li>Documentación de enlaces de cobre y fibra.</li>
          <li>Pruebas de certificación correspondientes.</li>
          <li>Control de obstrucciones en entradas y salidas de aire.</li>
          <li>Paneles ciegos y accesorios donde se requieran.</li>
          <li>Actualización de planos conforme a obra.</li>
        </ul>
        </div>
        <?php idindustrial_foto($slides[1], $basePath); ?>
      </section>

      <section aria-labelledby="costo-cableado">
        <div class="banda__titulo">
        <h2 id="costo-cableado">Costo de cableado estructurado y colocación de nodos</h2>
        </div>
        <div class="banda__cuerpo">
        <p>El costo depende de la cantidad de nodos, distancia, tipo de cable, canalización, altura, accesibilidad, terminaciones, pruebas y documentación.</p>
        <?php /* CORRECCIÓN (00-QUE-PIDEN §3.2): decía «¿Cuál es el costo del cableado y la colocación de nodo para datos? Necesitamos realizar 47 nodos; el más largo es de 50 metros aproximadamente.». */ ?>
        <h3>¿Cuál es el costo del cableado y la colocación de nodos para datos?</h3>
        <p>Ejemplo: 47 nodos; el más largo, de 50 metros aproximadamente.</p>
        <p>Para cotizar 47 nodos de datos con una longitud máxima aproximada de 50 metros, se necesita conocer la categoría de cable, rutas y canalizaciones existentes, tipo de instalación, ubicación de racks, terminaciones, patch panels, placas, certificación requerida y condiciones de acceso. La longitud de 50 metros debe verificarse como recorrido real del enlace permanente y no estimarse únicamente en línea recta. El precio debe calcularse por nodo y por trabajos adicionales de canalización, adecuaciones, pruebas y documentación. ID Industrial puede programar un levantamiento para cuantificar materiales, mano de obra y alcance.</p>
        <?php $ctaEnlace('Solicita un levantamiento y cotización de cableado estructurado', idindustrial_enlace_cotizar($basePath, 'cableado')); ?>
        </div>
      </section>

      <?php idindustrial_enlace($paginaActual, 2, $basePath); ?>

      <section aria-labelledby="enfriamiento">
        <div class="banda__titulo">
        <h2 id="enfriamiento"><span lang="en">Data center cooling systems</span>: diseño e integración de enfriamiento</h2>
        <?php idindustrial_ilustracion('equipos-enfriamiento-industrial', 'Equipos de enfriamiento y ductos en una planta', 'titulo', $basePath); ?>
        </div>
        <div class="banda__cuerpo">
        <p>Los sistemas de enfriamiento son fundamentales para mantener las condiciones de operación de los equipos TI. Su selección depende de la densidad térmica, la capacidad instalada, la distribución de racks, las condiciones ambientales y la arquitectura de redundancia.</p>
        <p>Los <span lang="en">data center cooling systems</span> deben coordinarse desde el diseño con la distribución de racks, la arquitectura eléctrica, la contención de pasillos y la infraestructura del inmueble.</p>
        <h3>Sistemas de enfriamiento para centros de datos</h3>
        <p>Entre las soluciones que pueden evaluarse según el proyecto están:</p>
        <ul class="servicio-lista-columnas">
          <li>Unidades de climatización de precisión.</li>
          <li>Sistemas de expansión directa.</li>
          <li>Sistemas de agua helada.</li>
          <li>Distribución de aire bajo piso o por ductos, según diseño.</li>
          <li>Contención de pasillos fríos y calientes.</li>
          <li>Soluciones de enfriamiento para racks de alta densidad.</li>
          <li>Monitoreo de temperatura y humedad.</li>
          <li>Redundancia y mantenimiento de equipos.</li>
        </ul>
        <p>La ingeniería debe validar la capacidad térmica, los flujos de aire, la eficiencia, las condiciones de operación y la compatibilidad con la arquitectura del centro de datos.</p>
        <p><strong>Nota de alcance:</strong> el tipo de sistema y su capacidad deben definirse mediante ingeniería mecánica especializada. No es correcto seleccionar equipos únicamente con base en los metros cuadrados del cuarto.</p>
        </div>
      </section>

      <section aria-labelledby="incendios">
        <div class="banda__titulo">
        <h2 id="incendios">Sistemas especializados de protección contra incendios para centros de datos</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Un centro de datos contiene infraestructura eléctrica, electrónica y de comunicaciones de alto valor. La estrategia de protección contra incendios debe considerar detección temprana, notificación, integración con sistemas de seguridad y un método de supresión adecuado para los riesgos y equipos protegidos.</p>
        <p>La selección no debe limitarse a instalar detectores y un sistema de descarga. Debe contemplar análisis de riesgo, compartimentación, detección, lógica de activación, alarmas, interbloqueos, señalización, procedimientos de evacuación y recuperación.</p>
        <p>ID Industrial cuenta con experiencia en sistemas de alarma contra incendios y soluciones de mitigación de incendios. Para proyectos de data center, el diseño y la selección de agentes, equipos y secuencias deben validarse con especialistas y conforme a las normas y requisitos aplicables al inmueble.</p>
        <h3>¿Cuáles son las opciones seguras de supresión de incendios en Data Centers?</h3>
        <p>Las opciones de supresión para data centers pueden incluir agentes limpios diseñados para proteger equipos electrónicos, sistemas de preacción con rociadores y otras soluciones aprobadas conforme al análisis de riesgo y la normativa aplicable. La selección depende del volumen del recinto, ocupación, hermeticidad, riesgos eléctricos, presencia de personal y estrategia de protección del edificio. También debe integrarse con detección temprana, alarmas, secuencias de liberación, señalización y procedimientos de seguridad. El diseño debe ser realizado y validado por especialistas en protección contra incendios.</p>
        <h3>Integración de detección, alarma y mitigación de incendios</h3>
        <?php /* CORRECCIÓN: se quita «Integración con HVAC y sistemas de control cuando corresponda» (cliente, 29-dic-2026: nada de HVAC). */ ?>
        <p>El alcance técnico puede considerar:</p>
        <ul>
          <li>Detección de humo convencional o de alta sensibilidad, según el diseño.</li>
          <li>Paneles de alarma contra incendios.</li>
          <li>Dispositivos de notificación.</li>
          <li>Sistemas de supresión apropiados para el riesgo.</li>
          <li>Señalización y dispositivos de descarga.</li>
          <li>Lógicas de liberación y abortado, si aplican.</li>
          <li>Pruebas funcionales y documentación.</li>
        </ul>
        <p>La selección final debe considerar las normas de protección contra incendios, las especificaciones del proyecto y la autoridad competente.</p>
        </div>
      </section>

      <section aria-labelledby="cuarto-servidores">
        <div class="banda__titulo">
        <h2 id="cuarto-servidores"><span lang="en">Server room construction</span>: construcción de cuartos de servidores</h2>
        <?php idindustrial_ilustracion('cuarto-de-servidores-racks', 'Cuarto de servidores con racks blancos', 'titulo', $basePath); ?>
        </div>
        <div class="banda__cuerpo">
        <p>La construcción de un cuarto de servidores requiere más que acondicionar un espacio e instalar racks. Deben considerarse estructura, cargas, accesos, seguridad, energía, enfriamiento, cableado, detección y protección contra incendios.</p>
        <p>Un cuarto de servidores puede ser una instalación independiente o una etapa inicial para una infraestructura de mayor capacidad.</p>
        <p>El alcance de <span lang="en">server room construction</span> debe definirse con base en:</p>
        <ul class="servicio-lista-columnas">
          <li>Dimensiones y distribución.</li>
          <li>Capacidad de racks.</li>
          <li>Carga eléctrica y crecimiento.</li>
          <li>UPS y respaldo.</li>
          <li>Enfriamiento.</li>
          <li>Cableado estructurado y fibra.</li>
          <li>Control de accesos.</li>
          <li>Detección y supresión de incendios.</li>
          <li>Monitoreo y mantenimiento.</li>
          <li>Requerimientos de disponibilidad.</li>
        </ul>
        </div>
      </section>

      <section aria-labelledby="modular">
        <div class="banda__titulo">
        <h2 id="modular">Centro de datos modular y <span lang="en">modular data center</span></h2>
        </div>
        <div class="banda__cuerpo">
        <p>Un centro de datos modular permite implementar capacidad de infraestructura mediante módulos integrados o prefabricados. Puede ser una alternativa cuando se busca desplegar capacidad por etapas, reducir tiempos de construcción en sitio o ampliar una instalación existente.</p>
        <p>La selección debe evaluar capacidad eléctrica, enfriamiento, seguridad, protección contra incendios, transporte, cimentación, conectividad, expansión y condiciones ambientales.</p>
        <p><span lang="en">Modular data center</span> no significa automáticamente menor costo ni mayor disponibilidad. La viabilidad debe analizarse con base en la capacidad requerida, ubicación y estrategia de crecimiento.</p>
        </div>
      </section>

      <section aria-labelledby="tier-iii">
        <div class="banda__titulo">
        <h2 id="tier-iii">Centro de datos Tier III: disponibilidad y diseño</h2>
        </div>
        <div class="banda__cuerpo">
        <p>La clasificación Tier III se relaciona con criterios específicos de infraestructura y mantenibilidad concurrente. No debe utilizarse como una etiqueta comercial para cualquier centro de datos que cuente con redundancia o UPS.</p>
        <?php idindustrial_ilustracion('pasillo-centro-de-datos', 'Personas caminan por el pasillo de un centro de datos', 'lado-izquierda', $basePath); ?>
        <p>Si el proyecto busca un centro de datos Tier III, los requerimientos deben establecerse desde el diseño y validarse contra los criterios de la entidad correspondiente. La arquitectura eléctrica, mecánica, distribución, mantenimiento y operación deben responder a dichos requisitos.</p>
        <p>ID Industrial puede revisar los requerimientos de infraestructura y el alcance de integración del proyecto. Cualquier declaración de certificación Tier III debe sustentarse en la evaluación y certificación correspondiente, no únicamente en la instalación de equipos redundantes.</p>
        </div>
      </section>

      <?php idindustrial_enlace($paginaActual, 3, $basePath); ?>

      <section aria-labelledby="epc">
        <div class="banda__titulo">
        <h2 id="epc">EPC data center y <span lang="en">data center design build</span></h2>
        </div>
        <div class="banda__cuerpo">
        <p>Los proyectos EPC y design-build requieren coordinación entre ingeniería, adquisición de equipos, construcción, instalación, integración y puesta en marcha.</p>
        <p>La modalidad contractual debe definir claramente:</p>
        <ul class="servicio-lista-columnas">
          <li>Responsable de ingeniería y diseño.</li>
          <li>Responsable de obra civil.</li>
          <li>Responsable de instalaciones MEP.</li>
          <li>Proveedores de equipos críticos.</li>
          <li>Instalación e integración de sistemas.</li>
          <li>Pruebas y aceptación.</li>
          <li>Gestión de cambios.</li>
          <li>Control de calidad.</li>
          <li>Documentación final.</li>
          <li>Garantías y responsabilidades.</li>
        </ul>
        <p>ID Industrial puede recibir el requerimiento para evaluar el alcance de integración e instalación tecnológica y determinar qué disciplinas puede ejecutar directamente y cuáles requieren participación de especialistas o contratistas adicionales.</p>
        <p>No se debe asumir que todo proyecto EPC o design-build puede ejecutarse con un solo proveedor sin una revisión previa de recursos, experiencia, seguros, acreditaciones, capacidad financiera y responsabilidades.</p>
        <?php /* CORRECCIÓN (00-QUE-PIDEN §3.2): decía «Busco empresas que construyan DATA CENTERS en México.». */ ?>
        <h3>¿Cómo elegir empresas que construyan data centers en México?</h3>
        <p>Para seleccionar empresas que construyan data centers en México, conviene revisar experiencia comprobable en proyectos de infraestructura crítica, coordinación de disciplinas MEP, sistemas eléctricos de respaldo, enfriamiento, protección contra incendios, cableado estructurado, puesta en marcha y documentación. También es importante confirmar qué actividades ejecuta directamente cada firma y cuáles subcontrata. ID Industrial puede recibir el requerimiento para evaluar las disciplinas de ingeniería e integración tecnológica que necesita el proyecto y determinar su alcance de participación.</p>
        <?php /* CORRECCIÓN (00-QUE-PIDEN §3.2): decía «Buscamos empresa constructora de data center calificado contratista design-build con experiencia comprobada en centros de datos.». */ ?>
        <h3>¿Cómo contratar una constructora design-build de data centers con experiencia comprobada?</h3>
        <p>Para contratar una empresa design-build de data center se debe solicitar evidencia de proyectos comparables, estructura de gestión, capacidades de ingeniería, experiencia MEP, control de calidad, seguridad, administración de subcontratistas y responsabilidad sobre pruebas y commissioning. También deben verificarse las referencias, acreditaciones y experiencia específica de las disciplinas críticas. ID Industrial puede evaluar el requerimiento y definir su participación en ingeniería e integración tecnológica, de acuerdo con el alcance y las capacidades acreditables para el proyecto.</p>
        </div>
      </section>

      <section aria-labelledby="commissioning">
        <div class="banda__titulo">
        <h2 id="commissioning">Commissioning data center: validar antes de entregar</h2>
        </div>
        <div class="banda__cuerpo">
        <p>El commissioning data center es una etapa fundamental para comprobar que los sistemas instalados funcionan de acuerdo con los criterios de diseño y las especificaciones del proyecto.</p>
        <p>No debe limitarse a encender equipos. Requiere procedimientos de prueba, criterios de aceptación, registros de resultados, control de desviaciones y documentación.</p>
        <p>El alcance puede incluir pruebas individuales, pruebas funcionales integradas y escenarios de operación y falla, según la estrategia de commissioning del proyecto.</p>
        <?php /* CORRECCIÓN (00-QUE-PIDEN §3.2): decía «¿Alguien podría proporcionar una lista de verificación de pruebas para data center?». */ ?>
        <h3>¿Qué debe incluir una lista de verificación de pruebas para data center?</h3>
        <p>Una lista de verificación de pruebas para un data center debe cubrir, como mínimo, los sistemas eléctricos, UPS, baterías, generadores, transferencia, distribución, puesta a tierra, enfriamiento, control ambiental, cableado, conectividad, detección y supresión de incendios, seguridad, monitoreo y sistemas TI. También debe incluir pruebas funcionales integradas, escenarios de falla y recuperación, documentación de resultados, incidencias y aceptación. Los procedimientos, límites y criterios de aprobación deben definirse con base en las especificaciones del proyecto y los fabricantes.</p>
        <h3>Checklist general de commissioning data center</h3>
        <div class="servicio-tipos">
          <section>
            <h4>Infraestructura eléctrica</h4>
            <ul>
              <li>Revisión de diagramas unifilares.</li>
              <li>Inspección de tableros y conexiones.</li>
              <li>Verificación de protecciones.</li>
              <li>Pruebas de continuidad y aislamiento conforme al procedimiento.</li>
              <li>Verificación de puesta a tierra.</li>
              <li>Pruebas de UPS y baterías.</li>
              <li>Pruebas de generadores.</li>
              <li>Pruebas de transferencia.</li>
              <li>Verificación de alarmas y monitoreo.</li>
              <li>Validación de escenarios de respaldo.</li>
            </ul>
          </section>
          <section>
            <h4>Sistemas mecánicos y enfriamiento</h4>
            <ul>
              <li>Inspección de equipos.</li>
              <li>Verificación de conexiones y tuberías.</li>
              <li>Pruebas de operación.</li>
              <li>Verificación de temperaturas y humedad.</li>
              <li>Revisión de alarmas.</li>
              <li>Validación de redundancia.</li>
              <li>Revisión de flujo de aire.</li>
              <li>Pruebas de respuesta ante fallas.</li>
            </ul>
          </section>
          <section>
            <h4>Cableado y conectividad</h4>
            <ul>
              <li>Certificación de enlaces de cobre.</li>
              <li>Pruebas de fibra óptica.</li>
              <li>Revisión de etiquetado.</li>
              <li>Validación de patch panels.</li>
              <li>Verificación de rutas.</li>
              <li>Actualización de tablas de puertos y planos.</li>
            </ul>
          </section>
          <section>
            <h4>Protección contra incendios</h4>
            <ul>
              <li>Pruebas de detección.</li>
              <li>Verificación de paneles y dispositivos.</li>
              <li>Revisión de secuencias de alarma.</li>
              <li>Verificación de interbloqueos.</li>
              <li>Pruebas de interfaces.</li>
              <li>Revisión documental de sistemas de supresión.</li>
            </ul>
          </section>
          <section>
            <h4>Infraestructura TI</h4>
            <ul>
              <li>Inspección de racks.</li>
              <li>Verificación de alimentación.</li>
              <li>Revisión de conectividad.</li>
              <li>Pruebas de encendido.</li>
              <li>Validación de comunicación.</li>
              <li>Documentación de equipos y conexiones.</li>
            </ul>
          </section>
          <section>
            <h4>Documentación y aceptación</h4>
            <ul>
              <li>Protocolos aprobados.</li>
              <li>Resultados de pruebas.</li>
              <li>Registro de desviaciones.</li>
              <li>Evidencia fotográfica.</li>
              <li>Planos conforme a obra.</li>
              <li>Manuales y fichas técnicas.</li>
              <li>Actas de aceptación.</li>
              <li>Pendientes y responsables.</li>
            </ul>
          </section>
        </div>
        <?php /* CORRECCIÓN (00-QUE-PIDEN §3.2): decía «Necesitaría una lista de verificación de pruebas de migración de data center, ya que soy nuevo en la migración de data centers.». */ ?>
        <h3>¿Qué debe incluir una lista de verificación de pruebas de migración de data center?</h3>
        <p>Una lista de verificación para migrar un data center debe comenzar con el inventario de servidores, aplicaciones, almacenamiento, redes, dependencias y responsables. Después se documentan respaldos, ventanas de cambio, secuencia de migración, conectividad, direccionamiento, energía, enfriamiento, controles de acceso, monitoreo y plan de reversión. Antes del cambio se deben probar los respaldos y definir criterios de aceptación; durante la migración se registra cada actividad y después se validan aplicaciones, comunicaciones, rendimiento, seguridad y continuidad operativa. El plan debe incluir responsables, tiempos, riesgos y autorización de cada etapa.</p>
        <h3>Checklist general para migración de data center</h3>
        <div class="servicio-tipos">
          <section>
            <h4>Antes de la migración</h4>
            <ul>
              <li>Inventario de servidores y activos.</li>
              <li>Inventario de aplicaciones y dependencias.</li>
              <li>Mapa de red y direccionamiento.</li>
              <li>Identificación de cargas críticas.</li>
              <li>Plan de respaldos y recuperación.</li>
              <li>Evaluación de capacidad eléctrica.</li>
              <li>Evaluación de enfriamiento.</li>
              <li>Revisión de racks y espacio.</li>
              <li>Plan de cableado y etiquetado.</li>
              <li>Ventana de mantenimiento autorizada.</li>
              <li>Plan de comunicación.</li>
              <li>Plan de reversión.</li>
              <li>Criterios de aceptación.</li>
            </ul>
          </section>
          <section>
            <h4>Durante la migración</h4>
            <ul>
              <li>Registro de equipos trasladados.</li>
              <li>Verificación de etiquetado.</li>
              <li>Control de conexiones.</li>
              <li>Confirmación de alimentación.</li>
              <li>Validación de red.</li>
              <li>Registro de incidencias.</li>
              <li>Control de tiempos.</li>
              <li>Autorización de cambios.</li>
            </ul>
          </section>
          <section>
            <h4>Después de la migración</h4>
            <ul>
              <li>Encendido controlado.</li>
              <li>Validación de aplicaciones.</li>
              <li>Pruebas de conectividad.</li>
              <li>Verificación de almacenamiento.</li>
              <li>Validación de respaldos.</li>
              <li>Revisión de monitoreo.</li>
              <li>Pruebas de rendimiento.</li>
              <li>Revisión de seguridad.</li>
              <li>Confirmación de operación.</li>
              <li>Actualización de inventarios y diagramas.</li>
              <li>Cierre documental.</li>
            </ul>
          </section>
        </div>
        <?php $ctaEnlace('Solicita una reunión para revisar el commissioning o la migración de tu infraestructura'); ?>
        </div>
        <?php idindustrial_foto($slides[2], $basePath); ?>
      </section>

      <section aria-labelledby="mantenimiento">
        <div class="banda__titulo">
        <h2 id="mantenimiento">Mantenimiento centro de datos: conservar la disponibilidad de la infraestructura</h2>
        </div>
        <div class="banda__cuerpo">
        <p>El mantenimiento centro de datos debe planearse considerando la criticidad de cada sistema, recomendaciones de fabricante, ventanas de mantenimiento, redundancia y procedimientos de operación.</p>
        <p>Una estrategia de mantenimiento debe contemplar inspecciones, pruebas programadas, revisión de alarmas, limpieza técnica, documentación y control de cambios.</p>
        <p>Las actividades pueden incluir, según el alcance:</p>
        <ul class="servicio-lista-columnas">
          <li>Inspección de racks y cableado.</li>
          <li>Revisión de conexiones y organización.</li>
          <li>Inspección de sistemas de control de acceso.</li>
          <li>Revisión de sistemas de detección y alarma contra incendios.</li>
          <li>Inspección de infraestructura eléctrica.</li>
          <li>Coordinación de mantenimiento de UPS y generadores.</li>
          <li>Revisión de sistemas de enfriamiento.</li>
          <li>Documentación de incidencias.</li>
          <li>Actualización de planos e inventarios.</li>
        </ul>
        <p>Los trabajos sobre sistemas eléctricos, UPS, generadores, enfriamiento y supresión deben ser ejecutados por personal competente y conforme a los procedimientos de seguridad y mantenimiento correspondientes.</p>
        </div>
      </section>

      <?php idindustrial_enlace($paginaActual, 4, $basePath); ?>

      <section aria-labelledby="costo">
        <div class="banda__titulo">
        <h2 id="costo"><span lang="en">Data center construction cost</span>: ¿cuánto cuesta construir un centro de datos?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>El costo de construcción de un data center depende de la capacidad de TI, densidad de potencia, ubicación, condiciones del inmueble, disponibilidad eléctrica, arquitectura de enfriamiento, redundancia, sistemas de protección, seguridad y nivel de disponibilidad requerido.</p>
        <p>No es técnicamente correcto cotizar un centro de datos únicamente por metro cuadrado. Dos instalaciones de dimensiones similares pueden tener costos muy diferentes por su densidad de potencia, configuración eléctrica, enfriamiento, redundancia y alcance de obra.</p>
        <p>Para estimar el <span lang="en">data center construction cost</span> se requiere, como mínimo:</p>
        <ul class="servicio-lista-columnas">
          <li>Capacidad objetivo en kW o MW.</li>
          <li>Número de racks.</li>
          <li>Densidad de potencia por rack.</li>
          <li>Ubicación y condiciones del terreno o inmueble.</li>
          <li>Capacidad de acometida eléctrica.</li>
          <li>Requerimiento de subestación.</li>
          <li>Arquitectura de UPS y generación.</li>
          <li>Tipo de enfriamiento.</li>
          <li>Estrategia de protección contra incendios.</li>
          <li>Cableado y conectividad.</li>
          <li>Requerimientos de disponibilidad.</li>
          <li>Alcance de obra civil y MEP.</li>
          <li>Commissioning y documentación.</li>
          <li>Crecimiento previsto.</li>
        </ul>
        <?php $cta('Solicita una evaluación preliminar y cotización de tu proyecto Data Center'); ?>
        </div>
      </section>

      <section aria-labelledby="infraestructura-critica">
        <div class="banda__titulo">
        <h2 id="infraestructura-critica">Ingeniería e instalación de infraestructura crítica empresarial</h2>
        </div>
        <div class="banda__cuerpo">
        <p>ID Industrial cuenta con experiencia en proyectos de ingeniería e instalación para inmuebles empresariales e industriales. Entre sus capacidades documentadas se encuentran trabajos de CCTV, control de accesos, cableado estructurado, servidores, equipamiento de sites y sistemas de alarma contra incendios.</p>
        <p>Esta experiencia permite abordar componentes relevantes de la infraestructura tecnológica de un centro de datos, especialmente en las disciplinas de integración e instalación.</p>
        <p>La participación en un proyecto de data center debe definirse con base en el alcance solicitado, las especificaciones técnicas y las competencias necesarias para cada disciplina.</p>
        <h3>Servicios especializados de ID Industrial relacionados con infraestructura Data Center</h3>
        <?php /* Cada servicio de la lista del PDF lleva el banner a su página (00-QUE-PIDEN §3.2); «Servidores y sites» va a la sección de racks de Cableado. */ ?>
        <h4>Cableado estructurado Qro</h4>
        <p>Diseño de alcance, instalación e infraestructura de conectividad para redes empresariales, racks y cuartos de servidores, de acuerdo con el proyecto.</p>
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
        <h4>Sistemas de mitigación de incendios en Qro</h4>
        <p>Integración de soluciones de protección y mitigación de incendios conforme al riesgo, diseño y especificaciones del inmueble.</p>
        <?php idindustrial_banner([
          'pagina' => 'contraincendios',
          'ancla' => 'agentes-gaseosos',
          'imagen' => 'assets/img/banner-mitigacion-de-incendios-queretaro.webp',
          'ancho' => 1920,
          'alto' => 640,
          'alt' => 'Mitigación de incendios: cilindros de agente limpio con sus válvulas y manómetros',
          'titulo' => 'Mitigación de incendios por agentes gaseosos',
          'enlace' => 'Conoce nuestros sistemas contra incendios y de mitigación',
          'sizes' => $bannerSizes,
        ], $basePath); ?>
        <h4>Sistemas de alarma contra incendios Qro</h4>
        <p>Instalación e integración de sistemas de detección y alarma contra incendios.</p>
        <?php idindustrial_banner([
          'pagina' => 'alarmas',
          'imagen' => 'assets/img/banner-panel-alarma-contra-incendios-queretaro.webp',
          'ancho' => 1920,
          'alto' => 640,
          'alt' => 'Alarma contra incendios: panel de control montado en muro, con dos zonas señaladas',
          'titulo' => 'Detección de incendios',
          'enlace' => 'Conoce nuestros sistemas de detección y alarma contra incendios',
          'sizes' => $bannerSizes,
        ], $basePath); ?>
        <h4>Control de accesos en Qro</h4>
        <p>Instalación, revisión y reparación de sistemas de control de accesos para administrar el ingreso a instalaciones y áreas restringidas.</p>
        <?php idindustrial_banner([
          'pagina' => 'control-accesos',
          'imagen' => 'assets/img/banner-control-de-accesos-torniquetes-queretaro.webp',
          'ancho' => 1920,
          'alto' => 640,
          'alt' => 'Control de accesos: fila de torniquetes con lector en la entrada de una empresa',
          'titulo' => 'Control de acceso empresarial',
          'enlace' => 'Conoce nuestros sistemas de control de acceso biométrico',
          'sizes' => $bannerSizes,
        ], $basePath); ?>
        <h4>Sistemas CCTV Qro</h4>
        <p>Instalación e integración de videovigilancia para supervisión y seguridad de instalaciones.</p>
        <?php idindustrial_banner([
          'pagina' => 'cctv',
          'imagen' => 'assets/img/banner-cctv-industrial-queretaro.webp',
          'ancho' => 1920,
          'alto' => 640,
          'alt' => 'CCTV industrial: tres cámaras domo instaladas en la estructura de una nave',
          'titulo' => 'Ingeniería CCTV e IA',
          'enlace' => 'Conoce nuestros sistemas CCTV para plantas industriales',
          'sizes' => $bannerSizes,
        ], $basePath); ?>
        <h4>Servidores y sites en Qro</h4>
        <p>Experiencia en instalación de servidores y equipamiento de sites en proyectos empresariales.</p>
        <?php $ctaEnlace('Venta e instalación de racks, sites y servidores', $basePath . idindustrial_ruta('cableado') . '#racks-sites'); ?>
        </div>
      </section>

      <section aria-labelledby="cotizacion" class="servicio-cotiza">
        <div class="banda__titulo">
        <?php /* CORRECCIÓN: el bloque de cierre venía sin etiqueta; su pregunta va como H2. */ ?>
        <h2 id="cotizacion">¿Tienes un proyecto de construcción, ampliación o modernización de un Data Center?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>En ID Industrial podemos revisar tus requerimientos de infraestructura tecnológica y definir el alcance de ingeniería e integración que necesita tu proyecto.</p>
        <p>Ya sea que estés planeando un centro de datos nuevo, una ampliación, un cuarto de servidores, una migración o la modernización de instalaciones existentes, el primer paso es conocer las especificaciones y condiciones del sitio.</p>
        <p>Agenda una reunión técnica o solicita una cotización.</p>
        <?php $cta('Cotizar proyecto Data Center'); ?>
        <?php $ctaEnlace('Agendar levantamiento técnico'); ?>
        </div>
      </section>
<?php $articulo = ob_get_clean(); ?>

  <div class="servicio-cuerpo">
    <div class="servicio-articulo servicio-bandas">
<?php echo $apertura; ?>
    </div>
  </div>

  <?php /* El bloque de contacto del PDF, en su lugar: después de la introducción. */ ?>
  <div class="servicio-cuerpo">
    <div class="container">
      <div class="contacto-rejilla">
        <section class="contacto-bloque" aria-labelledby="hablemos">
          <?php /* CORRECCIÓN: decía «Hablemos de tu Proyecto», con mayúscula en «Proyecto». */ ?>
          <h2 id="hablemos">Hablemos de tu proyecto</h2>
          <?php /* CORRECCIÓN: decía «la instalación servidores». */ ?>
          <p>Cada planta, nave industrial, oficina o edificio corporativo tiene condiciones distintas. Por eso, antes de cotizar, preferimos escuchar tu necesidad: una falla en CCTV, la ampliación de tu red de fibra óptica, la instalación de servidores, controles de acceso o la integración completa de infraestructura para un centro comercial.</p>
          <dl class="contacto-datos">
            <div>
              <dt>Teléfono</dt>
              <dd>
                <?php foreach (idindustrial_contacto($paginaActual)['telefonos'] as $i => $telefono): ?>
                  <?php echo $i ? '<br>' : ''; ?><a href="tel:<?php echo htmlspecialchars($telefono['tel']); ?>"><?php echo htmlspecialchars($telefono['texto']); ?></a>
                <?php endforeach; ?>
              </dd>
            </div>
            <div>
              <dt>WhatsApp</dt>
              <dd><a href="https://wa.me/<?php echo htmlspecialchars(idindustrial_contacto($paginaActual)['whatsapp']); ?>" target="_blank" rel="noopener"><?php echo htmlspecialchars(idindustrial_contacto($paginaActual)['telefonos'][0]['texto']); ?></a></dd>
            </div>
            <div>
              <dt>Correo</dt>
              <dd><a href="mailto:<?php echo htmlspecialchars($datos['correo']); ?>"><?php echo htmlspecialchars($datos['correo']); ?></a></dd>
            </div>
            <div>
              <dt>Horario de atención</dt>
              <dd><?php echo htmlspecialchars($datos['horario']['texto']); ?></dd>
            </div>
          </dl>
        </section>

        <section id="solicitud" class="contacto-bloque contacto-solicitud" aria-labelledby="solicitud-titulo">
          <?php /* CORRECCIÓN (00-QUE-PIDEN §3.2): el formulario venía como tabla de campos, sin título; va con el H2 propuesto. */ ?>
          <h2 id="solicitud-titulo">Solicita una visita técnica</h2>
          <p>Completa el formulario y un ingeniero te contactará para agendar el levantamiento técnico.</p>
          <form class="contacto-form" action="./#solicitud" method="post" data-contact-form>
            <?php if ($estado): ?>
              <p class="form-status form-status--<?php echo $estado['tipo'] === 'ok' ? 'ok' : 'error'; ?>" role="<?php echo $estado['tipo'] === 'ok' ? 'status' : 'alert'; ?>"><?php echo htmlspecialchars($estado['texto']); ?></p>
            <?php endif; ?>
            <div class="contacto-form__campos">
              <label class="quote-field" for="contacto-nombre">
                <span class="quote-field__label">Nombre completo</span>
                <input id="contacto-nombre" type="text" name="nombre" autocomplete="name" maxlength="160" required value="<?php echo htmlspecialchars($valor['nombre']); ?>"<?php echo $invalido('nombre'); ?>>
                <?php $error('nombre'); ?>
              </label>
              <label class="quote-field" for="contacto-empresa">
                <span class="quote-field__label">Empresa</span>
                <input id="contacto-empresa" type="text" name="empresa" autocomplete="organization" maxlength="190" required value="<?php echo htmlspecialchars($valor['empresa']); ?>"<?php echo $invalido('empresa'); ?>>
                <?php $error('empresa'); ?>
              </label>
              <label class="quote-field" for="contacto-whatsapp">
                <span class="quote-field__label">WhatsApp</span>
                <input id="contacto-whatsapp" type="tel" name="whatsapp" autocomplete="tel-national" inputmode="numeric" minlength="10" maxlength="10" pattern="[0-9]{10}" required data-quote-phone value="<?php echo htmlspecialchars($valor['whatsapp']); ?>"<?php echo $invalido('whatsapp', 'contacto-whatsapp-ayuda'); ?>>
                <span class="field-help" id="contacto-whatsapp-ayuda">10 dígitos, sin espacios ni +52.</span>
                <?php $error('whatsapp'); ?>
              </label>
              <label class="quote-field" for="contacto-correo">
                <span class="quote-field__label">Correo electrónico</span>
                <input id="contacto-correo" type="email" name="correo" autocomplete="email" maxlength="190" required value="<?php echo htmlspecialchars($valor['correo']); ?>"<?php echo $invalido('correo'); ?>>
                <?php $error('correo'); ?>
              </label>
              <label class="quote-field" for="contacto-ciudad">
                <span class="quote-field__label">Ciudad o municipio del proyecto</span>
                <input id="contacto-ciudad" type="text" name="ciudad" autocomplete="address-level2" maxlength="160" required value="<?php echo htmlspecialchars($valor['ciudad']); ?>"<?php echo $invalido('ciudad'); ?>>
                <?php $error('ciudad'); ?>
              </label>
              <label class="quote-field" for="contacto-servicio">
                <span class="quote-field__label">¿Qué servicio requieres?</span>
                <select id="contacto-servicio" name="servicio" required<?php echo $invalido('servicio'); ?>>
                  <option value="">Elige un servicio</option>
                  <?php foreach (idindustrial_cotizacion_servicios() as $opcion): ?>
                    <option<?php echo $valor['servicio'] === $opcion ? ' selected' : ''; ?>><?php echo htmlspecialchars($opcion); ?></option>
                  <?php endforeach; ?>
                </select>
                <?php $error('servicio'); ?>
              </label>
              <fieldset class="contacto-form__grupo quote-field--wide"<?php echo $invalido('proyecto'); ?>>
                <legend class="quote-field__label">¿El proyecto es nuevo o sobre infraestructura existente?</legend>
                <div class="contacto-opciones">
                  <?php foreach (array_keys(idindustrial_cotizacion_proyecto()) as $i => $opcion): ?>
                    <label><input type="radio" name="proyecto" value="<?php echo htmlspecialchars($opcion); ?>"<?php echo $valor['proyecto'] === $opcion ? ' checked' : ''; ?><?php echo $i === 0 ? ' required' : ''; ?>> <?php echo htmlspecialchars($opcion); ?></label>
                  <?php endforeach; ?>
                </div>
                <?php $error('proyecto'); ?>
              </fieldset>
              <label class="quote-field quote-field--wide" for="contacto-necesidad">
                <span class="quote-field__label">Describe brevemente tu necesidad</span>
                <textarea id="contacto-necesidad" name="necesidad" rows="5" maxlength="4000" required<?php echo $invalido('necesidad'); ?>><?php echo htmlspecialchars($valor['necesidad']); ?></textarea>
                <?php $error('necesidad'); ?>
              </label>
              <fieldset class="contacto-form__grupo quote-field--wide"<?php echo $invalido('visita'); ?>>
                <legend class="quote-field__label">¿Requieres visita técnica?</legend>
                <div class="contacto-opciones">
                  <?php foreach (idindustrial_cotizacion_visita() as $i => $opcion): ?>
                    <label><input type="radio" name="visita" value="<?php echo htmlspecialchars($opcion); ?>"<?php echo $valor['visita'] === $opcion ? ' checked' : ''; ?><?php echo $i === 0 ? ' required' : ''; ?>> <?php echo htmlspecialchars($opcion); ?></label>
                  <?php endforeach; ?>
                </div>
                <?php $error('visita'); ?>
              </fieldset>
            </div>
            <label class="honeypot" for="contacto-sitio">
              Sitio
              <input id="contacto-sitio" type="text" name="sitio" tabindex="-1" autocomplete="off">
            </label>
            <button class="button button--primary" type="submit"><span>Solicitar visita técnica</span></button>
            <p class="contacto-form__privacidad">Tus datos se utilizan únicamente para dar seguimiento a tu solicitud. No compartimos información con terceros. <a href="<?php echo htmlspecialchars($basePath); ?>aviso-de-privacidad/">Aviso de privacidad</a>.</p>
          </form>
        </section>

        <section class="contacto-bloque" aria-labelledby="ya-eres-cliente">
          <h2 id="ya-eres-cliente">¿Ya eres cliente?</h2>
          <p>Si ya cuentas con credenciales de Bitácora ID, puedes:</p>
          <ul>
            <li>Levantar reportes técnicos con contexto, ubicación y prioridad.</li>
            <li>Consultar el estatus de cada solicitud, responsable y fecha objetivo.</li>
            <li>Revisar el historial de mantenimientos, cotizaciones y evidencias.</li>
          </ul>
          <p><a class="button button--primary" href="<?php echo htmlspecialchars($basePath); ?>crm/portal">Acceder a Bitácora ID</a></p>
        </section>

        <section class="contacto-bloque" aria-labelledby="donde-estamos">
          <?php /* CORRECCIÓN: el PDF da la dirección como «76140, Villas del Parque, 76000 Santiago de Querétaro, Qro.», con dos códigos postales; va la de includes/datos.php. */ ?>
          <h2 id="donde-estamos">Dónde estamos</h2>
          <address class="contacto-direccion">
            <?php echo htmlspecialchars($datos['direccion']['calle']); ?>,<br>
            <?php echo htmlspecialchars($datos['direccion']['cp'] . ' ' . $datos['direccion']['ciudad'] . ', ' . $datos['direccion']['estado']); ?>
          </address>
          <p class="servicio-cta-enlace"><a href="<?php echo htmlspecialchars($datos['mapa']); ?>" target="_blank" rel="noopener">Ver la ubicación en Google Maps</a></p>
        </section>
      </div>
    </div>
  </div>

  <div class="servicio-cuerpo">
    <article class="servicio-articulo servicio-bandas">
<?php echo $articulo; ?>
    </article>
  </div>
</main>

<?php if ($estado && $estado['tipo'] === 'ok' && isset($estado['servicio'])): ?>
<?php /* 01-PLAN, paso 4: el envío confirmado se avisa al dataLayer; GTM lo toma cuando se prenda. */ ?>
<script>window.dataLayer = window.dataLayer || []; window.dataLayer.push(<?php echo json_encode(['event' => 'generate_lead', 'servicio' => $estado['servicio']], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?>);</script>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>

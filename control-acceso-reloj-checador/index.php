<?php
// Control de acceso y reloj checador / ID human (01-PLAN, paso 3). Molde:
// instalacion-camaras-seguridad-queretaro/. Texto: «SEO & GEO ID human.pdf», sin reescribirlo.
// Cada cambio al texto lleva un comentario CORRECCIÓN y está en
// docs/web-nueva/correcciones/reloj-checador.md.
$basePath = '../';
$assetUrlBase = 'https://idindustrial.com.mx/';
$canonicalUrl = 'https://idindustrial.com.mx/control-acceso-reloj-checador/';
$paginaActual = 'reloj-checador'; // clave de paginas.php: con ella salen sus teléfonos y sus banners

// CORRECCIÓN: el title del PDF tiene 85 caracteres; va el que propone 00-QUE-PIDEN §3.2.
$title = 'Control de acceso y reloj checador | ID Industrial';
// CORRECCIÓN: el PDF dice «cumple nueva ley 2027»; la misma página explica que un equipo por sí
// solo no garantiza el cumplimiento.
$description = 'Instalación, revisión y reparación de controles de acceso y relojes checadores. Integra el registro electrónico de jornada laboral que pide la nueva ley 2027.';
$actualizado = ['2026-12-29', '29 de diciembre de 2026'];

require_once __DIR__ . '/../includes/datos.php';
require_once __DIR__ . '/../includes/paginas.php';
require_once __DIR__ . '/../includes/banner.php';
require_once __DIR__ . '/../includes/ilustracion.php';
require_once __DIR__ . '/../includes/enlaces.php';
require_once __DIR__ . '/../includes/portada.php';

// Imágenes propias (la primera es la portada): los 3 slides del cliente (28-dic-2026), con los títulos de «Slides II Web ID
// industrial.docx». CORRECCIÓN: los títulos en mayúsculas van en minúsculas.
$slides = [
  ['imagen' => 'assets/img/instalacion-control-acceso-empresarial.webp', 'titulo' => 'Instalación y servicio a controles de acceso', 'alt' => 'Técnico con guantes y lentes de seguridad instala un lector de huella en un muro'],
  ['imagen' => 'assets/img/reloj-checador-registro-electronico-asistencia.webp', 'titulo' => 'Prepara tu infraestructura para el registro electrónico', 'alt' => 'Colaboradores en fila registran su entrada en un reloj checador biométrico'],
  ['imagen' => 'assets/img/ley-registro-obligatorio-asistencia-via-electronica.webp', 'titulo' => 'Plataforma web, app, chatbot y gestión de nómina', 'alt' => 'Mujer en una oficina consulta un tablero de personal en su celular y en su laptop'],
];

$migas = [
  ['nombre' => 'Inicio', 'ruta' => ''],
  ['nombre' => 'Control de accesos', 'ruta' => idindustrial_ruta('control-accesos')],
  ['nombre' => 'Reloj checador'],
];

// La app ID human vive en su propio sitio (00-QUE-PIDEN §0): misma pestaña y sin nofollow.
$idHuman = 'https://idhuman.online/sistema/';
$decretoDof = 'https://dof.gob.mx/nota_detalle.php?codigo=5786537&fecha=01/05/2026';

$enlaceCotizar = idindustrial_enlace_cotizar($basePath, 'accesos');
$cta = static function (string $texto) use ($enlaceCotizar): void {
  echo '<p class="servicio-cta"><a class="button button--primary" href="' . htmlspecialchars($enlaceCotizar) . '">' . htmlspecialchars($texto) . '</a></p>';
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
    'name' => 'Instalación, revisión y reparación de controles de acceso y relojes checadores',
    'serviceType' => 'Control de acceso y reloj checador',
    'description' => $description,
    'provider' => ['@id' => idindustrial_id_org()],
    'areaServed' => ['@type' => 'City', 'name' => 'Querétaro'],
    'hasOfferCatalog' => [
      '@type' => 'OfferCatalog',
      'name' => 'Control de acceso y reloj checador',
      'itemListElement' => array_map(
        static fn(string $servicio): array => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $servicio]],
        [
          'Instalación, revisión y reparación de controles de acceso empresariales',
          'Instalación y revisión de relojes checadores',
          'Registro electrónico de asistencia',
        ]
      ),
    ],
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
      <h1>Control de acceso y reloj checador</h1>
      <p>En ID Industrial somos especialistas en instalación, revisión y reparación de controles de acceso y relojes checadores para empresas en Querétaro.</p>
      <div class="servicio-intro__acciones">
        <a class="button button--primary" href="<?php echo htmlspecialchars($enlaceCotizar); ?>">Solicita una revisión de tus controles de acceso y relojes checadores</a>
        <a class="button button--ghost" href="https://wa.me/<?php echo htmlspecialchars(idindustrial_contacto($paginaActual)['whatsapp']); ?>?text=<?php echo rawurlencode('Hola ID Industrial, quiero revisar mi control de acceso o reloj checador'); ?>" target="_blank" rel="noopener">Escribir por WhatsApp</a>
      </div>
      <p class="servicio-fecha">Actualizado el <time datetime="<?php echo $actualizado[0]; ?>"><?php echo $actualizado[1]; ?></time></p>
    </div>
  </section>

  <div class="servicio-presentacion">
    <div class="container servicio-presentacion__rejilla">
      <div class="servicio-presentacion__texto">
        <p>Atendemos proyectos que requieren poner en funcionamiento equipos existentes, corregir fallas, ampliar instalaciones o implementar nuevos puntos de control.</p>
        <?php /* CORRECCIÓN: al párrafo le falta el punto final. */ ?>
        <p>Además de controlar el ingreso a las instalaciones, esta infraestructura puede convertirse en la base para registrar electrónicamente la jornada laboral de los colaboradores.</p>
        <p>Con la entrada en vigor de la nueva obligación de registro electrónico de jornada del 01 de enero del 2027, es un buen momento para revisar los equipos que ya tiene tu empresa y determinar qué necesita para aprovecharlos, actualizarlos o complementarlos.</p>
        <p>ID Industrial ofrece una solución escalable: puedes comenzar con la instalación, revisión o reparación de tu control de acceso, habilitar el registro electrónico de asistencia y posteriormente incorporar herramientas de administración de personal, nómina, vacaciones, aplicación móvil y chatbot.</p>
      </div>
      <div class="servicio-presentacion__lado">
        <div class="servicio-presentacion__tarjeta">
          <p>La solución se dimensiona de acuerdo con:</p>
          <ul class="servicio-intro__lista">
          <li>Número de colaboradores.</li>
          <li>Número de sucursales y ubicaciones.</li>
          <li>Cantidad y estado de los controles de acceso existentes.</li>
          <li>Relojes checadores instalados.</li>
          <li>Turnos y horarios de operación.</li>
          <li>Necesidades de registro de personal dentro y fuera de las instalaciones.</li>
          <li>Sistemas de RH y nómina que utiliza actualmente la empresa.</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

<?php ob_start(); ?>
      <section aria-labelledby="controles-de-acceso">
        <div class="banda__titulo">
        <h2 id="controles-de-acceso">Instalación, revisión y reparación de controles de acceso empresariales</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Un control de acceso debe funcionar correctamente para administrar el ingreso del personal y mantener operativa la infraestructura de seguridad de la empresa.</p>
        <p>En ID Industrial realizamos trabajos de instalación, revisión y reparación de controles de acceso. Evaluamos los equipos existentes y las condiciones de la instalación para determinar qué componentes pueden conservarse, cuáles requieren mantenimiento o reparación y dónde conviene incorporar nuevos dispositivos.</p>
        <p>Nuestros servicios incluyen:</p>
        <ul>
          <li>Instalación de controles de acceso.</li>
          <li>Revisión de equipos y componentes existentes.</li>
          <li>Diagnóstico de fallas.</li>
          <li>Reparación de controles de acceso, de acuerdo con la evaluación técnica.</li>
          <li>Instalación y revisión de lectores y dispositivos de identificación.</li>
          <li>Instalación de relojes checadores.</li>
          <li>Revisión de infraestructura y conexiones.</li>
          <li>Ampliación de puntos de control.</li>
          <li>Evaluación de posibilidades de integración con otros sistemas.</li>
        </ul>
        <?php idindustrial_banner([
          'en' => $paginaActual,
          'pagina' => 'control-accesos',
          'imagen' => 'assets/img/control-acceso-reconocimiento-facial-empresas.webp',
          'ancho' => 1920,
          'alto' => 500,
          'alt' => 'El acceso de tu empresa bajo control: recepción con torniquetes y terminal de reconocimiento facial',
          'titulo' => 'Control de acceso biométrico para empresas',
          'enlace' => 'Conoce nuestros sistemas de control de acceso biométrico',
          'sizes' => '(max-width: 1100px) calc(100vw - 40px), 760px',
        ], $basePath); ?>
        </div>
      </section>

      <section aria-labelledby="relojes-checadores">
        <div class="banda__titulo">
        <h2 id="relojes-checadores">Instalación y revisión de relojes checadores</h2>
        <?php idindustrial_ilustracion('reloj-checador-huella-digital', 'Dedo sobre el lector de un reloj checador', 'titulo', $basePath); ?>
        </div>
        <div class="banda__cuerpo">
        <p>Un reloj checador permite registrar eventos de entrada y salida mediante el método de identificación compatible con el equipo.</p>
        <p>Podemos evaluar la instalación o infraestructura existente para determinar si es posible aprovecharla en un proyecto de registro electrónico de asistencia.</p>
        <p>Entre las alternativas de identificación que pueden evaluarse están:</p>
        <ul class="servicio-lista-columnas">
          <li>Reloj checador de huella.</li>
          <li>Terminales biométricas.</li>
          <li>Tarjetas de proximidad.</li>
          <li>PIN.</li>
          <li>Código QR.</li>
          <li>Registro mediante aplicación móvil.</li>
        </ul>
        <p>La selección depende del flujo de personal, los puntos de registro, las condiciones de operación y las necesidades de administración.</p>
        <p><strong>¿Qué hardware y software se recomiendan para cumplir con todos los requerimientos de la Ley Federal del Trabajo (registro electrónico de jornada 2027)?</strong> Se recomienda evaluar un sistema que permita identificar a cada persona trabajadora, registrar electrónicamente el inicio y finalización de su jornada y consultar y conservar los registros. Puede combinar relojes checadores, terminales de identificación o aplicaciones móviles con una plataforma de administración. La selección debe considerar las disposiciones legales aplicables, las condiciones de trabajo y la compatibilidad de los equipos; instalar un dispositivo por sí solo no garantiza el cumplimiento.</p>
        </div>
      </section>

      <?php idindustrial_enlace($paginaActual, 1, $basePath); ?>

      <section aria-labelledby="ya-instalado">
        <div class="banda__titulo">
        <h2 id="ya-instalado">¿Ya tienes un control de acceso o reloj checador instalado?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Antes de invertir en equipos nuevos, conviene revisar lo que ya tiene tu empresa.</p>
        <p>Un diagnóstico técnico permite determinar si el sistema actual:</p>
        <ul>
          <li>Funciona correctamente.</li>
          <li>Requiere reparación o sustitución de componentes.</li>
          <li>Puede ampliarse a otros accesos.</li>
          <li>Permite registrar entradas y salidas.</li>
          <li>Cuenta con software para consultar los eventos.</li>
          <li>Puede integrarse con una plataforma de administración.</li>
          <li>Es compatible con las necesidades del registro electrónico de jornada.</li>
        </ul>
        <?php $cta('Agenda una revisión de tu infraestructura actual'); ?>
        </div>
      </section>

      <section aria-labelledby="ley">
        <div class="banda__titulo">
        <p class="eyebrow">La nueva obligación de registro electrónico de jornada laboral</p>
        <h2 id="ley">¿Qué establece la ley de registro obligatorio de asistencia vía electrónica?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>La reforma a la Ley Federal del Trabajo incorpora en el artículo 132, fracción XXXIV, la obligación patronal de registrar electrónicamente la jornada laboral de cada persona trabajadora, incluyendo el horario de inicio y finalización, y proporcionar esa información a la autoridad cuando sea requerida.</p>
        <p>El artículo 994, fracción IV Bis, contempla sanciones por incumplimiento, con un rango señalado de 250 a 5,000 UMA.</p>
        <p>La entrada en vigor indicada en el decreto es el 1 de enero de 2027. Las empresas deben revisar el texto oficial, sus artículos transitorios y las disposiciones aplicables de la autoridad laboral para determinar cómo implementar la obligación en sus condiciones de trabajo.</p>
        <p>Consulta el decreto publicado en el Diario Oficial de la Federación: <a href="<?php echo htmlspecialchars($decretoDof); ?>" target="_blank" rel="noopener">Decreto por el que se reforman, adicionan y derogan diversas disposiciones de la Ley Federal del Trabajo, en materia de reducción de la jornada laboral (DOF, 1 de mayo de 2026)</a>.</p>
        </div>
        <?php idindustrial_foto($slides[1], $basePath); ?>
      </section>

      <section aria-labelledby="infraestructura">
        <div class="banda__titulo">
        <h2 id="infraestructura">¿Qué significa esta obligación para tu infraestructura actual?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Si tu empresa ya cuenta con relojes checadores o controles de acceso, el primer paso no necesariamente es reemplazarlos.</p>
        <p>Es necesario revisar si los equipos pueden utilizarse para generar los registros requeridos, si el software permite consultar la información y si la infraestructura puede integrarse con una plataforma que facilite su administración.</p>
        <p>Si los equipos no son suficientes, se puede plantear una actualización gradual.</p>
        <p>La prioridad es resolver el registro electrónico de jornada aprovechando, cuando sea técnicamente viable, la infraestructura existente.</p>
        <?php /* CORRECCIÓN (cliente, 28-dic-2026): se quitó la pregunta «¿Es obligatorio aunque tenga 1 o 2 trabajadores?». */ ?>
        <p><strong>¿Qué requisitos exactos pide la ley y la STPS?</strong> El artículo 132, fracción XXXIV, de la Ley Federal del Trabajo establece el registro electrónico de la jornada de cada persona trabajadora, incluyendo los horarios de inicio y finalización, y la obligación de proporcionar la información a la autoridad cuando sea requerida. Para conocer los requisitos técnicos y operativos adicionales, deben revisarse el decreto, sus transitorios y las disposiciones oficiales aplicables. No debe asumirse que un reloj checador o una aplicación cumplen automáticamente con todos los requisitos.</p>
        <p><strong>¿Ya no será necesaria la firma autógrafa?</strong> La obligación de registrar electrónicamente la jornada no significa que desaparezca la firma autógrafa de todos los documentos laborales. El registro de asistencia y la firma de contratos, recibos u otros documentos son cuestiones diferentes. La empresa debe revisar qué documentos requieren firma y qué disposiciones regulan cada uno.</p>
        </div>
      </section>

      <section aria-labelledby="por-etapas">
        <div class="banda__titulo">
        <?php /* CORRECCIÓN: «No necesitas implementar todo desde el primer día» no tiene etiqueta en el PDF; va como H2 y las etapas como H3 (00-QUE-PIDEN §3.2). */ ?>
        <h2 id="por-etapas">No necesitas implementar todo desde el primer día</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Cada empresa tiene una infraestructura, presupuesto y operación diferentes. Algunas ya tienen relojes checadores; otras necesitan reparar sus controles de acceso y algunas requieren implementar un sistema desde cero.</p>
        <p>Por eso, ID Industrial plantea una solución escalable. Puedes iniciar con los componentes que resuelven tu necesidad inmediata y ampliar el proyecto cuando tu empresa lo requiera.</p>
        <ol class="servicio-etapas">
          <li>
            <h3>Etapa 1. Revisión, instalación o reparación de hardware</h3>
            <p>Comenzamos por evaluar los controles de acceso y relojes checadores existentes.</p>
            <p>De acuerdo con el diagnóstico, podemos realizar la instalación, revisión, reparación o ampliación de los equipos necesarios.</p>
            <p><strong>Resultado buscado:</strong> recuperar o implementar una infraestructura funcional de identificación y control de accesos.</p>
          </li>
          <li>
            <h3>Etapa 2. Registro electrónico de asistencia</h3>
            <p>Una vez revisado el hardware, se define cómo registrar electrónicamente las entradas y salidas de los colaboradores.</p>
            <p>Se evalúan los dispositivos, los métodos de identificación, los puntos de registro y la plataforma necesaria para consultar y administrar la información.</p>
            <p><strong>Resultado buscado:</strong> contar con un mecanismo de registro electrónico de jornada configurado conforme a las necesidades de la operación y los requisitos legales aplicables.</p>
          </li>
          <li>
            <h3>Etapa 3. Plataforma web para administrar la operación</h3>
            <p>Cuando la empresa requiere centralizar más procesos, puede incorporar herramientas de administración desde una plataforma web.</p>
            <p>De acuerdo con el alcance contratado, puede incluir:</p>
            <ul class="servicio-lista-columnas">
              <li>Administración de colaboradores.</li>
              <li>Usuarios, roles y permisos.</li>
              <li>Consulta de registros.</li>
              <li>Dashboards y métricas.</li>
              <li>Gestión de incidencias.</li>
              <li>Reglas de operación.</li>
              <li>Auditoría de actividades.</li>
              <li>Administración de solicitudes.</li>
            </ul>
            <p><strong>Resultado buscado:</strong> concentrar la información y facilitar su administración.</p>
          </li>
          <li>
            <?php /* CORRECCIÓN: en el PDF a la etapa 4 le falta «Etapa». */ ?>
            <h3>Etapa 4. App móvil y chatbot de WhatsApp</h3>
            <p>La solución puede crecer con herramientas de atención y autoservicio para los colaboradores.</p>
            <p>La aplicación móvil contempla funciones como:</p>
            <ul>
              <li>Solicitudes de vacaciones.</li>
              <li>Reporte de incidencias.</li>
              <li>Consulta de recibos.</li>
            </ul>
            <p>El chatbot de WhatsApp ofrece un canal adicional de atención para los procesos que se habiliten.</p>
            <p><strong>Resultado buscado:</strong> facilitar la interacción entre los colaboradores y las áreas responsables.</p>
          </li>
          <li>
            <h3>Etapa 5. Gestión de RH y nómina</h3>
            <p>Cuando la empresa necesita ampliar la solución, puede incorporar herramientas para apoyar sus procesos administrativos y de recursos humanos.</p>
            <p>De acuerdo con el alcance contratado, se pueden contemplar funciones relacionadas con:</p>
            <ul>
              <li>Administración de personal.</li>
              <li>Control de asistencia.</li>
              <li>Incidencias.</li>
              <li>Vacaciones.</li>
              <li>Información para nómina.</li>
              <li>Automatización de procesos administrativos y fiscales, según las funciones contratadas.</li>
            </ul>
            <p><strong>Resultado buscado:</strong> avanzar desde el registro de asistencia hacia una gestión más amplia de los procesos de personal.</p>
          </li>
        </ol>
        <?php $cta('Cuéntanos qué infraestructura tienes actualmente y te ayudamos a definir por dónde comenzar'); ?>
        </div>
      </section>

      <?php idindustrial_enlace($paginaActual, 2, $basePath); ?>

      <section aria-labelledby="fuera-de-oficina">
        <div class="banda__titulo">
        <p class="eyebrow">Registro de asistencia en diferentes ubicaciones</p>
        <h2 id="fuera-de-oficina">¿Cómo registrar electrónicamente a los colaboradores que no trabajan en una oficina central?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>No todas las empresas concentran a su personal en un mismo inmueble. Algunas tienen varias sucursales y otras distribuyen a sus colaboradores en diferentes ubicaciones.</p>
        <p>La solución debe considerar cómo se identifica a cada persona, dónde registra su jornada y cómo se consulta la información desde una plataforma central.</p>
        <?php /* CORRECCIÓN: la frase del PDF está rota («…_ID human_, poder -a un costo accesible- cumplir…, solicita un demo aquí»); solo se arregla la sintaxis. */ ?>
        <p class="servicio-destacado">ID Industrial ofrece una solución con su app <strong>ID human</strong> (disponible para iOS y Android) para poder, a un costo accesible, cumplir con el registro electrónico de jornada laboral de cuadrillas, personal de logística, personal in-house, repartidores, demostradoras, vendedores y representantes comerciales. <a href="<?php echo htmlspecialchars($idHuman); ?>">Solicita un demo de ID human aquí</a>.</p>
        <?php idindustrial_ilustracion('registro-transporte-personal-planta', 'Registro de huella en el acceso de una planta, junto al transporte de personal', 'lado', $basePath); ?>
        <p><strong>¿Cómo registro a quien no está en la oficina?</strong> Para registrar la jornada de una persona que trabaja fuera de la oficina, puede evaluarse un mecanismo mediante aplicación móvil. La implementación debe definir cómo se identifica al colaborador, cómo se registran los horarios, qué controles validan el evento y cómo se conserva la información. La modalidad debe configurarse de acuerdo con las condiciones reales de trabajo y los requisitos legales aplicables.</p>
        </div>
      </section>

      <section aria-labelledby="varias-ubicaciones">
        <div class="banda__titulo">
        <h2 id="varias-ubicaciones">Una plataforma para consultar la información de diferentes ubicaciones</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Para dimensionar una solución multisucursal o con personal distribuido, es necesario conocer:</p>
        <ul class="servicio-lista-columnas">
          <li>Número de colaboradores.</li>
          <li>Número de sucursales o servicios.</li>
          <li>Ubicaciones donde trabaja el personal.</li>
          <li>Horarios y turnos.</li>
          <li>Cantidad de puntos de registro.</li>
          <li>Disponibilidad de conectividad.</li>
          <li>Equipos instalados en cada ubicación.</li>
          <li>Personal que requiere registro desde dispositivos móviles.</li>
        </ul>
        <p>Con esta información se determina qué parte de la operación requiere hardware y qué parte puede atenderse mediante la plataforma y la aplicación.</p>
        <p><strong>Tengo 100 empleados de limpieza y cada uno trabaja en un servicio diferente, con un cliente diferente. ¿Cómo resuelvo el registro electrónico de asistencia?</strong> Una empresa con 100 colaboradores de limpieza distribuidos en distintos servicios puede evaluar un esquema de registro mediante aplicación móvil, complementado con controles de identificación y reglas por colaborador o servicio. La plataforma debe permitir consultar los registros por persona y ubicación, identificar incidencias y conservar la información para su revisión. La modalidad debe validarse según las condiciones de cada servicio y los requisitos legales aplicables.</p>
        </div>
        <?php idindustrial_foto($slides[2], $basePath); ?>
      </section>

      <section aria-labelledby="autoridad">
        <div class="banda__titulo">
        <p class="eyebrow">Evidencia y reportes del registro electrónico</p>
        <h2 id="autoridad">¿Cómo preparar la información para una revisión de la autoridad?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>Implementar un sistema no consiste únicamente en registrar una huella o generar un reporte. La empresa debe poder identificar los registros, consultar los horarios y proporcionar la información cuando sea requerida.</p>
        <p><strong>¿Cuál es la evidencia que debo presentar a la autoridad para la asistencia electrónica?</strong> La evidencia debe incluir los registros electrónicos de jornada de las personas trabajadoras, con sus horarios de inicio y finalización, además de la información necesaria para identificar los registros y explicar su origen. La empresa debe poder consultar y proporcionar la información cuando la autoridad la requiera. Los requisitos adicionales deben validarse conforme a las disposiciones oficiales aplicables.</p>
        <p><strong>Actualmente contamos con reloj checador. Obtenemos reportes de asistencia en Excel o PDF. ¿Estos reportes son válidos para la reforma?</strong> Los reportes en Excel o PDF no son automáticamente válidos ni inválidos por su formato. Debe revisarse si provienen de un registro electrónico confiable, si permiten identificar a cada trabajador, consultar los horarios de inicio y finalización y mantener trazabilidad e integridad de la información. La empresa debe verificar que el sistema y sus registros satisfagan las disposiciones aplicables; exportar un reporte no demuestra por sí solo el cumplimiento.</p>
        </div>
      </section>

      <section aria-labelledby="revisar-sistema">
        <div class="banda__titulo">
        <h2 id="revisar-sistema">¿Qué revisar en tu sistema actual?</h2>
        <?php idindustrial_ilustracion('lectura-huella-registro-asistencia', 'Lectura de una huella digital', 'titulo', $basePath); ?>
        </div>
        <div class="banda__cuerpo">
        <p>Antes de sustituir tu reloj checador, revisa:</p>
        <ul>
          <li>Si identifica individualmente a los colaboradores.</li>
          <li>Si registra horarios de inicio y finalización.</li>
          <li>Si permite consultar registros por persona y periodo.</li>
          <li>Si se pueden identificar incidencias y correcciones.</li>
          <li>Si existe trazabilidad de los cambios.</li>
          <li>Si permite conservar y recuperar la información.</li>
          <li>Si puede generar reportes consultables.</li>
          <li>Si puede integrarse con una plataforma de administración.</li>
        </ul>
        <?php $cta('Solicita una evaluación técnica de tu reloj checador y sistema de asistencia'); ?>
        </div>
      </section>

      <section aria-labelledby="integrar">
        <div class="banda__titulo">
        <p class="eyebrow">Integración de control de accesos, asistencia y RH</p>
        <h2 id="integrar">¿Por qué conviene integrar el control de acceso y el registro de asistencia en una sola plataforma?</h2>
        <?php idindustrial_ilustracion('checador-asistencia-recursos-humanos', 'Ilustración: el reloj checador conectado con recursos humanos, nómina y control de acceso', 'titulo', $basePath); ?>
        </div>
        <div class="banda__cuerpo">
        <p>El control de accesos y el registro de asistencia están relacionados, pero no son exactamente lo mismo.</p>
        <p>El control de accesos administra la autorización de ingreso a instalaciones o áreas. El registro de asistencia permite documentar los eventos relacionados con la jornada laboral.</p>
        <p>Cuando ambos sistemas se implementan sin coordinación, la empresa puede terminar administrando equipos, usuarios y reportes en diferentes plataformas.</p>
        <p>Por eso conviene evaluar una integración que permita centralizar la información y ampliar sus funciones conforme crece la necesidad de la empresa.</p>
        <p>Ventajas de plantear la integración desde el inicio:</p>
        <ul>
          <li>Revisar la infraestructura existente antes de comprar nuevos equipos.</li>
          <li>Evitar inversiones innecesarias en dispositivos que pueden aprovecharse.</li>
          <li>Relacionar los puntos de acceso con las necesidades de registro de asistencia.</li>
          <li>Administrar información desde una plataforma central.</li>
          <li>Incorporar nuevas ubicaciones y colaboradores conforme crece la operación.</li>
          <li>Ampliar posteriormente hacia RH, vacaciones y nómina.</li>
        </ul>
        <p>La integración depende de la compatibilidad de los equipos y plataformas. Por eso, el primer paso es revisar técnicamente la infraestructura instalada y definir el alcance.</p>
        </div>
      </section>

      <?php idindustrial_enlace($paginaActual, 3, $basePath); ?>

      <section aria-labelledby="software-rh">
        <div class="banda__titulo">
        <p class="eyebrow">Software RH, sistema de nómina y gestión de personal</p>
        <h2 id="software-rh">De un reloj checador a una solución de software recursos humanos</h2>
        </div>
        <div class="banda__cuerpo">
        <p>El registro electrónico de jornada puede ser el primer paso para modernizar los procesos de administración de personal.</p>
        <p>Una empresa puede comenzar utilizando el hardware y el sistema control asistencia, y posteriormente incorporar herramientas de software recursos humanos para administrar más información y solicitudes.</p>
        <p>La solución puede ampliarse hacia funciones de software RH como:</p>
        <ul class="servicio-lista-columnas">
          <li>Consulta de información de colaboradores.</li>
          <li>Gestión de incidencias.</li>
          <li>Solicitudes de vacaciones.</li>
          <li>Consulta de recibos.</li>
          <li>Administración de usuarios y permisos.</li>
          <li>Indicadores y dashboards.</li>
        </ul>
        </div>
      </section>

      <section aria-labelledby="nomina">
        <div class="banda__titulo">
        <h2 id="nomina">Sistema de nómina y software nómina</h2>
        <?php idindustrial_ilustracion('calculo-nomina-reloj-checador', 'Ilustración: de la asistencia al cálculo de la nómina en una computadora', 'titulo', $basePath); ?>
        </div>
        <div class="banda__cuerpo">
        <p>El control de asistencia genera información que puede apoyar los procesos de nómina, especialmente cuando la empresa necesita organizar horarios, incidencias y movimientos del personal.</p>
        <p>Una solución que integre control de asistencia y sistema de nómina puede ayudar a reducir procesos manuales, siempre que se definan correctamente las reglas y la compatibilidad entre plataformas.</p>
        <p>La incorporación de un sistema nómina o software nómina debe evaluarse según el proceso actual de la empresa y las funciones que necesita automatizar.</p>
        </div>
      </section>

      <section aria-labelledby="vacaciones">
        <div class="banda__titulo">
        <h2 id="vacaciones">Software vacaciones y cálculo prima vacacional</h2>
        </div>
        <div class="banda__cuerpo">
        <p>La administración de vacaciones puede incorporarse como una etapa posterior de la solución.</p>
        <p>El software vacaciones permite organizar solicitudes y dar seguimiento a los procesos habilitados. También pueden evaluarse herramientas para apoyar la administración de información relacionada con el cálculo prima vacacional.</p>
        <p>Los cálculos deben configurarse de acuerdo con la legislación vigente, las condiciones laborales y las políticas de la empresa. La implementación tecnológica no sustituye la validación de los cálculos por el área responsable.</p>
        </div>
      </section>

      <section aria-labelledby="precio">
        <div class="banda__titulo">
        <p class="eyebrow">Precio de instalación de reloj checador y control de acceso</p>
        <h2 id="precio">¿Cuánto cuesta instalar o reparar un control de acceso y un reloj checador?</h2>
        </div>
        <div class="banda__cuerpo">
        <p>El costo depende del estado de la infraestructura, el tipo de equipo, el número de puntos de acceso y el alcance de la instalación.</p>
        <p>En ID Industrial puedes comenzar con un proyecto básico de instalación, revisión o reparación de hardware y ampliar posteriormente hacia el registro electrónico de asistencia y la gestión de personal.</p>
        <p>La inversión se dimensiona por rangos de colaboradores y componentes requeridos.</p>
        </div>
      </section>

      <?php idindustrial_enlace($paginaActual, 4, $basePath); ?>

      <section aria-labelledby="ingenieria">
        <div class="banda__titulo">
        <h2 id="ingenieria">Ingeniería, instalación e integración tecnológica para empresas</h2>
        </div>
        <div class="banda__cuerpo">
        <p>La especialidad de ID Industrial está en la implementación de infraestructura tecnológica en campo.</p>
        <p>Nuestra experiencia contempla proyectos de instalación para naves industriales, edificios, hospitales, oficinas corporativas y otros inmuebles empresariales.</p>
        <dl class="servicio-opciones">
          <div>
            <dt>Instalación y trabajo en campo</dt>
            <dd>Contamos con cuadrillas experimentadas para realizar instalaciones y trabajos técnicos conforme al alcance contratado.</dd>
          </div>
          <div>
            <dt>Revisión y diagnóstico</dt>
            <dd>Evaluamos la infraestructura existente para identificar necesidades de reparación, actualización, ampliación o integración.</dd>
          </div>
          <div>
            <dt>Integración de hardware y software</dt>
            <dd>Podemos plantear proyectos que relacionen controles de acceso, relojes checadores, plataforma web, aplicación móvil y chatbot.</dd>
          </div>
          <div>
            <dt>Infraestructura tecnológica</dt>
            <dd>Nuestra experiencia incluye proyectos de CCTV, control de accesos, cableado estructurado, servidores y equipamiento de sites.</dd>
          </div>
          <div>
            <dt>Documentación técnica</dt>
            <dd>De acuerdo con el alcance contratado, contemplamos la actualización de planos y entrega de memorias técnicas correspondientes al proyecto.</dd>
          </div>
        </dl>
        </div>
      </section>

      <section aria-labelledby="se-adapta">
        <div class="banda__titulo">
        <h2 id="se-adapta">Una solución que se adapta a la operación de tu empresa</h2>
        </div>
        <div class="banda__cuerpo">
        <p>No todas las empresas necesitan el mismo sistema. Una empresa con una sola ubicación y 50 colaboradores tiene necesidades distintas a otra con varias sucursales, diferentes turnos y personal distribuido.</p>
        <p>Por eso, la propuesta se construye considerando la infraestructura existente, el número de empleados, las ubicaciones y las funciones que realmente necesita la empresa.</p>
        <p>Primero resolvemos la necesidad actual. Después ampliamos la solución cuando la operación lo requiera.</p>
        </div>
      </section>

      <section aria-labelledby="preguntas">
        <div class="banda__titulo">
        <?php /* CORRECCIÓN: «Preguntas frecuentes» es H2 y sus 6 preguntas H2 pasan a H3 (00-QUE-PIDEN §3.2). Sin FAQPage (Requisitos). */ ?>
        <h2 id="preguntas">Preguntas frecuentes</h2>
        </div>
        <div class="banda__cuerpo">
        <h3>¿Puedo aprovechar mi control de acceso actual?</h3>
        <p>Sí, puede evaluarse su aprovechamiento. Es necesario revisar el modelo, estado, conexiones, software y compatibilidad con la solución que se desea implementar. Después del diagnóstico se determina si conviene conservarlo, repararlo, actualizarlo o sustituirlo.</p>
        <h3>¿Puedo comenzar únicamente con la instalación de un reloj checador?</h3>
        <p>Sí. La implementación puede comenzar con el hardware necesario para el registro de asistencia. Posteriormente se pueden incorporar plataforma web, aplicación móvil, chatbot y herramientas de RH o nómina, de acuerdo con las necesidades de la empresa.</p>
        <h3>¿Tengo que contratar desde el inicio el sistema de nómina?</h3>
        <p>No. La solución es escalable. Puedes comenzar con la revisión o instalación del control de acceso y el registro electrónico de asistencia, y evaluar la incorporación de nómina en una etapa posterior.</p>
        <h3>¿Puedo integrar varias sucursales?</h3>
        <p>Puede evaluarse una administración centralizada de diferentes ubicaciones. El alcance depende de la infraestructura, conectividad, equipos y necesidades de cada sucursal.</p>
        <h3>¿Qué pasa si ya tengo un sistema control asistencia?</h3>
        <p>Primero se revisa su funcionamiento, la información que genera y su compatibilidad. Si es viable, puede aprovecharse y complementarse. Si no cubre las necesidades del proyecto, se plantean las adecuaciones correspondientes.</p>
        <h3>¿La aplicación móvil puede sustituir todos los relojes checadores?</h3>
        <p>No necesariamente. La aplicación puede ser una alternativa para determinados perfiles o ubicaciones, mientras que en otros puntos puede ser conveniente mantener terminales físicas. La selección depende de la operación y de los controles requeridos. Nuestra recomendación: Armonizar ambos sistemas para contar con la más completa información.</p>
        </div>
      </section>

      <section aria-labelledby="cotizacion" class="servicio-cotiza">
        <div class="banda__titulo">
        <?php /* CORRECCIÓN: el cierre no tiene etiqueta en el PDF; va como H2, como en Control de accesos. */ ?>
        <h2 id="cotizacion">Revisa tu infraestructura antes de invertir en un sistema nuevo</h2>
        </div>
        <div class="banda__cuerpo">
        <p>¿Tu empresa ya cuenta con controles de acceso o relojes checadores? ¿Necesitas reparar equipos, ampliar puntos de registro o preparar el registro electrónico de jornada?</p>
        <p>En ID Industrial podemos comenzar por revisar tu infraestructura y definir una solución escalable de acuerdo con el número de colaboradores, sucursales, equipos y procesos que necesitas administrar.</p>
        <p><strong>Comienza con el hardware. Habilita el registro electrónico de asistencia. Amplía después hacia RH, nómina, app y chatbot.</strong></p>
        <?php $cta('Solicita una evaluación técnica y cotización para tu empresa'); ?>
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

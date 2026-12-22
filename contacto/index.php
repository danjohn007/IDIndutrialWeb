<?php
// Contacto (01-PLAN, paso 3). Sale del bloque «Hablemos de tu Proyecto» y «¿Ya eres cliente?» del
// PDF «SEO & GEO Contacto ID industrial Design & Build Data Center Querétaro Nov 2026.pdf»
// (00-QUE-PIDEN §0: Contacto se separa de Data Center). El texto es el del PDF, sin reescribirlo;
// cada cambio lleva un comentario CORRECCIÓN y está en docs/web-nueva/correcciones/contacto.md.
// Los datos salen de includes/datos.php y el formulario lo procesa includes/cotizacion.php.
// Al existir esta página, idindustrial_enlace_cotizar() manda aquí los botones «Cotizar».
$basePath = '../';
$assetUrlBase = 'https://idindustrial.com.mx/';
$canonicalUrl = 'https://idindustrial.com.mx/contacto/';

// El PDF no trae title ni description para Contacto: van los de 00-QUE-PIDEN §3.2.
$title = 'Contacto e ingeniería industrial en Querétaro | ID Industrial';
$description = 'Teléfono, WhatsApp, horario y dirección de ID Industrial en Querétaro. Solicita una visita técnica o una cotización y un ingeniero te contactará.';

require_once __DIR__ . '/../includes/datos.php';
require_once __DIR__ . '/../includes/paginas.php';
require_once __DIR__ . '/../includes/banner.php';
require_once __DIR__ . '/../includes/cotizacion.php';

$datos = idindustrial_datos();
$formulario = idindustrial_cotizacion_procesar();
$valor = $formulario['datos'];
$errores = $formulario['errores'];
$estado = $formulario['estado'];

$migas = [
  ['nombre' => 'Inicio', 'ruta' => ''],
  ['nombre' => 'Contacto'],
];

$jsonLd = [
  [
    '@type' => 'ContactPage',
    '@id' => $canonicalUrl . '#webpage',
    'url' => $canonicalUrl,
    'name' => $title,
    'description' => $description,
    'inLanguage' => 'es-MX',
    'isPartOf' => ['@id' => idindustrial_id_sitio()],
    'about' => ['@id' => idindustrial_id_org()],
    'breadcrumb' => ['@id' => $canonicalUrl . '#breadcrumb'],
  ],
];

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
$bannerSizes = '(max-width: 799px) calc(100vw - 40px), 760px';

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="inicio" class="servicio">
  <div class="portada portada--foto">
    <img src="<?php echo htmlspecialchars($basePath); ?>assets/img/optimized/home-hero-cctv.jpg" alt="Sistemas CCTV: cámara de seguridad industrial sobre un fondo de circuitos" width="1920" height="500" fetchpriority="high" decoding="async">
  </div>

  <section class="servicio-intro servicio-intro--sin-portada">
    <div class="container servicio-intro__contenido">
      <?php idindustrial_migas($migas, $basePath); ?>
      <h1>Contacto</h1>
      <div class="servicio-intro__acciones">
        <a class="button button--primary" href="#solicitud">Solicitar visita técnica</a>
        <a class="button button--ghost" href="https://wa.me/<?php echo htmlspecialchars($datos['whatsapp']); ?>?text=<?php echo rawurlencode('Hola ID Industrial, quiero información sobre un proyecto'); ?>" target="_blank" rel="noopener">Escribir por WhatsApp</a>
      </div>
    </div>
  </section>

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
                <?php foreach ($datos['telefonos'] as $i => $telefono): ?>
                  <?php echo $i ? '<br>' : ''; ?><a href="tel:<?php echo htmlspecialchars($telefono['tel']); ?>"><?php echo htmlspecialchars($telefono['texto']); ?></a>
                <?php endforeach; ?>
              </dd>
            </div>
            <div>
              <dt>WhatsApp</dt>
              <dd><a href="https://wa.me/<?php echo htmlspecialchars($datos['whatsapp']); ?>" target="_blank" rel="noopener"><?php echo htmlspecialchars($datos['telefonos'][0]['texto']); ?></a></dd>
            </div>
            <div>
              <?php /* CORRECCIÓN pendiente: el PDF dice ventas@; mientras el cliente confirma, va el correo que usa el sitio (01-PLAN §3). */ ?>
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

      <section class="contacto-servicios" aria-labelledby="servicios">
        <?php /* Los banners de los 5 servicios (00-QUE-PIDEN §3.2, Contacto). */ ?>
        <h2 id="servicios">Servicios especializados</h2>
        <?php idindustrial_banner([
          'pagina' => 'cableado',
          'titulo' => 'Cableado estructurado',
          'texto' => 'Voz y datos, fibra óptica, racks, sites y servidores.',
          'enlace' => 'Conoce nuestro servicio de cableado estructurado',
        ], $basePath); ?>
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
      </section>
    </div>
  </div>
</main>

<?php if ($estado && $estado['tipo'] === 'ok' && isset($estado['servicio'])): ?>
<?php /* 01-PLAN, paso 4: el envío confirmado se avisa al dataLayer; GTM lo toma cuando se prenda. */ ?>
<script>window.dataLayer = window.dataLayer || []; window.dataLayer.push(<?php echo json_encode(['event' => 'generate_lead', 'servicio' => $estado['servicio']], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?>);</script>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>

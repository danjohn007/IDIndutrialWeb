<?php
// Banners grandes que llevan de una página a otra, repartidos a lo largo del texto (pedido del
// cliente, 28-dic-2026). Para cambiar a dónde lleva cada página o en qué orden, solo se edita
// idindustrial_enlaces_orden(): la imagen, el alt, el botón y el acomodo salen solos.
//
// Cada página tiene cuatro lugares: idindustrial_enlace('alarmas', 1, $basePath), y luego 2, 3
// y 4. Un lugar sin destino en la lista no imprime nada.

require_once __DIR__ . '/paginas.php';

// Página => destinos, en el orden en que aparecen (de 1 a 4). Las claves son las de paginas.php.
function idindustrial_enlaces_orden(): array
{
  return [
    // Orden que mandó el cliente el 28-dic-2026.
    'alarmas' => ['contraincendios', 'cctv', 'control-accesos'],
    'contraincendios' => ['bitacora', 'cctv', 'alarmas'],
    'cctv' => ['cableado', 'control-accesos', 'bitacora'],
    'control-accesos' => ['reloj-checador', 'cctv', 'cableado'],
    'quienes-somos' => ['alarmas', 'cableado', 'contraincendios'],
    'reloj-checador' => ['cctv', 'cableado', 'quienes-somos'],

    // Los tres primeros, en el orden del PDF del 29-dic-2026. Ojo de Dios es una sección de la
    // misma página.
    'bitacora' => ['data-center', 'ojo-de-dios', 'alarmas', 'contraincendios'],

    // Estas dos no vinieron en su lista; las aprobó el 29-dic-2026.
    'cableado' => ['data-center', 'cctv', 'control-accesos'],
    'contacto' => ['quienes-somos', 'reloj-checador', 'bitacora'],
  ];
}

// Destino => texto del botón y sus imágenes. Con dos imágenes, las páginas que llevan al mismo
// destino se las turnan. 'lado' es dónde quedó el nombre dentro de la imagen: ahí va el botón.
// Las imágenes se hacen con docs/web-nueva/imagenes/ (1920 × 640, y 900 × 720 para celular).
function idindustrial_enlaces_destinos(): array
{
  return [
    'quienes-somos' => ['enlace' => 'Conoce quiénes somos', 'imagenes' => [
      ['archivo' => 'banner-ingenieria-obra-civil-queretaro', 'lado' => 'der', 'alt' => 'Ingeniería y obra civil: tres ingenieros con casco revisan un plano dentro de una nave industrial'],
    ]],
    'alarmas' => ['enlace' => 'Ver detección y alarmas', 'imagenes' => [
      ['archivo' => 'banner-detector-de-humo-queretaro', 'lado' => 'izq', 'alt' => 'Alarmas y detección de incendios: detector de humo de techo con humo debajo'],
      ['archivo' => 'banner-panel-alarma-contra-incendios-queretaro', 'lado' => 'der', 'alt' => 'Alarma contra incendios: panel de control montado en muro, con dos zonas señaladas'],
    ]],
    'control-accesos' => ['enlace' => 'Ver control de accesos', 'imagenes' => [
      ['archivo' => 'banner-control-de-accesos-torniquetes-queretaro', 'lado' => 'izq', 'alt' => 'Control de accesos: fila de torniquetes con lector en la entrada de una empresa'],
      ['archivo' => 'banner-control-de-acceso-vehicular-queretaro', 'lado' => 'der', 'alt' => 'Acceso vehicular: lector y pluma en la entrada de un estacionamiento'],
    ]],
    'reloj-checador' => ['enlace' => 'Ver reloj checador', 'imagenes' => [
      ['archivo' => 'banner-reloj-checador-queretaro', 'lado' => 'izq', 'alt' => 'Reloj checador: una persona pone el dedo en el lector y se ve su registro de entrada, comida y salida'],
    ]],
    'cctv' => ['enlace' => 'Ver CCTV industrial', 'imagenes' => [
      ['archivo' => 'banner-cctv-industrial-queretaro', 'lado' => 'izq', 'alt' => 'CCTV industrial: tres cámaras domo instaladas en la estructura de una nave'],
      ['archivo' => 'banner-monitoreo-camaras-seguridad-queretaro', 'lado' => 'der', 'alt' => 'Cámaras de seguridad: operador frente a las pantallas de un centro de monitoreo'],
    ]],
    'cableado' => ['enlace' => 'Ver cableado estructurado', 'imagenes' => [
      ['archivo' => 'banner-cableado-estructurado-queretaro', 'lado' => 'izq', 'alt' => 'Cableado estructurado: fila de racks con los cables amarillos peinados'],
      ['archivo' => 'banner-cableado-panel-de-parcheo-queretaro', 'lado' => 'der', 'alt' => 'Cableado estructurado: cables de red conectados a un panel de parcheo'],
    ]],
    'contraincendios' => ['enlace' => 'Ver sistemas contra incendios', 'imagenes' => [
      ['archivo' => 'banner-mitigacion-de-incendios-queretaro', 'lado' => 'izq', 'alt' => 'Mitigación de incendios: cilindros de agente limpio con sus válvulas y manómetros'],
      ['archivo' => 'banner-hidrantes-rociadores-queretaro', 'lado' => 'der', 'alt' => 'Hidrantes y rociadores: manguera enrollada en un gabinete contra incendios'],
    ]],
    'bitacora' => ['enlace' => 'Conoce Bitácora ID', 'imagenes' => [
      ['archivo' => 'banner-bitacora-id-app', 'lado' => 'izq', 'alt' => 'Bitácora ID: ilustración de la app con el estado de las solicitudes, junto a un supervisor con casco'],
    ]],
    'ojo-de-dios' => ['enlace' => 'Conoce el Ojo de Dios', 'href' => '#ojo-de-dios', 'imagenes' => [
      ['archivo' => 'banner-ojo-de-dios-integracion-cctv', 'lado' => 'izq', 'alt' => 'Ojo de Dios: pantalla con las cámaras y los eventos de acceso de una planta'],
    ]],
    'data-center' => ['enlace' => 'Ver data centers y sites', 'imagenes' => [
      ['archivo' => 'banner-data-centers-sites-queretaro', 'lado' => 'izq', 'alt' => 'Data centers y sites: pasillo entre dos filas de racks'],
    ]],
  ];
}

// ¿La página ya lleva a ese destino con un banner grande? includes/banner.php lo usa para no
// repetir el mismo enlace con una tarjeta.
function idindustrial_enlaza(string $pagina, string $destino): bool
{
  return in_array($destino, idindustrial_enlaces_orden()[$pagina] ?? [], true);
}

function idindustrial_enlace(string $pagina, int $lugar, string $base): void
{
  $orden = idindustrial_enlaces_orden();
  $clave = $orden[$pagina][$lugar - 1] ?? null;
  if ($clave === null) {
    return;
  }

  $destino = idindustrial_enlaces_destinos()[$clave];
  $origenes = array_keys(array_filter($orden, static fn(array $destinos): bool => in_array($clave, $destinos, true)));
  $imagen = $destino['imagenes'][array_search($pagina, $origenes, true) % count($destino['imagenes'])];

  $ruta = $base . 'assets/img/' . $imagen['archivo'];
  // El acomodo se turna: a todo lo ancho, recargado a la derecha y recargado a la izquierda.
  $acomodo = ['ancho', 'derecha', 'izquierda'][($lugar - 1) % 3];
  ?>
      <aside class="enlace-franja enlace-franja--<?php echo $acomodo; ?> enlace-franja--texto-<?php echo $imagen['lado']; ?>">
        <div class="enlace-franja__marco">
          <picture>
            <source media="(max-width: 900px)" srcset="<?php echo htmlspecialchars($ruta); ?>-movil.webp" width="900" height="720">
            <img src="<?php echo htmlspecialchars($ruta); ?>.webp" srcset="<?php echo htmlspecialchars("$ruta-1024.webp 1024w, $ruta-1440.webp 1440w, $ruta.webp 1920w"); ?>" sizes="100vw" alt="<?php echo htmlspecialchars($imagen['alt']); ?>" width="1920" height="640" loading="lazy" decoding="async">
          </picture>
          <a class="enlace-franja__boton" href="<?php echo htmlspecialchars($destino['href'] ?? $base . idindustrial_ruta($clave)); ?>"><span><?php echo htmlspecialchars($destino['enlace']); ?></span></a>
        </div>
      </aside>
  <?php
}

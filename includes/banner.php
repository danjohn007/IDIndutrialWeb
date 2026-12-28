<?php
// Banner de enlace interno: imagen + texto en HTML + un enlace descriptivo a la sección
// (00-QUE-PIDEN §3.4). Va debajo o a un lado del párrafo que menciona el servicio.
//
//   idindustrial_banner([
//     'pagina' => 'control-accesos',          // clave de paginas.php
//     'imagen' => 'assets/img/control-acceso-tarjeta-rfid-nave-industrial.webp',   // opcional
//     'ancho'  => 1920, 'alto' => 500,
//     'alt'    => 'Control de acceso para naves industriales: lector de tarjeta RFID y pluma vehicular',
//     'titulo' => 'Control de acceso para naves industriales',
//     'texto'  => 'Biometría, tarjetas RFID y torniquetes integrados con CCTV.',   // opcional
//     'enlace' => 'Conoce nuestros sistemas de control de acceso biométrico',      // nunca «clic aquí»
//     'sizes'  => '(max-width: 860px) calc(100vw - 28px), 760px',                  // opcional
//     'en'     => $paginaActual,        // opcional: no sale si esa página ya lleva al mismo destino
//                                       // con un banner grande (includes/enlaces.php)
//     'ancla'  => 'alarma-incendios',   // opcional: id de una sección de la página de destino
//   ], $basePath);
//
// Si la página de destino no existe y no tiene 'mientras', el banner no se imprime: sale solo el
// día que la página exista. Sin imagen (faltan las de Rodrigo, 00-QUE-PIDEN §3.4), sale solo el
// texto.
//
// Si junto a la imagen existen versiones con el ancho al final (…-640.webp, …-1024.webp,
// …-1440.webp), entran solas al srcset (00-QUE-PIDEN §5, «Peso»).
//
// El título no es encabezado: un banner no cambia la jerarquía de H2 y H3 de la página.

require_once __DIR__ . '/paginas.php';
require_once __DIR__ . '/enlaces.php';

function idindustrial_banner(array $b, string $base): void
{
  $ruta = idindustrial_ruta($b['pagina']);
  if ($ruta === null || (isset($b['en']) && idindustrial_enlaza($b['en'], $b['pagina']))) {
    return;
  }

  $srcset = [];
  if (!empty($b['imagen'])) {
    $info = pathinfo($b['imagen']);
    foreach ([640, 1024, 1440] as $ancho) {
      $variante = $info['dirname'] . '/' . $info['filename'] . '-' . $ancho . '.' . $info['extension'];
      if (is_file(dirname(__DIR__) . '/' . $variante)) {
        $srcset[] = $base . $variante . ' ' . $ancho . 'w';
      }
    }
    if ($srcset) {
      $srcset[] = $base . $b['imagen'] . ' ' . $b['ancho'] . 'w';
    }
  }
  $sizes = $b['sizes'] ?? '(max-width: 1280px) calc(100vw - 40px), 1240px';
  // El ancla solo aplica a la página nueva: la de 'mientras' no tiene esas secciones.
  $ancla = !empty($b['ancla']) && $ruta === idindustrial_paginas()[$b['pagina']]['ruta'] ? '#' . $b['ancla'] : '';
  ?>
  <aside class="banner-enlace<?php echo empty($b['imagen']) ? ' banner-enlace--texto' : ''; ?>">
    <?php if (!empty($b['imagen'])): ?>
      <img src="<?php echo htmlspecialchars($base . $b['imagen']); ?>"<?php if ($srcset): ?> srcset="<?php echo htmlspecialchars(implode(', ', $srcset)); ?>" sizes="<?php echo htmlspecialchars($sizes); ?>"<?php endif; ?> alt="<?php echo htmlspecialchars($b['alt']); ?>" width="<?php echo (int) $b['ancho']; ?>" height="<?php echo (int) $b['alto']; ?>" loading="lazy" decoding="async">
    <?php endif; ?>
    <div class="banner-enlace__cuerpo">
      <p class="banner-enlace__titulo"><?php echo htmlspecialchars($b['titulo']); ?></p>
      <?php if (!empty($b['texto'])): ?>
        <p class="banner-enlace__texto"><?php echo htmlspecialchars($b['texto']); ?></p>
      <?php endif; ?>
      <a class="banner-enlace__enlace" href="<?php echo htmlspecialchars($base . $ruta . $ancla); ?>"><?php echo htmlspecialchars($b['enlace']); ?></a>
    </div>
  </aside>
  <?php
}

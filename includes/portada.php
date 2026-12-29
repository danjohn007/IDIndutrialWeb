<?php
// Imágenes propias de cada página de servicio: la primera es la portada y las demás van repartidas
// en el texto (pedido del cliente, 28-dic-2026: ya no van juntas en un carrusel). Solo Inicio
// conserva su carrusel, con su propio código.
//
//   $slides = [
//     ['imagen' => 'assets/img/….webp', 'titulo' => 'Infraestructura de voz y datos', 'alt' => 'Técnico…'],
//   ];
//   idindustrial_portada($slides[0], $basePath);
//   idindustrial_foto($slides[1], $basePath);     // dentro de una <section>, después de .banda__cuerpo
//
// 'titulo' va en HTML y no es encabezado. Las que traen su texto en la imagen llevan 'quemado' =>
// true: miden 1920 × 800 y el título solo se escribe en celular, donde el de la imagen no se lee.
// Las demás miden 1552 × 872. Todas tienen sus versiones -640, -1024 y -1440.

function idindustrial_imagen_propia(array $slide, string $base, string $sizes, string $carga): void
{
  [$ancho, $alto] = empty($slide['quemado']) ? [1552, 872] : [1920, 800];
  $srcset = [];
  foreach ([640, 1024, 1440] as $medida) {
    $srcset[] = $base . str_replace('.webp', '-' . $medida . '.webp', $slide['imagen']) . ' ' . $medida . 'w';
  }
  $srcset[] = $base . $slide['imagen'] . ' ' . $ancho . 'w';

  echo '<img src="' . htmlspecialchars($base . $slide['imagen']) . '" srcset="' . htmlspecialchars(implode(', ', $srcset))
    . '" sizes="' . $sizes . '" alt="' . htmlspecialchars($slide['alt']) . '" width="' . $ancho . '" height="' . $alto
    . '" ' . $carga . ' decoding="async">';
}

function idindustrial_portada(array $slide, string $base): void
{
  $conTitulo = empty($slide['quemado']) && !empty($slide['titulo']);
  ?>
  <div class="portada portada--foto portada--fija<?php echo $conTitulo ? ' portada--titulos' : ''; ?>">
    <?php idindustrial_imagen_propia($slide, $base, '100vw', 'fetchpriority="high"'); ?>
    <?php if ($conTitulo): ?>
      <p class="portada__titulo"><?php echo htmlspecialchars($slide['titulo']); ?></p>
    <?php endif; ?>
  </div>
  <?php
}

function idindustrial_foto(array $slide, string $base): void
{
  ?>
        <figure class="banda__foto<?php echo empty($slide['quemado']) ? '' : ' banda__foto--quemado'; ?>">
          <?php idindustrial_imagen_propia($slide, $base, '(max-width: 1248px) calc(100vw - 48px), 1200px', 'loading="lazy"'); ?>
          <?php if (!empty($slide['titulo'])): ?><figcaption><?php echo htmlspecialchars($slide['titulo']); ?></figcaption><?php endif; ?>
        </figure>
  <?php
}

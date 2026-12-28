<?php
// Portada con carrusel y título por imagen, para los slides sin texto en la foto (los 12 que mandó
// el cliente el 28-dic-2026, «Slides II Web ID industrial.docx»). Las portadas de CCTV, Control de
// accesos, Alarmas y Sistemas contraincendios siguen con su propio carrusel: su texto ya viene en
// la imagen.
//
//   idindustrial_portada([
//     ['imagen' => 'assets/img/….webp', 'titulo' => 'Infraestructura de voz y datos', 'alt' => 'Técnico…'],
//   ], 'Imágenes de cableado estructurado', $basePath);
//
// El título va en HTML y no es encabezado; el alt describe la foto, sin repetir el título.
// Cada imagen mide 1552 × 872 y tiene sus versiones -640, -1024 y -1440.

function idindustrial_portada(array $slides, string $etiqueta, string $base): void
{
  $total = count($slides);
  ?>
  <section class="portada portada--titulos" aria-label="<?php echo htmlspecialchars($etiqueta); ?>">
    <div class="container">
      <div class="portada__carrusel" data-carousel tabindex="0" aria-roledescription="carrusel" aria-label="<?php echo htmlspecialchars($etiqueta); ?>; usa las flechas del teclado para cambiar">
        <div class="portada__visor">
          <?php foreach ($slides as $i => $slide): ?>
            <?php
              $srcset = [];
              foreach ([640, 1024, 1440] as $ancho) {
                $srcset[] = $base . str_replace('.webp', '-' . $ancho . '.webp', $slide['imagen']) . ' ' . $ancho . 'w';
              }
              $srcset[] = $base . $slide['imagen'] . ' 1552w';
              // Solo se carga la primera; las demás, al llegar a ellas (main.js).
              $data = $i === 0 ? '' : 'data-';
            ?>
            <figure class="portada__slide<?php echo $i === 0 ? ' is-active' : ''; ?>" data-carousel-slide aria-roledescription="imagen" aria-label="<?php echo ($i + 1) . ' de ' . $total; ?>"<?php echo $i === 0 ? '' : ' aria-hidden="true"'; ?>>
              <img <?php echo $data; ?>src="<?php echo htmlspecialchars($base . $slide['imagen']); ?>" <?php echo $data; ?>srcset="<?php echo htmlspecialchars(implode(', ', $srcset)); ?>" sizes="100vw" alt="<?php echo htmlspecialchars($slide['alt']); ?>" width="1552" height="872"<?php echo $i === 0 ? ' fetchpriority="high"' : ''; ?> decoding="async">
              <figcaption class="portada__titulo"><?php echo htmlspecialchars($slide['titulo']); ?></figcaption>
            </figure>
          <?php endforeach; ?>
        </div>
        <div class="portada__controles">
          <button class="portada__flecha" type="button" data-carousel-prev aria-label="Imagen anterior"><span aria-hidden="true">‹</span></button>
          <?php for ($i = 0; $i < $total; $i++): ?>
            <button class="portada__punto<?php echo $i === 0 ? ' is-active' : ''; ?>" type="button" data-carousel-dot="<?php echo $i; ?>" aria-label="Ver imagen <?php echo $i + 1; ?>" aria-current="<?php echo $i === 0 ? 'true' : 'false'; ?>"></button>
          <?php endfor; ?>
          <button class="portada__flecha" type="button" data-carousel-next aria-label="Imagen siguiente"><span aria-hidden="true">›</span></button>
        </div>
      </div>
    </div>
  </section>
  <?php
}

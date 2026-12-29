<?php
// Imágenes que acompañan al texto (pedido del cliente, 29-dic-2026): van a un lado, no lo cortan.
// Se hacen con docs/web-nueva/imagenes/5-ilustraciones.py, y las pantallas de la app con 4-app.py.
//
//   idindustrial_ilustracion('camara-domo-ptz-queretaro', 'Cámara domo…', 'titulo', $basePath);
//
// Acomodos:
//   'titulo'         dentro de .banda__titulo, después del H2: llena la columna de la izquierda;
//   'lado'           dentro de .banda__cuerpo, antes del párrafo que acompaña: queda a la derecha y
//                    el texto la rodea;
//   'lado-izquierda' igual, del otro lado.
// En celular las tres van a todo lo ancho, entre el título y el texto o entre dos párrafos.

function idindustrial_ilustracion_img(string $archivo, string $alt, string $base, string $sizes, int $chica = 480): string
{
  $ruta = 'assets/img/' . $archivo;
  [$ancho, $alto] = getimagesize(dirname(__DIR__) . '/' . $ruta . '.webp');
  $srcset = $base . $ruta . '-' . $chica . '.webp ' . $chica . 'w, ' . $base . $ruta . '.webp ' . $ancho . 'w';

  return '<img src="' . htmlspecialchars($base . $ruta) . '.webp"' . ($ancho > $chica ? ' srcset="' . htmlspecialchars($srcset) . '" sizes="' . $sizes . '"' : '')
    . ' alt="' . htmlspecialchars($alt) . '" width="' . $ancho . '" height="' . $alto . '" loading="lazy" decoding="async">';
}

function idindustrial_ilustracion(string $archivo, string $alt, string $acomodo, string $base): void
{
  $sizes = $acomodo === 'titulo' ? '(max-width: 900px) calc(100vw - 48px), 440px' : '(max-width: 900px) calc(100vw - 48px), 320px';
  echo '<figure class="ilustra ilustra--' . $acomodo . '">' . idindustrial_ilustracion_img($archivo, $alt, $base, $sizes) . "</figure>\n";
}

// Una o dos pantallas de la app en su marco de teléfono: [['datos-por-equipo', 'Pantalla…'], …].
function idindustrial_telefonos(array $pantallas, string $acomodo, string $base): void
{
  echo '<div class="telefonos telefonos--' . $acomodo . (count($pantallas) > 1 ? ' telefonos--dos' : '') . '">';
  foreach ($pantallas as [$pantalla, $alt]) {
    echo '<figure class="telefono">' . idindustrial_ilustracion_img('app-bitacora-id-' . $pantalla, $alt, $base, '260px', 420) . '</figure>';
  }
  echo "</div>\n";
}

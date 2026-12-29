<?php
// Marcas y proveedores que se nombran en el sitio, con su enlace y su logo (pedido del cliente,
// 29-dic-2026). El logo es assets/img/marcas/<clave>.webp (480 × 200); sale del sitio oficial de la
// marca o del de Syscom, su distribuidor. La que no tiene archivo sale con su nombre.
//
//   idindustrial_marcas(['syscom', 'adises'], $basePath);

function idindustrial_marcas_lista(): array
{
  return [
    'adises' => ['nombre' => 'ADISES', 'sitio' => 'https://adises.com.mx/'],
    'syscom' => ['nombre' => 'SYSCOM', 'sitio' => 'https://www.syscom.mx/'],
    'hikvision' => ['nombre' => 'Hikvision', 'sitio' => 'https://www.hikvision.com/mx/'],
    'ubiquiti' => ['nombre' => 'Ubiquiti', 'sitio' => 'https://mx.store.ui.com/mx/es'],
    'charofil' => ['nombre' => 'CHAROFIL', 'sitio' => 'https://charofil.mx/'],
    // El documento decía «STIQ»; el cliente confirmó que es STI, la de sellos cortafuego (29-dic-2026).
    'sti' => ['nombre' => 'STI', 'sitio' => 'https://www.stifirestop.com/es-mx/'],
    // El documento decía «ET International», con enlace a una empresa de exposiciones; el cliente confirmó
    // que es CT Internacional, mayorista de cómputo (29-dic-2026). Su logo es el de su app.
    'ct-internacional' => ['nombre' => 'CT Internacional', 'sitio' => 'https://ctonline.mx/'],
    // panduit.com.mx, el del documento, ya no abre (29-dic-2026): va el que ya usa Cableado.
    'panduit' => ['nombre' => 'Panduit', 'sitio' => 'https://www.panduit.com/latam/es/products.html'],
    // erreka.mx, el del documento, es un dominio estacionado (29-dic-2026): va el sitio oficial de México.
    'erreka' => ['nombre' => 'ERREKA', 'sitio' => 'https://access.erreka.com/mx/'],
    'milwaukee' => ['nombre' => 'Milwaukee', 'sitio' => 'https://www.milwaukeetool.mx/'],
    'linkedpro' => ['nombre' => 'LinkedPro', 'sitio' => 'https://www.syscom.mx/products?query=linkedpro'],
    'zkteco' => ['nombre' => 'ZKTeco', 'sitio' => 'https://zktecolatinoamerica.com/'],
    // AccessPRO es marca de Syscom. accesspro.com.mx, el del documento, es un instalador de la Ciudad de
    // México con otro logo (29-dic-2026).
    'accesspro' => ['nombre' => 'AccessPro', 'sitio' => 'https://www.syscom.mx/brand_categories/accesspro'],
    'dormakaba' => ['nombre' => 'Dormakaba', 'sitio' => 'https://www.dormakaba.com/mx-es'],
    'hid' => ['nombre' => 'HID Global', 'sitio' => 'https://www.hidglobal.com/es'],
    'honeywell' => ['nombre' => 'Fire-Lite de Honeywell', 'sitio' => 'https://buildings.honeywell.com/us/en/brands/our-brands/firelite'],
    'hikfire' => ['nombre' => 'HikFire de Hikvision', 'sitio' => 'https://www.hikvision.com/mx/', 'logo' => 'hikvision'],
    'hochiki' => ['nombre' => 'Hochiki', 'sitio' => 'https://www.hochikiamerica.com/'],
    'bosch' => ['nombre' => 'Bosch', 'sitio' => 'https://www.boschbuildingtechnologies.com/lifesafetysystems/en/'],
  ];
}

// La ficha blanca con el logo. El nombre va escrito aparte, así que el alt queda vacío.
function idindustrial_marca_logo(string $clave, string $base): string
{
  $archivo = 'assets/img/marcas/' . (idindustrial_marcas_lista()[$clave]['logo'] ?? $clave) . '.webp';
  if (!is_file(dirname(__DIR__) . '/' . $archivo)) {
    return '';
  }
  return '<img class="marca__logo" src="' . htmlspecialchars($base . $archivo) . '" alt="" width="480" height="200" loading="lazy" decoding="async">';
}

function idindustrial_marcas(array $claves, string $base): void
{
  $lista = idindustrial_marcas_lista();
  echo '<ul class="marcas">';
  foreach ($claves as $clave) {
    $marca = $lista[$clave];
    $logo = idindustrial_marca_logo($clave, $base);
    $dentro = $logo . '<span class="marca__nombre">' . htmlspecialchars($marca['nombre']) . '</span>';
    $clase = 'marca' . ($logo === '' ? ' marca--sin-logo' : '');
    echo '<li>' . ($marca['sitio']
      ? '<a class="' . $clase . '" href="' . htmlspecialchars($marca['sitio']) . '" target="_blank" rel="noopener">' . $dentro . '</a>'
      : '<div class="' . $clase . '">' . $dentro . '</div>') . '</li>';
  }
  echo "</ul>\n";
}

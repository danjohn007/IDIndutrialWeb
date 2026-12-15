<?php
// Las páginas del sitio nuevo y su URL (00-QUE-PIDEN §3.1): el menú, los banners y el botón de
// cotizar las sacan de aquí. 'ruta' es la URL nueva, desde la raíz y con / final. 'mientras' es a
// dónde se lleva mientras esa página no exista en el repo (la página de hoy o un ancla de
// Inicio); se quita en el paso 5 de 01-PLAN, cuando ya estén todas.

function idindustrial_paginas(): array
{
  return [
    'inicio' => ['nombre' => 'Inicio', 'ruta' => ''],
    'quienes-somos' => ['nombre' => 'Quiénes somos', 'ruta' => 'dro-director-responsable-obra-queretaro/', 'mientras' => '#quienes-somos'],
    'alarmas' => ['nombre' => 'Alarmas incendio', 'ruta' => 'sistema-alarma-deteccion-incendios-queretaro/', 'mientras' => 'deteccion-y-mitigacion-de-incendios-industriales-queretaro/'],
    'control-accesos' => ['nombre' => 'Control de accesos', 'ruta' => 'control-de-acceso-empresarial-queretaro/'],
    // Reloj checador no tiene 'mientras': la página de hoy que lo cubría redirige a Control de
    // accesos. Hasta que exista, no sale en el menú ni en banners.
    'reloj-checador' => ['nombre' => 'Reloj checador', 'ruta' => 'control-acceso-reloj-checador/'],
    'cctv' => ['nombre' => 'CCTV industrial', 'ruta' => 'instalacion-camaras-seguridad-queretaro/'],
    'cableado' => ['nombre' => 'Cableado estructurado', 'ruta' => 'industriales/cableado-estructurado-queretaro/'],
    'contraincendios' => ['nombre' => 'Sistemas contraincendios', 'ruta' => 'sistemas-contra-incendios-queretaro/', 'mientras' => 'deteccion-y-mitigacion-de-incendios-industriales-queretaro/'],
    'bitacora' => ['nombre' => 'Bitácora ID', 'ruta' => 'bitacora-id/', 'mientras' => '#bitacora-id'],
    'contacto' => ['nombre' => 'Contacto', 'ruta' => 'contacto/', 'mientras' => '#cotizacion'],
    // Sin menú: se llega por banners y por el pie. No tiene 'mientras': sus banners no salen
    // hasta que la página exista.
    'data-center' => ['nombre' => 'Design & Build Data Centers', 'ruta' => 'design-build-data-center-queretaro/'],
  ];
}

// Ruta de una página, desde la raíz: la nueva si ya existe, si no la de 'mientras'. null si no
// existe y no tiene a dónde llevar.
function idindustrial_ruta(string $clave): ?string
{
  $pagina = idindustrial_paginas()[$clave];
  if ($pagina['ruta'] === '' || is_file(dirname(__DIR__) . '/' . $pagina['ruta'] . 'index.php')) {
    return $pagina['ruta'];
  }
  return $pagina['mientras'] ?? null;
}

// Enlace del botón «Cotizar» con el servicio ya elegido. El formulario vive hoy en Inicio (se abre
// solo con ?servicio=); cuando exista /contacto/, irá ahí. $servicio es una clave de
// $serviceParamMap en index.php (cctv, accesos, cableado, incendios…).
function idindustrial_enlace_cotizar(string $base, string $servicio): string
{
  $destino = is_file(dirname(__DIR__) . '/contacto/index.php') ? 'contacto/' : '';
  return $base . $destino . '?servicio=' . rawurlencode($servicio);
}

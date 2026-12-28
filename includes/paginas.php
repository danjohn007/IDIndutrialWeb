<?php
// Las páginas del sitio nuevo y su URL (00-QUE-PIDEN §3.1): el menú, los banners y el botón de
// cotizar las sacan de aquí. 'ruta' es la URL, desde la raíz y con / final. Ya existen todas;
// 'mientras' (a dónde llevar si una página no existiera) se quitó en el paso 5 de 01-PLAN, pero
// idindustrial_ruta() lo sigue aceptando.

function idindustrial_paginas(): array
{
  return [
    'inicio' => ['nombre' => 'Inicio', 'ruta' => ''],
    'quienes-somos' => ['nombre' => 'Quiénes somos', 'ruta' => 'dro-director-responsable-obra-queretaro/'],
    'alarmas' => ['nombre' => 'Alarmas incendio', 'ruta' => 'sistema-alarma-deteccion-incendios-queretaro/'],
    'control-accesos' => ['nombre' => 'Control de accesos', 'ruta' => 'control-de-acceso-empresarial-queretaro/'],
    'reloj-checador' => ['nombre' => 'Reloj checador', 'ruta' => 'control-acceso-reloj-checador/'],
    'cctv' => ['nombre' => 'CCTV industrial', 'ruta' => 'instalacion-camaras-seguridad-queretaro/'],
    'cableado' => ['nombre' => 'Cableado estructurado', 'ruta' => 'industriales/cableado-estructurado-queretaro/'],
    'contraincendios' => ['nombre' => 'Sistemas contraincendios', 'ruta' => 'sistemas-contra-incendios-queretaro/'],
    'bitacora' => ['nombre' => 'Bitácora ID', 'ruta' => 'bitacora-id/'],
    'contacto' => ['nombre' => 'Contacto', 'ruta' => 'design-build-data-center-queretaro/'],
    // La misma página que Contacto (el PDF las trae juntas): los banners usan este nombre.
    'data-center' => ['nombre' => 'Design & Build Data Centers', 'ruta' => 'design-build-data-center-queretaro/'],
  ];
}

// El menú de 00-QUE-PIDEN §3.1: cada página con sus subpáginas. Lo usan la barra de arriba y el
// pie, que por corrección del cliente (22-dic-2026) es igual al menú.
function idindustrial_menu(): array
{
  return [
    'inicio' => [],
    'quienes-somos' => [],
    'alarmas' => [],
    'control-accesos' => ['reloj-checador'],
    'cctv' => [],
    'cableado' => [],
    'contraincendios' => [],
    'bitacora' => [],
    'contacto' => [],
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

// Enlace del botón «Cotizar» con el servicio ya elegido: el formulario de Contacto. $servicio
// es una clave de idindustrial_cotizacion_servicios() en includes/cotizacion.php (cctv,
// accesos, cableado…). Inicio redirige aquí sus enlaces viejos /?servicio=….
function idindustrial_enlace_cotizar(string $base, string $servicio): string
{
  return $base . idindustrial_ruta('contacto') . '?servicio=' . rawurlencode($servicio) . '#solicitud';
}

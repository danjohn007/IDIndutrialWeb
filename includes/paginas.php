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
    'bitacora' => ['nombre' => 'Bitácora ID', 'ruta' => 'programa-interno-proteccion-civil-queretaro/'],
    'contacto' => ['nombre' => 'Contacto', 'ruta' => 'design-build-data-center-queretaro/'],
    // La página en inglés (cliente, 29-dic-2026).
    'ingles' => ['nombre' => 'English', 'ruta' => 'industrial-fire-protection-systems-mexico/'],
    // La misma página que Contacto (el PDF las trae juntas): los banners usan este nombre.
    'data-center' => ['nombre' => 'Design & Build Data Centers', 'ruta' => 'design-build-data-center-queretaro/'],
  ];
}

// Nombre de una página en el menú y en el pie. $idioma es el de la página que se está viendo.
function idindustrial_nombre(string $clave, string $idioma = 'es-MX'): string
{
  $ingles = [
    'inicio' => 'Home',
    'quienes-somos' => 'About us',
    'alarmas' => 'Fire alarms',
    'control-accesos' => 'Access control',
    'reloj-checador' => 'Time clocks',
    'cctv' => 'Industrial CCTV',
    'cableado' => 'Structured cabling',
    'contraincendios' => 'Fire suppression',
    'contacto' => 'Contact',
  ];

  return ($idioma === 'en' ? $ingles[$clave] ?? null : null) ?? idindustrial_paginas()[$clave]['nombre'];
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
    'ingles' => [],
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

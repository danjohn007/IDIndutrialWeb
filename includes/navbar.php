<?php
require_once __DIR__ . '/datos.php';
require_once __DIR__ . '/paginas.php';
$datos = idindustrial_datos();
$assetBase = $basePath ?? '';
$currentPath = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '', '/');
$clientPortalHref = $assetBase . 'crm/portal';

// El menú de 00-QUE-PIDEN §3.1: cada página con sus subpáginas. Nombres y URL, en paginas.php.
$menu = [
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

function idindustrial_menu_enlace(string $clave, string $base, string $currentPath): string
{
  $ruta = idindustrial_ruta($clave) ?? '';
  $href = $base . $ruta;
  if ($href === '') {
    $href = './';
  }
  $activo = $ruta !== '' && $ruta[0] !== '#'
    ? trim($ruta, '/') === $currentPath
    : $ruta === '' && $currentPath === '';

  return '<a href="' . htmlspecialchars($href) . '"'
    . ($activo ? ' class="is-active" aria-current="page"' : '')
    . '>' . htmlspecialchars(idindustrial_paginas()[$clave]['nombre']) . '</a>';
}
?>

<header class="site-header" data-header>
  <nav class="nav container" aria-label="Mapa de navegación principal">
    <a class="brand" href="<?php echo htmlspecialchars($assetBase !== '' ? $assetBase : './'); ?>" aria-label="ID Industrial inicio">
      <img src="<?php echo htmlspecialchars($assetBase); ?>assets/img/logo-idindustrial-small.webp" alt="ID Industrial" width="280" height="74" fetchpriority="high" decoding="async">
    </a>
    <button class="nav-toggle" type="button" aria-label="Abrir menú de navegación" aria-controls="main-menu" aria-expanded="false" data-nav-toggle>
      <span></span>
      <span></span>
      <span></span>
    </button>
    <div class="nav-menu" id="main-menu" data-nav-menu>
      <?php foreach ($menu as $clave => $submenu): ?>
        <?php $submenu = array_filter($submenu, static fn(string $sub): bool => idindustrial_ruta($sub) !== null); ?>
        <?php echo idindustrial_menu_enlace($clave, $assetBase, $currentPath); ?>
        <?php if ($submenu): ?>
          <div class="nav-dropdown nav-dropdown--flecha" data-dropdown>
            <button class="nav-dropdown__button" type="button" aria-expanded="false" aria-controls="submenu-<?php echo $clave; ?>" aria-label="Más de <?php echo htmlspecialchars(idindustrial_paginas()[$clave]['nombre']); ?>" data-dropdown-toggle>
              <span aria-hidden="true"></span>
            </button>
            <div class="nav-dropdown__menu" id="submenu-<?php echo $clave; ?>" data-dropdown-menu>
              <?php foreach ($submenu as $subclave): ?>
                <?php echo idindustrial_menu_enlace($subclave, $assetBase, $currentPath); ?>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>

      <a class="nav-client-entry" href="<?php echo htmlspecialchars($clientPortalHref); ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 11V8a7 7 0 0 1 14 0v3"/><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M12 15v2"/></svg>
        <span><small>Portal Bitácora ID</small><strong>Iniciar sesión</strong></span>
      </a>

      <div class="nav-menu__contact">
        <span>Atención directa</span>
        <strong><?php echo htmlspecialchars($datos['telefonos'][0]['texto']); ?></strong>
      </div>
    </div>
    <a class="nav-cta nav-client-login" href="<?php echo htmlspecialchars($clientPortalHref); ?>" aria-label="Iniciar sesión en el portal de clientes">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 11V8a7 7 0 0 1 14 0v3"/><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M12 15v2"/></svg>
      <span>Acceso clientes</span>
    </a>
  </nav>
</header>

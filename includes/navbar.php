<?php
require_once __DIR__ . '/datos.php';
$datos = idindustrial_datos();
$assetBase = $basePath ?? '';
$currentPath = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '', '/');
$clientPortalHref = $assetBase . 'crm/portal';

// El menú de 00-QUE-PIDEN §3.1. 'ruta' es la URL nueva, desde la raíz. 'mientras' es a dónde
// lleva mientras esa página no exista en el repo; se quita en el paso 5 de 01-PLAN, cuando ya
// estén todas.
$menu = [
  ['label' => 'Inicio', 'ruta' => ''],
  ['label' => 'Quiénes somos', 'ruta' => 'dro-director-responsable-obra-queretaro/', 'mientras' => '#quienes-somos'],
  ['label' => 'Alarmas incendio', 'ruta' => 'sistema-alarma-deteccion-incendios-queretaro/', 'mientras' => 'deteccion-y-mitigacion-de-incendios-industriales-queretaro/'],
  [
    'label' => 'Control de accesos',
    'ruta' => 'control-de-acceso-empresarial-queretaro/',
    'mientras' => 'control-de-acceso-de-personal-queretaro/',
    'submenu' => [
      ['label' => 'Reloj checador', 'ruta' => 'control-acceso-reloj-checador/', 'mientras' => 'control-de-acceso-de-personal-queretaro/'],
    ],
  ],
  ['label' => 'CCTV industrial', 'ruta' => 'instalacion-camaras-seguridad-queretaro/', 'mientras' => 'instalacion-camaras-seguridad-industrial-queretaro/'],
  ['label' => 'Cableado estructurado', 'ruta' => 'industriales/cableado-estructurado-queretaro/'],
  ['label' => 'Sistemas contraincendios', 'ruta' => 'sistemas-contra-incendios-queretaro/', 'mientras' => 'deteccion-y-mitigacion-de-incendios-industriales-queretaro/'],
  ['label' => 'Bitácora ID', 'ruta' => 'bitacora-id/', 'mientras' => '#bitacora-id'],
  ['label' => 'Contacto', 'ruta' => 'contacto/', 'mientras' => '#cotizacion'],
];

// Ruta de destino de un elemento: la nueva si ya existe su página, si no la de 'mientras'.
function idindustrial_menu_ruta(array $item): string
{
  $raiz = dirname(__DIR__) . '/';
  if ($item['ruta'] === '' || !isset($item['mientras']) || is_file($raiz . $item['ruta'] . 'index.php')) {
    return $item['ruta'];
  }
  return $item['mientras'];
}

function idindustrial_menu_enlace(array $item, string $base, string $currentPath): string
{
  $ruta = idindustrial_menu_ruta($item);
  $href = $base . $ruta;
  if ($href === '') {
    $href = './';
  }
  $activo = $ruta !== '' && $ruta[0] !== '#'
    ? trim($ruta, '/') === $currentPath
    : $ruta === '' && $currentPath === '';

  return '<a href="' . htmlspecialchars($href) . '"'
    . ($activo ? ' class="is-active" aria-current="page"' : '')
    . '>' . htmlspecialchars($item['label']) . '</a>';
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
      <?php foreach ($menu as $i => $item): ?>
        <?php echo idindustrial_menu_enlace($item, $assetBase, $currentPath); ?>
        <?php if (!empty($item['submenu'])): ?>
          <div class="nav-dropdown nav-dropdown--flecha" data-dropdown>
            <button class="nav-dropdown__button" type="button" aria-expanded="false" aria-controls="submenu-<?php echo $i; ?>" aria-label="Más de <?php echo htmlspecialchars($item['label']); ?>" data-dropdown-toggle>
              <span aria-hidden="true"></span>
            </button>
            <div class="nav-dropdown__menu" id="submenu-<?php echo $i; ?>" data-dropdown-menu>
              <?php foreach ($item['submenu'] as $subitem): ?>
                <?php echo idindustrial_menu_enlace($subitem, $assetBase, $currentPath); ?>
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

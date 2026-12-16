<?php
// Página 404 (01-PLAN, paso 3; 00-QUE-PIDEN §6: «Página 404 propia que regrese código 404 de
// verdad»). La sirve Apache con «ErrorDocument 404 /404.php» del .htaccess y, en local, router.php.
// Puede salir en cualquier URL y a cualquier profundidad: por eso las rutas van desde la raíz
// ($basePath = '/'). Sin canonical, con noindex y fuera del sitemap. No hay texto del cliente para
// esta página: el suyo está en docs/web-nueva/correcciones/404.md, para aprobar.
http_response_code(404);

$basePath = '/';
$assetUrlBase = 'https://idindustrial.com.mx/';
$indexable = false;

$title = 'Página no encontrada | ID Industrial';
$description = 'La página que buscas no existe o cambió de dirección.';

require_once __DIR__ . '/includes/datos.php';
require_once __DIR__ . '/includes/paginas.php';

// Todas las secciones del sitio, en el orden de paginas.php, menos Inicio y Contacto (van en los
// botones).
$secciones = [];
foreach (idindustrial_paginas() as $clave => $pagina) {
  $ruta = idindustrial_ruta($clave);
  if ($clave === 'inicio' || $clave === 'contacto' || $ruta === null || $ruta === '' || $ruta[0] === '#') {
    continue;
  }
  $secciones[] = [$pagina['nombre'], $basePath . $ruta];
}

include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/navbar.php';
?>

<main id="inicio" class="servicio">
  <section class="servicio-intro servicio-intro--sin-portada">
    <div class="container servicio-intro__contenido">
      <p class="eyebrow">Error 404</p>
      <h1>No encontramos esta página</h1>
      <p>La dirección no existe o cambió. Puedes volver al inicio, ir a una de las secciones del sitio o escribirnos.</p>
      <div class="servicio-intro__acciones">
        <a class="button button--primary" href="<?php echo htmlspecialchars($basePath); ?>">Ir al inicio</a>
        <a class="button button--ghost" href="<?php echo htmlspecialchars($basePath . idindustrial_ruta('contacto')); ?>">Contacto</a>
      </div>
    </div>
  </section>

  <div class="servicio-cuerpo">
    <div class="container">
      <article class="servicio-articulo">
        <section aria-labelledby="secciones">
          <h2 id="secciones">Secciones del sitio</h2>
          <ul class="servicio-lista-columnas">
            <?php foreach ($secciones as [$nombre, $href]): ?>
              <li><a href="<?php echo htmlspecialchars($href); ?>"><?php echo htmlspecialchars($nombre); ?></a></li>
            <?php endforeach; ?>
          </ul>
        </section>
      </article>
    </div>
  </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

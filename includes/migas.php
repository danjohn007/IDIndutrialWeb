<?php
// Migas de pan: las visibles y su BreadcrumbList salen del mismo arreglo, para que digan lo mismo
// (00-QUE-PIDEN §4.3). La página define $migas antes de incluir head.php:
//
//   $migas = [
//     ['nombre' => 'Inicio', 'ruta' => ''],
//     ['nombre' => 'Sistemas contra incendios'],   // la página actual, sin ruta
//   ];
//
// head.php agrega el BreadcrumbList al JSON-LD, con @id "<canonical>#breadcrumb", y la página
// imprime las visibles con idindustrial_migas($migas, $basePath) arriba del H1. Inicio no lleva migas.

function idindustrial_migas_jsonld(array $migas, string $urlPagina): array
{
  $base = idindustrial_datos()['url'];
  $elementos = [];
  foreach (array_values($migas) as $i => $miga) {
    $elemento = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $miga['nombre']];
    if (isset($miga['ruta'])) {
      $elemento['item'] = $base . $miga['ruta'];
    }
    $elementos[] = $elemento;
  }

  return [
    '@type' => 'BreadcrumbList',
    '@id' => $urlPagina . '#breadcrumb',
    'itemListElement' => $elementos,
  ];
}

function idindustrial_migas(array $migas, string $base): void
{
  $ultima = count($migas) - 1;
  ?>
  <nav class="migas" aria-label="<?php echo ($GLOBALS['idioma'] ?? '') === 'en' ? 'Breadcrumb' : 'Migas de pan'; ?>">
    <ol>
      <?php foreach (array_values($migas) as $i => $miga): ?>
        <?php if ($i === $ultima): ?>
          <li><span aria-current="page"><?php echo htmlspecialchars($miga['nombre']); ?></span></li>
        <?php elseif (isset($miga['ruta'])): ?>
          <li><a href="<?php echo htmlspecialchars($base . $miga['ruta']); ?>"><?php echo htmlspecialchars($miga['nombre']); ?></a></li>
        <?php else: ?>
          <li><span><?php echo htmlspecialchars($miga['nombre']); ?></span></li>
        <?php endif; ?>
      <?php endforeach; ?>
    </ol>
  </nav>
  <?php
}

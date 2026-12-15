<?php
/*
 * Índice «En esta página» de una página larga. Se arma con los H2 que tienen id, leídos del HTML
 * ya generado, para que el índice nunca repita a mano los encabezados. En la página:
 *
 *   ob_start();
 *   (el artículo, con <h2 id="vms">…</h2>)
 *   $articulo = ob_get_clean();
 *   idindustrial_indice($articulo);   // imprime el índice
 *   echo $articulo;
 *
 * Un H2 sin id (por ejemplo, el de una tarjeta) no entra al índice. En escritorio va abierto, a un
 * lado; en celular empieza cerrado para no empujar el contenido (sin JavaScript, abierto).
 */

function idindustrial_indice(string $html): void
{
  preg_match_all('#<h2 id="([^"]+)"[^>]*>(.*?)</h2>#s', $html, $encontrados, PREG_SET_ORDER);
  if (!$encontrados) {
    return;
  }
  ?>
  <nav class="indice" aria-labelledby="indice-titulo">
    <details class="indice__desplegable" open>
      <summary id="indice-titulo">En esta página</summary>
      <ol>
        <?php foreach ($encontrados as [, $id, $texto]): ?>
          <li><a href="#<?php echo htmlspecialchars($id); ?>"><?php echo trim(strip_tags($texto)); ?></a></li>
        <?php endforeach; ?>
      </ol>
    </details>
    <script>if (matchMedia('(max-width: 1100px)').matches) document.currentScript.previousElementSibling.removeAttribute('open');</script>
  </nav>
  <?php
}

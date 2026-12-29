# Cableado estructurado: cambios al texto del PDF, para aprobar

Página: `https://idindustrial.com.mx/industriales/cableado-estructurado-queretaro/` (la misma URL de
hoy).
Fuente: «SEO & GEO Cableado estructurado Querétaro Nov 2026.pdf». Requisitos no revisó este PDF; se
aplicaron sus mismos criterios (00-QUE-PIDEN §3.2).

El texto de la página es el del PDF, palabra por palabra. Estos son los únicos cambios. En el
código, cada cambio lleva un comentario `CORRECCIÓN`.

| # | En el PDF | En la página | Por qué | ¿Aprobado? |
|---|---|---|---|---|
| 1 | Title: «Cableado estructurado, nodos de red, IDF’s, voz y datos en Querétaro» | «Cableado estructurado en Querétaro \| ID Industrial» | Sin marca y con «IDF’s». | |
| 2 | Description: «…racks, sites, servidores, CCTV para naves industriales…» | «…racks, sites, servidores y CCTV para naves industriales…» | Faltaba la «y» del último elemento. | |
| 3 | H1 en mayúsculas | «Cableado estructurado en Querétaro» | Sin mayúsculas sostenidas en el HTML. | |
| 4 | «SOLUCIONES TÉCNICAS PARA PROYECTOS DE ALTA COMPLEJIDAD» e «INGENIERÍA DE REDES, FIBRA ÓPTICA Y CONECTIVIDAD INDUSTRIAL», sin etiqueta | La primera como antetítulo (se ve en mayúsculas por CSS) y la segunda como H2 | Abren una sección. | |
| 5 | «Experiencia demostrable en infraestructura tecnológica para empresas», sin etiqueta | H2 | Abre una sección. | |
| 6 | H2 «Cotización de cableado estructurado, fibra óptica, sites, data centers Querétaro» | «…sites y data centers en Querétaro» | Faltaban la «y» y el «en». | |
| 7 | «En la información de proveeduría compartida por ID Industrial destacan SYSCOM (https://www.syscom.mx), CHAROFIL y Panduit, además de LinkedPRO y otros proveedores de infraestructura.» | «Trabajamos con SYSCOM, CHAROFIL y Panduit, además de LinkedPRO y otros proveedores de infraestructura.» | Era redacción interna. | |
| 8 | «Panduit (…) & LinkedPRO (…) proveedores oficiales de ID Industrial.» | «Panduit y LinkedPRO son proveedores de ID Industrial.» | La frase no tenía verbo, y «oficiales» necesita respaldo. Si hay una constancia de distribuidor, se regresa. | |
| 9 | Direcciones escritas en el texto (CHAROFIL, SYSCOM, Panduit, LinkedPRO) | Cada nombre es el enlace; la dirección ya no se escribe | Un enlace se lee mejor con su nombre. Todos abren (revisado el 15-dic-2026). El de LinkedPRO venía partido en dos renglones; unido, funciona. | |
| 10 | Clientes en mayúsculas: «POLLUX BY ACCENTURE», «SIT MOBEL & CONVA», «DAECHANG», «AB MEXCO» | «Pollux by Accenture», «Sitmobel & Conva», «Daechang», «AB Mexco» | Igual que en CCTV y Control de accesos. | |
| 11 | Las ligas de cada cliente escritas junto al nombre | Un enlace «Sitio de…» o «Ubicación de…» en su ficha | Igual que en CCTV. Todas abren. | |
| 12 | «Contamos con experiencia en instalación de sistemas contra incendios en naves industriales, edificios, hospitales, oficinas corporativas y centros de investigación.» | «…en naves industriales, edificios y oficinas corporativas.» | Requisitos: ningún proyecto respalda hospitales ni centros de investigación (lo mismo se corrigió en Sistemas contraincendios). | |
| 13 | Las líneas «CTA: …» | Enlaces o botones con el mismo texto, que abren el formulario de cotización (el de fibra, con «Fibra óptica» ya elegido) | Son instrucciones de diseño, no texto. | |

## Preguntas abiertas

- **Imágenes (resuelto el 28-dic-2026).** Llegaron los 3 slides; van con los nombres del PDF. Los
  títulos venían en mayúsculas y van en minúsculas. El slide 2 dice «racks, servidores, sites,
  minisplits», pero su nombre de archivo es de fibra óptica: ¿se queda?
- **Clientes.** ¿Hay permiso para publicar Pollux by Accenture, Sitmobel & Conva, Daechang, AB
  Mexco y PSSL? El enlace de Pollux lleva a su sitio de Brasil.
- **Proveedores.** ¿ID Industrial es distribuidor autorizado de Panduit o LinkedPRO? Si sí, se
  puede decir con su constancia.

## Qué se agregó (no cambia el texto)

- Migas de pan (Inicio › Cableado estructurado), índice «En esta página» y fecha.
- Botón de WhatsApp junto al de cotizar. El cierre repite el botón del inicio.
- Banners a CCTV (imagen 13 de §5) y a Control de accesos (imagen 17). El de Design & Build de data
  centers ya está puesto en la sección de racks y sites, pero solo sale cuando exista esa página.
- Datos estructurados: `WebPage`, `Service` y `BreadcrumbList`. Sin imagen principal mientras no
  haya portada.
- La página de hoy se reemplazó completa. Se fueron sus textos que no están en el PDF, entre ellos
  «+20 años de experiencia» y las preguntas con FAQPage.

## 29-dic-2026

- **Logos.** Los componentes y sus proveedores llevan su logo, con el mismo enlace. Lo pidió el cliente.
- **5 imágenes más**, junto al texto. No cambia ninguna palabra.

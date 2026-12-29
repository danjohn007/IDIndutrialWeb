# Design & Build Data Centers: cambios al texto del PDF, para aprobar

Página: `https://idindustrial.com.mx/design-build-data-center-queretaro/` (es «Contacto» en el
menú y en el pie; también se llega por los banners).
Fuente: «SEO & GEO Contacto ID industrial Design & Build Data Center Querétaro Nov 2026.pdf». Desde
el 28-dic-2026 va completo en esta página; los cambios del bloque de contacto, en `contacto.md`.
Requisitos no revisó este PDF; se aplicaron sus mismos criterios (00-QUE-PIDEN §3.2).

El texto de la página es el del PDF, palabra por palabra. Estos son los únicos cambios. En el
código, cada cambio lleva un comentario `CORRECCIÓN`.

| # | En el PDF | En la página | Por qué | ¿Aprobado? |
|---|---|---|---|---|
| 1 | Title: «Proveedores confiables Design Build Data Centers en Querétaro» | «Design & Build de data centers en Querétaro \| ID Industrial» | Requisitos: la marca al final del title (00-QUE-PIDEN §3.2). | |
| 2 | H1 «DESIGN BUILD DATA CENTERS QUERÉTARO» | «Design build data centers Querétaro» | El tamaño y las mayúsculas se dan con CSS. | |
| 3 | El bloque «Hablemos de tu Proyecto» y «¿Ya eres cliente?», después de la introducción | En el mismo lugar que en el PDF (del 15 al 28-dic-2026 estuvo en `/contacto/`) | Luis, 28-dic-2026: una sola página, como en el PDF. Sus cambios de texto, en `contacto.md`. | |
| 3b | «Alcances que pueden evaluarse…» como H3 | H2 | Queda después del bloque de contacto, que tiene sus propios H2. | |
| 4 | «Necesito que se haga un estudio completo de confiabilidad del sistema eléctrico para una instalación grande de data center. ¿Alguien puede recomendar una firma de ingeniería que pueda hacerlo?» | «¿Qué firma de ingeniería puede hacer un estudio completo de confiabilidad del sistema eléctrico para una instalación grande de data center?» | Las preguntas de foro se escriben como pregunta neutral (00-QUE-PIDEN §3.2). La respuesta no cambia. | |
| 5 | «…al dimensionar un generador/UPS para un cuarto de datos y oficinas?» | «…un generador y un UPS…» | La diagonal es una nota de redacción. | |
| 6 | «¿Cómo dimensionaron las necesidades de suministro eléctrico para un Data Center?» | «¿Cómo se dimensionan las necesidades de suministro eléctrico para un data center?» | Pregunta de foro (§3.2). | |
| 7 | «¿Alguien tiene consejos o una lista de verificación para gestionar el cableado…?» | «¿Hay una lista de verificación para gestionar el cableado…?» | Pregunta de foro (§3.2). La respuesta sigue empezando con «Sí.». | |
| 8 | «¿Cuál es el costo del cableado y la colocación de nodo para datos? Necesitamos realizar 47 nodos; el más largo es de 50 metros aproximadamente.» | Pregunta: «¿Cuál es el costo del cableado y la colocación de nodos para datos?». Abajo: «Ejemplo: 47 nodos; el más largo, de 50 metros aproximadamente.» | Pregunta de foro (§3.2); «nodo» → «nodos». El ejemplo se queda porque la respuesta habla de esos 47 nodos. | |
| 9 | «Busco empresas que construyan DATA CENTERS en México.» | «¿Cómo elegir empresas que construyan data centers en México?» | Pregunta de foro (§3.2). La respuesta empieza «Para seleccionar empresas…». | |
| 10 | «Buscamos empresa constructora de data center calificado contratista design-build con experiencia comprobada en centros de datos.» | «¿Cómo contratar una constructora design-build de data centers con experiencia comprobada?» | Pregunta de foro (§3.2). La respuesta empieza «Para contratar una empresa design-build…». | |
| 11 | «¿Alguien podría proporcionar una lista de verificación de pruebas para data center?» | «¿Qué debe incluir una lista de verificación de pruebas para data center?» | Pregunta de foro (§3.2). | |
| 12 | «Necesitaría una lista de verificación de pruebas de migración de data center, ya que soy nuevo en la migración de data centers.» | «¿Qué debe incluir una lista de verificación de pruebas de migración de data center?» | Pregunta de foro (§3.2). | |
| 13 | Las 11 preguntas sueltas, sin etiqueta | Encabezado de su sección: H3 bajo un H2; H4 cuando la pregunta está dentro de un H3 (materiales, subestación y las dos de UPS) | 00-QUE-PIDEN §3.2. Sin datos estructurados de FAQ (Requisitos). | |
| 14 | Los grupos de los dos checklists («Infraestructura eléctrica», «Antes de la migración»…), como renglones sueltos | Una tarjeta por grupo, con su nombre como H4 | Para que se lean como grupos. | |
| 15 | El bloque de cierre «¿Tienes un proyecto de construcción, ampliación o modernización de un Data Center?», sin etiqueta | H2 con ese texto | Abre una sección. | |
| 16 | «CTA principal: Cotizar proyecto Data Center» / «CTA secundario: Agendar levantamiento técnico» | Botón «Cotizar proyecto Data Center» (arriba y al final) y enlace «Agendar levantamiento técnico» a Contacto | Son instrucciones de diseño. | |
| 17 | Las demás líneas «CTA: …» | Botón (evaluación del alcance y evaluación preliminar) o enlace (requerimientos eléctricos, cableado, commissioning) con el mismo texto, sin el punto final | Igual. El de cableado abre el formulario con «Cableado estructurado». | |
| 18 | La lista final de «Servicios especializados» | Cada servicio con un banner a su página; «Servidores y sites en Qro» con un enlace a la sección de racks y sites de Cableado | 00-QUE-PIDEN §3.2 (banners). | |
| 19 | Ejemplo de JSON-LD con `"url": "https://idindustrial.com.mx/construccion-data-center/"` | La URL de la página; el proveedor se cita por `@id` | 00-QUE-PIDEN §3.2 y §4. | |
| 20 | «Integración con HVAC y sistemas de control cuando corresponda.» | Se quita | El cliente pidió «nada de HVAC». El enfriamiento del propio centro de datos se queda. | Cliente, 29-dic-2026 |

## Preguntas abiertas

- ~~**Formulario.**~~ Resuelto: el formulario de Contacto ya tiene «Centro de Datos» y los botones
  de esta página lo abren con esa opción.
- **Imágenes (28-dic-2026).** Llegaron los 3 slides; van con los nombres del PDF, sin acentos y con
  guiones. Falta la tabla de 12 imágenes del final del PDF.
- ~~**Menú.**~~ Resuelto: es la página de «Contacto» del menú.

## Qué se agregó

- **Pie:** «Design & Build Data Centers» en Especializaciones.
- **Banners que ya salen:** al existir la página aparecen los banners hacia aquí en Cableado,
  Sistemas contraincendios y CCTV.
- **Estilo:** los H4 (preguntas dentro de un H3 y grupos de checklist).

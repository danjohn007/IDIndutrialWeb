# Alarmas incendio: cambios al texto del PDF, para aprobar

Página: `https://idindustrial.com.mx/sistema-alarma-deteccion-incendios-queretaro/`
Fuente: «Detección de Incendios ID industrial Nov2026.pdf».

El texto de la página es el del PDF, palabra por palabra. Estos son los únicos cambios. En el
código, cada cambio lleva un comentario `CORRECCIÓN`.

| # | En el PDF | En la página | Por qué | ¿Aprobado? |
|---|---|---|---|---|
| 1 | Title: «Sistemas de detección de incendios en Querétaro \| Alarmas para naves industriales» (81 caracteres) | «Sistemas de detección de incendios en Querétaro \| ID Industrial» | Google corta a unos 60. | |
| 2 | Description: «Sistemas de detección de incendios en nave industrial, hospital, corporativos en Querétaro. Expertos instalación alarmas contraincendio.» | «Ingeniería e instalación de sistemas de detección y alarma contra incendios para naves industriales, hospitales y corporativos en Querétaro.» | Requisitos: la frase del PDF está sin redactar. | |
| 3 | «Ingeniería, instalación y monitoreo inteligente…» como H2 justo debajo del H1 | El mismo texto como subtítulo (párrafo), no como H2 | Es un subtítulo, no abre una sección. | |
| 4 | «Trabajamos y estamos certificados con marcas como Fire-Lite de Honeywell…» | «Trabajamos con marcas como Fire-Lite de Honeywell…» | Requisitos: la certificación no está respaldada. Si existe, se vuelve a poner con su constancia. | |
| 5 | Botón: «Cotizar sistema contra incendios» | «Cotizar sistema de detección y alarma contra incendios» | 00-QUE-PIDEN §3.3: «sistemas contra incendios» es de la otra página (Sistemas contraincendios). | |
| 6 | «Empresa instaladora de sistemas contra incendios en Querétaro» sin etiqueta | H2 «Empresa instaladora de sistemas de detección y alarma contra incendios en Querétaro» | Abre una sección; y §3.3. | |
| 7 | H2 «Ingeniería e instalación de sistemas contra incendios para proyectos corporativos» | «…de sistemas de detección y alarma contra incendios…» | §3.3. | |
| 8 | H3 «Servicios de ingeniería e instalación de ID industrial Querétaro.» | «…de ID Industrial Querétaro», sin punto | El nombre va con mayúscula; un título no lleva punto. | |
| 9 | «…app Bitácora ID (Disponible para iOS & Android).» | «…app Bitácora ID (disponible para iOS y Android).» | Minúscula dentro del paréntesis; «y» en vez de «&». | |
| 10 | H2 «Instalación de Sistemas Contra Incendios en Querétaro y el Bajío» | «Instalación de sistemas de detección y alarma contra incendios en Querétaro y el Bajío» | Sin mayúscula en cada palabra; y §3.3. | |
| 11 | H2 «Sistemas contra incendios para naves industriales, hospitales y corporativos» y los H3 «Sistemas contra incendios para hospitales…» e «Instalación de sistemas contra incendios para universidades…» | «Sistemas de detección y alarma contra incendios…» en los tres | §3.3. | |
| 12 | «¿Cuál es la mejor empresa instalando sistemas de detección y alarma contra incendios en hospitales, universidades y corporativos en construcción en Querétaro?» | «¿Qué experiencia tiene ID Industrial en hospitales, universidades y corporativos?» (la respuesta no cambia) | Requisitos: la empresa no puede responder que es «la mejor». | |
| 13 | «Contamos con un amplio portafolio de clientes y proyectos desarrollados.» | «Estos son algunos de los proyectos que hemos desarrollado:» | Requisitos: «amplio portafolio» no tiene respaldo; la página muestra un solo proyecto. | |
| 14 | «…las soluciones consideradas en el portafolio del PDF se encuentran Honeywell…» | «…las soluciones que consideramos se encuentran Honeywell…» | «el PDF» es texto interno del documento de trabajo. | |
| 15 | «Entre las marcas mencionadas en el documento de referencia se encuentran Johnson Controls…» | «Entre las marcas que maneja se encuentran Johnson Controls…» | Igual: texto interno. | |
| 16 | H2 «Bitácora ID para el seguimiento operativo de sistemas contra incendios» | «…de sistemas de detección y alarma contra incendios» | §3.3. | |
| 17 | H2 «Planos, Memorias Técnicas y Documentación de Instalaciones Contra Incendios» | «Planos, memorias técnicas y documentación de instalaciones contra incendios» | Sin mayúscula en cada palabra. | |
| 18 | Las líneas «CTA: …» y «CTA FINAL: …» | Enlaces o botones con el mismo texto, que abren el formulario de cotización; el «CTA FINAL» es el H2 del cierre | Son instrucciones de diseño, no texto. | |

## Preguntas abiertas

- **Imágenes.** El PDF da 20 nombres de imagen (sección 4) pero no las imágenes. La portada usa
  las 3 de 00-QUE-PIDEN §5 (7, 8 y 9). La 9 («Hospitales, edificios corporativos y oficinas»)
  muestra un gabinete de hidrante y extintores, no un equipo de detección: ¿se cambia?
- **Samsung EA.** ¿Hay permiso para publicar el nombre del cliente? Hasta que se confirme, el
  plan (01-PLAN §3) dice no publicar clientes nuevos.
- **Bitácora ID en iOS y Android.** Igual que ID human: se deja «disponible para iOS y Android»
  por decisión de Luis (15-dic-2026). Revisar antes de subir el sitio.
- **Marcas de proveedores.** La página dice qué marcas manejan Syscom y ADISES. Conviene que
  compras lo confirme.

## Qué se agregó (no cambia el texto)

- Migas de pan (Inicio › Alarmas incendio), índice «En esta página» y fecha.
- Botón de WhatsApp junto al de cotizar.
- La ficha comparativa de PhotoBeam como tabla; en celular se lee como fichas.
- Banners a Sistemas contraincendios (imagen 23 de §5), a Control de accesos (imagen 18, a su
  sección de alarmas) y a Bitácora ID (imagen 21).
- Datos estructurados: `WebPage`, `Service` (Querétaro y el Bajío) y `BreadcrumbList`.

## 29-dic-2026

- **Logos.** Los proveedores (Syscom, ADISES) y las marcas (Fire-Lite de Honeywell, HikFire, Hochiki y Bosch) llevan su logo, con el mismo enlace. Lo pidió el cliente.
- **5 imágenes más**, junto al texto. No cambia ninguna palabra.

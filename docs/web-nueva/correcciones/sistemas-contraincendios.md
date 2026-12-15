# Sistemas contraincendios: cambios al texto del PDF, para aprobar

Página: `https://idindustrial.com.mx/sistemas-contra-incendios-queretaro/`
Fuente: «SEO & GEO Sistemas mitigación de incendios Querétaro Nov 2026.pdf».

El texto de la página es el del PDF, palabra por palabra. Estos son los únicos cambios. En el
código, cada cambio lleva un comentario `CORRECCIÓN`.

| # | En el PDF | En la página | Por qué | ¿Aprobado? |
|---|---|---|---|---|
| 1 | Title: «Sistemas contra incendios en Querétaro \| Ingeniería e Instalación» (66 caracteres) | «Sistemas contra incendios en Querétaro \| ID Industrial» | Requisitos: la marca al final del title. | |
| 2 | Description sin punto final | Con punto final | Requisitos. | |
| 3 | NFPA 13, 14, 20 y 25 y la NOM-002-STPS-2010 sin enlace | Cada norma enlaza a su fuente oficial (nfpa.org y el DOF). El texto no cambia | Requisitos: citar la fuente. Los enlaces abren (revisado el 15-dic-2026). | |
| 4 | «La NOM-002-STPS-2010 contempla… simulacros al menos dos veces al año» | Sin cambio | Requisitos pedía validarlo: el numeral 5.7 de la NOM-002 (DOF, 9-dic-2010) dice «al menos dos veces al año para aquellos con riesgo de incendio alto». Es correcto. | |
| 5 | «ID Industrial cuenta con experiencia en instalaciones para hospitales y edificios, además de proyectos industriales y corporativos.» | «ID Industrial desarrolla propuestas para hospitales y edificios, además de proyectos industriales y corporativos.» | Requisitos: ningún proyecto de hospital la respalda. Si hay uno, se agrega y se regresa la frase. | |
| 6 | Seis H3 de ciudades con una línea cada uno (Querétaro y El Marqués, Parque Industrial Querétaro, Colón, San Juan del Río, Celaya y Salamanca, San José Iturbide y San Miguel de Allende) | Una lista de fichas con el mismo texto, sin H3 | Requisitos: juntarlas o darles contenido. Si el cliente escribe más de cada ciudad, vuelven a ser H3. | |
| 7 | Las líneas «CTA 1» a «CTA 10» y «Botón: …» | La frase del CTA en negritas y el botón con su texto; los CTA sin «Botón:» son enlaces o botones con la misma frase. Todos abren el formulario de cotización | Son instrucciones de diseño, no texto. | |
| 8 | «¿Necesitas un diseño de sistema ESFR…?» y «¿Tu data center necesita cotizar…?» sin etiqueta | La pregunta en negritas y su respuesta en el mismo párrafo | No son secciones. | |

## Preguntas abiertas

- **Imágenes.** El PDF pide 15 fotos («Imagen:» y «Nombre SEO:»). Solo hay 2: la de oficinas
  (imagen 12 de §5, en la portada) y la del ingeniero frente al tablero (imagen 23, que es el banner
  que otras páginas usan para llegar aquí). Faltan las otras 13: ESFR, hidrantes, cuarto de bombas,
  data center con agentes gaseosos, hospital, universidad, almacén, cotización, brigada,
  mantenimiento, Bitácora ID en celular, equipo en obra y parque industrial. El slide 3 debía ser de
  data center; la imagen que llegó es de oficinas.
- **CTA 7.** Los CTA saltan del 6 al 8. ¿Falta una sección?
- **Clientes.** ¿Hay permiso para publicar Samsung EA, Daechang y Hansol Technics?
- **Demostración de Bitácora ID.** El formulario no tiene la opción «Bitácora ID». Mientras,
  «Solicita una demostración de Bitácora ID» abre el formulario con «Smart Factories / IoT».
- **Bitácora ID en iOS y Android.** Igual que en Alarmas y Reloj checador: se deja por decisión de
  Luis (15-dic-2026). Revisar antes de subir el sitio.

## Qué se agregó (no cambia el texto)

- Migas de pan (Inicio › Sistemas contra incendios), índice «En esta página» y fecha.
- Botón de WhatsApp junto al de cotizar. El cierre repite el botón del inicio («Cotizar proyecto
  industrial»): el PDF no le pone uno.
- Banners a Alarmas incendio (imagen 20 de §5) y a Bitácora ID (imagen 25). El de Design & Build
  de data centers (imagen 24) ya está en la sección de agentes gaseosos, pero solo sale cuando exista
  esa página.
- Datos estructurados: `WebPage`, `Service` (las 8 ciudades que la página menciona) y
  `BreadcrumbList`, como en 00-QUE-PIDEN §4.3.
- La página de hoy, `/deteccion-y-mitigacion-de-incendios-industriales-queretaro/`, se borró y
  redirige aquí (301). El pie ahora tiene dos enlaces: Sistemas contra incendios y Detección y
  alarma de incendios.

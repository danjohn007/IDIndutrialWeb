# Quiénes somos / DRO: cambios al texto del PDF, para aprobar

Página: `https://idindustrial.com.mx/dro-director-responsable-obra-queretaro/` (en el menú,
«Quiénes somos»).
Fuente: «SEO & GEO Quienes somos ID industrial DRO Querétaro Nov 2026.pdf». Requisitos no revisó
este PDF; se aplicaron sus mismos criterios (00-QUE-PIDEN §3.2).

El texto de la página es el del PDF, palabra por palabra. Estos son los únicos cambios. En el
código, cada cambio lleva un comentario `CORRECCIÓN`.

| # | En el PDF | En la página | Por qué | ¿Aprobado? |
|---|---|---|---|---|
| 1 | URL `dro-director-reponsable-obra-queretaro` | `/dro-director-responsable-obra-queretaro/` | Le faltaba una «s» (00-QUE-PIDEN §3.1). | |
| 2 | Title: «DRO Director responsable de obra Querétaro \| Obra civil industrial» (66 caracteres) | «DRO y obra civil industrial en Querétaro \| ID Industrial» | Requisitos: la marca al final del title. | |
| 3 | El bloque «Quiénes Somos — ID Industrial / Ingeniería con solvencia técnica. Proyectos terminados y comprobables.», sin etiqueta | H2 «Quiénes somos: ingeniería con solvencia técnica» y «Proyectos terminados y comprobables.» en negritas | Abre una sección (00-QUE-PIDEN §3.2). | |
| 4 | «Por qué somos un proveedor confiable: 20+ años de experiencia \|6 especialidades \| Cobertura Querétaro y Bajío» | «Por qué somos un proveedor confiable: 6 especialidades · Cobertura Querétaro y Bajío» | «20+ años» no tiene respaldo (01-PLAN §3). «6 especialidades» ya lo publica el sitio hoy. | |
| 5 | «2. Portafolio 100% comprobable» | «2. Portafolio comprobable» | El «100 %» no tiene respaldo. | |
| 6 | «5. App móvil exclusiva para gestión de TIC's» | «…gestión de TIC» | Plurales de siglas sin apóstrofo. | |
| 7 | «Nuestro proceso: Levantamiento y diagnóstico → Ingeniería y propuesta → …» | Lista numerada con los mismos 5 pasos | Las flechas no se leen bien en celular ni con lector de pantalla. | |
| 8 | «Número de registro proporcionado: R19-004» | «Número de registro: R19-004» | «proporcionado» es una nota de quien armó el PDF. | |
| 9 | Nueve preguntas sueltas en negritas («¿Cuál es el precio por m2…?», «¿Quién hace mecánica de suelos?» y otras) | Cada una como H3 dentro de su H2 | 00-QUE-PIDEN §3.2. Sin datos estructurados de FAQ (Requisitos). | |
| 10 | «m2» | «m²» | Como en el resto del PDF. | |
| 11 | «…del Estado de Querétaro (CICQ)» sin punto final | Con punto final | Errata. | |
| 12 | «¿Buscas/busco DRO para tramitar vistos buenos…?» | «¿Buscas un DRO para tramitar vistos buenos…?» | La diagonal es una nota de redacción. | |
| 13 | «¿Cuánto costaría una bodega/nave industrial de 200 m²?» | «…una bodega o nave industrial de 200 m²?» | Igual; la respuesta ya dice «bodega o nave industrial». | |
| 14 | «Los servicios de ingeniería civil y construcción, robustecen las soluciones… a sus clientes» | Sin la coma entre sujeto y verbo, y con punto final | Errata. | |
| 15 | Las líneas «Enlace interno: sección especializada de…» | Un banner con enlace a cada página (Cableado, Sistemas contraincendios, Alarmas incendio, Control de accesos y CCTV) | Son instrucciones de diseño, no texto. | |
| 16 | «CTA: Solicita información sobre disponibilidad y alcance de servicios de DRO en Querétaro.» | Botón con el mismo texto, arriba, junto al DRO y al final | Abre el formulario con «Otro»: no hay opción de DRO ni de obra civil. | |

## Preguntas abiertas

- **Registro del DRO.** No encontré el registro R19-004 de Henoch Raso Ríos en una fuente pública.
  El PDF dice «Padrón: Colegio de Ingenieros Civiles del Estado de Querétaro (CICQ)»; en el
  municipio de Querétaro, el padrón de DRO lo lleva Desarrollo Urbano. ¿Qué padrón es y hay un
  enlace para verificarlo? Si lo hay, se enlaza: es el dato de más peso de la página.
- **«6 especialidades».** El párrafo de arriba enumera 7 (cableado estructurado, fibra óptica, CCTV,
  control de accesos, detección de incendios, SCADA e IIoT). ¿Cuáles son las 6?
- **Clientes.** ¿Hay permiso para publicar los 13 de «Portafolio comprobable»? Además, «Deadong
  HEMEX», «Global Daechang» y «PSSL Seguridad» se escriben distinto que en otras páginas («Daechang»,
  «PSSL»). ¿Cuál es el nombre correcto?
- **H3 en inglés.** «Industrial warehouse construction» desentona en una página en español
  (00-QUE-PIDEN). Se marcó como inglés para los lectores de pantalla. ¿Se queda?
- **Palabras clave sin preposición.** «Cálculo estructural nave industrial», «El análisis estructural
  centros comerciales…», «La construcción nave industrial…», «La construcción centro comercial…» y
  «Corresponsable seguridad estructural QRO» están escritas como búsquedas, sin «de» ni «para». Se
  dejaron como vienen; Google entiende la versión con preposición igual de bien y se lee mejor.
- **Imágenes.** El PDF da el texto de 3 slides («Ingenieros hablando con ingenieros»,
  «Infraestructura que se entrega con planos», «Los colegas respondemos después de la entrega») y
  10 nombres de imagen con su ALT, pero no las imágenes. Mientras, la página empieza sin portada.

## Qué se agregó (no cambia el texto)

- Migas de pan (Inicio › Quiénes somos), índice «En esta página» y fecha.
- Botón de WhatsApp junto al de información.
- Los datos del DRO en una ficha.
- Datos estructurados: `AboutPage`, `Service`, `Person` (Henoch Raso Ríos, solo con lo que se ve:
  nombre, cargo, registro y CICQ, y `worksFor` → la empresa) y `BreadcrumbList`.
- El menú «Quiénes somos» ya lleva a esta página (antes, a la sección de Inicio).

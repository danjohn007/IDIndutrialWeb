# Reloj checador (ID human): cambios al texto del PDF, para aprobar

Página: `https://idindustrial.com.mx/control-acceso-reloj-checador/`
Fuente: «SEO & GEO ID human.pdf».

El texto de la página es el del PDF, palabra por palabra. Estos son los únicos cambios. En el
código, cada cambio lleva un comentario `CORRECCIÓN`.

| # | En el PDF | En la página | Por qué | ¿Aprobado? |
|---|---|---|---|---|
| 1 | URL sin `/` final | `…/control-acceso-reloj-checador/`; sin `/`, redirige (301) | Requisitos: el mismo formato en URL, canonical y sitemap. | |
| 2 | Title: «Control de acceso, reloj checador y registro electrónico de asistencia. Nueva ley 2027» (85 caracteres) | «Control de acceso y reloj checador \| ID Industrial» | Google corta a unos 60. | |
| 3 | Description: «…Integra el registro electrónico de jornada laboral, cumple nueva ley 2027» | «…Integra el registro electrónico de jornada laboral que pide la nueva ley 2027.» | La misma página dice que instalar un equipo por sí solo no garantiza el cumplimiento. | |
| 4 | «…la jornada laboral de los colaboradores» (sin punto) | Con punto final | Errata. | |
| 5 | «ID industrial ofrece una solución con su app (disponible para iOS & Android) \_ID human\_, poder -a un costo accesible- cumplir con el registro electrónico de jornada laboral de cuadrillas, personal de logística, in-house's, repartidores, demostradoras, vendedores, representantes comerciales, solicita un demo aquí» | «ID Industrial ofrece una solución con su app **ID human** (disponible para iOS y Android) para poder, a un costo accesible, cumplir con el registro electrónico de jornada laboral de cuadrillas, personal de logística, personal in-house, repartidores, demostradoras, vendedores y representantes comerciales. Solicita un demo de ID human aquí.» | La frase está rota. Solo se arregló la sintaxis. El enlace lleva a `https://idhuman.online/sistema/`, que ya abre (revisado el 15-dic-2026). | |
| 6 | El enlace al decreto como dirección (`https://dof.gob.mx/…#gsc.tab=0`) | El enlace con el nombre del decreto: «Decreto por el que se reforman, adicionan y derogan diversas disposiciones de la Ley Federal del Trabajo, en materia de reducción de la jornada laboral (DOF, 1 de mayo de 2026)» | Un enlace se lee mejor con su nombre. El nombre es el título que publica el DOF. | |
| 7 | «No necesitas implementar todo desde el primer día» sin etiqueta, y las etapas en mayúsculas | H2, con las 5 etapas como H3 | 00-QUE-PIDEN §3.2. | |
| 8 | «4. APP MÓVIL Y CHATBOT DE WHATSAPP» | «Etapa 4. App móvil y chatbot de WhatsApp» | Las otras cuatro dicen «Etapa». | |
| 9 | Etiquetas en mayúsculas sobre algunos H2 («LA NUEVA OBLIGACIÓN…», «REGISTRO DE ASISTENCIA…», etc.) | El mismo texto en minúsculas, como antetítulo (se ve en mayúsculas por CSS) | Requisitos: sin mayúsculas sostenidas en el HTML. | |
| 10 | «PREGUNTAS FRECUENTES» y 6 preguntas como H2 | «Preguntas frecuentes» como H2 y las 6 preguntas como H3 | Jerarquía (00-QUE-PIDEN §3.2). Sin datos estructurados de FAQ (Requisitos). | |
| 11 | «Revisa tu infraestructura antes de invertir en un sistema nuevo» sin etiqueta | H2 del cierre | Igual que en Control de accesos. | |
| 12 | Las líneas «CTA: …» | Botones con el mismo texto, que abren el formulario de cotización | Son instrucciones de diseño, no texto. | |
| 13 | «¿Es obligatorio aunque tenga 1 o 2 trabajadores?» y su respuesta, en «¿Qué significa esta obligación para tu infraestructura actual?» | Se quitó | Lo pidió el cliente el 28-dic-2026. | Sí |

## Preguntas abiertas

- **Imágenes (resuelto el 28-dic-2026).** Llegaron los 3 slides; van con los nombres del PDF. Los
  títulos venían en mayúsculas y van en minúsculas.
- **ID human en iOS y Android (resuelta el 15-dic-2026).** Todavía no está en App Store ni en
  Google Play: está en desarrollo. Luis decidió dejar «(disponible para iOS y Android)» para que
  la página quede lista. Revisar que ya esté publicada antes de subir el sitio.
- **Texto legal.** La página cita el artículo 132, fracción XXXIV, y el 994, fracción IV Bis, de la
  Ley Federal del Trabajo, y una multa de 250 a 5,000 UMA. Conviene que alguien del lado legal lo
  confirme contra el decreto.

## Qué se agregó (no cambia el texto)

- Migas de pan (Inicio › Control de accesos › Reloj checador), índice «En esta página» y fecha.
- Botón de WhatsApp junto al de cotizar.
- Banner a Control de accesos (imagen 19 de §5).
- Datos estructurados: `WebPage`, `Service` y `BreadcrumbList`. Sin `SoftwareApplication` para ID
  human: no tiene ficha propia en la página (00-QUE-PIDEN §4.1).

# CCTV: cambios al texto del PDF, para aprobar

Página: `https://idindustrial.com.mx/instalacion-camaras-seguridad-queretaro/`
Fuente: «SEO & GEO Instalación de cámaras de seguridad Querétaro Nov 2026.pdf».

El texto de la página es el del PDF, palabra por palabra. Estos son los únicos cambios. Cada uno
sale del documento de Requisitos o de revisar los enlaces del PDF. En el código, cada cambio lleva
un comentario `CORRECCIÓN`.

| # | En el PDF | En la página | Por qué | ¿Aprobado? |
|---|---|---|---|---|
| 1 | H1: «Instalación de Cámaras de Seguridad Querétaro» | «Instalación de cámaras de seguridad en Querétaro» | Requisitos: falta «en». Las mayúsculas van como en el resto de los títulos. | |
| 2 | «realizar un levantammiento» | «realizar un levantamiento» | Errata. | |
| 3 | Un H3 y un párrafo por cada uno de los 15 parques industriales | Una tabla: parque, qué atendemos y enlace a Google Maps | Requisitos: 15 bloques casi iguales parecen páginas de relleno para buscadores. El texto de cada parque es el mismo del PDF. | |
| 4 | Bernardo Quintana: `maps.app.goo.gl/GwyWgEbC6VL75Uzk7` | Búsqueda de Google Maps «Parque Industrial Bernardo Quintana, El Marqués, Querétaro» | El enlace del PDF abre el Parque Industrial FINSA. | |
| 5 | Kaizen: `maps.app.goo.gl/62WFeeMN3V3e4xBf8` | Búsqueda de Google Maps «Parque Industrial Kaizen, Colón, Querétaro» | Es el mismo enlace de Aeropark Colón y abre Aeropark. | |
| 6 | Sitmobel & Conva: `maps.app.goo.gl/d4XAtx71eZ4B79DcA` | Sin enlace | Es el mismo enlace de Pollux y abre Pollux. Si nos mandan el bueno, se agrega. | |
| 7 | Nombres de imagen con mayúsculas y acentos (`camaras-seguridad-con-IA.webp`, `Instalación-de-cámaras-seguridad-Parque-Industrial-Querétaro.webp`) | `camaras-seguridad-con-ia.webp`, `instalacion-camaras-seguridad-parque-industrial-queretaro.webp` | Requisitos: en una URL, minúsculas y sin acentos. | |
| 8 | Proveedores: solo el nombre con su enlace | Cada uno con su logo y el mismo enlace | Pedido del cliente, 29-dic-2026. | |
| 9 | Panduit: `panduit.com.mx` | `panduit.com/latam/es/products.html` | El del PDF ya no abre. Es el mismo que usa Cableado. | |
| 10 | ERREKA: `erreka.mx` | `access.erreka.com/mx/`, con su logo | El dominio del PDF está estacionado: abre publicidad. El nuevo es el sitio oficial en México, con planta en El Marqués; Luis lo encontró. | |
| 11 | «STIQ», sin enlace | «STI», con su logo y `stifirestop.com/es-mx/` | Errata: el cliente confirmó que es STI (Specified Technologies), la de sellos cortafuego. | Cliente, 29-dic-2026 |

## Preguntas abiertas

- **ET International.** El PDF la enlaza a `etglobal.com`, que es una empresa de exposiciones: se dejó
  como venía, sin logo. `etinternational.ae` tampoco es: vende refacciones para turbinas de gas, en
  Dubái. El cliente dice que les compra servidores y equipo de cómputo: puede ser **CT Internacional**
  (`ctonline.mx`), mayorista mexicano con sucursal en Querétaro. ¿Es esa?
- **Novotech Aeropuerto I y Novotech Aeropuerto.** El PDF trae los dos como parques distintos. El
  enlace del segundo abre «NOVOTECH SI NOW Aeropuerto». ¿Son dos parques, o es el mismo? Si es el
  mismo, se queda una sola fila.
- **Parque Industrial La Montaña y Zulú Aeropark** están en las palabras clave del PDF, pero no
  tienen sección. No se agregaron: ¿se escribe su texto o se quedan fuera?
- **Imágenes con el texto quemado.** Los 3 slides traen el título dentro de la imagen; en celular se
  lee muy chico y los buscadores no lo leen. Con las versiones sin texto, el título va en HTML.

## Qué se agregó (no cambia el texto)

- Migas de pan (Inicio › CCTV industrial), índice «En esta página» y fecha de actualización.
- Botones «Solicitar cotización de CCTV» (abre el formulario con CCTV ya elegido) y WhatsApp.
- Dos banners a otras secciones: Control de accesos y Cableado estructurado. El de Data Center
  aparece solo el día que exista su página.
- Datos estructurados para Google: `WebPage`, `Service` y `BreadcrumbList`. Sin preguntas
  frecuentes marcadas (Requisitos).
- La URL vieja, `/instalacion-camaras-seguridad-industrial-queretaro/`, redirige a la nueva (301).

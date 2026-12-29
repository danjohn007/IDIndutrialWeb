# Plan del 29 de diciembre de 2026

Lo que pidió el cliente el 28 y el 29 de diciembre, en dos partes. Las dos quedaron
hechas el 29-dic-2026 y van en un solo paquete para cPanel, con su commit
en `web-nueva`. Las reglas son las de [01-PLAN.md](01-PLAN.md) §1.

| # | Lo que pidió | Parte | Estado |
|---|---|---|---|
| 1 | Bitácora ID: cambiar todo el contenido por el del PDF nuevo | 1 | Hecho; falta que el cliente apruebe las correcciones |
| 2 | Bitácora ID: más pantallas de la app, con las capturas nuevas en lugar de las que estaban | 1 | Hecho: 8 pantallas |
| 3 | Página nueva en inglés, con su PDF | 1 | Hecho; falta que el cliente apruebe las correcciones |
| 4 | Logos en los listados de marcas, no solo el enlace | 1 | Hecho: 14 logos; 4 marcas van con su nombre |
| 5 | 5 imágenes más en cada sección, junto al texto y sin cortarlo | 2 | Hecho: 45 imágenes |

Fuentes: «SEO & GEO Bitácora ID programa interno de protección civil.pdf», «SEO & GEO Industrial
Fire Protection.pdf» y las 15 capturas de la app del 29-dic.

## Parte 1

### 1. Bitácora ID, contenido nuevo

- **URL:** `/programa-interno-proteccion-civil-queretaro/`. El PDF la trae con `.html`; todas las del
  sitio terminan en `/`. Redirigen a ella con 301: la misma con `.html` o sin `/`, y `/bitacora-id/`
  en todas sus formas. Cambian menú, pie, banners, canonical y sitemap; en el menú sigue diciendo
  «Bitácora ID».
- **Texto:** el del PDF, completo, con sus H1, H2 y H3. Las correcciones, en
  `correcciones/bitacora-id.md`.
- **Slides:** el 1 es la portada; el 2 y el 3 van repartidos en la página con su texto y su botón.
  El cliente pidió el 28-dic que solo Inicio tenga carrusel.
- **Banners**, en el orden del PDF: Data Center, Ojo de Dios (lleva a su sección, en la misma página)
  y Alarmas. Se conserva además el de Mitigación. A CCTV se llega desde la sección Ojo de Dios.
- **Se conservan** de la página anterior las tiendas de la app y «¿Ya eres cliente?», que lleva al
  portal.
- **JSON-LD:** `WebPage`, `Service` y `SoftwareApplication`. `Organization` y `WebSite` ya están en
  Inicio y se citan por `@id`.

### 2. Pantallas de la app

Las 3 láminas de la tienda se quitan. Entran las capturas nuevas, en un marco de teléfono, cada una
junto al texto que ilustra. Se recorta la barra de estado del celular.

| Captura | Uso |
|---|---|
| Datos por equipo, Dispositivos, Nuevo dispositivo, Paso a paso, Historial | Tal cual |
| Inicio | No se usa: arriba dice «188 críticas abiertas» y «6 sin conexión», y la lista ya sale en Dispositivos |
| Bitácora de accesos | Con los nombres, tarjetas y fotos tapados: son personas reales |
| Central de incendio | Solo los 4 dispositivos, con los números de serie tapados |
| Conectar Hikvision | Con las IP tapadas |
| Alertas, Gateways, Más | No se usan: solo enseñan equipos sin conexión, seriales y un nombre |

### 3. Página en inglés

- **URL:** `/industrial-fire-protection-systems-mexico/`. `lang="en"`; en el menú y en el pie, «English».
- **Texto:** el del PDF. El segundo H1 («Establish Your Industrial Operations…») pasa a H2, y los
  títulos pierden el número («3. FIRE PROTECTION…») y las mayúsculas sostenidas.
- Los botones abren WhatsApp o correo con un mensaje en inglés: el formulario está en español.
- Sin `hreflang`: no es la traducción de otra página.
- Mismos teléfonos que Mitigación.

### 4. Logos de marcas

- Van en CCTV (proveedores), Control de accesos (marcas), Alarmas (marcas y proveedores) y Cableado
  (componentes), sobre una ficha blanca y con el mismo enlace.
- Los archivos salen del sitio oficial de cada marca; los de Hikvision, HID y Ubiquiti, del de
  Syscom, su distribuidor. Viven en `assets/img/marcas/`. La lista está en `includes/marcas.php`.
- Sin logo confiable, con su nombre: STIQ, ET International, ERREKA y AccessPro. Para ponerle logo a
  una, basta guardar `assets/img/marcas/<clave>.webp` (480 × 200).
- Los **clientes** no llevan logo: falta su permiso por escrito (00-QUE-PIDEN §8.2, punto 4).

## Parte 2. Cinco imágenes más por página

- **Páginas:** Alarmas, Mitigación, CCTV, Control de accesos, Reloj checador, Cableado, Quiénes
  somos, Contacto / Data Center e Inicio. Son 45. Bitácora ID y la de inglés salen ya con las suyas
  en la parte 1.
- **De dónde:** de las 127 fotos del repo que ninguna página usa, sin repetir ninguna. Se recortan
  las partes sin letras de las que traen texto.
- **Estilo:** el que ya les gustó: en grises, con trazos amarillos. Conservan el amarillo,
  el naranja y el rojo.
- **Cómo van**, para que no corten la lectura (`idindustrial_ilustracion()`, hecha en la parte 1):
  - `titulo`: debajo del título, en la columna izquierda, que hoy queda vacía junto al texto;
  - `lado` y `lado-izquierda`: dentro del texto, con el texto alrededor. En celular van a lo ancho.
- **Dónde:** en secciones que hoy no tienen imagen, y nunca dos seguidas con el mismo acomodo.
- Cada una con su alt, su ancho y alto, y versión para celular.

## Lo que falta que conteste el cliente

- Los permisos para publicar logos de clientes.
- Los enlaces de ET International, ERREKA y STIQ (ver `correcciones/cctv.md`), y los logos de esas
  tres y de AccessPro.
- Las correcciones y preguntas de `correcciones/bitacora-id.md` y `correcciones/ingles.md`.
- El orden de los banners de Cableado y de Contacto.

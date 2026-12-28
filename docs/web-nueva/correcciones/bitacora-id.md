# Bitácora ID: texto armado, para aprobar

Página: `https://idindustrial.com.mx/bitacora-id/` (en el menú, «Bitácora ID»).

**No hay documento del cliente para esta página** (00-QUE-PIDEN §0). Se armó sin redactar texto
nuevo, solo con textos que el cliente ya escribió o que ya están publicados:

| Sección de la página | De dónde sale |
|---|---|
| Qué es Bitácora ID | 1.er párrafo: la sección «Bitácora ID» de la página de inicio de hoy. 2.º párrafo: el PDF de Detección (Alarmas incendio). |
| Solicitudes, seguimiento e historial | Los 3 bloques de la página de inicio de hoy. |
| Cómo se atiende una solicitud | Los 4 estados de la página de inicio de hoy y su nota «Portal de cliente». |
| Bitácora ID para sistemas contra incendios | El PDF de Mitigación (Sistemas contraincendios), con la lista que también trae Detección. |
| Qué recibes con Bitácora ID | La lista «Con Bitácora ID recibe» del Word de inicio, suavizada (abajo). |
| Lo que Bitácora ID no sustituye | El PDF de Mitigación. |
| ¿Ya eres cliente? | La página de inicio de hoy. |
| Solicita acceso al soporte | El botón de la página de inicio de hoy y el CTA del PDF de Mitigación. |

Los títulos (title, H1 y H2) son los que propone 00-QUE-PIDEN §3.2. **Todo el texto necesita el
visto bueno del cliente.** Además, estos son los cambios a esas fuentes. En el código, cada cambio
lleva un comentario `CORRECCIÓN`.

| # | En la fuente | En la página | Por qué | ¿Aprobado? |
|---|---|---|---|---|
| 1 | — | Title «Bitácora ID: soporte técnico y mantenimiento \| ID Industrial», una description y el H1 «Bitácora ID: soporte técnico y mantenimiento después de la entrega» | No hay documento; el H1 lo propone 00-QUE-PIDEN. La description es nueva. | |
| 2 | Inicio: el título «Cada proyecto puede continuar con soporte técnico mediante Bitácora ID.» | Primera frase del párrafo de «Qué es Bitácora ID» | El H2 es el que propone 00-QUE-PIDEN. | |
| 3 | Detección y Mitigación traen casi la misma lista («Funcionalidades» y «¿Qué información permite consultar…?») | Una sola lista, con la redacción de Mitigación | Son el mismo contenido. | |
| 4 | Word: «Monitoreo 24x7 en tiempo real» | «Monitoreo en tiempo real, de acuerdo con los equipos, conectividad e integración de cada proyecto.» | «24x7» no tiene respaldo (Requisitos, punto 7), y los PDF de incendios dicen que el tiempo real depende de cada proyecto. | |
| 5 | Word: «ROI, … infraestructura de TIC’s, seguridad (…), control de accesos, CCTV.» | «…de TIC, … control de accesos y CCTV.» | Plurales de siglas sin apóstrofo. | |
| 6 | Word: «Cumplimiento de auditorias» | «Apoyo para el cumplimiento de auditorías.» | La app ayuda a cumplir; no cumple por sí sola. Falta el acento. | |
| 7 | Word: «VoBo de protección civil estatal» | «Respaldo documental para el VoBo de protección civil estatal.» | Como estaba, prometía el VoBo; el PDF de Mitigación dice que Bitácora ID no lo garantiza. | |
| 8 | Word: «Disminuye personal en el monitoreo y mantenimiento preventivo de tu infraestructura en seguridad & TIC’s» | «Apoyo para reducir la carga del personal en el monitoreo y mantenimiento preventivo de tu infraestructura en seguridad y TIC.» | Promesa sin respaldo; «&» y el apóstrofo. | |
| 9 | Word: «Implementa una infalible Bitácora Digital, que te apoye…» | «Una bitácora digital que te apoya…» | «Infalible» es una promesa sin respaldo (00-QUE-PIDEN §3.2, Inicio). | |
| 10 | Inicio: los 4 estados como «01 Recibida / Solicitud registrada» | «01. Recibida» y «Solicitud registrada.» | Cada estado como H3 con su descripción. | |
| 11 | Inicio: botones «Solicitar acceso al soporte» y «Ya soy cliente» | Los mismos, arriba; al final, «Entrar al portal de clientes» y otra vez «Solicitar acceso al soporte» | El de soporte abre Contacto con «Soporte técnico / Bitácora ID». | |

## Preguntas abiertas

- **Visto bueno del texto.** Es la pregunta 2 de 00-QUE-PIDEN §8.2.
- **App (resuelta el 28-dic-2026).** El cliente pidió las pantallas y los enlaces a las tiendas. La
  app se llama **ID Industrial** y ya es pública en App Store y Google Play; los enlaces están en
  `includes/datos.php`, `app`.
- **Para otros sistemas.** La página solo habla de incendios porque es lo único que traen los PDF.
  El Word de inicio menciona también la red, CCTV y control de accesos. ¿Hay texto para eso?

## Qué se agregó

- **«Descarga la app ID Industrial»** (28-dic-2026, para aprobar): el párrafo es el primero de la
  ficha de App Store y las 3 láminas son las de Google Play. No se usaron las capturas del
  cliente ni las otras 3 láminas: enseñan «Gateway sin conexión», «188 críticas» o nombres de
  personas. Si cambian las de la tienda, se cambian aquí.
- **Banners:** Alarmas incendio y Sistemas contraincendios.
- **Menú y banners:** ya llevan aquí. Antes iban a la sección de Inicio.
- **Estilo:** `.servicio-etapas--rejilla` (etapas cortas en 2 columnas).

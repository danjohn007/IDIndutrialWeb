# Contacto: cambios al texto del PDF, para aprobar

**Desde el 28-dic-2026 ya no es una página aparte:** va dentro de
`https://idindustrial.com.mx/design-build-data-center-queretaro/`, como en el PDF, y `/contacto/`
redirige ahí (301). Ya no aplican el renglón 1 ni el 14 (title, H1 y banners propios).

Página: el bloque de contacto de esa URL (en el menú, «Contacto»).
Fuente: el bloque «Hablemos de tu Proyecto» y «¿Ya eres cliente?» de «SEO & GEO Contacto ID
industrial Design & Build Data Center Querétaro Nov 2026.pdf». El resto de ese PDF es la página de
Data Center (00-QUE-PIDEN §0). Requisitos no revisó este PDF; se aplicaron sus mismos criterios.

El texto de la página es el del PDF, palabra por palabra. Estos son los únicos cambios. En el
código, cada cambio lleva un comentario `CORRECCIÓN`.

| # | En el PDF | En la página | Por qué | ¿Aprobado? |
|---|---|---|---|---|
| 1 | Sin title, description ni H1 para Contacto | Title «Contacto e ingeniería industrial en Querétaro \| ID Industrial», H1 «Contacto» y una description nueva | Los propone 00-QUE-PIDEN §3.2; la description hay que aprobarla. | |
| 2 | «Hablemos de tu Proyecto» | H2 «Hablemos de tu proyecto» | Mayúscula de más. | |
| 3 | «…la instalación servidores…» | «…la instalación de servidores…» | Errata. | |
| 4 | «Teléfono: 4422198567 WhatsApp: 4 425986318» | Teléfono: los dos números; WhatsApp: +52 442 598 6318 | Salen de `includes/datos.php`, con el formato del sitio. El 442 598 6318 es teléfono y WhatsApp (00-QUE-PIDEN §0). | |
| 5 | «Correo: ventas@idindustrial.com.mx» | El mismo, en todo el sitio | Lo confirmó Luis el 28-dic-2026. | Sí |
| 6 | «Dirección: 76140, Villas del Parque, 76000 Santiago de Querétaro, Qro.» | «Av. Paseo de la Constitución 100, int. 3, Villas del Parque, 76140 Santiago de Querétaro, Qro.» | La del PDF trae dos códigos postales y no trae calle; va la de `includes/datos.php`, que es la de 00-QUE-PIDEN. | |
| 7 | «Ubicación: https://maps.app.goo.gl/…» | Enlace «Ver la ubicación en Google Maps», bajo un H2 «Dónde estamos» | El enlace abre la ficha de ID Industrial en Maps (revisado). El H2 lo propone 00-QUE-PIDEN. | |
| 8 | «Contáctanos: Completa el formulario y un ingeniero te contactará…» y la tabla de campos | H2 «Solicita una visita técnica», la frase sin «Contáctanos:» y el formulario | «Contáctanos:» era la etiqueta de la línea. | |
| 9 | Servicios: Cableado estructurado · CCTV industrial · Control de accesos · Detección de incendios · Mitigación de incendios · Centro de Datos · Mantenimiento preventivo/correctivo | Los 7, más «Soporte técnico / Bitácora ID» y «Otro» | Los botones de Bitácora ID («Solicita acceso al soporte», 00-QUE-PIDEN) y de DRO no tienen opción en la lista del PDF. | |
| 10 | «Cableado estructurado ·» y el «—» de la descripción | Sin el punto ni el guion | Restos del formato de la tabla. | |
| 11 | Campo «WhatsApp» | Con la ayuda «10 dígitos, sin espacios ni +52.» | Como el formulario de hoy; el CRM lo guarda así. | |
| 12 | «Tus datos se utilizan únicamente… No compartimos información con terceros.» | La misma frase y un enlace al aviso de privacidad | Lo pide 00-QUE-PIDEN. | |
| 13 | «¿Ya eres cliente?» y «Acceder a Bitácora ID» | H2 y botón al portal de clientes (`/crm/portal`) | Propuesta de 00-QUE-PIDEN. | |
| 14 | — | Botón «Solicitar visita técnica» arriba y H2 «Servicios especializados» con los banners de los 5 servicios | El botón lleva al formulario; los banners los pide 00-QUE-PIDEN. | |

## Preguntas abiertas

- ~~**Correo.**~~ Resuelto: ventas@ en todo el sitio (`includes/datos.php`).
- **Campos obligatorios.** El PDF no dice cuáles; todos lo son, como en el formulario de hoy.
  ¿Empresa debe ser obligatoria?
- **Adjuntos y fecha.** El formulario de hoy pide fecha deseada y al menos un archivo; el del PDF
  no. Se siguió el PDF. ¿Se quieren conservar los adjuntos como campo opcional?
- **Mapa.** Va como enlace. Un mapa incrustado de Google carga código de terceros en cada visita;
  ¿se quiere?

## Qué se agregó

- **Formulario:** lo procesa `includes/cotizacion.php` y lo guarda en el CRM igual que el de
  Inicio (oportunidad, aviso, notificación push, correo al equipo y copia al cliente). En el CRM,
  «¿El proyecto es nuevo…?» va como tipo de solicitud y «¿Requieres visita técnica?» al final de
  las notas. Al confirmar el envío se avisa `generate_lead` al `dataLayer` (01-PLAN, paso 4).
- **Botones «Cotizar»:** ahora llevan aquí, con el servicio ya elegido. Sistemas contraincendios
  pasa a «Mitigación de incendios» y su demo de Bitácora ID a «Soporte técnico / Bitácora ID»;
  Data Center, a «Centro de Datos».
- **Inicio** conserva su formulario hasta que se rehaga; sus plantillas de correo se movieron a
  `includes/cotizacion.php` sin cambios.

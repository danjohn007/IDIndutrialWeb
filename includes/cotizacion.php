<?php
// Formulario de cotización de /contacto/ (00-QUE-PIDEN, Contacto; 01-PLAN, paso 4) y las plantillas
// de correo que usan Contacto e Inicio. Guarda la solicitud en el CRM con las funciones de
// crm/lib/database.php, que no se tocan. Uso: la página llama idindustrial_cotizacion_procesar()
// antes de head.php y pinta el formulario con lo que regresa.

require_once __DIR__ . '/datos.php';
require_once __DIR__ . '/../crm/lib/database.php';

// Opciones de «¿Qué servicio requieres?»: las 7 del PDF de Contacto y dos más (CORRECCIÓN, en
// docs/web-nueva/correcciones/contacto.md): «Soporte técnico / Bitácora ID», como hoy en Inicio,
// y «Otro», para lo que no entra en la lista (DRO, obra civil). La clave es la de ?servicio= en
// los botones «Cotizar» de cada página (idindustrial_enlace_cotizar()).
function idindustrial_cotizacion_servicios(): array
{
  return [
    'cableado' => 'Cableado estructurado',
    'cctv' => 'CCTV industrial',
    'accesos' => 'Control de accesos',
    'incendios' => 'Detección de incendios',
    'mitigacion' => 'Mitigación de incendios',
    'data-center' => 'Centro de Datos',
    'mantenimiento' => 'Mantenimiento preventivo/correctivo',
    'bitacora' => 'Soporte técnico / Bitácora ID',
    'otro' => 'Otro',
  ];
}

// El texto de la opción para una clave de ?servicio=, o '' si no hay. Las claves de hoy que ya no
// tienen opción propia: fibra va con cableado (así lo agrupa el PDF); hvac e iot, con «Otro».
function idindustrial_cotizacion_servicio(string $clave): string
{
  $alias = ['fibra' => 'cableado', 'hvac' => 'otro', 'iot' => 'otro'];
  $clave = $alias[$clave] ?? $clave;
  return idindustrial_cotizacion_servicios()[$clave] ?? '';
}

// «¿El proyecto es nuevo o sobre infraestructura existente?»: opción => cómo se guarda en el CRM
// (tipo de solicitud, 40 caracteres).
function idindustrial_cotizacion_proyecto(): array
{
  return [
    'Nuevo' => 'Proyecto nuevo',
    'Existente' => 'Infraestructura existente',
    'Por definir' => 'Por definir',
  ];
}

function idindustrial_cotizacion_visita(): array
{
  return ['Sí', 'No, solo cotización'];
}

// Procesa el formulario. Regresa ['datos' => [campo => valor], 'errores' => [campo => texto],
// 'estado' => null o ['tipo' => 'ok'|'error', 'texto' => …]]. En GET solo llena el servicio con
// ?servicio=.
function idindustrial_cotizacion_procesar(): array
{
  $datos = [
    'nombre' => '',
    'empresa' => '',
    'whatsapp' => '',
    'correo' => '',
    'ciudad' => '',
    'servicio' => idindustrial_cotizacion_servicio((string) ($_GET['servicio'] ?? '')),
    'proyecto' => '',
    'necesidad' => '',
    'visita' => '',
  ];
  if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    return ['datos' => $datos, 'errores' => [], 'estado' => null];
  }

  foreach (['nombre', 'empresa', 'correo', 'ciudad', 'servicio', 'proyecto', 'necesidad', 'visita'] as $campo) {
    $datos[$campo] = trim((string) ($_POST[$campo] ?? ''));
  }
  $datos['whatsapp'] = preg_replace('/\D+/', '', (string) ($_POST['whatsapp'] ?? '')) ?? '';

  // Trampa para bots: si el campo oculto viene lleno, se responde como enviado y no se guarda.
  if (trim((string) ($_POST['sitio'] ?? '')) !== '') {
    return ['datos' => $datos, 'errores' => [], 'estado' => ['tipo' => 'ok', 'texto' => 'Gracias. Recibimos tu solicitud.']];
  }

  $errores = [];
  if ($datos['nombre'] === '' || mb_strlen($datos['nombre']) > 160) {
    $errores['nombre'] = 'Ingresa tu nombre.';
  }
  if ($datos['empresa'] === '' || mb_strlen($datos['empresa']) > 190) {
    $errores['empresa'] = 'Ingresa el nombre de tu empresa.';
  }
  if (strlen($datos['whatsapp']) !== 10) {
    $errores['whatsapp'] = 'Ingresa un WhatsApp de 10 dígitos.';
  }
  if (!filter_var($datos['correo'], FILTER_VALIDATE_EMAIL) || mb_strlen($datos['correo']) > 190) {
    $errores['correo'] = 'Ingresa un correo válido.';
  }
  if ($datos['ciudad'] === '' || mb_strlen($datos['ciudad']) > 160) {
    $errores['ciudad'] = 'Indica la ciudad o municipio del proyecto.';
  }
  if (!in_array($datos['servicio'], idindustrial_cotizacion_servicios(), true)) {
    $errores['servicio'] = 'Elige el servicio que requieres.';
  }
  if (!isset(idindustrial_cotizacion_proyecto()[$datos['proyecto']])) {
    $errores['proyecto'] = 'Indica si el proyecto es nuevo o sobre infraestructura existente.';
  }
  if ($datos['necesidad'] === '' || mb_strlen($datos['necesidad']) > 4000) {
    $errores['necesidad'] = 'Describe brevemente tu necesidad.';
  }
  if (!in_array($datos['visita'], idindustrial_cotizacion_visita(), true)) {
    $errores['visita'] = 'Indica si requieres visita técnica.';
  }
  if ($errores) {
    return ['datos' => $datos, 'errores' => $errores, 'estado' => ['tipo' => 'error', 'texto' => 'Revisa los campos marcados para enviar tu solicitud.']];
  }

  $tipo = idindustrial_cotizacion_proyecto()[$datos['proyecto']];
  $oportunidad = crm_capture_public_lead([
    'company_name' => $datos['empresa'],
    'contact_name' => $datos['nombre'],
    'contact_email' => $datos['correo'],
    'contact_phone' => $datos['whatsapp'],
    'request_type' => $tipo,
    'service' => $datos['servicio'],
    'project_location' => $datos['ciudad'],
    'notes' => $datos['necesidad'] . "\n\n¿Requiere visita técnica? " . $datos['visita'],
  ]);
  if (!$oportunidad) {
    return ['datos' => $datos, 'errores' => [], 'estado' => ['tipo' => 'error', 'texto' => 'No fue posible guardar la solicitud. Intenta nuevamente o escríbenos por WhatsApp.']];
  }

  // Aviso en el CRM y notificación push, como el formulario de Inicio.
  $urlCrm = crm_app_url('oportunidades/' . $oportunidad);
  try {
    crm_create_notification(crm_db(), [
      'recipient_type' => 'admin',
      'opportunity_id' => $oportunidad,
      'event_type' => 'web_lead_received',
      'title' => 'Nueva solicitud de cotización',
      'message' => $datos['empresa'] . ' solicitó ' . $datos['servicio'] . ' (' . $tipo . ').',
      'target_url' => crm_admin_url('opportunity', $oportunidad),
    ]);
  } catch (Throwable $error) {
    error_log('CRM web lead notification failed: ' . $error->getMessage());
  }
  try {
    $encoladas = crm_enqueue_quote_push_notifications(crm_db(), $oportunidad, $datos['empresa'], $datos['servicio'], $urlCrm);
    if ($encoladas > 0) {
      $resultado = crm_dispatch_quote_push_notifications(crm_db(), $oportunidad);
      if (!($resultado['ok'] ?? false) || (int) ($resultado['enviadas'] ?? 0) < $encoladas) {
        error_log('CRM quote push immediate dispatch incomplete: ' . json_encode($resultado, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
      }
    }
  } catch (Throwable $error) {
    error_log('CRM quote push immediate dispatch failed: ' . $error->getMessage());
  }

  // Correo al equipo (a quien diga el CRM) y copia al cliente.
  [$destino, $copia] = idindustrial_cotizacion_destinatarios();
  $campos = [
    'Nombre' => $datos['nombre'],
    'Empresa' => $datos['empresa'],
    'Correo' => $datos['correo'],
    'WhatsApp' => $datos['whatsapp'],
    'Ciudad o municipio' => $datos['ciudad'],
    'Servicio' => $datos['servicio'],
    'Proyecto' => $tipo,
    '¿Requiere visita técnica?' => $datos['visita'],
    'Necesidad' => $datos['necesidad'],
  ];
  $texto = "Nueva solicitud de cotización web\n\n";
  foreach ($campos as $etiqueta => $valor) {
    $texto .= $etiqueta . ': ' . $valor . "\n";
  }
  crm_send_email($destino, 'Nueva solicitud de cotización web - ' . $datos['servicio'], $texto . "\nAbrir en CRM: " . $urlCrm, idindustrial_cotizacion_correo_admin_html($campos, $datos['servicio'], $datos['nombre'], $urlCrm), [
    'cc' => $copia !== '' ? [$copia] : [],
    'reply_to' => $datos['correo'],
  ]);
  $textoCliente = "Hola {$datos['nombre']},\n\nRecibimos tu solicitud para {$datos['empresa']}.\nServicio: {$datos['servicio']}\nCiudad o municipio: {$datos['ciudad']}\n¿Requiere visita técnica? {$datos['visita']}\n\nNuestro equipo te contactará para confirmar alcance, tiempos y siguientes pasos.\n\nID Industrial";
  if (!crm_send_email($datos['correo'], 'Recibimos tu solicitud - ID Industrial', $textoCliente, idindustrial_cotizacion_correo_cliente_html($campos, $datos['nombre']))) {
    error_log('CRM web lead client copy failed for opportunity ' . (int) $oportunidad);
  }

  $vacio = array_fill_keys(array_keys($datos), '');
  return ['datos' => $vacio, 'errores' => [], 'estado' => ['tipo' => 'ok', 'texto' => 'Listo. Registramos tu solicitud. Un ingeniero te contactará para agendar el levantamiento técnico.', 'servicio' => $datos['servicio']]];
}

// A quién le llega la solicitud: lo que diga el CRM; si no hay base de datos, crm/config.php; y si
// tampoco, el correo del sitio.
function idindustrial_cotizacion_destinatarios(): array
{
  $respaldo = idindustrial_datos()['correo'];
  try {
    $pdo = crm_db();
    return [crm_quote_request_admin_email($pdo, $respaldo), crm_quote_request_secondary_email($pdo)];
  } catch (Throwable $error) {
    $config = crm_config();
    $destino = trim((string) ($config['quote_request_admin_email'] ?? $respaldo));
    $copia = trim((string) ($config['quote_request_secondary_email'] ?? ''));
    return [
      filter_var($destino, FILTER_VALIDATE_EMAIL) ? $destino : $respaldo,
      filter_var($copia, FILTER_VALIDATE_EMAIL) ? $copia : '',
    ];
  }
}

// Renglones de la tabla de datos del correo: etiqueta => valor.
function idindustrial_cotizacion_filas_html(array $campos): string
{
  $rows = '';
  foreach ($campos as $label => $value) {
    $value = $value !== '' ? $value : 'Sin información';
    $rows .= '<tr><td style="padding:0 0 10px;"><table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="width:100%;border:1px solid #e8dfcf;border-radius:10px;background:#fffdf8;border-collapse:separate;"><tr><td style="padding:13px 15px 4px;font-size:11px;font-weight:800;letter-spacing:2px;text-transform:uppercase;color:#876500;line-height:1.3;">' . crm_email_h($label) . '</td></tr><tr><td style="padding:0 15px 14px;font-size:16px;line-height:1.55;color:#161a20;white-space:pre-wrap;overflow-wrap:anywhere;word-break:normal;">' . crm_email_h($value) . '</td></tr></table></td></tr>';
  }
  return $rows;
}

function idindustrial_cotizacion_correo_admin_html(array $campos, string $servicio, string $nombre, string $crmUrl): string
{
  $safeCrmUrl = crm_email_h($crmUrl);
  $safeService = crm_email_h($servicio ?: 'Solicitud web');
  $safeName = crm_email_h($nombre ?: 'Prospecto web');
  $rows = idindustrial_cotizacion_filas_html($campos);
  return '<!doctype html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Nueva solicitud de cotizacion</title><style>@media only screen and (max-width:520px){.email-shell{padding:12px 8px!important}.email-card{border-radius:0!important}.email-pad{padding:22px 18px!important}.email-title{font-size:24px!important}.email-button{display:block!important;width:100%!important;box-sizing:border-box!important}.email-link{font-size:12px!important}}</style></head><body style="margin:0;padding:0;background:#f4f1eb;font-family:Arial,Helvetica,sans-serif;color:#11151c;-webkit-text-size-adjust:100%;"><table role="presentation" width="100%" cellspacing="0" cellpadding="0" class="email-shell" style="background:#f4f1eb;margin:0;padding:24px 12px;"><tr><td align="center"><table role="presentation" width="100%" cellspacing="0" cellpadding="0" class="email-card" style="width:100%;max-width:640px;background:#ffffff;border:1px solid #ded6c8;border-radius:14px;overflow:hidden;border-collapse:separate;"><tr><td style="background:#101312;padding:24px 26px;"><div style="font-size:12px;letter-spacing:4px;font-weight:800;color:#f3c433;text-transform:uppercase;line-height:1.4;">ID Industrial</div><div style="margin-top:8px;font-size:22px;line-height:1.2;font-weight:800;color:#ffffff;">Nueva solicitud web</div></td></tr><tr><td class="email-pad" style="padding:28px 26px;"><div style="display:inline-block;margin:0 0 14px;padding:6px 10px;border-radius:999px;background:#fff3bf;color:#876500;font-size:11px;font-weight:800;letter-spacing:1.8px;text-transform:uppercase;">Oportunidad registrada</div><h1 class="email-title" style="margin:0 0 10px;font-size:28px;line-height:1.15;color:#11151c;">' . $safeService . '</h1><p style="margin:0 0 6px;font-size:16px;line-height:1.55;color:#303842;"><strong>' . $safeName . '</strong> envio una solicitud desde la pagina web.</p><p style="margin:0 0 22px;font-size:14px;line-height:1.6;color:#586170;">Revisa los datos y continua el seguimiento desde el CRM.</p><table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="width:100%;margin:0 0 20px;">' . $rows . '</table><table role="presentation" width="100%" cellspacing="0" cellpadding="0"><tr><td align="center" bgcolor="#d6a91f" style="border-radius:10px;"><a class="email-button" href="' . $safeCrmUrl . '" style="display:block;padding:15px 20px;font-size:16px;font-weight:800;color:#11151c;text-decoration:none;line-height:1.2;">Abrir oportunidad en CRM</a></td></tr></table><p style="margin:16px 0 0;font-size:12px;line-height:1.6;color:#6b7280;">Enlace directo: <a class="email-link" href="' . $safeCrmUrl . '" style="color:#876500;text-decoration:underline;overflow-wrap:anywhere;word-break:break-all;">' . $safeCrmUrl . '</a></p></td></tr><tr><td style="padding:18px 26px;background:#f7f4ee;border-top:1px solid #e5dccb;"><p style="margin:0;font-size:12px;line-height:1.6;color:#69727f;">ID Industrial - Solicitudes web</p></td></tr></table></td></tr></table></body></html>';
}

function idindustrial_cotizacion_correo_cliente_html(array $campos, string $nombre): string
{
  $safeName = crm_email_h($nombre ?: 'cliente');
  $rows = idindustrial_cotizacion_filas_html($campos);
  return '<!doctype html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Solicitud recibida</title><style>@media only screen and (max-width:520px){.email-shell{padding:12px 8px!important}.email-card{border-radius:0!important}.email-pad{padding:22px 18px!important}.email-title{font-size:24px!important}.email-step{display:block!important;width:100%!important;box-sizing:border-box!important;margin-bottom:8px!important}}</style></head><body style="margin:0;padding:0;background:#f4f1eb;font-family:Arial,Helvetica,sans-serif;color:#11151c;-webkit-text-size-adjust:100%;"><table role="presentation" width="100%" cellspacing="0" cellpadding="0" class="email-shell" style="background:#f4f1eb;margin:0;padding:24px 12px;"><tr><td align="center"><table role="presentation" width="100%" cellspacing="0" cellpadding="0" class="email-card" style="width:100%;max-width:640px;background:#ffffff;border:1px solid #ded6c8;border-radius:14px;overflow:hidden;border-collapse:separate;"><tr><td style="background:#101312;padding:24px 26px;"><div style="font-size:12px;letter-spacing:4px;font-weight:800;color:#f3c433;text-transform:uppercase;line-height:1.4;">ID Industrial</div><div style="margin-top:8px;font-size:22px;line-height:1.2;font-weight:800;color:#ffffff;">Solicitud recibida</div></td></tr><tr><td class="email-pad" style="padding:28px 26px;"><div style="display:inline-block;margin:0 0 14px;padding:6px 10px;border-radius:999px;background:#e9f7f0;color:#176044;font-size:11px;font-weight:800;letter-spacing:1.8px;text-transform:uppercase;">Confirmacion</div><h1 class="email-title" style="margin:0 0 10px;font-size:28px;line-height:1.15;color:#11151c;">Gracias, ' . $safeName . '</h1><p style="margin:0 0 20px;font-size:15px;line-height:1.65;color:#586170;">Recibimos tu solicitud de cotizacion. Nuestro equipo revisara la informacion y te contactara para confirmar alcance, tiempos y siguientes pasos.</p><table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="width:100%;margin:0 0 18px;">' . $rows . '</table><table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:0 0 18px;"><tr><td class="email-step" width="33.33%" style="padding:10px;border:1px solid #e8dfcf;background:#fffdf8;font-size:13px;line-height:1.45;color:#303842;"><strong style="display:block;color:#876500;font-size:11px;letter-spacing:1.6px;text-transform:uppercase;margin-bottom:4px;">1. Revision</strong>Validamos los detalles enviados.</td><td class="email-step" width="33.33%" style="padding:10px;border:1px solid #e8dfcf;background:#fffdf8;font-size:13px;line-height:1.45;color:#303842;"><strong style="display:block;color:#876500;font-size:11px;letter-spacing:1.6px;text-transform:uppercase;margin-bottom:4px;">2. Contacto</strong>Confirmamos alcance y prioridad.</td><td class="email-step" width="33.33%" style="padding:10px;border:1px solid #e8dfcf;background:#fffdf8;font-size:13px;line-height:1.45;color:#303842;"><strong style="display:block;color:#876500;font-size:11px;letter-spacing:1.6px;text-transform:uppercase;margin-bottom:4px;">3. Propuesta</strong>Preparamos la ruta tecnica.</td></tr></table><p style="margin:0;font-size:13px;line-height:1.6;color:#6b7280;">Si necesitas agregar informacion, responde este correo o contactanos por WhatsApp.</p></td></tr><tr><td style="padding:18px 26px;background:#f7f4ee;border-top:1px solid #e5dccb;"><p style="margin:0;font-size:12px;line-height:1.6;color:#69727f;">ID Industrial - Ingenieria industrial en Queretaro y Bajio</p></td></tr></table></td></tr></table></body></html>';
}

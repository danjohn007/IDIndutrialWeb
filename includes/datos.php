<?php
// Datos de contacto de ID Industrial. Es el único lugar donde se escriben: las páginas,
// head.php, navbar.php y footer.php los leen de aquí (docs/web-nueva/01-PLAN.md, paso 1).

function idindustrial_datos(): array
{
  return [
    'nombre' => 'ID Industrial',
    'url' => 'https://idindustrial.com.mx/',

    // Los generales: Inicio, los avisos legales y las páginas sin asesor. Las demás páginas usan
    // idindustrial_contacto(). El primero es el principal y también es el WhatsApp.
    'telefonos' => [
      ['texto' => '+52 442 598 6318', 'tel' => '+524425986318'],
      ['texto' => '+52 442 219 8567', 'tel' => '+524422198567'],
    ],
    'whatsapp' => '524425986318',

    // El del PDF de Contacto; lo confirmó Luis el 28-dic-2026.
    'correo' => 'ventas@idindustrial.com.mx',

    'direccion' => [
      'calle' => 'Av. Paseo de la Constitución 100, int. 3, Villas del Parque',
      'ciudad' => 'Santiago de Querétaro',
      'estado' => 'Qro.',
      'cp' => '76140',
      'pais' => 'MX',
    ],
    // Del PDF de Contacto: la ficha de Google Maps de ID Industrial.
    'mapa' => 'https://maps.app.goo.gl/s4SEcwtkFEAnRWCU6',

    // Del PDF de Contacto.
    'horario' => [
      'texto' => 'Lunes a viernes · 8:00 a 18:00 h',
      'dias' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
      'abre' => '08:00',
      'cierra' => '18:00',
    ],

    // Facebook es un enlace de «compartir», no la página: falta la dirección real (duda 11 de
    // 00-QUE-PIDEN §8.2). Por eso no va en el JSON-LD.
    'redes' => [
      'facebook' => 'https://www.facebook.com/share/1PZdBWCVkd/',
      'instagram' => 'https://www.instagram.com/idindustrialmx',
    ],

    // Fichas públicas de la app ID Industrial (revisadas el 28-dic-2026).
    'app' => [
      'App Store' => 'https://apps.apple.com/mx/app/id-industrial/id6795983115',
      'Google Play' => 'https://play.google.com/store/apps/details?id=digital.idactivos.idindustrial',
    ],

    // Contenedor de Google Tag Manager (GTM-XXXXXXX). Vacío = apagado: se prende cuando el
    // cliente dé las cuentas (01-PLAN, paso 4). En el sitio de prueba va uno de pruebas.
    'gtm' => 'GTM-TPCSHB7Z',
  ];
}

// Quién atiende cada número. Las claves son de uso interno: nunca se imprimen en el sitio.
function idindustrial_asesores(): array
{
  return [
    'dan' => ['texto' => '+52 442 598 6318', 'tel' => '+524425986318'],
    'andres' => ['texto' => '+52 442 219 8567', 'tel' => '+524422198567'],
    'elias' => ['texto' => '+52 442 123 2732', 'tel' => '+524421232732'],
    'dro' => ['texto' => '+52 442 449 9749', 'tel' => '+524424499749'],
  ];
}

// Teléfonos y WhatsApp de una página (lista del cliente, 28-dic-2026). $pagina es una clave de
// paginas.php; sin clave, o sin asesor, salen los generales. El WhatsApp es el del primero.
function idindustrial_contacto(?string $pagina = null): array
{
  $asignados = [
    'quienes-somos' => ['dro'],
    'cableado' => ['elias'],
    'control-accesos' => ['elias'],
    'reloj-checador' => ['andres'],
    'alarmas' => ['dan', 'andres'],
    'contraincendios' => ['dan', 'andres'],
    'cctv' => ['dan', 'andres'],
    'bitacora' => ['dan', 'andres'],
    'ingles' => ['dan', 'andres'],
    'contacto' => ['dan', 'andres'],
  ];

  $asesores = idindustrial_asesores();
  $telefonos = array_map(static fn(string $clave): array => $asesores[$clave], $asignados[$pagina] ?? []);
  if (!$telefonos) {
    $datos = idindustrial_datos();
    return ['telefonos' => $datos['telefonos'], 'whatsapp' => $datos['whatsapp']];
  }

  return ['telefonos' => $telefonos, 'whatsapp' => ltrim($telefonos[0]['tel'], '+')];
}

// Los @id fijos a los que las demás páginas hacen referencia (00-QUE-PIDEN §4.1).
function idindustrial_id_org(): string
{
  return idindustrial_datos()['url'] . '#org';
}

function idindustrial_id_sitio(): string
{
  return idindustrial_datos()['url'] . '#website';
}

// Organization y WebSite: solo los arma Inicio (00-QUE-PIDEN §4.2).
function idindustrial_jsonld_organizacion(): array
{
  $d = idindustrial_datos();
  $telefonos = array_map(static fn(array $t): string => $t['tel'], $d['telefonos']);

  return [
    '@type' => 'Organization',
    '@id' => idindustrial_id_org(),
    'name' => $d['nombre'],
    'url' => $d['url'],
    'logo' => $d['url'] . 'assets/img/logo-idindustrial.webp',
    'description' => 'Ingeniería e instalación de CCTV, cableado estructurado, fibra óptica, control de accesos, detección y mitigación de incendios y data centers para naves industriales, hospitales y corporativos en Querétaro y el Bajío.',
    'email' => $d['correo'],
    'telephone' => $telefonos[0],
    'address' => [
      '@type' => 'PostalAddress',
      'streetAddress' => $d['direccion']['calle'],
      'addressLocality' => $d['direccion']['ciudad'],
      'addressRegion' => $d['direccion']['estado'],
      'postalCode' => $d['direccion']['cp'],
      'addressCountry' => $d['direccion']['pais'],
    ],
    'areaServed' => array_map(
      static fn(string $ciudad): array => ['@type' => 'City', 'name' => $ciudad],
      ['Querétaro', 'El Marqués', 'Colón', 'San Juan del Río', 'Celaya', 'Salamanca', 'San José Iturbide', 'San Miguel de Allende']
    ),
    'contactPoint' => [[
      '@type' => 'ContactPoint',
      'contactType' => 'sales',
      'telephone' => $telefonos,
      'email' => $d['correo'],
      'areaServed' => 'MX',
      'availableLanguage' => 'es',
      'hoursAvailable' => [
        '@type' => 'OpeningHoursSpecification',
        'dayOfWeek' => $d['horario']['dias'],
        'opens' => $d['horario']['abre'],
        'closes' => $d['horario']['cierra'],
      ],
    ]],
    'sameAs' => [$d['redes']['instagram']],
  ];
}

function idindustrial_jsonld_sitio(): array
{
  $d = idindustrial_datos();

  return [
    '@type' => 'WebSite',
    '@id' => idindustrial_id_sitio(),
    'url' => $d['url'],
    'name' => $d['nombre'],
    'inLanguage' => 'es-MX',
    'publisher' => ['@id' => idindustrial_id_org()],
  ];
}

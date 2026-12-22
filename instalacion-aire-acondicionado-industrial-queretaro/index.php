<?php
$basePath = '../';
$siteUrl = 'https://idindustrial.com.mx/';
$assetUrlBase = 'https://idindustrial.com.mx/';
$canonicalUrl = 'https://idindustrial.com.mx/instalacion-aire-acondicionado-industrial-queretaro/';
$heroMobileImage = 'assets/img/optimized/card-hvac.jpg';
$heroDesktopImage = 'assets/img/optimized/card-hvac.jpg';

$title = 'Instalación de Aire Acondicionado Industrial en Querétaro | HVAC y Chillers';
$description = 'Soluciones HVAC industrial en Querétaro: instalación de aire acondicionado, chillers, ventilación y climatización para naves industriales, hospitales y corporativos.';
$keywords = 'instalación de aire acondicionado industrial, soluciones de climatización para edificios de oficinas, chillers industriales queretaro, ventilación industrial queretaro, reparación de aire acondicionado de emergencia, instalación de conductos comerciales, instalación de unidades de climatización queretaro, calefacción y refrigeración ecológicas, instalación de termostatos de bajo consumo, aire acondicionado industrial queretaro';

$faqItems = [
  [
    'q' => '¿Qué proveedor de HVAC industrial garantiza operación continua en plantas 24/7 sin riesgo de paro?',
    'a' => 'Un proveedor confiable debe diseñar con redundancia, chillers de alta eficiencia, monitoreo en tiempo real y mantenimiento preventivo programado. En plantas 24/7, la continuidad depende de eliminar puntos únicos de falla y contar con soporte técnico especializado.',
  ],
  [
    'q' => '¿Cómo dimensionar correctamente un sistema HVAC para líneas de producción con alta carga térmica?',
    'a' => 'El dimensionamiento requiere análisis de carga térmica, condiciones ambientales, tipo de proceso productivo y distribución del espacio. Una mala ingeniería genera sobreconsumo, fallas recurrentes y pérdida de control térmico.',
  ],
  [
    'q' => '¿Qué criterios técnicos se deben exigir a un proveedor de chillers industriales en México?',
    'a' => 'Conviene validar certificación de equipos, experiencia en industria automotriz, electrónica o manufactura, integración con sistemas existentes, mantenimiento correctivo y preventivo, y disponibilidad de refacciones en México.',
  ],
  [
    'q' => '¿Cómo integrar HVAC con sistemas de automatización industrial BMS, SCADA o IIoT?',
    'a' => 'La integración se logra mediante controladores inteligentes, sensores IoT y protocolos de comunicación industrial para monitoreo centralizado, control energético y mantenimiento predictivo.',
  ],
  [
    'q' => '¿Cómo reducir consumo energético en climatización industrial sin afectar condiciones de proceso?',
    'a' => 'Se logra mediante variadores de frecuencia, chillers de alta eficiencia, zonificación térmica y automatización inteligente para mantener condiciones críticas reduciendo costos operativos.',
  ],
  [
    'q' => '¿Qué riesgos operativos implica un sistema HVAC mal diseñado en industria?',
    'a' => 'Puede provocar paros de producción, fallas en equipos sensibles, incumplimiento normativo y condiciones inseguras para el personal. El diseño térmico impacta directamente la continuidad operativa.',
  ],
  [
    'q' => '¿Cuál es el costo real de un proyecto HVAC industrial y cómo evitar sobrecostos?',
    'a' => 'El costo depende de capacidad requerida en TR, tipo de sistema, complejidad de instalación e integración con infraestructura existente. La ingeniería previa y un alcance bien definido ayudan a evitar sobrecostos.',
  ],
  [
    'q' => '¿Qué diferencia a un proveedor HVAC industrial de un instalador comercial?',
    'a' => 'Un proveedor industrial aporta ingeniería especializada, experiencia en procesos productivos, integración con sistemas críticos y cumplimiento normativo; un instalador comercial no suele cubrir requerimientos de operación industrial.',
  ],
];

// Web nueva (01-PLAN, paso 5): la página publicada (19-oct-2026), tal cual, hasta que el cliente
// decida su texto (00-QUE-PIDEN §0.2). Solo se ajustó lo técnico: migas visibles (su BreadcrumbList
// lo arma head.php), los botones de cotizar van a Contacto y el Service cita la Organization de Inicio.
require_once __DIR__ . '/../includes/paginas.php';
$enlaceCotizar = idindustrial_enlace_cotizar($basePath, 'hvac');
$migas = [
  ['nombre' => 'Inicio', 'ruta' => ''],
  ['nombre' => 'Aire acondicionado industrial'],
];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>


<style id="hvac-premium-v4">
/* Estilos exclusivos de HVAC: prevalecen sobre el CSS general del sitio. */
.hvac-premium-page{--hvac-gold:#e3b94c;--hvac-ink:#171b20;--hvac-muted:#59616b;font-family:inherit;overflow:clip}
.hvac-premium-page *, .hvac-premium-page *::before,.hvac-premium-page *::after{box-sizing:border-box}
.hvac-premium-page .container{width:min(100% - 48px,1180px);max-width:1180px;margin-inline:auto}
.hvac-premium-page .section-pad{padding-block:clamp(66px,8vw,112px)!important}
.hvac-premium-page .section-light{background:#f6f7f8!important;color:var(--hvac-ink)!important}
.hvac-premium-page .section-dark{background:#10151a!important;color:#f9fafb!important}
.hvac-premium-page .hvac-accent{color:var(--hvac-gold)!important;font-weight:650!important;font-style:normal!important}
.hvac-premium-page .section-light .hvac-accent{color:#ad8021!important}
.hvac-premium-page .eyebrow{display:flex;align-items:center;gap:12px;margin:0 0 20px!important;color:#b68a30!important;font-size:11px!important;line-height:1.6!important;font-weight:750!important;letter-spacing:.17em!important;text-transform:uppercase}
.hvac-premium-page .eyebrow::before{content:"";width:24px;height:2px;background:currentColor;flex:none}
.hvac-premium-page h1,.hvac-premium-page h2,.hvac-premium-page h3{letter-spacing:-.035em!important;text-wrap:balance;margin-top:0!important}
.hvac-premium-page h1{font-size:clamp(2.25rem,4.25vw,4.1rem)!important;line-height:1.1!important;font-weight:420!important;max-width:840px!important;margin-bottom:24px!important}
.hvac-premium-page h2{font-size:clamp(1.8rem,3vw,2.85rem)!important;line-height:1.18!important;font-weight:440!important;margin-bottom:25px!important}
.hvac-premium-page h3{font-size:clamp(1.13rem,1.5vw,1.38rem)!important;line-height:1.3!important;font-weight:650!important;margin-bottom:20px!important}
.hvac-premium-page p:not(.eyebrow){font-size:clamp(.98rem,1.15vw,1.075rem)!important;line-height:1.85!important;margin-top:0!important;max-width:690px}
.hvac-premium-page .section-light p:not(.eyebrow){color:#4c5662!important}
.hvac-premium-page .section-dark p:not(.eyebrow){color:#c4cbd2!important}
/* Hero: imagen amplia, sin texto gigantesco ni recortes excesivos */
.hvac-premium-page .service-hero{position:relative!important;min-height:clamp(480px,63vh,700px)!important;display:flex!important;align-items:center!important;padding:105px 0 85px!important;isolation:isolate;background:#0b1118!important}
.hvac-premium-page .service-hero__media,.hvac-premium-page .service-hero__overlay{position:absolute!important;inset:0!important;z-index:-1!important}
.hvac-premium-page .service-hero__media picture,.hvac-premium-page .service-hero__media img{display:block;width:100%;height:100%}
.hvac-premium-page .service-hero__media img{object-fit:cover;object-position:center}
.hvac-premium-page .service-hero__overlay{background:linear-gradient(90deg,rgba(8,14,20,.96) 0%,rgba(8,14,20,.84) 42%,rgba(8,14,20,.27) 100%)!important}
.hvac-premium-page .service-hero__content{position:relative!important;z-index:2!important}
.hvac-premium-page .service-hero h1{color:#fff!important;max-width:780px!important}
.hvac-premium-page .service-hero__content>p:not(.eyebrow){color:#e1e5e9!important;max-width:660px!important}
.hvac-premium-page .hero__actions{display:flex!important;gap:13px!important;flex-wrap:wrap!important;margin-top:32px!important}
.hvac-premium-page .button{display:inline-flex!important;align-items:center!important;justify-content:center!important;min-height:49px!important;padding:13px 24px!important;border-radius:7px!important;text-decoration:none!important;font-size:13px!important;font-weight:700!important;transition:transform .2s,background .2s!important}
.hvac-premium-page .button:hover{transform:translateY(-2px)}
.hvac-premium-page .button--primary{background:var(--hvac-gold)!important;color:#171b20!important;border:1px solid var(--hvac-gold)!important}
.hvac-premium-page .button--ghost{background:transparent!important;color:#fff!important;border:1px solid rgba(255,255,255,.45)!important}
/* Composición editorial y separación real entre elementos */
.hvac-premium-page .detail-grid,.hvac-premium-page .split{display:grid!important;grid-template-columns:minmax(0,1.08fr) minmax(0,.92fr)!important;align-items:center!important;gap:clamp(42px,6vw,105px)!important}
.hvac-premium-page .detail-grid--reverse{grid-template-columns:minmax(0,.92fr) minmax(0,1.08fr)!important}
.hvac-premium-page .detail-copy,.hvac-premium-page .split__content{min-width:0}
.hvac-premium-page .detail-panel{background:#fff!important;border:1px solid #e4e7e9!important;border-top:4px solid var(--hvac-gold)!important;border-radius:4px!important;padding:clamp(27px,3.4vw,45px)!important;box-shadow:0 20px 65px rgba(19,32,47,.055)!important}
.hvac-premium-page .detail-panel h3{color:#1b222b!important;margin-bottom:23px!important}
.hvac-premium-page .detail-panel ul,.hvac-premium-page .service-list{list-style:none!important;padding:0!important;margin:25px 0 0!important}
.hvac-premium-page .detail-panel li,.hvac-premium-page .service-list li{position:relative!important;padding:0 0 0 24px!important;margin:0 0 17px!important;font-size:clamp(.94rem,1.08vw,1.04rem)!important;line-height:1.65!important}
.hvac-premium-page .detail-panel li:last-child,.hvac-premium-page .service-list li:last-child{margin-bottom:0!important}
.hvac-premium-page .detail-panel li{color:#3f4954!important;border-bottom:1px solid #eceff1!important;padding-bottom:16px!important}
.hvac-premium-page .detail-panel li:last-child{border-bottom:0!important;padding-bottom:0!important}
.hvac-premium-page .detail-panel li::before,.hvac-premium-page .service-list li::before{content:"";position:absolute;top:.65em;left:0;width:7px;height:7px;background:var(--hvac-gold);border-radius:50%}
.hvac-premium-page .service-list li{color:#e1e5e9!important}
.hvac-premium-page .service__image{width:100%!important;margin:0!important;overflow:hidden!important;border-radius:5px!important;box-shadow:0 25px 70px rgba(0,0,0,.18)!important}
.hvac-premium-page .service__image img{display:block!important;width:100%!important;height:clamp(330px,34vw,510px)!important;object-fit:cover!important;transition:transform .7s ease!important}
.hvac-premium-page .service__image:hover img{transform:scale(1.035)}
/* Banners fotográficos con lectura cómoda */
.hvac-premium-page .service-banner{position:relative!important;display:flex!important;align-items:center!important;min-height:320px!important;padding:75px max(24px,calc((100vw - 1180px)/2))!important;isolation:isolate!important;background:#10151a!important;overflow:hidden!important}
.hvac-premium-page .service-banner::after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(6,12,19,.94),rgba(6,12,19,.55));z-index:-1}
.hvac-premium-page .service-banner>img{position:absolute!important;inset:0!important;width:100%!important;height:100%!important;object-fit:cover!important;z-index:-2!important}
.hvac-premium-page .service-banner>div{position:relative!important;z-index:1!important;width:min(100%,760px)!important}
.hvac-premium-page .service-banner p{color:#e3b94c!important;font-size:11px!important;letter-spacing:.16em!important;text-transform:uppercase!important;font-weight:700!important}
.hvac-premium-page .service-banner h2{color:#fff!important;margin:12px 0 0!important;max-width:730px!important}
/* FAQ: dos columnas de preguntas compactas, sin alturas estiradas */
.hvac-premium-page .section-head{max-width:760px!important;margin:0 0 39px!important}
.hvac-premium-page .faq-list{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;align-items:start!important;gap:14px 20px!important}
.hvac-premium-page .faq-item{min-width:0!important;margin:0!important;padding:0!important;background:#1a2229!important;border:1px solid #34404a!important;border-radius:5px!important;overflow:hidden!important;box-shadow:none!important}
.hvac-premium-page .faq-item[open]{border-color:#9b7d39!important;background:#202a32!important}
.hvac-premium-page .faq-item summary{position:relative!important;display:block!important;padding:21px 54px 21px 22px!important;cursor:pointer!important;color:#f4f5f7!important;font-size:clamp(.92rem,1.03vw,1.04rem)!important;line-height:1.5!important;font-weight:580!important;list-style:none!important}
.hvac-premium-page .faq-item summary::-webkit-details-marker{display:none}
.hvac-premium-page .faq-item summary::after{content:"+";position:absolute;right:21px;top:18px;font-size:23px;font-weight:400;color:var(--hvac-gold)}
.hvac-premium-page .faq-item[open] summary::after{content:"−"}
.hvac-premium-page .faq-item>p{max-width:none!important;margin:0 22px 22px!important;padding-top:16px!important;border-top:1px solid #34404a!important;color:#cbd3d9!important;font-size:.95rem!important;line-height:1.75!important}
/* CTA: banda elegante en lugar de un bloque sin estructura */
.hvac-premium-page .cta-strip{padding:70px 0!important;background:#eceff0!important}
.hvac-premium-page .cta-strip__inner{display:flex!important;align-items:center!important;justify-content:space-between!important;gap:40px!important}
.hvac-premium-page .cta-strip h2{max-width:780px!important;margin-bottom:0!important}
.hvac-premium-page .cta-strip .button{flex-shrink:0}
@media(max-width:1000px){
 .hvac-premium-page .detail-grid,.hvac-premium-page .split,.hvac-premium-page .detail-grid--reverse{gap:38px!important;grid-template-columns:minmax(0,1fr) minmax(0,1fr)!important}
 .hvac-premium-page .cta-strip__inner{align-items:flex-start!important;flex-direction:column!important;gap:28px!important}
}
@media(max-width:760px){
 .hvac-premium-page .container{width:min(100% - 36px,1180px)!important}
 .hvac-premium-page .section-pad{padding-block:64px!important}
 .hvac-premium-page .service-hero{min-height:560px!important;padding:110px 0 65px!important}
 .hvac-premium-page .service-hero__overlay{background:linear-gradient(90deg,rgba(8,14,20,.92),rgba(8,14,20,.65))!important}
 .hvac-premium-page h1{font-size:clamp(2rem,8vw,2.9rem)!important;line-height:1.13!important}
 .hvac-premium-page h2{font-size:clamp(1.7rem,6.5vw,2.2rem)!important;line-height:1.22!important}
 .hvac-premium-page .detail-grid,.hvac-premium-page .split,.hvac-premium-page .detail-grid--reverse{grid-template-columns:1fr!important;gap:30px!important}
 .hvac-premium-page .service__image img{height:300px!important}
 .hvac-premium-page .service-banner{min-height:275px!important;padding:55px 18px!important}
 .hvac-premium-page .faq-list{grid-template-columns:1fr!important}
 .hvac-premium-page .faq-item summary{padding:19px 52px 19px 19px!important}
 .hvac-premium-page .cta-strip{padding:60px 0!important}
}
@media(max-width:420px){
 .hvac-premium-page .service-hero{min-height:530px!important}
 .hvac-premium-page .hero__actions{flex-direction:column!important;align-items:stretch!important}
 .hvac-premium-page .hero__actions .button{width:100%!important}
 .hvac-premium-page .detail-panel{padding:25px 22px!important}
 .hvac-premium-page .service__image img{height:260px!important}
}
@media(prefers-reduced-motion:reduce){.hvac-premium-page .service__image img,.hvac-premium-page .button{transition:none!important}}
</style>

<main class="service-page hvac-premium-page" id="inicio">
  <section class="service-hero section-dark">
    <div class="service-hero__media">
      <picture>
        <source srcset="<?php echo htmlspecialchars($basePath . $heroDesktopImage); ?>" media="(min-width: 900px)">
        <img src="<?php echo htmlspecialchars($basePath . $heroMobileImage); ?>" alt="Técnico con casco revisa una unidad de aire acondicionado industrial en una azotea" width="1920" height="500" fetchpriority="high" decoding="async">
      </picture>
    </div>
    <div class="service-hero__overlay" aria-hidden="true"></div>
    <div class="container service-hero__content reveal">
      <?php idindustrial_migas($migas, $basePath); ?>
      <p class="eyebrow">Aire acondicionado industrial Querétaro</p>
      <h1>Instalación de <span class="hvac-accent">aire acondicionado industrial</span> en Querétaro</h1>
      <p>Diseñamos e implementamos sistemas HVAC, chillers, ventilación y climatización industrial para empresas que requieren control térmico preciso, eficiencia energética y continuidad operativa.</p>
      <div class="hero__actions">
        <a class="button button--primary" href="<?php echo htmlspecialchars($enlaceCotizar); ?>">Cotizar proyecto</a>
        <a class="button button--ghost" href="#soluciones">Ver soluciones</a>
      </div>
    </div>
  </section>

  <section id="soluciones" class="detail-section section-light section-pad">
    <div class="container detail-grid">
      <div class="detail-copy reveal">
        <p class="eyebrow">Operación continua y control térmico</p>
        <h2>Soluciones HVAC industriales para <span class="hvac-accent">naves, hospitales y manufactura.</span></h2>
        <p>En ID Industrial desarrollamos proyectos de climatización para espacios donde la temperatura, humedad, ventilación y calidad del aire forman parte de la productividad y la seguridad operativa.</p>
      </div>
      <div class="detail-panel reveal reveal--delay hvac-panel--applications">
        <h3>Aplicaciones principales</h3>
        <ul>
          <li>Naves industriales y plantas de manufactura</li>
          <li>Hospitales, clínicas y áreas críticas</li>
          <li>Corporativos y edificios inteligentes</li>
          <li>Cuartos técnicos, sites y salas de servidores</li>
          <li>Líneas de producción con alta carga térmica</li>
        </ul>
      </div>
    </div>
  </section>

  <section class="detail-section section-dark section-pad">
    <div class="container split">
      <div class="split__content reveal">
        <p class="eyebrow">Ahorro energético</p>
        <h2>Eficiencia energética mediante <span class="hvac-accent">ingeniería y automatización.</span></h2>
        <p>Ayudamos a reducir consumo y fallas recurrentes con selección correcta de equipos, rediseño de distribución de aire, controles adecuados, variadores de frecuencia e integración con monitoreo industrial.</p>
        <ul class="service-list">
          <li>Cálculo de carga térmica y selección de capacidad</li>
          <li>Chillers de alta eficiencia y sistemas VRF</li>
          <li>Zonificación térmica por proceso o área</li>
          <li>Automatización HVAC, BMS, SCADA e IIoT</li>
        </ul>
      </div>
      <figure class="service__image reveal reveal--delay">
        <img src="<?php echo htmlspecialchars($basePath); ?>assets/img/optimized/card-hvac.jpg" alt="Sistemas HVAC industriales en Querétaro" width="1920" height="500" loading="lazy" decoding="async">
      </figure>
    </div>
  </section>

  <section class="service-banner" aria-label="Operación continua HVAC para plantas">
    <img src="<?php echo htmlspecialchars($basePath); ?>assets/img/optimized/card-hvac.jpg" alt="Operación continua HVAC para plantas industriales" width="1920" height="500" loading="lazy" decoding="async">
    <div>
      <p>Operación continua HVAC para plantas 24/7</p>
      <h2>Redundancia, monitoreo y <span class="hvac-accent">mantenimiento preventivo</span></h2>
    </div>
  </section>

  <section class="detail-section section-light section-pad">
    <div class="container detail-grid detail-grid--reverse">
      <div class="detail-panel reveal hvac-panel--services">
        <h3>Servicios HVAC</h3>
        <ul>
          <li>Instalación de aire acondicionado industrial</li>
          <li>Instalación de chillers industriales</li>
          <li>Ventilación industrial y extracción</li>
          <li>Instalación de conductos comerciales e industriales</li>
          <li>Instalación de unidades de climatización</li>
          <li>Reparación de aire acondicionado de emergencia</li>
          <li>Mantenimiento preventivo y correctivo</li>
        </ul>
      </div>
      <div class="detail-copy reveal reveal--delay">
        <p class="eyebrow">Experiencia industrial</p>
        <h2>Proyectos HVAC para manufactura y <span class="hvac-accent">operación continua.</span></h2>
        <p>Atendemos proyectos industriales en Querétaro y corredores del Bajío con cuadrillas técnicas, documentación de instalación y enfoque de mantenimiento preventivo y correctivo.</p>
      </div>
    </div>
  </section>

  <section class="detail-section section-dark section-pad">
    <div class="container split">
      <figure class="service__image reveal">
        <img src="<?php echo htmlspecialchars($basePath); ?>assets/img/optimized/home-industrial.jpg" alt="Ventilación industrial en Querétaro" width="1920" height="800" loading="lazy" decoding="async">
      </figure>
      <div class="split__content reveal reveal--delay">
        <p class="eyebrow">Infraestructura integrada</p>
        <h2>HVAC como parte de una <span class="hvac-accent">operación industrial conectada.</span></h2>
        <p>La climatización industrial puede integrarse con cableado estructurado, CCTV, control de accesos, sistemas contra incendio, subestaciones eléctricas e infraestructura TI para operar bajo un modelo de Smart Factory.</p>
        <ul class="service-list">
          <li>Monitoreo centralizado de condiciones ambientales</li>
          <li>Alertas por temperatura, humedad o falla de equipo</li>
          <li>Mantenimiento predictivo con sensores industriales</li>
          <li>Documentación técnica para operación y auditoría</li>
        </ul>
      </div>
    </div>
  </section>

  <section class="service-banner" aria-label="Instalación de conductos comerciales e industriales">
    <img src="<?php echo htmlspecialchars($basePath); ?>assets/img/optimized/home-hero-logicas.jpg" alt="Instalación de conductos comerciales e industriales" width="1920" height="500" loading="lazy" decoding="async">
    <div>
      <p>Ambientes controlados para productividad y seguridad</p>
      <h2>Ductos, ventilación y <span class="hvac-accent">climatización por zona</span></h2>
    </div>
  </section>

  <section class="faq-section section-dark section-pad">
    <div class="container">
      <div class="section-head reveal">
        <p class="eyebrow">Preguntas técnicas</p>
        <h2>Cómo evaluar y dimensionar un <span class="hvac-accent">proyecto HVAC industrial.</span></h2>
      </div>
      <div class="faq-list hvac-faq-grid">
        <?php foreach ($faqItems as $item): ?>
          <details class="faq-item reveal">
            <summary><?php echo htmlspecialchars($item['q']); ?></summary>
            <p><?php echo htmlspecialchars($item['a']); ?></p>
          </details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="cta-strip section-light">
    <div class="container cta-strip__inner reveal">
      <div>
        <p class="eyebrow">Diagnóstico técnico</p>
        <h2>Optimiza el control térmico de tu planta con una <span class="hvac-accent">propuesta HVAC a medida.</span></h2>
      </div>
      <a class="button button--primary" href="<?php echo htmlspecialchars($enlaceCotizar); ?>">Solicitar cotización</a>
    </div>
  </section>
</main>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Service",
      "@id": "https://idindustrial.com.mx/instalacion-aire-acondicionado-industrial-queretaro/#service",
      "name": "Instalación de aire acondicionado industrial",
      "serviceType": "HVAC industrial",
      "provider": {
        "@id": "https://idindustrial.com.mx/#org"
      },
      "areaServed": {
        "@type": "Place",
        "name": "Querétaro"
      },
      "audience": {
        "@type": "Audience",
        "audienceType": "Gerentes de producción, mantenimiento y compras"
      },
      "hasOfferCatalog": {
        "@type": "OfferCatalog",
        "name": "Servicios HVAC",
        "itemListElement": [
          {"@type": "Service", "name": "Chillers industriales"},
          {"@type": "Service", "name": "Ventilación industrial"},
          {"@type": "Service", "name": "Instalación de ductos"},
          {"@type": "Service", "name": "Mantenimiento HVAC"},
          {"@type": "Service", "name": "Automatización HVAC"}
        ]
      }
    },
    {
      "@type": "FAQPage",
      "@id": "https://idindustrial.com.mx/instalacion-aire-acondicionado-industrial-queretaro/#faq",
      "mainEntity": [
        <?php foreach ($faqItems as $index => $item): ?>
          {
            "@type": "Question",
            "name": <?php echo json_encode($item['q'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>,
            "acceptedAnswer": {
              "@type": "Answer",
              "text": <?php echo json_encode($item['a'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>
            }
          }<?php echo $index < count($faqItems) - 1 ? ',' : ''; ?>
        <?php endforeach; ?>
      ]
    }
  ]
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>

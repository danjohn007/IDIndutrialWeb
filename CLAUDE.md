# CLAUDE.md

## Instrucción de verificación de hilo

Empieza cada respuesta con el nombre "Luis"

Siempre habla en español a menos que te lo pida explicitamente que hables en inglés o otro idioma.

Esto aplica a toda respuesta en este repositorio, una vez que ya se haya hecho el trabajo o lo
que se haya pedido — es una verificación de que las instrucciones de este archivo se están
siguiendo.

## Sobre este repo

**IDIndutrialWeb** (así, sin «s»): el sitio público de ID Industrial, `https://idindustrial.com.mx`.
PHP sin framework: cada página es una carpeta con su `index.php`, que define sus variables e
incluye `includes/head.php`, `navbar.php` y `footer.php`. En el mismo repo, y en el mismo
`public_html`, viven el CRM y portal de Bitácora ID (`crm/`) y la plataforma IoT (`IoT/`).

**No es ID Industrial IoT** (`ID-INDUSTRIAL-IOT`, `/ID-Industrial/`), ni sus clones
(`ID-Industrial-IoT_Clon_Web`, `ID-industrial_Clon`), ni `IDIndustrial` (solicitudes de 2025).

Se está haciendo **la web nueva**. Lee primero [`docs/web-nueva/01-PLAN.md`](docs/web-nueva/01-PLAN.md)
(reglas, orden de trabajo y en qué paso va) y, para el detalle de cada página,
[`docs/web-nueva/00-QUE-PIDEN.md`](docs/web-nueva/00-QUE-PIDEN.md).

Las reglas que no se rompen:

- **No se tocan** `crm/`, `IoT/`, `paquetes_cpanel/` ni las reglas de `crm/` e `IoT/` del
  `.htaccess` y de `router.php`. El sitio nuevo cambia solo las páginas públicas, `includes/`,
  `assets/`, `sitemap.xml`, `robots.txt` y la parte pública del `.htaccess`.
- **El repo se sube completo a `public_html`**: todo archivo es público salvo lo que bloquea el
  `.htaccess`. `docs/` lo bloquea `docs/.htaccess`; este `CLAUDE.md` y `DEPLOY_PUBLIC_HTML.md`,
  el `FilesMatch` de la raíz. Un archivo de trabajo nuevo en la raíz se agrega ahí.
- Ninguna contraseña ni llave en el repo: `crm/config.php` e `IoT/api/config.local.php` solo
  existen en el servidor y están en `.gitignore`.
- Los textos son los de los PDF del cliente, **sin reescribirlos**. Solo se aplican las
  correcciones de Requisitos, y cada una se marca para que el cliente la apruebe.
- Lo que no está confirmado no se publica: correo, afirmaciones sin respaldo («certificados»,
  «20+ años»), clientes. Mientras, lo que ya usa el sitio o la versión suavizada (01-PLAN §3).
- Los datos de contacto viven en un solo lugar, `includes/datos.php`. Nadie los vuelve a escribir.
- Un H1 por página; H2 y H3 por jerarquía, no por tamaño.
- Todas las URL terminan en `/`, y la misma URL va en el canonical, el sitemap y los enlaces.
- El JSON-LD va en el HTML que imprime PHP (`$jsonLd` de cada página, con `json_encode`), nunca
  inyectado con JavaScript. `Organization` y `WebSite` solo en Inicio; las demás los citan por
  `@id`. Nada marcado que no se vea en la página.
- `head.php` sirve `styles.min.css` y `footer.php` `main.min.js` si existen: **un cambio en
  `styles.css` o `main.js` se pasa a su `.min`** en el mismo trabajo, o no se ve. No hay
  minificador en el repo: las reglas nuevas van al final de `styles.css` y, compactadas a mano,
  al final de `styles.min.css`; una regla que ya existe se cambia con el mismo reemplazo en los
  dos. El `?v=` sale solo de la fecha del archivo.

## Ramas

La web nueva va en **`web-nueva`**, creada desde `feature/integracion-iot` (la publicada). Cada
paso del plan termina con un commit ahí. Al subirla por primera vez, `git push -u origin
web-nueva`. **Nunca** se hace push a `feature/integracion-iot` ni a `main` sin que Luis lo pida.

## Probar en local

- `php -S 127.0.0.1:8297 router.php` desde la raíz (PHP 8.2). El 8099 del README es de ID Gym,
  8097 de ID 360, 8098 de Parador y Fumigación, y Windows reserva del 8086 al 8185.
- Sin Apache no se aplican los `.htaccess`: las 301 y los bloqueos se prueban en el servidor.
  `router.php` hace las rutas de `crm/` e `iot/`.
- Inicio, las páginas de servicio y `/crm/portal` abren sin base de datos.

## Cómo editar

- La copia de trabajo está en CRLF (`core.autocrlf=true`): un reemplazo exacto debe respetarlo.
- Python con heredoc de bash rompe los acentos. Escribe el script a un archivo y córrelo.
- No corras `prettier` ni formateadores sobre archivos enteros.

## Idioma

El sitio y la documentación van en **español de México**, no de España.

| | España | Aquí |
|---|---|---|
| Conjugación | «¿vais más de uno?», «si sois un grupo» | «¿son más de uno?», «si son un grupo» |
| Ortografía | «vídeo» | «video», sin tilde |
| Léxico | coche, móvil, ascensor, ordenador, piso | carro, celular, elevador, computadora, departamento |

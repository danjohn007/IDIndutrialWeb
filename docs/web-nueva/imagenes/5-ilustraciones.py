# Imágenes que acompañan al texto (includes/ilustracion.php): recorta las fotos del repo que
# ninguna página usaba y las pasa a grises, menos los amarillos y los rojos.
#   python docs/web-nueva/imagenes/5-ilustraciones.py [NOMBRE …]
import sys
from concurrent.futures import ThreadPoolExecutor
from PIL import Image, ImageChops, ImageEnhance

N = 'assets/imagesnew/'
G = 'assets/img/'
B = N + 'BANNERS VER2/'
S = N + 'SLIDES2/'

# nombre: (foto, recorte en fracciones (izq, arriba, der, abajo), proporción ancho/alto)
TODO = (0, 0, 1, 1)
FOTOS = {
    # Bitácora ID
    'monitoreo-centralizado-ojo-de-dios': (G + 'monitoreo-inteligente-industrial.webp', TODO, 1),
    'mantenimiento-tablero-electrico-queretaro': (B + 'SUBESTACIONES ELECTRICAS/PAGINA WEB ID INDUSTRIAL_17.jpg', (.3, 0, 1, 1), 1.33),
    'bitacora-id-gestion-documental-inspeccion': (N + '5b701c29-7e74-46ad-ba4d-10d843a79744.jpg', (.2, 0, 1, 1), 1.6),
    # Alarmas
    'panel-control-incendio-nave-queretaro': (S + 'SISTEMAS CONTRA INCENDIO/ID INDUSTRIAL WEB_8.jpg', (.27, 0, .72, 1), 1.33),
    'detector-humo-industrial-queretaro': (N + 'dcee9866-5015-4210-aadc-6475de82181e.jpg', TODO, 1.33),
    'nave-industrial-de-noche-queretaro': (G + 'cctv-para-naves-industriales-qro.webp', (.505, .1, .74, .9), .95),
    'tecnico-revision-sistema-planta': (G + 'instalacion-de-cableado-estructurado-queretaro.webp', (.52, 0, 1, 1), 1),
    'estacion-manual-panel-alarma-incendio': (G + 'fire-alarm-industrial.webp', (.05, 0, .3, 1), .8),
    # Mitigación
    'gabinete-hidrante-manguera-industrial': (N + 'watermarked_img_17318154532537965543.jpg', TODO, 1.33),
    'tuberia-cuarto-bombas-industrial': (G + 'empresas-de-instalacion-de-subestaciones-electricas-queretaro.webp', (.5, 0, 1, 1), 1),
    'extintor-oficinas-queretaro': (N + 'Gemini_Generated_Image_q51b7jq51b7jq51b.jpg', TODO, 1.33),
    'brigada-incendio-almacen-industrial': (N + 'Gemini_Generated_Image_x7dieqx7dieqx7di.jpg', (.15, 0, .85, 1), 1.33),
    'cuadrilla-tecnica-tablero-industrial': (S + 'SUBESTACIONES ELECTRICAS/ID INDUSTRIAL WEB_4.jpg', (.28, 0, 1, 1), 1.33),
    # CCTV
    'camaras-domo-nave-industrial': (N + 'servicios-industriales-06.jpeg', TODO, 1),
    'operador-monitoreo-cctv-planta': (G + 'sistema-de-cctv.webp', (.42, 0, 1, 1), 1.33),
    'camara-seguridad-linea-produccion': (G + 'camaras-de-videovigilancia.jpg', TODO, 1.33),
    'camara-domo-ptz-queretaro': (G + 'sistema-de-camaras-de-seguridad.webp', (.35, 0, 1, 1), 1.15),
    'camara-bala-parque-industrial': (G + 'instalacion-camaras-seguridad-plantas-industriales.webp', (.4, 0, 1, 1), 1.6),
    # Control de accesos
    'torniquetes-acceso-planta-industrial': (N + 'servicios-industriales-04.jpeg', TODO, 1),
    'pluma-acceso-vehicular-industrial': (G + 'plumas-de-acceso-industrial.webp', TODO, 1.33),
    'lector-tarjeta-rfid-planta': (G + 'control-de-acceso-de-personal.webp', (.5, 0, 1, 1), 1.15),
    'lector-huella-puerta-oficina': (G + 'seguridad-industrial-inteligente-queretaro.webp', TODO, 1),
    'camara-y-teclado-control-acceso': (G + 'instalacion-de-voz-y-datos-queretaro.webp', (.6, 0, 1, 1), 1.15),
    # Reloj checador
    'reloj-checador-huella-digital': (S + 'CONTROL DE ACCESOS/PAGINA WEB ID INDUSTRIAL_4.jpg', (.3, 0, 1, 1), 1.33),
    'checador-asistencia-recursos-humanos': (G + 'control-de-acceso-conectado-a-CCTV.webp', TODO, 1),
    'calculo-nomina-reloj-checador': (G + 'control-de-acceso-para-empresas-industriales.webp', (.565, .02, 1, .8), 1.33),
    'registro-transporte-personal-planta': (G + 'instalacion-de-camaras-de-seguridad-precios.webp', (.49, 0, 1, 1), 1.33),
    'lectura-huella-registro-asistencia': (B + 'CONTROL DE ACCESO/PAGINA WEB ID INDUSTRIAL_13.jpg', (.55, 0, .95, 1), 1.4),
    # Cableado
    'panel-parcheo-cables-red': (G + 'instalacion-servidores.webp', TODO, 1.33),
    'fibra-optica-conectores-industrial': (G + 'instalacion-cableado-fibra-optica.webp', TODO, .8),
    'fibra-optica-planta-automatizada': (G + 'instalacion-de-voz-y-datos.webp', (.0, 0, 1, 1), 1.6),
    'tecnico-organiza-cables-rack': (S + 'CABLEADO ESTRUCTURADO/ID INDUSTRIAL WEB_5.jpg', (.27, 0, .75, 1), 1.4),
    'rack-cableado-amarillo-site': (G + 'empresas-de-cableado-estructurado-en-queretaro.webp', (.52, 0, 1, 1), 1.15),
    # Quiénes somos
    'casco-planos-obra-industrial': (S + 'TECNOLOGIA EN LA CONSTRUCCION/PAGINA WEB ID INDUSTRIAL_9.jpg', (.27, 0, 1, 1), 1.33),
    'ingenieros-revisan-planos-nave': (G + 'instaladores-de-cableado.webp', (0, .1, .62, 1), .9),
    'estructura-nave-en-construccion': (G + 'venta-de-subestaciones-electricas-queretaro.webp', TODO, 1.5),
    'cuadrilla-id-industrial-tablero': (G + 'personal-capacitado-industrial.webp', (.4, 0, 1, 1), 1.33),
    'nave-industrial-atardecer-queretaro': (G + 'infraestructura-industrial-en-qro.webp', TODO, 1),
    # Contacto y Data Center
    'pasillo-racks-cableado-azul': (N + 'servicios-industriales-05.jpeg', TODO, .85),
    'tecnico-tablero-distribucion-electrica': (G + 'instalacion-de-fibra-optica-qro.webp', TODO, 1.4),
    'equipos-enfriamiento-industrial': (N + 'servicios-industriales-03.jpeg', TODO, 1.33),
    'cuarto-de-servidores-racks': (S + 'SERVIDORES/PAGINA WEB ID INDUSTRIAL_3.jpg', (.25, 0, 1, 1), 1.33),
    'pasillo-centro-de-datos': (S + 'SERVIDORES/ID INDUSTRIAL WEB_2.jpg', (.25, 0, 1, 1), 1.33),
    # Inicio
    'centro-monitoreo-inteligente': (G + 'centros-de-monitoreo-inteligentes.webp', TODO, 1.33),
    'racks-cable-amarillo-data-center': (N + 'servicios-industriales-01.jpeg', TODO, 1.33),
    'detector-rociador-contra-incendio': (G + 'fire-alarm-industrial.webp', (.71, 0, .97, 1), .8),
    'control-acceso-lector-biometrico': (G + 'control-de-acceso-conectado-a-CCTV-queretaro.webp', TODO, 1),
    'cuadrilla-instalacion-industrial': (G + 'cuadrillas-tecnicas-industriales.webp', (0, .12, 1, 1), .8),
    # Página en inglés
    'clean-agent-cylinders-mexico': (N + 'c1e14f0a-bd64-47b8-bd39-63c43b9e49f3.jpg', TODO, 1.33),
    'fire-pump-control-panel-mexico': (N + 'servicios-industriales-02.jpeg', TODO, 1),
    'industrial-warehouse-docks-mexico': (G + 'embarques-industriales-en-qro.webp', (.72, 0, 1, 1), .85),
    'industrial-engineers-queretaro': (S + 'INDUSTRIAL/ID INDUSTRIAL WEB_1.jpg', (.22, 0, .95, 1), 1.6),
}

# Fotos grandes, a todo lo ancho (includes/portada.php): 1552 × 872 con sus tres versiones.
GRANDES = {
    'bitacora-id-alertas-planta-industrial': (G + 'instalacion-de-cableado-estructurado-en-queretaro.webp', (.5, 0, 1, 1)),
    'industrial-facility-queretaro-mexico': (G + 'cctv-para-naves-industriales.webp', (0, .1, 1, .95)),
    'industrial-plant-engineering-mexico': (G + 'infraestructura-electrica-industrial.webp', TODO),
    'industrial-rooftop-installation-queretaro': (G + 'instalacion-de-conductos-comerciales.webp', (0, .25, 1, .9)),
}


def recorta(ruta, caja, proporcion):
    foto = Image.open(ruta).convert('RGB')
    w, h = foto.size
    foto = foto.crop((round(caja[0] * w), round(caja[1] * h), round(caja[2] * w), round(caja[3] * h)))
    w, h = foto.size
    if w / h > proporcion:
        ancho = round(h * proporcion)
        return foto.crop(((w - ancho) // 2, 0, (w - ancho) // 2 + ancho, h))
    alto = round(w / proporcion)
    return foto.crop((0, (h - alto) // 2, w, (h - alto) // 2 + alto))


def tono(foto):
    """Grises, menos los amarillos, naranjas y rojos."""
    h, s, v = foto.convert('HSV').split()
    deja = [255 if t <= 40 or t >= 246 else (round(255 * (50 - t) / 10) if t < 50 else 0) for t in range(256)]
    s = ImageChops.multiply(s, h.point(deja))
    return ImageEnhance.Contrast(Image.merge('HSV', (h, s, v)).convert('RGB')).enhance(1.05)


def guarda(foto, destino, ancho):
    foto.resize((ancho, round(foto.height * ancho / foto.width)), Image.LANCZOS).save(destino, quality=78, method=6)


def exporta(nombre):
    if nombre in FOTOS:
        ruta, caja, proporcion = FOTOS[nombre]
        foto = recorta(ruta, caja, proporcion)
        ancho = min(960, foto.width)
        foto = tono(foto.resize((ancho, round(foto.height * ancho / foto.width)), Image.LANCZOS))
        guarda(foto, f'{G}{nombre}.webp', ancho)
        guarda(foto, f'{G}{nombre}-480.webp', 480)
    else:
        ruta, caja = GRANDES[nombre]
        foto = tono(recorta(ruta, caja, 1552 / 872).resize((1552, 872), Image.LANCZOS))
        for ancho in (1552, 1440, 1024, 640):
            guarda(foto, f'{G}{nombre}{"" if ancho == 1552 else "-" + str(ancho)}.webp', ancho)


if __name__ == '__main__':
    with ThreadPoolExecutor(4) as hilos:
        list(hilos.map(exporta, sys.argv[1:] or [*FOTOS, *GRANDES]))

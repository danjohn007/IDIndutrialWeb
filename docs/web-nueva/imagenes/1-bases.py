# Paso 1 de los banners de enlace: toma fotos que ya están en el repo y las pasa a grises, dejando
# a color solo el amarillo (cables, etiquetas y logo). Uso, desde la raíz del repo:
#   python docs/web-nueva/imagenes/1-bases.py CARPETA_TEMPORAL
import sys
from PIL import Image, ImageChops, ImageEnhance, ImageFilter

IMG, OPT, NEW = 'assets/img/', 'assets/img/optimized/', 'assets/imagesnew/'
# nombre: (archivo, recorte o None, ¿conserva el amarillo?)
BASES = {
    'cctv-a': (OPT + 'service-card-cctv-industrial.jpg', None, True),
    'cctv-b': (IMG + 'centros-de-monitoreo-inteligentes.webp', None, False),
    'accesos-a': (OPT + 'service-card-control-accesos.jpg', None, True),
    'accesos-b': (IMG + 'plumas-de-acceso-industrial.webp', None, False),
    'cableado-a': (OPT + 'service-card-cableado-estructurado.jpg', None, True),
    'cableado-b': (IMG + 'instalacion-servidores.webp', None, True),
    'datacenter-a': (NEW + 'servicios-industriales-05.jpeg', None, True),
    'mitigacion-a': (OPT + 'mitigacion-incendios-agente-limpio.jpg', None, True),
    'mitigacion-b': (OPT + 'mitigacion-incendios-gabinete-manguera.jpg', None, False),
    'alarmas-a': (OPT + 'deteccion-incendios-sensor-humo.jpg', None, False),
    'alarmas-b': (IMG + 'fire-alarm-industrial.webp', (0, 0, 640, 809), False),
    'reloj-a': (IMG + 'seguridad-industrial-inteligente-queretaro.webp', None, False),
    'ojo-a': (IMG + 'control-de-acceso-biometrico.webp', (850, 0, 1610, 700), True),
    'bitacora-a': (NEW + 'SLIDES2/INDUSTRIAL/ID INDUSTRIAL WEB_3.jpg', (500, 0, 1920, 800), False),
    'quienes-a': (OPT + 'home-industrial.jpg', (480, 0, 1920, 800), False),
}

salida = sys.argv[1]
for nombre, (archivo, recorte, amarillo) in BASES.items():
    foto = Image.open(archivo).convert('RGB')
    if recorte:
        foto = foto.crop(recorte)
    foto.thumbnail((1600, 1600))
    gris = ImageEnhance.Contrast(foto.convert('L').convert('RGB')).enhance(1.12)
    if amarillo:
        h, s, v = foto.convert('HSV').split()
        tono = h.point(lambda x: 255 if 22 <= x <= 42 else 0)      # 31° a 59°
        fuerza = s.point(lambda x: 255 if x > 130 else 0)
        luz = v.point(lambda x: 255 if x > 105 else 0)
        mascara = ImageChops.multiply(ImageChops.multiply(tono, fuerza), luz)
        gris = Image.composite(foto, gris, mascara.filter(ImageFilter.GaussianBlur(1.2)))
    gris.save(f'{salida}/{nombre}.jpg', quality=92)
    print(nombre, gris.size)

# El logo trae «INDUSTRIAL» en blanco; para la franja blanca va en negro.
logo = Image.open(IMG + 'logo-idindustrial.png').convert('RGBA').resize((1000, 264), Image.LANCZOS)
logo.putdata([(20, 20, 20, a) if min(r, g, b) > 150 else (r, g, b, a) for r, g, b, a in logo.getdata()])
logo.crop(logo.getchannel('A').getbbox()).save(f'{salida}/logo.png')

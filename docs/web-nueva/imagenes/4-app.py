# Pantallas de la app para la página de Bitácora ID: recorta la barra de estado y la de abajo, y
# tapa nombres, tarjetas, fotos, números de serie e IP.
#   python docs/web-nueva/imagenes/4-app.py CARPETA_DE_CAPTURAS
# Las capturas son las del 29-dic-2026 (738 × 1600), con el nombre con que llegaron.
import sys
from PIL import Image, ImageDraw

RENGLONES = [516, 638, 761, 883, 1008, 1134, 1256, 1378, 1503]  # Bitácora de accesos
FOTOS = [871, 996, 1367, 1492]

# nombre: (captura, desde, hasta, zonas tapadas), en coordenadas de la captura
PANTALLAS = {
    'datos-por-equipo': ('20', 100, 1440, []),
    'dispositivos': ('22', 100, 1440, []),
    'conectar-equipo': ('23', 100, 1440, []),
    'guia-paso-a-paso': ('24', 100, 1440, []),
    'historial-encendidos': ('26', 100, 1440, []),
    'bitacora-de-accesos': ('28', 100, 1440,
        [(137, y - 15, 592, y + 13) for y in RENGLONES]
        + [(198, y + 15, 592, y + 42) for y in RENGLONES]
        + [(598, y - 1, 682, y + 84) for y in FOTOS]),
    'conectar-hikvision': ('25', 215, 1555, [(262, y - 13, 410, y + 13) for y in (692, 792, 893)]),
    'central-de-incendio': ('27', 888, 1488, [(156, y - 13, 260, y + 12) for y in (1030, 1155, 1281, 1406)]),
}

for nombre, (captura, desde, hasta, zonas) in PANTALLAS.items():
    foto = Image.open(f'{sys.argv[1]}/{captura}.png').convert('RGB')
    dibujo = ImageDraw.Draw(foto)
    for x0, y0, x1, y1 in zonas:
        # Primero se borra todo el renglón; la barra gris es solo el adorno.
        dibujo.rectangle((x0, y0, x1, y1), fill=foto.getpixel((x0 - 4, y0)))
        largo = x1 if x1 - x0 < 200 else x0 + 200
        dibujo.rounded_rectangle((x0 + 2, y0 + 3, largo - 2, y1 - 3), 6, fill='#363c43')
    foto = foto.crop((0, desde, 738, hasta))
    foto.save(f'assets/img/app-bitacora-id-{nombre}.webp', quality=82, method=6)
    foto.resize((420, round(foto.height * 420 / 738)), Image.LANCZOS).save(
        f'assets/img/app-bitacora-id-{nombre}-420.webp', quality=82, method=6)

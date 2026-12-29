# Paso 3 de los banners de enlace: pasa las capturas a WebP, con sus tamaños, a assets/img/.
#   python docs/web-nueva/imagenes/3-exportar.py CARPETA_TEMPORAL
import sys
from PIL import Image

NOMBRES = {
    'cctv-a': 'banner-cctv-industrial-queretaro',
    'cctv-b': 'banner-monitoreo-camaras-seguridad-queretaro',
    'accesos-a': 'banner-control-de-accesos-torniquetes-queretaro',
    'accesos-b': 'banner-control-de-acceso-vehicular-queretaro',
    'cableado-a': 'banner-cableado-estructurado-queretaro',
    'cableado-b': 'banner-cableado-panel-de-parcheo-queretaro',
    'datacenter-a': 'banner-data-centers-sites-queretaro',
    'mitigacion-a': 'banner-mitigacion-de-incendios-queretaro',
    'mitigacion-b': 'banner-hidrantes-rociadores-queretaro',
    'alarmas-a': 'banner-detector-de-humo-queretaro',
    'alarmas-b': 'banner-panel-alarma-contra-incendios-queretaro',
    'reloj-a': 'banner-reloj-checador-queretaro',
    'ojo-a': 'banner-ojo-de-dios-integracion-cctv',
    'bitacora-a': 'banner-bitacora-id-app',
    'quienes-a': 'banner-ingenieria-obra-civil-queretaro',
    'portada-bitacora': 'bitacora-id-soporte-mantenimiento-industrial',
}


def guarda(foto, destino, ancho):
    if ancho != foto.width:
        foto = foto.resize((ancho, round(foto.height * ancho / foto.width)), Image.LANCZOS)
    foto.save(destino, quality=80, method=6)


for clave, nombre in NOMBRES.items():
    foto = Image.open(f'{sys.argv[1]}/out/{clave}.png').convert('RGB')
    guarda(foto, f'assets/img/{nombre}.webp', foto.width)
    for ancho in (640, 1024, 1440):
        guarda(foto, f'assets/img/{nombre}-{ancho}.webp', ancho)
    if clave != 'portada-bitacora':
        foto = Image.open(f'{sys.argv[1]}/out/{clave}-movil.png').convert('RGB')
        guarda(foto, f'assets/img/{nombre}-movil.webp', foto.width)

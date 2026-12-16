#!/usr/bin/env python3
"""
Inicio (Home) con widgets NATIVOS de Elementor (opción B, mismo método que Compañía, Servicios, Aplicaciones y
Tecnología): genera inicio-es.json (_elementor_data) a partir del contenido de la página publicada (prod, página 223),
exportado a inicio-fuente-es.json.

Widgets clásicos (container, heading, text-editor, button, image, html); nada atómico (e-*). Cada contenedor / widget
lleva la clase del bloque original (fs-hero__title, fs-cifras__item, …) y assets/css/sections/ini-nativo.css adapta las
reglas al HTML de Elementor (bloque espejo: espejo.py … ini). Todo cuelga de .fs-nat. Las listas son libres: se agrega o
quita una cifra, un paso, una clave, una tarjeta, un testimonio o un logo duplicando o borrando su contenedor / widget.

Quedan como widgets propios, porque leen contenido de otro lado y así siguen vinculados:
- fs-proyectos-carrusel: las fichas del carrusel de proyectos salen del proyecto (CPT); el título, la intro y el botón de
  esa sección son nativos.
- fs-faq-home: las preguntas salen de la página maestra de preguntas frecuentes (por faq_id).
- fs-form-estudio: formulario con antispam.

Detalles del markup nativo:
- Video del hero: widget HTML con el <video class="fs-hero__video" data-src> del diseño (hero-video.js lo carga solo en
  escritorio); para cambiarlo se edita la URL de data-src.
- Logos del hero y de certificaciones: widgets Imagen; el modificador de cada logo (fs-hero__logo--edf, …) va en
  Avanzado > Clases CSS. El texto alternativo es el de la biblioteca de medios.
- Certificaciones: la tira se carga una vez; emp/nativo.js la duplica para el bucle infinito (como en Compañía).
- Testimonios: contenedor .fs-tcar > .fs-tcar__track > .fs-tcar__card; ini/nativo.js le pone los atributos y las flechas
  que busca carousel-arrows.js.
- "Por qué importa": Editor de texto con la <ul class="wp-block-list fs-porque__lista fs-tic-list"> (la clase va en la ul:
  motion.js revela la lista y escalona sus <li>).

Uso: python3 generar-inicio.py inicio-fuente-es.json > inicio-es.json
"""
import json
import sys

from importlib.machinery import SourceFileLoader
from pathlib import Path

# Helpers compartidos con Compañía (eid, contenedor, widget, titulo, texto, boton, imagen, linea)
base = SourceFileLoader('generar_compania', str(Path(__file__).with_name('generar-compania.py'))).load_module()
eid, contenedor, widget, titulo, texto, boton, imagen, linea = (base.eid, base.contenedor, base.widget, base.titulo,
                                                                base.texto, base.boton, base.imagen, base.linea)


def seccion(semilla, clase, hijos, alignfull=True):
    """Contenedor raíz = la <section> del diseño. Cifras no lleva alignfull (su section es solo fs-section fs-cifras)."""
    clases = 'fs-sin-espacios fs-section ' + ('alignfull ' if alignfull else '') + 'fs-nat ' + clase
    return contenedor('ini-' + semilla, clases, hijos, tag='section', inner=False)


def parrafos(semilla, clases, txt):
    """Editor de texto con un <p> por línea (los campos "Un párrafo por línea" del widget propio)."""
    return widget(semilla, 'text-editor', clases,
                  {'editor': ''.join('<p>%s</p>' % l.strip() for l in txt.split('\n') if l.strip())})


def enlazado(semilla, clases, txt, url, externo=False):
    """Título <p> con enlace."""
    t = linea(semilla, clases, txt)
    t['settings']['link'] = {'url': url, 'is_external': 'on' if externo else '', 'nofollow': '', 'custom_attributes': ''}
    return t


def cta(semilla, raiz, s):
    """Botón de sección: el widget lleva las clases del grupo y del botón (fs-x__actions fs-x__cta)."""
    return boton(semilla, raiz + '__actions ' + raiz + '__cta', s['boton_texto'], s['boton_enlace'])


def hero(c):
    h = c['fs-hero']
    logos = [imagen('ini-hero-logo-%d' % n, 'fs-hero__logo fs-hero__logo--' + l['clase'], l['logo'])
             for n, l in enumerate(h['logos'], start=1)]
    video = widget('ini-hero-video', 'html', 'fs-hero__video-w', {
        'html': '<video class="fs-hero__video" data-src="%s" muted loop playsinline preload="none" aria-hidden="true">'
                '</video>' % h['video']})
    return seccion('hero', 'fs-hero', [
        imagen('ini-hero-bg', 'fs-hero__bg', h['foto']),
        video,
        contenedor('ini-hero-content', 'fs-hero__content', [
            titulo('ini-hero-title', 'fs-hero__title', h['titulo'], 'h1'),
            texto('ini-hero-text', 'fs-hero__text', h['texto']),
            cta('ini-hero-cta', 'fs-hero', h),
            linea('ini-hero-clients', 'fs-hero__clients', h['clientes']),
            contenedor('ini-hero-logos', 'fs-hero__logos', logos),
        ]),
    ])


def cifras(c):
    f = c['fs-cifras']
    items = [contenedor('ini-cifra-%d' % n, 'fs-cifras__item', [
        linea('ini-cifra-num-%d' % n, 'fs-cifras__num', i['numero']),
        linea('ini-cifra-label-%d' % n, 'fs-cifras__label', i['etiqueta']),
    ]) for n, i in enumerate(f['items'], start=1)]
    return seccion('cifras', 'fs-cifras', [
        titulo('ini-cifras-title', 'fs-cifras__title', '%s<br><strong>%s</strong>' % (f['titulo'], f['titulo_destacado']),
               'h2'),
        contenedor('ini-cifras-items', 'fs-cifras__items', items),
    ], alignfull=False)


def proceso(c):
    p = c['fs-proceso']
    pasos = [contenedor('ini-paso-%d' % n, 'fs-proceso__paso', [
        linea('ini-paso-num-%d' % n, 'fs-proceso__num', x['numero']),
        titulo('ini-paso-title-%d' % n, 'fs-proceso__paso-title', x['titulo'], 'h3'),
        texto('ini-paso-text-%d' % n, 'fs-proceso__paso-text', x['texto']),
    ]) for n, x in enumerate(p['pasos'], start=1)]
    return seccion('proceso', 'fs-proceso', [
        titulo('ini-proceso-title', 'fs-proceso__title', p['titulo'], 'h2'),
        parrafos('ini-proceso-intro', 'fs-proceso__intro', p['intro']),
        contenedor('ini-proceso-pasos', 'fs-proceso__pasos', pasos),
        cta('ini-proceso-cta', 'fs-proceso', p),
    ])


def tecnologia(c):
    t = c['fs-tecnologia']
    claves = [contenedor('ini-tecno-feature-%d' % n, 'fs-tecno__feature', [
        titulo('ini-tecno-feature-title-%d' % n, 'fs-tecno__feature-title', k['titulo'], 'h3'),
        texto('ini-tecno-feature-text-%d' % n, 'fs-tecno__feature-text', k['texto']),
    ]) for n, k in enumerate(t['claves'], start=1)]
    return seccion('tecno', 'fs-tecno', [
        contenedor('ini-tecno-inner', 'fs-tecno__inner', [
            imagen('ini-tecno-foto', 'fs-tecno__foto', t['foto']),
            contenedor('ini-tecno-col', 'fs-tecno__col', [
                imagen('ini-tecno-logo', 'fs-tecno__logo', t['logo']),
                titulo('ini-tecno-title', 'fs-tecno__title', t['titulo'], 'h2'),
                parrafos('ini-tecno-intro', 'fs-tecno__intro', t['intro']),
                contenedor('ini-tecno-features', 'fs-tecno__features', claves),
            ]),
        ]),
    ])


def cuerpos(c):
    q = c['fs-cuerpos']
    cards = [contenedor('ini-cuerpo-%d' % n, 'fs-cuerpos__card', [
        imagen('ini-cuerpo-foto-%d' % n, 'fs-cuerpos__foto', k['foto']),
        linea('ini-cuerpo-badge-%d' % n, 'fs-cuerpos__badge', k['etiqueta']),
        titulo('ini-cuerpo-title-%d' % n, 'fs-cuerpos__card-title', k['titulo'], 'h3'),
        texto('ini-cuerpo-text-%d' % n, 'fs-cuerpos__text', k['texto']),
        enlazado('ini-cuerpo-link-%d' % n, 'fs-cuerpos__link', k['link_texto'], k['link']['url']),
    ]) for n, k in enumerate(q['cards'], start=1)]
    return seccion('cuerpos', 'fs-cuerpos', [
        titulo('ini-cuerpos-title', 'fs-cuerpos__title', q['titulo'], 'h2'),
        texto('ini-cuerpos-intro', 'fs-cuerpos__intro', q['intro']),
        contenedor('ini-cuerpos-cards', 'fs-cuerpos__cards fs-mcarousel', cards),
    ])


def servicios(c):
    s = c['fs-servicios']
    cards = [contenedor('ini-servicio-%d' % n, 'fs-servicios__card', [
        imagen('ini-servicio-foto-%d' % n, 'fs-servicios__foto', k['foto']),
        titulo('ini-servicio-title-%d' % n, 'fs-servicios__card-title', k['titulo'], 'h3'),
        texto('ini-servicio-text-%d' % n, 'fs-servicios__text', k['texto']),
    ]) for n, k in enumerate(s['cards'], start=1)]
    return seccion('servicios', 'fs-servicios', [
        titulo('ini-servicios-title', 'fs-servicios__title', s['titulo'], 'h2'),
        texto('ini-servicios-intro', 'fs-servicios__intro', s['intro']),
        contenedor('ini-servicios-cards', 'fs-servicios__cards fs-mcarousel', cards),
        cta('ini-servicios-cta', 'fs-servicios', s),
    ])


def proyectos(c):
    p = c['fs-proyectos-destacados']
    carrusel = widget('ini-proyectos-carrusel', 'fs-proyectos-carrusel', '', {
        'proyectos': [{'_id': eid('ini-proyecto-%d' % n), 'proyecto_id': x['proyecto_id']}
                      for n, x in enumerate(p['proyectos'], start=1)]})
    del carrusel['settings']['_css_classes']
    return seccion('proyectos', 'fs-proyectos', [
        titulo('ini-proyectos-title', 'fs-proyectos__title', p['titulo'], 'h2'),
        texto('ini-proyectos-intro', 'fs-proyectos__intro', p['intro']),
        carrusel,
        cta('ini-proyectos-cta', 'fs-proyectos', p),
    ])


def testimonios(c):
    t = c['fs-testimonios']
    cards = []
    for n, x in enumerate(t['testimonios'], start=1):
        autor = [linea('ini-testimonio-nombre-%d' % n, 'fs-tcar__nombre', x['nombre'])]
        if x.get('cargo'):
            autor.append(linea('ini-testimonio-cargo-%d' % n, 'fs-tcar__cargo', x['cargo']))
        if x.get('empresa'):
            autor.append(enlazado('ini-testimonio-empresa-%d' % n, 'fs-tcar__empresa', x['empresa'], x['enlace'], True)
                         if x.get('enlace') else linea('ini-testimonio-empresa-%d' % n, 'fs-tcar__empresa', x['empresa']))
        cards.append(contenedor('ini-testimonio-%d' % n, 'fs-tcar__card', [
            linea('ini-testimonio-cita-%d' % n, 'fs-tcar__quote', x['cita']),
            contenedor('ini-testimonio-autor-%d' % n, 'fs-tcar__autor', autor),
        ]))
    logos = [imagen('ini-cert-%d' % n, 'fs-certificaciones__logo fs-certificaciones__logo--' + l['clase'], l['logo'])
             for n, l in enumerate(t['certificaciones'], start=1)]
    return seccion('testimonios', 'fs-testimonios', [
        titulo('ini-testimonios-title', 'fs-testimonios__title', t['titulo'], 'h2'),
        texto('ini-testimonios-intro', 'fs-testimonios__intro', t['intro']),
        contenedor('ini-tcar', 'fs-tcar', [contenedor('ini-tcar-track', 'fs-tcar__track', cards)]),
        contenedor('ini-cert', 'fs-certificaciones', [
            titulo('ini-cert-title', 'fs-certificaciones__title', t['cert_titulo'], 'h3'),
            contenedor('ini-cert-marquee', 'fs-emp-marquee fs-cert-marquee fs-no-reveal', [
                contenedor('ini-cert-track', 'fs-emp-marquee__track', [
                    contenedor('ini-cert-half', 'fs-emp-marquee__half', logos)]),
            ]),
        ]),
    ])


def porque(c):
    p = c['fs-porque']
    lista = widget('ini-porque-lista', 'text-editor', 'fs-porque__lista-w', {
        'editor': '<ul class="wp-block-list fs-porque__lista fs-tic-list">' + ''.join('<li>%s</li>' % x for x in p['puntos'])
                  + '</ul>'})
    return seccion('porque', 'fs-porque', [
        contenedor('ini-porque-inner', 'fs-porque__inner', [
            contenedor('ini-porque-col', 'fs-porque__col', [
                titulo('ini-porque-title', 'fs-porque__title', p['titulo'], 'h2'),
                parrafos('ini-porque-intro', 'fs-porque__intro', p['intro']),
                lista,
            ]),
            imagen('ini-porque-foto', 'fs-porque__foto', p['foto']),
        ]),
    ])


def faq(c):
    """Preguntas frecuentes: widget propio (lee las preguntas de la página maestra por faq_id)."""
    s = dict(c['fs-faq-home'])
    return {'id': eid('ini-faq'), 'elType': 'container', 'settings': {'content_width': 'full', 'css_classes': 'fs-sin-espacios'},
            'elements': [{'id': eid('ini-faq-w'), 'elType': 'widget', 'settings': s, 'elements': [],
                          'widgetType': 'fs-faq-home'}], 'isInner': False}


def form(c):
    """Formulario de estudio: widget propio (antispam), sin variante (como en la Home publicada)."""
    return {'id': eid('ini-form'), 'elType': 'container', 'settings': {'content_width': 'full', 'css_classes': 'fs-sin-espacios'},
            'elements': [{'id': eid('ini-form-w'), 'elType': 'widget', 'settings': [], 'elements': [],
                          'widgetType': 'fs-form-estudio'}], 'isInner': False}


if __name__ == '__main__':
    contenido = json.load(open(sys.argv[1], encoding='utf-8'))
    secciones = (hero, cifras, proceso, tecnologia, cuerpos, servicios, proyectos, testimonios, porque, faq, form)
    print(json.dumps([f(contenido) for f in secciones], ensure_ascii=False, indent=1))

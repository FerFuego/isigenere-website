#!/usr/bin/env python3
"""
Servicios con widgets NATIVOS de Elementor (opción B, mismo método que Compañía): genera servicios-es.json
(_elementor_data) a partir del contenido de la página publicada (prod, página 177), exportado a servicios-fuente-es.json.

Widgets clásicos (container, heading, text-editor, button, image); nada atómico (e-*). Cada contenedor / widget lleva la
clase del bloque original (fs-serv-…) y assets/css/sections/serv-nativo.css adapta las reglas al HTML de Elementor.
Todo cuelga de .fs-nat. Las pestañas fijas siguen siendo las de assets/js/serv/tabs.js: buscan .fs-serv-tabs >
.fs-serv-tabs__bar > .fs-serv-tab con un a[href^="#"] (el enlace del Título de la pestaña) y la fila con ese id (CSS ID
del contenedor de la fila).

Uso: python3 generar-servicios.py servicios-fuente-es.json > servicios-es.json
"""
import json
import sys

from importlib.machinery import SourceFileLoader
from pathlib import Path

# Helpers compartidos con Compañía (eid, contenedor, widget, titulo, texto, boton, imagen, linea, seccion, form)
base = SourceFileLoader('generar_compania', str(Path(__file__).with_name('generar-compania.py'))).load_module()
contenedor, widget, titulo, texto, boton, imagen, linea = (base.contenedor, base.widget, base.titulo, base.texto,
                                                           base.boton, base.imagen, base.linea)


def seccion(semilla, clase, hijos, css_id=None):
    s = base.seccion('serv-' + semilla, clase, hijos)
    if css_id:
        s['settings']['_element_id'] = css_id
    return s


def hero(c):
    h = c['fs-serv-hero']
    return seccion('hero', 'fs-serv-hero', [
        imagen('serv-hero-bg', 'fs-serv-hero__bg', h['hero_bg']),
        contenedor('serv-hero-content', 'fs-serv-hero__content', [
            titulo('serv-hero-title', 'fs-serv-hero__title', h['hero_title'], 'h1'),
            texto('serv-hero-text', 'fs-serv-hero__text', h['hero_text']),
            boton('serv-hero-cta', 'fs-serv-hero__ctas fs-serv-hero__cta', h['hero_cta'], h['hero_cta_enlace']),
        ]),
    ])


def intro(c):
    i = c['fs-serv-intro']
    # id="servicios": ancla del menú (Servicios > …) igual que la sección original
    return seccion('intro', 'fs-serv-intro', [
        titulo('serv-intro-title', 'fs-serv-intro__title', i['intro_title'], 'h2'),
        texto('serv-intro-text', 'fs-serv-intro__text', i['intro_text']),
    ], css_id='servicios')


def pestana(n, t):
    tit = titulo('serv-tab-title-%d' % n, 'fs-serv-tab__title', t['tab_title'], 'p')
    tit['settings']['link'] = {'url': t['tab_title_enlace']['url'], 'is_external': '', 'nofollow': '', 'custom_attributes': ''}
    return contenedor('serv-tab-%d' % n, 'fs-serv-tab', [
        linea('serv-tab-num-%d' % n, 'fs-serv-tab__num', t['tab_num']),
        tit,
        linea('serv-tab-text-%d' % n, 'fs-serv-tab__text', t['tab_text']),
    ])


def fila(n, r):
    items = [contenedor('serv-row-%d-item-%d' % (n, j), 'fs-serv-item', [
        linea('serv-row-%d-item-title-%d' % (n, j), 'fs-serv-item__title', it[0]),
        texto('serv-row-%d-item-text-%d' % (n, j), 'fs-serv-item__text', it[1]),
    ]) for j, it in enumerate(r['items'])]
    row = contenedor('serv-row-%d' % n, 'fs-serv-row', [
        imagen('serv-row-img-%d' % n, 'fs-serv-row__img', r['row_img']),
        contenedor('serv-row-body-%d' % n, 'fs-serv-row__body', [
            contenedor('serv-row-eyebrow-%d' % n, 'fs-serv-eyebrow fs-reveal', [
                linea('serv-row-eyebrow-num-%d' % n, 'fs-serv-eyebrow__num', r['eyebrow_num']),
                linea('serv-row-eyebrow-label-%d' % n, 'fs-serv-eyebrow__label', r['eyebrow_label']),
            ]),
            titulo('serv-row-title-%d' % n, 'fs-serv-row__title', r['row_title'], 'h3'),
            texto('serv-row-text-%d' % n, 'fs-serv-row__text', r['row_text']),
            contenedor('serv-row-items-%d' % n, 'fs-serv-row__items', items),
            boton('serv-row-cta-%d' % n, 'fs-serv-row__ctas fs-serv-row__cta', r['row_cta'], r['row_cta_enlace']),
        ]),
    ])
    # CSS ID de la fila = ancla de su pestaña (/servicios/#fabricacion-y-suministro)
    row['settings']['_element_id'] = r['id']
    return row


def servicios(c):
    s = c['fs-serv-servicios']
    tabs = contenedor('serv-tabs', 'fs-serv-tabs fs-no-reveal', [
        contenedor('serv-tabs-bar', 'fs-serv-tabs__bar', [pestana(n, t) for n, t in enumerate(s['tab_filas'], start=1)]),
    ])
    return seccion('servicios', 'fs-serv-servicios', [tabs] + [fila(n, r) for n, r in enumerate(s['row_filas'], start=1)])


def porque(c):
    p = c['fs-serv-porque']
    motivo = lambda n, txt: contenedor('serv-motivo-%d' % n, 'fs-serv-motivo fs-reveal fs-reveal--zoom', [
        texto('serv-motivo-text-%d' % n, 'fs-serv-motivo__text', txt)])
    m = p['motivos']
    # Dos filas como el original: 3 arriba y el resto abajo (se agregan / quitan duplicando la caja en su fila)
    return seccion('porque', 'fs-serv-porque', [
        titulo('serv-porque-title', 'fs-serv-porque__title', p['porque_title'], 'h2'),
        contenedor('serv-porque-grid', 'fs-serv-porque__grid', [
            contenedor('serv-porque-row-1', 'fs-serv-porque__row', [motivo(n, t) for n, t in enumerate(m[:3])]),
            contenedor('serv-porque-row-2', 'fs-serv-porque__row', [motivo(n + 3, t) for n, t in enumerate(m[3:])]),
        ]),
    ])


def form(c):
    """Formulario de estudio: widget propio (antispam), variante página. Mismo id de ancla que el original."""
    f = base.form(c)
    f['id'] = base.eid('serv-form')
    f['elements'][0]['id'] = base.eid('serv-form-w')
    f['elements'][0]['settings'] = {'variante': 'pagina'}
    return f


if __name__ == '__main__':
    contenido = json.load(open(sys.argv[1], encoding='utf-8'))
    limpio = lambda v: (v.replace('\n', ' ').replace('  ', ' ') if isinstance(v, str) else
                        [limpio(x) for x in v] if isinstance(v, list) else
                        {k: limpio(x) for k, x in v.items()} if isinstance(v, dict) else v)
    print(json.dumps(limpio([f(contenido) for f in (hero, intro, servicios, porque, form)]), ensure_ascii=False, indent=1))

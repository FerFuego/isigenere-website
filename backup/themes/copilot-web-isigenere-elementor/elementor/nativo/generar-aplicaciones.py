#!/usr/bin/env python3
"""
Aplicaciones con widgets NATIVOS de Elementor (opción B, mismo método que Compañía y Servicios): genera
aplicaciones-es.json (_elementor_data) a partir del contenido de la página publicada (prod, página 144), exportado a
aplicaciones-fuente-es.json.

Widgets clásicos (container, heading, text-editor, button, image); nada atómico (e-*). Cada contenedor / widget lleva la
clase del bloque original (fs-apl-…) y assets/css/sections/apl-nativo.css adapta las reglas al HTML de Elementor.
Todo cuelga de .fs-nat. Las listas que en el widget propio eran fijas (filas, cards, etiquetas, usos, fases, ítems de
la lista con tic) quedan libres: se agregan / quitan duplicando o borrando el contenedor o widget.

Quedan como widgets propios:
  - FAQ (fs-apl-faq): las preguntas están vinculadas a la página de FAQs (faq_id); en nativo se perdería el vínculo.
  - Formulario de estudio (fs-form-estudio): antispam.

Pestañas 01-04 de "Cada entorno": el componente de Servicios (assets/js/serv/tabs.js): .fs-serv-tabs > .fs-serv-tabs__bar
> .fs-serv-tab con un a[href^="#"] (enlace del Título) y la fila con ese id (CSS ID del contenedor de la fila).

Animaciones (motion.js): los widgets de la columna de cada fila y de cada fase llevan .fs-reveal, así son hijos directos
de su contenedor como en el original y las reglas de escalonado (__body > .fs-reveal, __step > .fs-reveal) siguen valiendo.

Uso: python3 generar-aplicaciones.py aplicaciones-fuente-es.json > aplicaciones-es.json
"""
import json
import sys

from importlib.machinery import SourceFileLoader
from pathlib import Path

# Helpers compartidos con Compañía (eid, contenedor, widget, titulo, texto, boton, imagen, linea, lista, seccion, form)
base = SourceFileLoader('generar_compania', str(Path(__file__).with_name('generar-compania.py'))).load_module()
contenedor, titulo, texto, boton, imagen, linea, lista = (base.contenedor, base.titulo, base.texto, base.boton,
                                                          base.imagen, base.linea, base.lista)


def seccion(semilla, clase, hijos):
    return base.seccion('apl-' + semilla, clase, hijos)


def hero(c):
    h = c['fs-apl-hero']
    return seccion('hero', 'fs-apl-hero', [
        imagen('apl-hero-bg', 'fs-apl-hero__bg', h['hero_bg']),
        contenedor('apl-hero-content', 'fs-apl-hero__content', [
            titulo('apl-hero-title', 'fs-apl-hero__title', h['hero_title'], 'h1'),
            texto('apl-hero-text', 'fs-apl-hero__text', h['hero_text']),
            boton('apl-hero-cta', 'fs-apl-hero__actions fs-apl-hero__cta', h['hero_cta'], h['hero_cta_enlace']),
        ]),
    ])


def pestana(n, r):
    tit = titulo('apl-tab-title-%d' % n, 'fs-serv-tab__title', r['entornos_label'], 'p')
    tit['settings']['link'] = {'url': '#' + r['id'], 'is_external': '', 'nofollow': '', 'custom_attributes': ''}
    return contenedor('apl-tab-%d' % n, 'fs-serv-tab', [
        linea('apl-tab-num-%d' % n, 'fs-serv-tab__num', r['entornos_num']),
        tit,
        linea('apl-tab-text-%d' % n, 'fs-serv-tab__text', r['entornos_tab_text']),
    ])


def fila(n, r):
    row = contenedor('apl-row-%d' % n, 'fs-apl-entornos__row', [
        imagen('apl-row-img-%d' % n, 'fs-apl-entornos__img', r['entornos_img']),
        contenedor('apl-row-body-%d' % n, 'fs-apl-entornos__body', [
            contenedor('apl-row-badge-%d' % n, 'fs-apl-entornos__badge fs-reveal', [
                linea('apl-row-num-%d' % n, 'fs-apl-entornos__num', r['entornos_num']),
                linea('apl-row-label-%d' % n, 'fs-apl-entornos__label', r['entornos_label']),
            ]),
            titulo('apl-row-heading-%d' % n, 'fs-apl-entornos__heading fs-reveal', r['entornos_heading'], 'h3'),
            texto('apl-row-text-%d' % n, 'fs-apl-entornos__text fs-reveal', r['entornos_text']),
            lista('apl-row-list-%d' % n, 'fs-apl-entornos__list fs-reveal', r['entornos_list']),
            boton('apl-row-cta-%d' % n, 'fs-apl-entornos__actions fs-apl-entornos__cta fs-reveal', r['entornos_cta'],
                  r['entornos_cta_enlace']),
        ]),
    ])
    # CSS ID de la fila = ancla de su pestaña y del menú (/aplicaciones/#balsas)
    row['settings']['_element_id'] = r['id']
    return row


def entornos(c):
    e = c['fs-apl-entornos']
    filas = e['entornos_row_filas']
    return seccion('entornos', 'fs-apl-entornos', [
        titulo('apl-entornos-title', 'fs-apl-entornos__title', e['entornos_title'], 'h2'),
        texto('apl-entornos-intro', 'fs-apl-entornos__intro', e['entornos_intro']),
        contenedor('apl-tabs', 'fs-serv-tabs fs-apl-entornos__tabs fs-no-reveal', [
            contenedor('apl-tabs-bar', 'fs-serv-tabs__bar', [pestana(n, r) for n, r in enumerate(filas, start=1)]),
        ]),
        contenedor('apl-rows', 'fs-apl-entornos__rows', [fila(n, r) for n, r in enumerate(filas, start=1)]),
    ])


def superficies(c):
    s = c['fs-apl-superficies']

    def card(n, k):
        return contenedor('apl-card-%d' % n, 'fs-apl-superficies__card', [
            imagen('apl-card-img-%d' % n, 'fs-apl-superficies__img', k['superficies_img']),
            titulo('apl-card-title-%d' % n, 'fs-apl-superficies__card-title', k['superficies_card_title'], 'h3'),
            texto('apl-card-text-%d' % n, 'fs-apl-superficies__text', k['superficies_text']),
            contenedor('apl-card-tags-%d' % n, 'fs-apl-superficies__tags', [
                linea('apl-card-%d-tag-%d' % (n, j), 'fs-apl-superficies__tag', t)
                for j, t in enumerate(k['superficies_tags'], start=1)]),
        ])

    return seccion('superficies', 'fs-apl-superficies', [
        titulo('apl-superficies-title', 'fs-apl-superficies__title', s['superficies_title'], 'h2'),
        texto('apl-superficies-intro', 'fs-apl-superficies__intro', s['superficies_intro']),
        contenedor('apl-cards', 'fs-apl-superficies__cards', [card(n, k) for n, k in enumerate(s['superficies_cards'], start=1)]),
    ])


def usos(c):
    u = c['fs-apl-usos']
    iconos = c['_iconos']
    items = [contenedor('apl-uso-%d' % n, 'fs-apl-usos__item', [
        imagen('apl-uso-icon-%d' % n, 'fs-apl-usos__icon', iconos[i['icono']]),
        titulo('apl-uso-title-%d' % n, 'fs-apl-usos__item-title', i['usos_item_title'], 'h3'),
        texto('apl-uso-text-%d' % n, 'fs-apl-usos__text', i['usos_text']),
    ]) for n, i in enumerate(u['usos_items'], start=1)]
    return seccion('usos', 'fs-apl-usos', [
        titulo('apl-usos-title', 'fs-apl-usos__title', u['usos_title'], 'h2'),
        contenedor('apl-usos-grid', 'fs-apl-usos__grid', items),
    ])


def fases(c):
    f = c['fs-apl-fases']
    pasos = [contenedor('apl-fase-%d' % n, 'fs-apl-fases__step', [
        linea('apl-fase-num-%d' % n, 'fs-apl-fases__num fs-reveal', p['fases_num']),
        titulo('apl-fase-title-%d' % n, 'fs-apl-fases__step-title fs-reveal', p['fases_step_title'], 'h3'),
        texto('apl-fase-text-%d' % n, 'fs-apl-fases__text fs-reveal', p['fases_text']),
    ]) for n, p in enumerate(f['fases_steps'], start=1)]
    return seccion('fases', 'fs-apl-fases', [
        titulo('apl-fases-title', 'fs-apl-fases__title', f['fases_title'], 'h2'),
        contenedor('apl-fases-steps', 'fs-apl-fases__steps', pasos),
        boton('apl-fases-cta', 'fs-apl-fases__actions fs-apl-fases__cta', f['fases_cta'], f['fases_cta_enlace']),
    ])


def faq(c):
    """FAQ: sigue siendo el widget propio (preguntas vinculadas a la página de FAQs)."""
    return {'id': base.eid('apl-faq'), 'elType': 'container', 'settings': {'content_width': 'full', 'css_classes': 'fs-sin-espacios'},
            'elements': [{'id': base.eid('apl-faq-w'), 'elType': 'widget', 'settings': dict(c['fs-apl-faq']), 'elements': [],
                          'widgetType': 'fs-apl-faq'}],
            'isInner': False}


def form(c):
    """Formulario de estudio: widget propio (antispam), variante página."""
    f = base.form(c)
    f['id'] = base.eid('apl-form')
    f['elements'][0]['id'] = base.eid('apl-form-w')
    f['elements'][0]['settings'] = {'variante': 'pagina'}
    return f


if __name__ == '__main__':
    contenido = json.load(open(sys.argv[1], encoding='utf-8'))
    limpio = lambda v: (v.replace('\n', ' ').replace('  ', ' ') if isinstance(v, str) else
                        [limpio(x) for x in v] if isinstance(v, list) else
                        {k: limpio(x) for k, x in v.items()} if isinstance(v, dict) else v)
    print(json.dumps(limpio([f(contenido) for f in (hero, entornos, superficies, usos, fases, faq, form)]),
                     ensure_ascii=False, indent=1))

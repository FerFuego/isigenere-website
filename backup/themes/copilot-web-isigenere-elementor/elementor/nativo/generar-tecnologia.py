#!/usr/bin/env python3
"""
Tecnología con widgets NATIVOS de Elementor (opción B, mismo método que Compañía, Servicios y Aplicaciones): genera
tecnologia-es.json (_elementor_data) a partir del contenido de la página publicada (prod, página 156), exportado a
tecnologia-fuente-es.json.

Widgets clásicos (container, heading, text-editor, button, image); nada atómico (e-*). Cada contenedor / widget lleva la
clase del bloque original (fs-tec-…) y assets/css/sections/tec-nativo.css adapta las reglas al HTML de Elementor.
Todo cuelga de .fs-nat. Las listas que en el widget propio eran fijas (cards de componentes, puntos de cada columna de
"Qué aporta", puntos de anclaje) quedan libres como las demás: se agregan / quitan duplicando o borrando el contenedor o
widget. Cada ítem de lista (tic, chip, factor, tipo de anclaje, documento) es un Título <p> con la clase del ítem.

Íconos por clase modificadora (como en el widget propio): factores del reto (fs-tec-factor--nivel, …), tarjetas de
expertos (fs-tec-expertos__card--ingenieria, …) y cabeceras de "Qué aporta" (fs-tec-col__head--materiales, …). Un ítem
duplicado conserva el ícono del original; se cambia editando la clase en Avanzado > Clases CSS.

Subnav de sistemas (assets/js/tec/subnav.js): .fs-tec-subnav > .fs-tec-subnav__tabs > .fs-tec-tab con un a[href^="#"]
(enlace del Título) y la sección del sistema con ese id (CSS ID del contenedor raíz: sistema-01 / -02 / -03).

Queda como widget propio el formulario de estudio (fs-form-estudio, antispam).

Uso: python3 generar-tecnologia.py tecnologia-fuente-es.json > tecnologia-es.json
"""
import json
import sys

from importlib.machinery import SourceFileLoader
from pathlib import Path

# Helpers compartidos con Compañía (eid, contenedor, widget, titulo, texto, boton, imagen, linea, seccion, form)
base = SourceFileLoader('generar_compania', str(Path(__file__).with_name('generar-compania.py'))).load_module()
contenedor, titulo, texto, boton, imagen, linea = (base.contenedor, base.titulo, base.texto, base.boton, base.imagen,
                                                   base.linea)


def seccion(semilla, clase, hijos, css_id=None):
    s = base.seccion('tec-' + semilla, clase, hijos)
    if css_id:
        s['settings']['_element_id'] = css_id
    return s


def enlazado(semilla, clases, txt, url):
    """Título <p> con enlace (link de la tarjeta, pestaña del subnav)."""
    t = linea(semilla, clases, txt)
    t['settings']['link'] = {'url': url, 'is_external': '', 'nofollow': '', 'custom_attributes': ''}
    return t


def checks(semilla, clases, items):
    """Lista con tic: contenedor .fs-tec-checks y un Título <p> .fs-tec-check por punto."""
    return contenedor(semilla, 'fs-tec-checks ' + clases, [
        linea('%s-%d' % (semilla, n), 'fs-tec-check', t) for n, t in enumerate(items, start=1)])


def foto(semilla, clases, media):
    """Foto en hueco redondeado (figure .fs-tec-ph--foto del original)."""
    return imagen(semilla, 'fs-tec-ph fs-tec-ph--foto ' + clases, media)


def intro(n, c):
    """Cabecera común de los sistemas 01-03 (tec-comun.css)."""
    return contenedor('tec-s%d-intro' % n, 'fs-tec-intro', [
        contenedor('tec-s%d-head' % n, 'fs-tec-intro__head', [
            contenedor('tec-s%d-eyebrow' % n, 'fs-tec-eyebrow', [
                linea('tec-s%d-pill' % n, 'fs-tec-eyebrow__pill', c['eyebrow_pill']),
                linea('tec-s%d-label' % n, 'fs-tec-eyebrow__label', c['eyebrow_label']),
            ]),
            titulo('tec-s%d-title' % n, 'fs-tec-intro__title', c['intro_title'], 'h2'),
        ]),
        texto('tec-s%d-text' % n, 'fs-tec-intro__text', c['intro_text']),
    ])


def hero(c):
    h = c['fs-tec-hero']
    return seccion('hero', 'fs-tec-hero', [
        imagen('tec-hero-bg', 'fs-tec-hero__bg', h['hero_bg']),
        contenedor('tec-hero-content', 'fs-tec-hero__content', [
            imagen('tec-hero-logo', 'fs-tec-hero__logo', h['hero_logo']),
            titulo('tec-hero-title', 'fs-tec-hero__title', h['hero_title'], 'h1'),
            texto('tec-hero-text', 'fs-tec-hero__text', h['hero_text']),
            boton('tec-hero-cta', 'fs-tec-hero__ctas fs-tec-hero__cta', h['hero_cta'], h['hero_cta_enlace']),
        ]),
    ])


def sistemas(c):
    s = c['fs-tec-sistemas']
    cards = [contenedor('tec-sis-card-%d' % n, 'fs-tec-sistemas__card', [
        foto('tec-sis-ph-%d' % n, 'fs-tec-sistemas__ph', k['foto']),
        linea('tec-sis-num-%d' % n, 'fs-tec-sistemas__num', k['sistemas_num']),
        titulo('tec-sis-title-%d' % n, 'fs-tec-sistemas__card-title', k['sistemas_card_title'], 'h3'),
        texto('tec-sis-text-%d' % n, 'fs-tec-sistemas__text', k['sistemas_text']),
        enlazado('tec-sis-link-%d' % n, 'fs-tec-sistemas__link', k['sistemas_link'], k['sistemas_link_enlace']['url']),
    ]) for n, k in enumerate(s['sistemas_card_filas'], start=1)]
    return seccion('sistemas', 'fs-tec-sistemas', [
        titulo('tec-sis-title', 'fs-tec-sistemas__title fs-tec-h2', s['sistemas_title'], 'h2'),
        texto('tec-sis-intro', 'fs-tec-sistemas__intro', s['sistemas_intro']),
        contenedor('tec-sis-cards', 'fs-tec-sistemas__cards', cards),
    ])


def rendimiento(c):
    r = c['fs-tec-rendimiento']
    stats = [contenedor('tec-ren-stat-%d' % n, 'fs-tec-rendimiento__stat', [
        linea('tec-ren-num-%d' % n, 'fs-tec-rendimiento__num', k['rendimiento_num']),
        linea('tec-ren-label-%d' % n, 'fs-tec-rendimiento__label', k['rendimiento_label']),
    ]) for n, k in enumerate(r['rendimiento_stat_filas'], start=1)]
    return seccion('rendimiento', 'fs-tec-rendimiento', [
        contenedor('tec-ren-inner', 'fs-tec-rendimiento__inner', [
            imagen('tec-ren-foto', 'fs-tec-rendimiento__foto', r['rendimiento_foto']),
            contenedor('tec-ren-copy', 'fs-tec-rendimiento__copy', [
                titulo('tec-ren-title', 'fs-tec-rendimiento__title', r['rendimiento_title'], 'h2'),
                texto('tec-ren-text', 'fs-tec-rendimiento__text', r['rendimiento_text']),
                contenedor('tec-ren-stats', 'fs-tec-rendimiento__stats', stats),
                linea('tec-ren-lead', 'fs-tec-rendimiento__lead', r['rendimiento_lead']),
                contenedor('tec-ren-chips', 'fs-tec-rendimiento__chips', [
                    linea('tec-ren-chip-%d' % n, 'fs-tec-chip', t) for n, t in enumerate(r['chips'], start=1)]),
            ]),
        ]),
    ])


def expertos(c):
    e = c['fs-tec-expertos']
    cards = [contenedor('tec-exp-card-%d' % n, 'fs-tec-expertos__card fs-tec-expertos__card--' + k['mod'], [
        titulo('tec-exp-card-title-%d' % n, 'fs-tec-expertos__card-title', k['title'], 'h3'),
        texto('tec-exp-card-text-%d' % n, 'fs-tec-expertos__text', k['text']),
    ]) for n, k in enumerate(e['cards'], start=1)]
    return seccion('expertos', 'fs-tec-expertos', [
        titulo('tec-exp-title', 'fs-tec-expertos__title fs-tec-h2', e['expertos_title'], 'h2'),
        texto('tec-exp-intro', 'fs-tec-expertos__intro', e['expertos_intro']),
        contenedor('tec-exp-row', 'fs-tec-expertos__row', [
            imagen('tec-exp-foto', 'fs-tec-expertos__foto', e['expertos_foto']),
            contenedor('tec-exp-cards', 'fs-tec-expertos__cards', cards),
        ]),
    ])


def agua(c):
    a = c['fs-tec-agua']
    return seccion('agua', 'fs-tec-agua', [
        titulo('tec-agua-title', 'fs-tec-agua__title fs-tec-h2', a['agua_title'], 'h2'),
        texto('tec-agua-text', 'fs-tec-agua__text', a['agua_text']),
        contenedor('tec-subnav', 'fs-tec-subnav', [
            contenedor('tec-subnav-tabs', 'fs-tec-subnav__tabs', [
                enlazado('tec-tab-%d' % n, 'fs-tec-tab', t['tab'], t['url']) for n, t in enumerate(a['tabs'], start=1)]),
        ]),
    ])


def sistema_01(c):
    s = c['fs-tec-sistema-01']
    return seccion('sistema-01', 'fs-tec-sistema-01', [
        intro(1, s),
        contenedor('tec-reto', 'fs-tec-reto', [
            contenedor('tec-reto-copy', 'fs-tec-reto__copy', [
                titulo('tec-reto-title', 'fs-tec-reto__title', s['reto_title'], 'h3'),
                texto('tec-reto-text', 'fs-tec-reto__text', s['reto_text']),
            ]),
            contenedor('tec-reto-factores', 'fs-tec-reto__factores', [
                linea('tec-factor-%s' % m, 'fs-tec-factor fs-tec-factor--' + m, t) for m, t in s['factores']]),
        ]),
    ], css_id='sistema-01')


def componentes(c):
    k = c['fs-tec-componentes']
    cards = [contenedor('tec-comp-card-%d' % n, 'fs-tec-comp__card', [
        foto('tec-comp-ph-%d' % n, 'fs-tec-comp__ph', d['foto']),
        linea('tec-comp-eyebrow-%d' % n, 'fs-tec-comp__eyebrow', d['eyebrow']),
        titulo('tec-comp-title-%d' % n, 'fs-tec-comp__card-title', d['title'], 'h3'),
        texto('tec-comp-text-%d' % n, 'fs-tec-comp__text', d['text']),
        checks('tec-comp-specs-%d' % n, 'fs-tec-comp__specs', d['checks']),
    ]) for n, d in enumerate(k['cards'], start=1)]
    r = k['romp']
    prots = [contenedor('tec-romp-prot-%d' % n, 'fs-tec-romp__prot', [
        titulo('tec-romp-prot-title-%d' % n, 'fs-tec-romp__prot-title', t, 'h4'),
        texto('tec-romp-prot-text-%d' % n, 'fs-tec-romp__prot-text', x),
    ]) for n, (t, x) in enumerate(r['prots'], start=1)]
    return seccion('componentes', 'fs-tec-componentes', [
        titulo('tec-comp-title', 'fs-tec-componentes__title', k['componentes_title'], 'h2'),
        contenedor('tec-comp-cards', 'fs-tec-comp__cards', cards),
        contenedor('tec-romp', 'fs-tec-romp', [
            foto('tec-romp-ph', 'fs-tec-romp__ph', r['foto']),
            contenedor('tec-romp-copy', 'fs-tec-romp__copy', [
                linea('tec-romp-eyebrow', 'fs-tec-comp__eyebrow', r['eyebrow']),
                titulo('tec-romp-title', 'fs-tec-comp__card-title', r['title'], 'h3'),
                texto('tec-romp-text', 'fs-tec-romp__text', r['text']),
                contenedor('tec-romp-prots', 'fs-tec-romp__prots', prots),
                linea('tec-romp-lead', 'fs-tec-romp__lead', r['lead']),
                checks('tec-romp-specs', 'fs-tec-romp__specs', r['checks']),
                texto('tec-romp-nota', 'fs-tec-romp__nota', r['nota']),
            ]),
        ]),
    ])


def integra(c):
    i = c['fs-tec-integra']
    return seccion('integra', 'fs-tec-integra', [
        contenedor('tec-int-card', 'fs-tec-integra__card', [
            imagen('tec-int-bg', 'fs-tec-integra__bg', i['integra_bg']),
            contenedor('tec-int-copy', 'fs-tec-integra__copy', [
                titulo('tec-int-title', 'fs-tec-integra__title', i['integra_title'], 'h2'),
                texto('tec-int-text', 'fs-tec-integra__text', i['integra_text']),
                contenedor('tec-int-tags', 'fs-tec-integra__tags', [
                    linea('tec-int-chip-%d' % n, 'fs-tec-chip fs-tec-chip--tag', t) for n, t in enumerate(i['chips'], start=1)]),
            ]),
        ]),
    ])


def sistema_02(c):
    s = c['fs-tec-sistema-02']
    pasos = [contenedor('tec-paso-%d' % n, 'fs-tec-paso', [
        linea('tec-paso-pill-%d' % n, 'fs-tec-paso__pill', p),
        titulo('tec-paso-title-%d' % n, 'fs-tec-paso__title', t, 'h4'),
        texto('tec-paso-text-%d' % n, 'fs-tec-paso__text', x),
    ]) for n, (p, t, x) in enumerate(s['pasos'], start=1)]
    return seccion('sistema-02', 'fs-tec-sistema-02', [
        intro(2, s),
        contenedor('tec-decision', 'fs-tec-decision', [
            contenedor('tec-decision-top', 'fs-tec-decision__top', [
                contenedor('tec-decision-copy', 'fs-tec-decision__copy', [
                    titulo('tec-decision-title', 'fs-tec-decision__title', s['decision_title'], 'h3'),
                    texto('tec-decision-text', 'fs-tec-decision__text', s['decision_text']),
                ]),
                texto('tec-decision-lead', 'fs-tec-decision__lead', s['decision_lead']),
            ]),
            contenedor('tec-decision-pasos', 'fs-tec-decision__pasos', pasos),
        ]),
    ], css_id='sistema-02')


def anclaje(c):
    a = c['fs-tec-anclaje']
    boxes = [contenedor('tec-anc-box-%d' % n, 'fs-tec-anclaje__box', [
        titulo('tec-anc-box-title-%d' % n, 'fs-tec-anclaje__box-title', t, 'h3'),
        contenedor('tec-anc-items-%d' % n, 'fs-tec-anclaje__items', [
            linea('tec-anc-%d-item-%d' % (n, j), 'fs-tec-anclaje__item', x) for j, x in enumerate(items, start=1)]),
    ]) for n, (t, items) in enumerate(a['boxes'], start=1)]
    return seccion('anclaje', 'fs-tec-anclaje', [
        contenedor('tec-anc-copy', 'fs-tec-anclaje__copy', [
            titulo('tec-anc-title', 'fs-tec-anclaje__title', a['anclaje_title'], 'h2'),
            checks('tec-anc-puntos', 'fs-tec-anclaje__puntos', a['checks']),
        ]),
        contenedor('tec-anc-boxes', 'fs-tec-anclaje__boxes', boxes),
    ])


def amarre(c):
    a = c['fs-tec-amarre']
    return seccion('amarre', 'fs-tec-amarre', [
        contenedor('tec-ama-card', 'fs-tec-amarre__card', [
            contenedor('tec-ama-copy', 'fs-tec-amarre__copy', [
                linea('tec-ama-eyebrow', 'fs-tec-amarre__eyebrow', a['amarre_eyebrow']),
                titulo('tec-ama-title', 'fs-tec-amarre__title', a['amarre_title'], 'h3'),
                texto('tec-ama-text', 'fs-tec-amarre__text', a['amarre_text']),
            ]),
            contenedor('tec-ama-logos', 'fs-tec-amarre__logos', [
                imagen('tec-ama-isigenere', 'fs-tec-amarre__isigenere', a['amarre_isigenere']),
                imagen('tec-ama-seaflex', 'fs-tec-amarre__seaflex', a['amarre_seaflex']),
            ]),
        ]),
    ])


def sistema_03(c):
    s = c['fs-tec-sistema-03']
    elems = [contenedor('tec-elem-%d' % n, 'fs-tec-elem', [
        foto('tec-elem-ph-%d' % n, 'fs-tec-elem__ph', e['foto']),
        contenedor('tec-elem-copy-%d' % n, 'fs-tec-elem__copy', [
            linea('tec-elem-num-%d' % n, 'fs-tec-elem__num', e['num']),
            titulo('tec-elem-title-%d' % n, 'fs-tec-elem__title', e['title'], 'h3'),
            texto('tec-elem-text-%d' % n, 'fs-tec-elem__text', e['text']),
        ]),
    ]) for n, e in enumerate(s['elems'], start=1)]
    return seccion('sistema-03', 'fs-tec-sistema-03', [
        intro(3, s),
        contenedor('tec-elems', 'fs-tec-elems', elems),
        contenedor('tec-integrado', 'fs-tec-integrado', [
            contenedor('tec-integrado-copy', 'fs-tec-integrado__copy', [
                titulo('tec-integrado-title', 'fs-tec-integrado__title', s['integrado_title'], 'h3'),
                texto('tec-integrado-text', 'fs-tec-integrado__text', s['integrado_text']),
            ]),
            contenedor('tec-integrado-docs', 'fs-tec-integrado__docs', [
                linea('tec-integrado-label', 'fs-tec-integrado__label', s['integrado_label']),
                contenedor('tec-integrado-grid', 'fs-tec-integrado__grid', [
                    linea('tec-doc-%d' % n, 'fs-tec-doc', d) for n, d in enumerate(s['docs'], start=1)]),
            ]),
        ]),
    ], css_id='sistema-03')


def aporta(c):
    a = c['fs-tec-aporta']
    kpis = [contenedor('tec-kpi-%d' % n, 'fs-tec-kpi', [
        linea('tec-kpi-num-%d' % n, 'fs-tec-kpi__num', num),
        linea('tec-kpi-label-%d' % n, 'fs-tec-kpi__label', label),
    ]) for n, (num, label) in enumerate(a['kpis'], start=1)]
    cols = [contenedor('tec-col-%d' % n, 'fs-tec-col', [
        titulo('tec-col-head-%d' % n, 'fs-tec-col__head fs-tec-col__head--' + k['mod'], k['head'], 'h3'),
    ] + [contenedor('tec-col-%d-punto-%d' % (n, j), 'fs-tec-col__punto', [
        titulo('tec-col-%d-title-%d' % (n, j), 'fs-tec-col__title', t, 'h4'),
        texto('tec-col-%d-text-%d' % (n, j), 'fs-tec-col__text', x),
    ]) for j, (t, x) in enumerate(k['puntos'], start=1)]) for n, k in enumerate(a['cols'], start=1)]
    return seccion('aporta', 'fs-tec-aporta', [
        titulo('tec-aporta-title', 'fs-tec-aporta__title fs-tec-h2', a['aporta_title'], 'h2'),
        contenedor('tec-kpis', 'fs-tec-kpis', kpis),
        contenedor('tec-cols', 'fs-tec-cols', cols),
    ])


def form(c):
    """Formulario de estudio: widget propio (antispam), variante página."""
    f = base.form(c)
    f['id'] = base.eid('tec-form')
    f['elements'][0]['id'] = base.eid('tec-form-w')
    f['elements'][0]['settings'] = {'variante': 'pagina'}
    return f


if __name__ == '__main__':
    contenido = json.load(open(sys.argv[1], encoding='utf-8'))
    secciones = (hero, sistemas, rendimiento, expertos, agua, sistema_01, componentes, integra, sistema_02, anclaje,
                 amarre, sistema_03, aporta, form)
    print(json.dumps([f(contenido) for f in secciones], ensure_ascii=False, indent=1))

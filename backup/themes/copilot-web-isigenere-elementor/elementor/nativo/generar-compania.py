#!/usr/bin/env python3
"""
Compañía con widgets NATIVOS de Elementor (opción B, piloto): genera compania-es.json (_elementor_data) a partir del
contenido real de la página publicada (prod, página 123), exportado a contenido-es.json.

Regla del piloto: widgets clásicos de Elementor (container, heading, text-editor, button, image, icon-box,
nested-tabs); nada atómico (e-*). El diseño sigue siendo el CSS del tema: cada contenedor / widget lleva la clase del
bloque original (fs-emp-hero__title, …) y assets/css/sections/emp-nativo.css adapta las reglas al HTML de Elementor.
Todo cuelga de .fs-nat para no tocar la página actual.

Uso: python3 generar-compania.py contenido-es.json > compania-es.json
"""
import hashlib
import json
import sys


def eid(semilla: str) -> str:
    """Id estable de 7 hex (Elementor acepta cualquier string corto y único)."""
    return hashlib.md5(('fs-nat-' + semilla).encode()).hexdigest()[:7]


# Colores y tipografías por defecto de Elementor: desactivados en el sitio (elementor_disable_color_schemes /
# _typography_schemes), así los widgets no traen estilos propios y el diseño es el CSS del tema.


def contenedor(semilla, clases, hijos, tag='div', inner=True, extra=None):
    s = {'content_width': 'full', 'css_classes': clases}
    if tag != 'div':
        s['html_tag'] = tag
    if extra:
        s.update(extra)
    return {'id': eid(semilla), 'elType': 'container', 'settings': s, 'elements': hijos, 'isInner': inner}


def widget(semilla, tipo, clases, settings):
    s = dict(settings)
    s['_css_classes'] = clases
    return {'id': eid(semilla), 'elType': 'widget', 'settings': s, 'elements': [], 'widgetType': tipo}


def titulo(semilla, clases, texto, tag):
    return widget(semilla, 'heading', clases, {'title': texto, 'header_size': tag})


def texto(semilla, clases, html):
    # Un párrafo: el editor de texto guarda HTML; si el texto no trae su <p>, se le pone
    return widget(semilla, 'text-editor', clases, {'editor': html if html.lstrip().startswith('<p') else '<p>' + html + '</p>'})


def boton(semilla, clases, txt, link):
    return widget(semilla, 'button', clases, {'text': txt, 'link': {'url': link.get('url', ''), 'is_external': '', 'nofollow': '', 'custom_attributes': ''}})


def imagen(semilla, clases, media):
    return widget(semilla, 'image', clases, {'image': {'id': media['id'], 'url': media['url']}, 'image_size': 'full'})


# Íconos de Misión / Visión / Valores: adjuntos SVG de la biblioteca (ids en contenido['_iconos'], ver README).
def icon_box(semilla, clases, icono_media, tit, txt):
    return widget(semilla, 'icon-box', clases, {
        'selected_icon': {'value': {'id': icono_media['id'], 'url': icono_media['url']}, 'library': 'svg'},
        'title_text': tit,
        'description_text': txt,
        'title_size': 'h3',
        'position': 'top',
    })


def seccion(semilla, clase, hijos):
    """Contenedor raíz = la <section> del diseño (antes: contenedor fs-sin-espacios > widget > section)."""
    return contenedor(semilla, 'fs-sin-espacios fs-section alignfull fs-nat ' + clase, hijos, tag='section', inner=False)


def hero(c):
    h = c['hero']
    return seccion('hero', 'fs-emp-hero', [
        imagen('hero-bg', 'fs-emp-hero__bg', h['hero_bg']),
        contenedor('hero-content', 'fs-emp-hero__content', [
            titulo('hero-title', 'fs-emp-hero__title', h['hero_title'], 'h1'),
            texto('hero-text', 'fs-emp-hero__text', h['hero_text']),
            boton('hero-cta', 'fs-emp-hero__cta', h['hero_cta'], h['hero_cta_enlace']),
        ]),
    ])


def mvv(c):
    m = c['mvv']
    iconos = c['_iconos']
    paneles = []
    for n, (lead_key, cards_key) in enumerate([('tabs_lead', 'mision_cards'), ('tabs_lead_2', 'vision_cards'),
                                               ('tabs_lead_3', 'valores_cards')], start=1):
        cards = [icon_box('mvv-%d-card-%s' % (n, f['_id']), 'fs-emp-tabs__card', iconos[f['icono']], f['titulo'], f['texto'])
                 for f in m[cards_key]]
        paneles.append(contenedor('mvv-panel-%d' % n, 'fs-emp-tabs__panel fs-emp-tabs__panel--%d' % n, [
            texto('mvv-lead-%d' % n, 'fs-emp-tabs__lead', m[lead_key]),
            contenedor('mvv-cards-%d' % n, 'fs-emp-tabs__cards', cards),
        ]))
    tabs = widget('mvv-tabs', 'nested-tabs', 'fs-emp-tabs', {
        'tabs': [{'_id': eid('mvv-tab-%d' % i), 'tab_title': f['tabs_tab']} for i, f in enumerate(m['tabs_tab_filas'])],
        'breakpoint_selector': 'none',   # pestañas también en mobile (sin pasar a acordeón)
        'tabs_justify_horizontal': 'center',
    })
    tabs['elements'] = paneles
    return seccion('mvv', 'fs-emp-mvv', [
        titulo('mvv-title', 'fs-emp-mvv__title', m['mvv_title'], 'h2'),
        tabs,
    ])


def lista(semilla, clases, items):
    """Lista libre: Editor de texto con un <ul> (se agregan / quitan ítems escribiendo). emp-nativo.css pone la ul en
    display: contents para que los <li> queden como hijos de la clase del bloque (puesta en el widget)."""
    return widget(semilla, 'text-editor', clases, {'editor': '<ul>' + ''.join('<li>%s</li>' % i for i in items) + '</ul>'})


def linea(semilla, clases, txt):
    """Texto de una línea (cifra, etiqueta, autor, año): Título con etiqueta <p>."""
    return titulo(semilla, clases, txt, 'p')


def decisiones(c):
    d = c['decisiones']
    kpis = [contenedor('dec-kpi-%d' % i, 'fs-emp-decisiones__kpi', [
        linea('dec-num-%d' % i, 'fs-emp-decisiones__num', k['num']),
        linea('dec-label-%d' % i, 'fs-emp-decisiones__label', k['label']),
    ]) for i, k in enumerate(d['kpis'])]
    return seccion('decisiones', 'fs-emp-decisiones', [
        contenedor('dec-inner', 'fs-emp-decisiones__inner', [
            contenedor('dec-col', 'fs-emp-decisiones__col', [
                titulo('dec-title', 'fs-emp-decisiones__title', d['title'], 'h2'),
                lista('dec-list', 'fs-emp-decisiones__list', d['list']),
            ]),
            contenedor('dec-kpis', 'fs-emp-decisiones__kpis', kpis),
        ]),
    ])


def ecosistema(c):
    e = c['ecosistema']
    roles = []
    for r in e['roles']:
        hijos = [titulo('eco-rol-title-' + r['mod'], 'fs-emp-ecosistema__rol-title', r['title'], 'h3')]
        if r['text']:
            hijos.append(texto('eco-rol-text-' + r['mod'], 'fs-emp-ecosistema__rol-text', r['text']))
        hijos.append(lista('eco-rol-list-' + r['mod'], 'fs-emp-ecosistema__rol-list', r['list']))
        roles.append(contenedor('eco-rol-' + r['mod'], 'fs-emp-ecosistema__rol fs-emp-ecosistema__rol--' + r['mod'], hijos))
    return seccion('ecosistema', 'fs-emp-ecosistema', [
        titulo('eco-title', 'fs-emp-ecosistema__title', e['title'], 'h2'),
        texto('eco-intro', 'fs-emp-ecosistema__intro', e['intro']),
        contenedor('eco-tri', 'fs-emp-ecosistema__tri', [
            contenedor('eco-stage', 'fs-emp-ecosistema__stage', [
                linea('eco-tag-' + t['mod'], 'fs-emp-ecosistema__tag fs-emp-ecosistema__tag--' + t['mod'], t['text'])
                for t in e['tags']]),
        ]),
        contenedor('eco-roles', 'fs-emp-ecosistema__roles', roles),
    ])


def modelo(c):
    m = c['modelo']
    return seccion('modelo', 'fs-emp-modelo', [
        contenedor('mod-inner', 'fs-emp-modelo__inner', [
            contenedor('mod-col', 'fs-emp-modelo__col', [
                titulo('mod-title', 'fs-emp-modelo__title', m['title'], 'h2'),
                lista('mod-list', 'fs-emp-modelo__list', m['list']),
            ]),
            contenedor('mod-cita', 'fs-emp-modelo__cita', [
                texto('mod-quote', 'fs-emp-modelo__quote', m['quote']),
                linea('mod-author', 'fs-emp-modelo__author', m['author']),
            ]),
        ]),
    ])


def historia(c):
    h = c['historia']
    items = []
    for i, it in enumerate(h['items']):
        items.append(contenedor('his-item-%d' % i, 'fs-emp-hcar__item', [
            linea('his-year-%d' % i, 'fs-emp-hcar__year', it['year']),
            contenedor('his-titles-%d' % i, 'fs-emp-hcar__titles', [
                titulo('his-title-%d-%d' % (i, j), 'fs-emp-hcar__title', t, 'h3') for j, t in enumerate(it['titles'])]),
            texto('his-text-%d' % i, 'fs-emp-hcar__text', it['text']),
        ]))
    # Los botones anterior / siguiente no son contenido: los crea emp-nativo.js (historia.js hace el resto)
    return seccion('historia', 'fs-emp-historia', [
        titulo('his-title', 'fs-emp-historia__title', h['title'], 'h2'),
        texto('his-intro', 'fs-emp-historia__intro', h['intro']),
        contenedor('his-hcar', 'fs-emp-hcar', [contenedor('his-track', 'fs-emp-hcar__track', items)]),
    ])


def socio(c):
    s = c['socio']
    cards = [contenedor('soc-card-' + k['mod'], 'fs-emp-socio__card fs-emp-socio__card--' + k['mod'], [
        titulo('soc-card-title-' + k['mod'], 'fs-emp-socio__card-title', k['title'], 'h3'),
        texto('soc-card-text-' + k['mod'], 'fs-emp-socio__card-text', k['text']),
    ]) for k in s['cards']]
    return seccion('socio', 'fs-emp-socio', [
        titulo('soc-title', 'fs-emp-socio__title', s['title'], 'h2'),
        texto('soc-intro', 'fs-emp-socio__intro', s['intro']),
        contenedor('soc-cards', 'fs-emp-socio__cards', cards),
    ])


def persona(semilla, p, linkedin_media):
    return contenedor(semilla, 'fs-emp-personas__card', [
        imagen(semilla + '-photo', 'fs-emp-personas__photo', p['photo']),
        titulo(semilla + '-name', 'fs-emp-personas__name', p['name'], 'h3'),
        linea(semilla + '-role', 'fs-emp-personas__role', p['role']),
        widget(semilla + '-in', 'image', 'fs-emp-personas__in', {
            'image': linkedin_media, 'image_size': 'full', 'link_to': 'custom',
            'link': {'url': p['linkedin'], 'is_external': 'on', 'nofollow': '', 'custom_attributes': ''}}),
    ])


def equipo(c):
    e = c['equipo']
    li = c['_linkedin']
    return seccion('equipo', 'fs-emp-equipo', [
        titulo('equ-title', 'fs-emp-equipo__title', e['title'], 'h2'),
        contenedor('equ-dir', 'fs-emp-personas fs-emp-personas--directivos',
                   [persona('equ-dir-%d' % i, p, li) for i, p in enumerate(e['directivos'])]),
        texto('equ-intro', 'fs-emp-equipo__intro', e['intro']),
        contenedor('equ-neg', 'fs-emp-personas fs-emp-personas--negocio',
                   [persona('equ-neg-%d' % i, p, li) for i, p in enumerate(e['negocio'])]),
        boton('equ-cta', 'fs-emp-equipo__ctas fs-emp-equipo__cta', e['cta'], {'url': e['cta_url']}),
    ])


def logos(c):
    lg = c['logos']
    imgs = []
    for i, l in enumerate(lg['logos']):
        w = imagen('logo-%d' % i, 'fs-emp-marquee__logo', l)
        # Alto de cada logo (Figma): control nativo Estilo > Alto (desktop y mobile)
        w['settings']['height'] = {'unit': 'px', 'size': l['h'], 'sizes': []}
        w['settings']['height_mobile'] = {'unit': 'px', 'size': l['hm'], 'sizes': []}
        imgs.append(w)
    # Una sola tira: la copia para el bucle (aria-hidden) la hace emp-nativo.js
    return seccion('logos', 'fs-emp-logos', [
        contenedor('logos-inner', 'fs-emp-logos__inner', [
            texto('logos-text', 'fs-emp-logos__text', lg['text']),
            contenedor('logos-marquee', 'fs-emp-marquee', [
                contenedor('logos-track', 'fs-emp-marquee__track', [contenedor('logos-half', 'fs-emp-marquee__half', imgs)]),
            ]),
        ]),
    ])


def form(c):
    """Formulario de estudio: sigue siendo el widget propio (el de Elementor es de Pro y este tiene el antispam)."""
    return {'id': eid('form'), 'elType': 'container', 'settings': {'content_width': 'full', 'css_classes': 'fs-sin-espacios'},
            'elements': [{'id': eid('form-w'), 'elType': 'widget', 'settings': [], 'elements': [], 'widgetType': 'fs-form-estudio'}],
            'isInner': False}


SECCIONES = {'hero': hero, 'decisiones': decisiones, 'ecosistema': ecosistema, 'modelo': modelo, 'historia': historia,
             'socio': socio, 'mvv': mvv, 'equipo': equipo, 'logos': logos, 'form': form}

if __name__ == '__main__':
    contenido = json.load(open(sys.argv[1], encoding='utf-8'))
    orden = contenido.get('_orden', list(SECCIONES))
    # Sin saltos de línea dentro de los textos: al guardar por post meta WordPress quita las barras (\\n quedaría "n")
    limpio = lambda v: (v.replace('\n', ' ').replace('  ', ' ') if isinstance(v, str) else
                        [limpio(x) for x in v] if isinstance(v, list) else
                        {k: limpio(x) for k, x in v.items()} if isinstance(v, dict) else v)
    print(json.dumps(limpio([SECCIONES[k](contenido) for k in orden]), ensure_ascii=False, indent=1))

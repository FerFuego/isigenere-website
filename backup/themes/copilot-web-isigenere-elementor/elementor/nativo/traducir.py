#!/usr/bin/env python3
"""
Versión en inglés de una página nativa (Compañía, Servicios, Tecnología, Aplicaciones): toma la página nativa ES tal como
está (estructura, clases y valores de los controles) y cambia solo los textos, con los que ya están publicados en EN.

La página publicada con widgets propios (fs-*) tiene la misma estructura en los dos idiomas: cada campo ES se empareja con
el mismo campo EN, sección por sección. No traduce nada: si un texto de la nativa no aparece en la publicada ES, avisa y
sale con error. Los enlaces a anclas de la propia página quedan como en ES (#…) y los demás pasan al enlace EN; si la
publicada EN usa otra foto, también se toma.

Uso: python3 traducir.py nativa-es.json publicada-es.json publicada-en.json salida-en.json
(los tres primeros son el _elementor_data de cada página)
"""
import html
import json
import re
import sys

CAMPOS = ('title', 'editor', 'text', 'title_text', 'description_text')


def widgets(elementos):
    for e in elementos:
        if e['elType'] == 'widget':
            yield e
        yield from widgets(e['elements'])


def emparejar(a, b, ruta, textos, fotos):
    if isinstance(a, dict) and isinstance(b, dict):
        if a.get('id') and b.get('id') and a.get('url') and b.get('url'):
            fotos[a['id']] = {'id': b['id'], 'url': b['url']}
            return
        for k in a.keys() & b.keys():
            emparejar(a[k], b[k], ruta + [str(k)], textos, fotos)
    elif isinstance(a, list) and isinstance(b, list):
        if len(a) != len(b):
            sys.exit('Listas de distinto largo en %s: %d / %d' % ('.'.join(ruta), len(a), len(b)))
        for i, (x, y) in enumerate(zip(a, b)):
            emparejar(x, y, ruta + [str(i)], textos, fotos)
    elif isinstance(a, str) and isinstance(b, str) and a.strip():
        # Textos alternativos, atributos y rótulos de huecos sin foto no son texto visible
        if not re.search(r'(_alt|\.alt|_atributos|\.?ph_[dm](_\d+)?)$', '.'.join(ruta)):
            textos.append((ruta, a, b))


def plano(s):
    return re.sub(r'\s+', ' ', html.unescape(re.sub(r'<[^>]+>', ' ', s))).strip()


def limpio(s):
    """Como los generadores: sin saltos de línea (WordPress quita las barras al guardar) ni espacios dobles."""
    return re.sub(r' {2,}', ' ', re.sub(r'\s*\n\s*', ' ', s)).strip()


def traducir(texto, clases, textos, faltan):
    m = re.fullmatch(r'<ul>(.*)</ul>', texto, re.S)
    if m:
        return '<ul>%s</ul>' % ''.join(
            '<li>%s</li>' % traducir(i, clases, textos, faltan) for i in re.findall(r'<li>(.*?)</li>', m[1], re.S))
    p = re.fullmatch(r'<p>((?:(?!</p>).)*)</p>', texto, re.S)
    for igual in (lambda x: x in (texto, p and p[1]), lambda x: plano(x) == plano(texto)):
        r = [(ruta, limpio(b)) for ruta, a, b in textos if igual(a)]
        if len({b for _, b in r}) > 1:
            # El mismo texto en dos campos con traducción distinta: el campo que se llama como la clase del widget
            campo = clases.split()[0].split('__')[-1].replace('-', '_')
            r = [x for x in r if re.search(r'(^|_)%s(_\d+)?$' % campo, x[0][-1])]
        if len({b for _, b in r}) == 1:
            en = r[0][1]
            return '<p>%s</p>' % en if p and not en.startswith('<p') else en
    faltan.append((clases, texto))
    return texto


def main(nativa, es, en, salida):
    nativa, es, en = (json.load(open(f, encoding='utf-8')) for f in (nativa, es, en))
    es, en = list(widgets(es)), list(widgets(en))
    if [w['widgetType'] for w in es] != [w['widgetType'] for w in en]:
        sys.exit('Las páginas publicadas no tienen los mismos bloques')
    pares, faltan, n = {}, [], 0
    for a, b in zip(es, en):
        t, f = pares.setdefault(a['widgetType'], ([], {}))
        emparejar(a['settings'] or {}, b['settings'] or {}, [], t, f)
    publicada_en = {w['widgetType']: w for w in en}
    for seccion in nativa:
        m = re.search(r'fs-ctl (fs-[\w-]+)', seccion['settings'].get('css_classes', ''))
        for w in widgets([seccion]):
            s = w['settings']
            if w['widgetType'].startswith('fs-'):  # widget propio (FAQ, formulario): los settings de la EN
                w['settings'] = publicada_en[w['widgetType']]['settings']
                continue
            textos, fotos = pares[m[1]]
            for k in CAMPOS:
                if isinstance(s.get(k), str) and s[k].strip():
                    s[k] = traducir(s[k], s.get('_css_classes', ''), textos, faltan)
                    n += 1
            for t in s.get('tabs') or []:
                t['tab_title'] = traducir(t['tab_title'], 'tab', textos, faltan)
                n += 1
            url = (s.get('link') or {}).get('url') or ''
            if url.startswith('/'):
                s['link']['url'] = traducir(url, 'enlace', textos, faltan)
            if w['widgetType'] == 'image' and (s['image']['id'] in fotos):
                s['image'].update(fotos[s['image']['id']])
    for f in faltan:
        print('SIN PAR:', *f, file=sys.stderr)
    json.dump(nativa, open(salida, 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
    print('%s: %d textos, %d sin par' % (salida.split('/')[-1], n, len(faltan)))
    return 1 if faltan else 0


if __name__ == '__main__':
    sys.exit(main(*sys.argv[1:5]))

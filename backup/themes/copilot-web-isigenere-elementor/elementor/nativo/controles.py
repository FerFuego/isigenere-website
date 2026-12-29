#!/usr/bin/env python3
"""
Inicio nativo donde MANDAN LOS CONTROLES de Elementor (prueba local, clase .fs-ctl en vez de .fs-nat).

ini-nativo.css cuelga de ".elementor .fs-nat.fs-nat …" (0,4,0 o más) y le gana al CSS que genera el editor
(".elementor-ID .elementor-element.elementor-element-xxx", 0,3,0). Este script lo reescribe para que el diseño sea el
valor de partida y cualquier control del panel lo pise:

1. Peso: cada regla queda en 0,3,0 exacto con ":where(selector):is(*, .fs.fs.fs)". Gana a las hojas fijas de Elementor
   (se cargan antes o pesan menos) y pierde con post-<id>.css y con el <style> del editor (igual o más peso, después).
   Las reglas se ordenan por su especificidad original, así entre ellas gana la misma que antes.
2. Contenedores: Elementor no escribe padding, sino --padding-top, etc. Las propiedades del diseño pasan a esas
   variables; si no, el control cambiaría una variable que nadie lee.
3. Textos: la tipografía que el diseño pone en "<widget> p" (o en los li) sube al widget, que es donde la escribe el control.
4. Panel: para cada elemento se resuelve qué valor le da el diseño (escritorio y mobile) y se escribe en su control de
   tipografía, color, márgenes, relleno, gap, fondo, borde y radio. El panel muestra el valor real y, como mobile tiene
   el suyo, un cambio hecho solo en escritorio no lo arrastra. La regla de la hoja queda de respaldo si se vacía el control.
5. max-width de widgets: va en --fs-mw, porque Elementor lo fija con 0,4,0; se suelta si se elige un ancho en el panel.

6. Punto de corte: el diseño cambia en 749/750, pero los valores mobile del panel salen en 767 (el corte de Elementor, que
   es del kit y común a todo el sitio). Acá la hoja pasa a 767/768 para que hoja y panel cambien juntos.

7. Estados (pestaña activa, hover, barra compacta…): pesan 0,5,0. Si no, el color normal cargado en el panel taparía el
   de la pestaña activa. En Inicio no hay.

Uso: python3 controles.py [entrada.json salida.json] [ini|emp|serv|tec|apl]
Sin argumentos lee inicio-es.json y escribe inicio-controles-es.json. Siempre regenera <página>-controles.css, que es
común a los idiomas (depende de las clases, no de los textos). La página por defecto es ini.
"""
import json
import re
import sys
from pathlib import Path

AQUI = Path(__file__).resolve().parent
SECCIONES = AQUI.parents[1] / 'assets/css/sections'
PESO = ':is(*, .fs.fs.fs)'
# Valores que quedaron guardados en el editor sin efecto visible (la hoja los pisaba): ahora sí actuarían
SIN_EFECTO = ('_flex_size', '_margin', 'paragraph_spacing', 'column_gap')
HEREDABLES = ('font', 'font-family', 'font-weight', 'font-size', 'line-height', 'letter-spacing', 'color', 'text-align',
              'text-transform')

# ---------- Árbol: clase -> tipo de elemento ----------
ENTRADA, SALIDA = sys.argv[1:3] if len(sys.argv) > 2 else (AQUI / 'inicio-es.json', AQUI / 'inicio-controles-es.json')
PAG = sys.argv[3] if len(sys.argv) > 3 else 'ini'
INI = PAG == 'ini'
NOMBRE = {'ini': 'Inicio (Home)', 'emp': 'Compañía', 'serv': 'Servicios', 'tec': 'Tecnología', 'apl': 'Aplicaciones'}[PAG]
# Hojas nativas que usa cada página, en el orden en que se cargan (Aplicaciones usa las pestañas de Servicios)
NATIVAS = {'apl': ('apl', 'serv')}.get(PAG, (PAG,))
ESTADO = r':hover|:focus|\.is-|\.e-active|\[aria-selected|:has\('
PESO_ESTADO = ':is(*, .fs.fs.fs.fs.fs)'
# También los enlaces: base.css los subraya con 0,3,1
PESO_CAJA = ':is(*, .fs.fs.fs.fs)'  # interior de la Caja de ícono: su hoja pesa 0,3,0 y llega después; el control, 0,4,0
arbol = json.load(open(ENTRADA, encoding='utf-8'))
contenedores, raices, widgets = set(), set(), {}


def recorrer(els, raiz=True):
    for e in els:
        s = e['settings'] if isinstance(e['settings'], dict) else {}
        if e['elType'] == 'container':
            cl = s.get('css_classes', '').split()
            if 'fs-nat' in cl:
                s['css_classes'] = ' '.join('fs-ctl' if c == 'fs-nat' else c for c in cl)
            propias = {c for c in cl if c.startswith('fs-') and c not in ('fs-nat', 'fs-section', 'fs-sin-espacios')}
            contenedores.update(propias)
            if raiz:
                raices.update(propias)
        else:
            for k in SIN_EFECTO:
                s.pop(k, None)
            for c in s.get('_css_classes', '').split():
                widgets[c] = e['widgetType']
        recorrer(e['elements'], False)


recorrer(arbol)


# ---------- CSS ----------
def partir(t, sep):
    """Corta en sep fuera de paréntesis."""
    out, n, act = [], 0, ''
    for ch in t:
        n += (ch == '(') - (ch == ')')
        if n == 0 and re.match(sep, ch):
            out.append(act)
            act = ''
        else:
            act += ch
    return [x.strip() for x in out + [act] if x.strip()]


def bloques(css):
    i = 0
    while (m := re.compile(r'\s*([^{}]+?)\s*\{').match(css, i)):
        n, k = 1, m.end()
        while n:
            n += {'{': 1, '}': -1}.get(css[k], 0)
            k += 1
        yield m.group(1), css[m.end():k - 1]
        i = k


def peso(sel):
    """Especificidad (b, c); no hay ids en estas hojas."""
    b = c = 0
    while (m := re.search(r':(is|not|has|where)\(', sel)):
        n, k = 1, m.end()
        while n:
            n += (sel[k] == '(') - (sel[k] == ')')
            k += 1
        if m.group(1) != 'where':
            x = max(peso(p) for p in partir(sel[m.end():k - 1], ','))
            b, c = b + x[0], c + x[1]
        sel = sel[:m.start()] + sel[k:]
    c += len(re.findall(r'::[\w-]+', sel))
    sel = re.sub(r'::[\w-]+', '', sel)
    b += len(re.findall(r'\.[\w-]+|\[[^\]]*\]|:[\w-]+(?:\([^)]*\))?', sel))
    sel = re.sub(r'\.[\w-]+|\[[^\]]*\]|:[\w-]+(?:\([^)]*\))?', '', sel)
    return b, c + len(re.findall(r'(?<![\w-])[a-z][\w-]*', sel))


LADOS = ('top', 'right', 'bottom', 'left')


def cuatro(v):
    p = partir(v, r'\s')
    return [p[0], p[1 % len(p)] if len(p) > 1 else p[0], p[2] if len(p) > 2 else p[0],
            p[3] if len(p) > 3 else (p[1] if len(p) > 1 else p[0])]


def cero(v):
    return '0px' if v == '0' else v  # dentro de calc()/var() el 0 sin unidad no es una longitud


class DeFlex(str):
    """Valor que solo cuenta dentro de un grupo flex (base de flex) o que marca un grupo en bloque."""


def a_variables(decls, raiz, con_grilla):
    """Declaraciones de un contenedor -> variables de Elementor."""
    out, props = [], {p for p, _ in decls}
    for p, v in decls:
        if p in ('padding', 'margin'):
            out += [('--%s-%s' % (p, l), cero(x)) for l, x in zip(LADOS, cuatro(v))]
        elif re.fullmatch(r'(padding|margin)-(top|right|bottom|left)', p):
            out.append(('--' + p, cero(v)))
        elif p == 'gap':
            g = partir(v, r'\s')
            out += [('--row-gap', cero(g[0])), ('--column-gap', cero(g[-1]))]
        elif p in ('row-gap', 'column-gap'):
            out.append(('--' + p, cero(v)))
        elif p == 'display':
            if v == 'flex' and 'flex-direction' not in props:
                out.append(('--flex-direction', 'row'))
            if v == 'block' and con_grilla and not INI:
                out.append(('display', 'flex'))
            if v == 'block':
                out += [('--flex-direction', DeFlex('column')), ('--row-gap', '0px'), ('--column-gap', '0px')]
            elif v != 'flex' or con_grilla:
                out.append((p, v))
        elif p == 'flex':
            f = {'none': '0 0 auto'}.get(v, v)
            g, s, b = partir(f, r'\s')
            out += [('--flex-grow', g), ('--flex-shrink', s)]
            if 'width' not in props or b != 'auto':
                out.append(('--width', '100%' if b == 'auto' else DeFlex(b)))
        elif p == 'flex-basis':
            out.append(('--width', DeFlex(v)))
        elif p == 'width':
            if not re.search(r'%|px', dict(decls).get('flex', '')):
                out.append(('--width', v))
        elif p == 'height':
            out.append(('--min-height', '0px' if v == 'auto' else v) if raiz else ('--height', v))
        elif p in ('flex-direction', 'flex-wrap', 'justify-content', 'align-items', 'align-content', 'align-self', 'order',
                   'min-height', 'overflow', 'z-index', 'position', 'border-radius', 'text-align'):
            out.append(('--' + p, v if p in ('z-index', 'order') else cero(v)))
        elif p in ('border', 'border-top', 'border-bottom') or not INI and p in ('border-left', 'border-right'):
            lados = LADOS if p == 'border' else (p[7:],)
            if v == '0':
                out += [('--border-%s-width' % l, '0px') for l in lados]
            else:
                w, st, col = partir(v, r'\s')
                out += [('--border-%s-width' % l, w) for l in lados]
                out += [('--border-style', st), ('--border-color', col), ('border-style', 'var(--border-style)'),
                        ('border-color', 'var(--border-color)')]
                out += [('border-%s-width' % l, 'var(--border-%s-width)' % l) for l in LADOS]
        else:
            out.append((p, v))
    return out


def de_widget(decls, tipo):
    out = []
    if not INI and tipo == 'button' and 'justify-content' in dict(decls):
        decls = [d for d in decls if d != ('display', 'flex')]
    for p, v in decls:
        if p == 'max-width':
            out.append(('--fs-mw', v))
        elif p == 'justify-content' and tipo == 'button':
            out.append(('text-align', v))  # la alineación del widget Botón es text-align
        else:
            out.append((p, v))
            # centrado con márgenes: en un contenedor flex el widget se encogería a su contenido
            if p == 'margin' and cuatro(v)[1] == cuatro(v)[3] == 'auto':
                out.append(('width', '100%'))
    return out


def hoja(n):
    return re.sub(r'/\*.*?\*/', '', (SECCIONES / n).read_text(encoding='utf-8'), flags=re.S)


css = '\n'.join(hoja(n + '-nativo.css') for n in NATIVAS)
# Las flechas de testimonios las crea ini/nativo.js: no están en el árbol y el espejo no las copió
extra = hoja('testimonios-carrusel.css') if INI else ''
reglas = []


def leer(texto, media='', filtro=None):
    for cab, cuerpo in bloques(texto):
        if cab.startswith('@keyframes'):
            continue
        if cab.startswith('@'):
            leer(cuerpo, media + ' {\n' + cab if media else cab, filtro)
            continue
        decls = [tuple(x.strip() for x in d.split(':', 1)) for d in partir(cuerpo, ';')]
        for sel in partir(cab, ','):
            if filtro is None:
                reglas.append((media, sel, decls))
            elif re.search(filtro, sel):
                reglas.append((media, '.fs-nat ' + sel, decls))


KEYFRAMES = []
if INI:
    leer(extra, filtro=r'fs-tcar__(prev|next)')
else:
    # Lo que crean los scripts (flechas, etc.) no está en el árbol ni en el espejo: sale de las hojas originales, que en
    # estas páginas no se cargan. Igual con las animaciones con nombre que usan.
    js = ' '.join(f.read_text(encoding='utf-8') for f in (AQUI.parents[1] / 'assets/js').rglob('*.js'))
    todas = json.dumps(arbol)
    for n in NATIVAS:
        for f in sorted(SECCIONES.glob(n + '-*.css')):
            if f.name.endswith(('-nativo.css', '-controles.css')) or f.name == 'apl-faq.css':
                continue
            for c in sorted(set(re.findall(r'\.(fs-[\w-]+)', hoja(f.name)))):
                if re.search(r'(?<![\w-])%s(?![\w-])' % c, js) and not re.search(r'(?<![\w-])%s(?![\w-])' % c, todas) \
                        and re.search(r'class(Name)?\s*=\s*\\?["\'][^"\'<>]*(?<![\w-])%s(?![\w-])' % c, js):
                    leer(hoja(f.name), filtro=r'\.%s(?![\w-])' % c)
            # Reglas para toda la página (.fs-section[class*="fs-tec-"] …): el espejo solo copia las que nombran una clase
            antes = len(reglas)
            leer(hoja(f.name), filtro=r'\[class\*="fs-')
            reglas[antes:] = [(m, '.fs-nat' + s.split(' ', 1)[1], d) if s.startswith('.fs-nat .fs-section[') else (m, s, d)
                              for m, s, d in reglas[antes:]]
            for m in re.finditer(r'@keyframes\s+([\w-]+)\s*\{(?:[^{}]*\{[^}]*\})*\s*\}', hoja(f.name)):
                if m.group(1) in css:
                    KEYFRAMES.append(re.sub(r'\s+', ' ', m.group(0)))
    css = re.sub(r'\.wp-block-button__link', '.fs-no-existe', css)
    # Secciones adaptadas a mano (no espejadas): la tipografía y demás salen de su hoja original, con su peso (menor)
    usadas = {c for c in re.findall(r'fs-[\w-]+', todas)}
    for n in {'emp': ('emp-hero.css', 'emp-mvv.css', 'emp-bloque-mvv.css'), 'serv': ('serv-hero.css',),
              'apl': ('apl-hero.css',)}.get(PAG, ()):
        antes = len(reglas)
        leer(hoja(n).replace('.wp-block-button__link', '.fs-no-existe'))
        reglas[antes:] = [(m, s if s.startswith('html') else '.fs-nat' + ('' if raices & set(re.findall(r'\.([\w-]+)', re.split(r'[\s>+~:]', s)[0])) else ' ') + s, d)
                          for m, s, d in reglas[antes:]
                          if set(re.findall(r'\.(fs-[\w-]+)', re.sub(r':not\([^)]*\)', '', s))) <= usadas | {'fs-anim', 'fs-reveal'}]
leer(css)
if not INI:
    # Widgets con controles propios (Pestañas, Caja de ícono): el diseño pasa a las variables que leen esos controles
    RAIZ = '.elementor .fs-nat.fs-nat .fs-emp-tabs'
    nuevas = []
    for media, sel, decls in reglas:
        d = dict(decls)
        if sel == RAIZ + ' .e-n-tabs' and 'gap' in d:
            nuevas.append((media, RAIZ, [('--n-tabs-gap', cero(d.pop('gap')))]))
        elif sel == RAIZ + ' .e-n-tabs-heading' and 'gap' in d:
            nuevas.append((media, RAIZ, [('--n-tabs-title-gap', d.pop('gap'))]))
        elif sel.startswith(RAIZ + ' .e-n-tabs-heading .e-n-tab-title'):
            cola = sel[len(RAIZ + ' .e-n-tabs-heading .e-n-tab-title'):]
            suf = {'': '', '[aria-selected="true"]': '-active', ':not([aria-selected="true"]):hover': '-hover'}.get(cola)
            if suf is not None:
                v = []
                if 'padding' in d:
                    v += [('--n-tabs-title-padding-' + l, cero(x)) for l, x in zip(LADOS, cuatro(d.pop('padding')))]
                if 'border-radius' in d:
                    v.append(('--n-tabs-title-border-radius', d.pop('border-radius')))
                if 'font-size' in d:
                    v.append(('--n-tabs-title-font-size', d['font-size']))
                    d['font-size'] = 'var(--n-tabs-title-font-size)'
                if 'color' in d:
                    v.append(('--n-tabs-title-color' + suf, d.pop('color')))
                if 'background' in d:
                    v.append(('--n-tabs-title-background-color' + suf, d.pop('background')))
                nuevas.append((media, RAIZ, v))
        elif 'elementor-icon svg path' in sel and 'stroke' in d:
            d['stroke'] = 'currentColor'
        elif re.search(r'\.elementor-icon( svg)?$', sel) and 'width' in d:
            if not sel.endswith('svg'):
                nuevas.append((media, sel, [('font-size', d['width'])] + ([] if media else [('color', '#57a232')])))
            d['width'] = d['height'] = '1em'
            d.pop('font-size', None)
            if 'flex' in d:
                d['flex'] = '0 0 1em'
        nuevas.append((media, sel, list(d.items()) if len(d) != len(decls) or d != dict(decls) else decls))
    reglas = nuevas
grilla = {c for _, s, d in reglas if ('display', 'grid') in d for c in re.findall(r'\.([\w-]+)', s.split()[-1])}

def clases_padre(cuerpo):
    return re.findall(r'\.([\w-]+)', partir(cuerpo, r'[\s>+~]')[-2])[-1]


salida = []
for media, sel, decls in reglas:
    if INI and not media and '.fs-cifras__item' in sel and 'last-child' in sel:
        media = '@media screen and (min-width: 750px)'  # ancho por cifra: en la grilla mobile el flex no contaba; --width sí
    if INI and '[class*="__actions"]' in sel:
        continue  # el botón se alinea con text-align (abajo, en BASE)
    if 'fs-no-existe' in sel or not INI and re.match(r'\.elementor \.fs-nat\.fs-nat( \.e-con|\.e-con)$', sel):
        continue
    w = peso(sel)
    estado = not INI and re.search(ESTADO, sel)
    limpio = sel.replace('.elementor .fs-nat.fs-nat', '.fs-ctl').replace('.fs-nat', '.fs-ctl')
    m = re.match(r'(.*?)(::[\w-]+)?$', limpio, re.S)
    cuerpo, pseudo = m.group(1), m.group(2) or ''
    sujeto = partir(cuerpo, r'[\s>+~]')[-1]
    clases = re.findall(r'\.([\w-]+)', re.sub(r':(is|not|has)\(.*', '', sujeto)) or ['']

    def poner(cond, d, s=cuerpo):
        if d:
            salida.append((w, media, ':where(%s%s)%s%s' % (s, cond, PESO_ESTADO if estado else PESO_CAJA if '.elementor-icon' in s or not INI and re.search(r'[ >]a$', s) else PESO, pseudo), d,
                           None if estado or pseudo or s.startswith('html') else s + cond))

    if estado and not pseudo and any(widgets.get(c) in ('heading', 'text-editor') for c in clases):
        # el control escribe dentro del widget (.elementor-heading-title): el estado también tiene que llegar ahí
        poner('', [d for d in decls if d[0] in HEREDABLES], cuerpo + ' .elementor-heading-title')
    if pseudo or cuerpo.startswith('html'):
        poner('', decls)
    elif sujeto == '*' or sujeto == ':first-child':
        poner('.e-con', a_variables(decls, False, False))
        poner('.elementor-widget', de_widget(decls, ''))
    elif any(c in contenedores for c in clases):
        poner('', a_variables(decls, any(c in raices for c in clases), any(c in grilla for c in clases)))
    elif any(c in widgets for c in clases):
        poner('', de_widget(decls, next(widgets[c] for c in clases if c in widgets)))
    elif sujeto in ('p', 'li'):
        padre = cuerpo[:-len(sujeto)].rstrip(' >').replace('.fs-porque__lista', '.fs-porque__lista-w')
        poner('', [d for d in decls if d[0] in HEREDABLES], padre)
        poner('', [d for d in decls if d[0] not in HEREDABLES])
    elif not INI and sujeto == 'a' and not estado and any(
            c in widgets for c in re.findall(r'\.([\w-]+)', partir(cuerpo, r'[\s>+~]')[-2])):
        # enlace de un Título: la tipografía y el color suben al widget, donde los escribe el control
        poner('', [d for d in decls if d[0] in HEREDABLES and d[1] != 'inherit' and not (
            d[0] == 'color' and re.search(r'\.%s:not\(\.is-active\) a \{ color: inherit' % re.escape(clases_padre(cuerpo)), css))],
              cuerpo[:-1].rstrip(' >'))
        poner('', [d for d in decls if d[0] not in HEREDABLES])
    elif INI and sujeto == 'li:first-child':  # line-height propio del 1.er punto: solo desktop (en mobile manda el widget)
        poner('', [d for d in decls if d[0] != 'line-height'])
        media = '@media screen and (min-width: 750px)'
        poner('', [d for d in decls if d[0] == 'line-height'])
    elif INI and sujeto == 'li:nth-child(n)':
        poner('', [d for d in decls if d[0] != 'line-height'])
    elif 'elementor-button' in clases:
        poner('', [('display', 'inline-flex') if d == ('display', 'flex') else d for d in decls])
    elif cuerpo.endswith('.fs-cuerpos__link a'):
        poner('', decls, cuerpo[:-2])
    else:
        poner('', decls)

salida.sort(key=lambda x: x[0])  # estable: a igual peso, el orden de la hoja


# ---------- Valores del diseño -> controles del panel ----------
class Nodo:
    """Elemento del árbol con lo que hace falta para saber qué reglas le tocan."""
    def __init__(self, clases, padre=None, i=1, n=1, tag='', ant=None):
        self.clases, self.padre, self.i, self.n, self.tag, self.ant = set(clases), padre, i, n, tag, ant


def nth(expr, i):
    expr = {'odd': '2n+1', 'even': '2n'}.get(expr.strip(), re.sub(r'\s', '', expr))
    m = re.fullmatch(r'(?:([+-]?\d*)n)?([+-]?\d+)?', expr)
    a = 0 if 'n' not in expr else int(m.group(1) + '1') if m.group(1) in ('', '+', '-') else int(m.group(1))
    b = int(m.group(2) or 0)
    return i == b if not a else (i - b) % a == 0 and (i - b) // a >= 0


def compuesto(c, o):
    """¿El elemento o cumple el selector compuesto c (.a.b:nth-child(2):not(…))?"""
    while (m := re.search(r':(is|not|has|nth-child|nth-last-child)\(', c)):
        n, k = 1, m.end()
        while n:
            n += (c[k] == '(') - (c[k] == ')')
            k += 1
        arg, f = c[m.end():k - 1], m.group(1)
        if f in ('is', 'not'):
            ok = any(compuesto(x, o) for x in partir(arg, ',')) == (f == 'is')
        elif f == 'has':
            ok = True  # solo aparece como :not(:has(… 4.ª tarjeta …)): con las 4 tarjetas de hoy no aplica
        else:
            ok = nth(arg, o.i if f == 'nth-child' else o.n - o.i + 1)
        if not ok:
            return False
        c = c[:m.start()] + c[k:]
    if ':first-child' in c and o.i != 1 or ':last-child' in c and o.i != o.n:
        return False
    c = re.sub(r':(first|last)-child', '', c)
    if re.search(r'[:\[]', c):
        return False
    tag = re.match(r'[a-z][a-z0-9]*', c)
    return (not tag or tag.group(0) == o.tag) and set(re.findall(r'\.([\w-]+)', c)) <= o.clases


def cumple(sel, o):
    n, t = 0, ''
    for ch in sel.strip():  # espacios alrededor de los > de primer nivel; los de dentro de paréntesis se protegen
        n += (ch == '(') - (ch == ')')
        t += ' %s ' % ch if ch in '>+' and not n else '\0' if ch.isspace() and n else ch
    partes = [x.replace('\0', ' ') for x in t.split()]

    def ir(k, o):
        if not compuesto(partes[k], o):
            return False
        if k == 0:
            return True
        if partes[k - 1] == '+':
            return o.ant is not None and ir(k - 2, o.ant)
        if partes[k - 1] == '>':
            return o.padre is not None and ir(k - 2, o.padre)
        a = o.padre
        while a:
            if ir(k - 1, a):
                return True
            a = a.padre
        return False
    return ir(len(partes) - 1, o)


def valores(o, movil):
    """Propiedad -> valor que gana para el elemento (todas las reglas pesan igual: gana la última)."""
    v = {}
    for _, media, _, decls, sel in salida:
        if not sel or media and ('max-width' in media) != movil or not cumple(sel, o):
            continue
        for p, x in decls:
            if p in ('padding', 'margin'):
                v.update({'%s-%s' % (p, l): y for l, y in zip(LADOS, cuatro(x))})
            elif p == 'border' and x in ('0', 'none'):
                v.update({'border-%s-width' % l: '0' for l in LADOS})
            elif p == 'border':
                a, _, col = partir(x, r'\s')
                v.update({'border-%s-width' % l: a for l in LADOS}, **{'border-color': col})
            elif p.startswith('--') and p != '--fs-mw':
                v[p[2:]] = x
            elif 'var(--border' not in x:
                v[p] = x
    return v


def heredado(o, p, movil):
    while o:
        x = valores(o, movil).get(p)
        if x and x != 'inherit':
            return x
        o = o.padre
    return None


def num(x):
    m = re.fullmatch(r'(-?\d*\.?\d+)(px)?', x or '0')
    return None if not m or (m.group(2) is None and float(m.group(1))) else float(m.group(1))


def entero(f):
    return int(f) if f == int(f) else f


def medida(x):
    n = num(x)
    return {'unit': 'custom', 'size': x, 'sizes': []} if n is None else {'unit': 'px', 'size': entero(n), 'sizes': []}


def cuatro_lados(xs):
    ns = [num(x) for x in xs]
    if None in ns:
        return {'unit': 'custom', **{l: cero(x or '0') for l, x in zip(LADOS, xs)}, 'isLinked': False}
    return {'unit': 'px', **{l: str(entero(n)) for l, n in zip(LADOS, ns)}, 'isLinked': len(set(ns)) == 1}


def huecos(xs):
    ns = [num(x) for x in xs]
    u = 'custom' if None in ns else 'px'
    fila, col = [(x or '0px') if u == 'custom' else str(entero(n)) for x, n in zip(xs, ns)]
    return {'unit': u, 'row': fila, 'column': col, 'isLinked': fila == col, 'size': '' if u == 'custom' else entero(ns[0])}


def color(x):
    x = (x or '').replace('var(--fs-enlace-color)', '#57a232')
    return x.upper() if re.fullmatch(r'#[0-9a-f]{3,8}', x) else None


def largo(c):
    return '#' + ''.join(x * 2 for x in c[1:]) if c and len(c) == 4 else c


def cargar(e, o):
    s = e['settings'] if isinstance(e['settings'], dict) else {}
    cont, tipo = e['elType'] == 'container', e.get('widgetType')
    pre = '' if cont else '_'
    V = [valores(o, m) for m in (False, True)]

    def par(clave, d, m):
        """Escritorio y, si difiere, mobile."""
        s[clave] = d
        if m != d:
            s[clave + '_mobile'] = m

    def lados(clave, patron, V=V):
        props = [patron % l for l in LADOS]
        if any(p in v for v in V for p in props):
            d, m = ([v.get(p, '0') for p in props] for v in V)
            if any(num(x) != 0 for x in d + m):
                par(clave, cuatro_lados(d), cuatro_lados(m))

    def radio(clave, V=V):
        if 'border-radius' in V[0]:
            par(clave, *(cuatro_lados(cuatro(v.get('border-radius', '0'))) for v in V))

    def fondo_y_borde(pre, V=V):
        f = color(V[0].get('background'))
        if f and f == color(V[1].get('background')):  # el control no tiene valor mobile: si cambia, queda en la hoja
            s[pre + 'background_background'], s[pre + 'background_color'] = 'classic', largo(f)
        if not INI and any('border-' + l in v for v in V for l in LADOS):
            return  # línea en un solo lado, con otro color en mobile: queda en la hoja
        if any(num(V[0].get('border-%s-width' % l)) for l in LADOS) and V[0].get('border-color') == V[1].get('border-color'):
            s[pre + 'border_border'], s[pre + 'border_color'] = 'solid', largo(color(V[0]['border-color']))
            lados(pre + 'border_width', 'border-%s-width', V)

    def tipografia(o, q=''):
        h = lambda p: [heredado(o, p, m) for m in (False, True)]
        if not h('font-size')[0]:
            return
        s[q + 'typography_typography'], s[q + 'typography_font_family'] = 'custom', 'Montserrat'
        for p in ('font-size', 'line-height', 'letter-spacing'):
            d, m = h(p)
            if p != 'letter-spacing' or num(d) != 0 or num(m) != 0:
                par(q + 'typography_' + p.replace('-', '_'), medida(d), medida(m))
        for p in ('font-weight', 'text-transform'):  # sin valor mobile en el panel: si cambia, queda en la hoja
            d, m = h(p)
            if d and (INI or d == m):
                par(q + 'typography_' + p.replace('-', '_'), d, m)

    if cont or tipo in ('heading', 'text-editor', 'button', 'image', 'icon-box', 'nested-tabs'):
        lados(pre + 'margin', 'margin-%s')
        lados(pre + 'padding', 'padding-%s')
        fondo_y_borde(pre)
        radio(pre + 'border_radius')
    if cont and any(p in v for v in V for p in ('row-gap', 'column-gap')):
        par('flex_gap', *(huecos([v.get('row-gap', '0px'), v.get('column-gap', '0px')]) for v in V))
    if tipo in ('heading', 'text-editor'):
        tipografia(o)
        c = color(heredado(o, 'color', False))
        if c and c == color(heredado(o, 'color', True)):
            s['title_color' if tipo == 'heading' else 'text_color'] = largo(c)
        a = [heredado(o, 'text-align', m) for m in (False, True)]
        if a[0] and V[0].get('display') != 'flex':
            par('align', *({'left': 'start'}.get(x, x) for x in a))
    if tipo == 'button':
        b = Nodo(['elementor-button'], o)
        B = [valores(b, m) for m in (False, True)]
        tipografia(b)
        s['button_text_color'] = largo(color(B[0]['color']))
        fondo_y_borde('', B)
        radio('border_radius', B)
        lados('text_padding', 'padding-%s', B)
        if V[0].get('text-align'):
            s['align'] = V[0]['text-align']
    if tipo == 'icon-box':
        caja = Nodo(['elementor-icon-box-wrapper'], o)
        dentro = Nodo(['elementor-icon-box-content'], caja)
        for q, cl in (('title_', 'elementor-icon-box-title'), ('description_', 'elementor-icon-box-description')):
            x = Nodo([cl], dentro)
            tipografia(x, q)
            s[q + 'color'] = largo(color(heredado(x, 'color', False)))
        icono = Nodo(['elementor-icon'], Nodo(['elementor-icon-box-icon'], caja))
        par('icon_size', *(medida(valores(icono, m)['font-size']) for m in (False, True)))
        s['primary_color'] = largo(color(valores(icono, False)['color']))
        par('icon_space', *(medida(valores(caja, m).get('gap', '0')) for m in (False, True)))
    if tipo == 'nested-tabs':
        x = Nodo(['e-n-tab-title'], Nodo(['e-n-tabs-heading'], Nodo(['e-n-tabs'], o)))
        tipografia(x, 'title_')
        par('title_typography_font_size', *(medida(v['n-tabs-title-font-size']) for v in V))
        par('tabs_title_space_between', *(medida(v['n-tabs-title-gap']) for v in V))
        par('tabs_title_spacing', *(medida(v['n-tabs-gap']) for v in V))
        par('tabs_title_border_radius', *(cuatro_lados(cuatro(v['n-tabs-title-border-radius'])) for v in V))
        par('padding', *(cuatro_lados([v['n-tabs-title-padding-' + l] for l in LADOS]) for v in V))
        for q, suf in (('title_text_color', ''), ('title_text_color_hover', '-hover'), ('title_text_color_active', '-active')):
            s[q] = largo(color(V[0]['n-tabs-title-color' + suf]))
        for q, suf in (('tabs_title_background_color', ''), ('tabs_title_background_color_active', '-active')):
            s[q + '_background'], s[q + '_color'] = 'classic', largo(color(V[0]['n-tabs-title-background-color' + suf]))
    if tipo == 'image':
        radio('image_border_radius', [valores(Nodo([], o, tag='img'), m) for m in (False, True)])


def cargar_todo(els, padre=None):
    ant = None
    for i, e in enumerate(els, start=1):
        s = e['settings'] if isinstance(e['settings'], dict) else {}
        propias = (s.get('css_classes', '') if e['elType'] == 'container' else s.get('_css_classes', '')).split()
        tipo = ['e-con', 'e-con-full'] if e['elType'] == 'container' else ['elementor-widget', 'elementor-widget-' + {'nested-tabs': 'n-tabs'}.get(e['widgetType'], e['widgetType'])]
        o = ant = Nodo(propias + tipo, padre, i, len(els), ant=ant)
        if any(c.startswith('fs-') and c != 'fs-sin-espacios' for c in propias):
            cargar(e, o)
        cargar_todo(e['elements'], Nodo(['e-n-tabs-content'], Nodo(['e-n-tabs'], o)) if e.get('widgetType') == 'nested-tabs' else o)


def estirar(els, padre=None):
    """Un grupo con ancho y márgenes auto ocupaba todo el ancho como bloque; dentro de un contenedor flex se encogería."""
    for i, e in enumerate(els, start=1):
        s = e['settings'] if isinstance(e['settings'], dict) else {}
        cont = e['elType'] == 'container'
        cl = s.get('css_classes' if cont else '_css_classes', '').split()
        o = Nodo(cl + (['e-con', 'e-con-full'] if cont else ['elementor-widget']), padre, i, len(els))
        for movil in (False, True):
            v = valores(o, movil)
            if cont and v.get('width') == 'auto' and v.get('margin-left') == v.get('margin-right') == 'auto':
                c = next(c for c in cl if c.startswith('fs-') and c != 'fs-sin-espacios')
                r = ((99, 0), '@media screen and (%s)' % ('max-width: 749px' if movil else 'min-width: 750px'),
                     ':where(.fs-ctl .%s)%s' % (c, PESO), [('--width', '100%')], '.fs-ctl .' + c)
                if r not in salida:
                    salida.append(r)
            media = '@media screen and (%s)' % ('max-width: 749px' if movil else 'min-width: 750px')
            c = next((c for c in cl if c.startswith('fs-') and c != 'fs-sin-espacios'), None)
            if cont and c and 'flex-direction' not in v or v.get('flex-direction') == 'column' and v.get('display') == 'flex':
                bloque[movil].add(c)
            vp = valores(padre, movil) if padre else {}
            en_bloque = padre is not None and 'e-con' in padre.clases and isinstance(vp.get('flex-direction', DeFlex()), DeFlex) \
                and vp.get('display') not in ('grid', 'flex')
            if en_bloque and c:  # en un bloque la base de flex no contaba
                d = [('--width', '100%')] if cont and isinstance(v.get('width'), DeFlex) else \
                    [('flex', '0 0 auto')] if not cont and re.search(r'\d(px|%)', v.get('flex', '')) else []
                r = ((99, 0), media, ':where(.fs-ctl .%s)%s' % (c, PESO), d, '.fs-ctl .' + c)
                if d and r not in salida:
                    salida.append(r)
            hijos = [valores(Nodo(h['settings'].get('_css_classes', '').split() + ['elementor-widget'], o, n, len(e['elements'])), movil)
                     for n, h in enumerate(e['elements'], start=1) if h['elType'] == 'widget' and isinstance(h['settings'], dict)]
            if cont and c and any(h.get('display') == 'inline' for h in hijos):
                r = ((99, 0), media, ':where(.fs-ctl .%s)%s' % (c, PESO), [('display', 'block')], None)
                if r not in salida:
                    salida.append(r)
        estirar(e['elements'], o)


if not INI:
    bloque = [set(), set()]
    estirar(arbol)
    # Grupos que eran bloque: el contenido desbordaba un alto fijo; en una columna flex se achicaría
    for movil, media in enumerate(('min-width: 750px', 'max-width: 749px')):
        cs = ', '.join('.' + c for c in sorted(bloque[movil] - {None}))
        salida.append(((99, 1), '@media screen and (%s)' % media, ':where(.fs-ctl :is(%s) > *)%s' % (cs, PESO),
                       [('--flex-shrink', '0'), ('flex-shrink', '0')], None))
        for ps in ('::before', '::after'):
            salida.append(((99, 1), '@media screen and (%s)' % media, ':where(.fs-ctl :is(%s))%s%s' % (cs, PESO, ps),
                           [('flex-shrink', '0')], None))
cargar_todo(arbol)


def regla(sel, d):
    return '%s { %s }' % (sel, ' '.join('%s: %s;' % x for x in d))


BASE = """/* Inicio (Home) nativa donde MANDAN LOS CONTROLES de Elementor. GENERADA por elementor/nativo/controles.py: no editar a
   mano. El diseño es el valor de partida; lo que se cambie en el panel (contenedor, tipografía, color, márgenes…) lo pisa.
   Todo cuelga de .fs-ctl (clase del contenedor raíz de cada sección). En las páginas con .fs-ctl no se cargan las hojas
   originales de la Home (inc/ini.php). Peso de cada regla: 0,3,0 (ver controles.py). */

/* ---------- Base ---------- */
:where(.fs-ctl .elementor-widget .elementor-heading-title):is(*, .fs.fs.fs) { margin: 0; padding: 0; font: inherit; letter-spacing: inherit; text-transform: inherit; color: inherit; }
:where(.fs-ctl .elementor-widget-text-editor p):is(*, .fs.fs.fs) { margin: 0; }
:where(.fs-ctl .elementor-widget-button .elementor-button):is(*, .fs.fs.fs) { vertical-align: top; }
/* Enlaces de un Título: toman el color del widget, que es donde lo pone el control (base.css lo fija en el <a>, 0,3,1) */
:root:root .fs-ctl.fs-ctl .fs-cuerpos__link a { color: inherit; }
/* Ancho máximo del diseño (--fs-mw). Con un ancho elegido en el panel (elementor-widget__width-*) deja de aplicarse */
.elementor.elementor .fs-ctl.fs-ctl .elementor-widget:not([class*="elementor-widget__width-"]) { max-width: var(--fs-mw, 100%); }
@media (max-width: 767px) {
.elementor.elementor .fs-ctl.fs-ctl .elementor-widget[class*="elementor-widget-mobile__width-"] { max-width: 100%; }
}
/* Puente: otras hojas del tema (base.css, emp-bloque-logos.css) ponen gap, padding o position directos en algunos
   contenedores; acá se vuelve a leer la variable, que es lo que cambia el control */
:where(.fs-ctl.e-con-full, .fs-ctl .e-con-full):is(*, .fs.fs.fs) { --z-index: auto; --flex-wrap: nowrap; position: var(--position); gap: var(--row-gap) var(--column-gap); padding: var(--padding-top) var(--padding-right) var(--padding-bottom) var(--padding-left); width: var(--width); height: var(--height); align-items: var(--align-items); flex-direction: var(--flex-direction); }
/* Tira de certificaciones: medidas que emp-bloque-logos.css daba directas */
:where(.fs-ctl .fs-emp-marquee__track):is(*, .fs.fs.fs) { --flex-direction: row; --width: max-content; --height: 100%; }
:where(.fs-ctl .fs-emp-marquee__half):is(*, .fs.fs.fs) { --flex-direction: row; --align-items: center; --flex-shrink: 0; }

/* ---------- Diseño (de ini-nativo.css) ---------- */
"""
BASE_COMUN = """/* %s nativa donde MANDAN LOS CONTROLES de Elementor. GENERADA por elementor/nativo/controles.py: no editar a
   mano. Mismo método que ini-controles.css. Todo cuelga de .fs-ctl; las hojas originales de la página no se cargan ahí
   (inc/ini.php). Peso: 0,3,0; estados (pestaña activa, hover, barra compacta…) 0,5,0. */

/* ---------- Base ---------- */
:where(.fs-ctl .elementor-widget .elementor-heading-title, .fs-ctl .elementor-icon-box-title, .fs-ctl .elementor-icon-box-title > span, .fs-ctl .elementor-icon-box-description):is(*, .fs.fs.fs) { margin: 0; padding: 0; font: inherit; letter-spacing: inherit; text-transform: inherit; color: inherit; }
/* Enlace de un Título: el color del widget, que es donde lo pone el control */
.fs-ctl.fs-ctl .elementor-heading-title.elementor-heading-title a { color: inherit; }
:where(.fs-ctl .elementor-widget-text-editor > ul):is(*, .fs.fs.fs) { display: contents; list-style: inherit; }
:where(.fs-ctl .elementor-widget-text-editor p):is(*, .fs.fs.fs) { margin: 0; }
:where(.fs-ctl .elementor-widget-text-editor p + p):is(*, .fs.fs.fs) { margin-top: 1em; }
:where(.fs-ctl .elementor-widget-button .elementor-button):is(*, .fs.fs.fs) { vertical-align: top; }
/* Ancho máximo del diseño (--fs-mw). Con un ancho elegido en el panel (elementor-widget__width-*) deja de aplicarse */
.elementor.elementor .fs-ctl.fs-ctl .elementor-widget:not([class*="elementor-widget__width-"]) { max-width: var(--fs-mw, 100%%); }
@media (max-width: 767px) {
.elementor.elementor .fs-ctl.fs-ctl .elementor-widget[class*="elementor-widget-mobile__width-"] { max-width: 100%%; }
}
/* Contenedores: valores de partida de un grupo del diseño (bloque) y lectura directa de las variables del panel */
:where(.fs-ctl.e-con-full, .fs-ctl .e-con-full):is(*, .fs.fs.fs) { --z-index: auto; --flex-wrap: nowrap; --flex-direction: column; --justify-content: normal; --align-items: normal; --align-content: normal; --row-gap: 0px; --column-gap: 0px; position: var(--position); gap: var(--row-gap) var(--column-gap); padding: var(--padding-top) var(--padding-right) var(--padding-bottom) var(--padding-left); width: var(--width); height: var(--height); align-items: var(--align-items); flex-direction: var(--flex-direction); }

/* ---------- Diseño (de %s) ---------- */
""" % (NOMBRE, ', '.join(n + '-nativo.css' for n in NATIVAS))
txt, abierta = BASE if INI else BASE_COMUN, ''
for _, media, sel, d, _ in salida:
    if media != abierta:
        txt += '}\n' * (abierta.count('{') + 1 if abierta else 0) + (media + ' {\n' if media else '')
        abierta = media
    txt += regla(sel, d) + '\n'
txt += '}\n' * (abierta.count('{') + 1 if abierta else 0) + ''.join(k + '\n' for k in KEYFRAMES)
txt = txt.replace('(max-width: 749px)', '(max-width: 767px)').replace('(min-width: 750px)', '(min-width: 768px)')
(SECCIONES / (PAG + '-controles.css')).write_text(txt, encoding='utf-8')
Path(SALIDA).write_text(json.dumps(arbol, ensure_ascii=False, indent=1) + '\n', encoding='utf-8')
print('reglas:', len(salida))
